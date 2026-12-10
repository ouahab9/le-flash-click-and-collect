<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Services\PickupSlotGenerator;
use App\Services\PrinterService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        // Génération automatique des créneaux sur 7 jours.
        app(PickupSlotGenerator::class)->generate();

        $sessionCart = session('cart', []);

        if (empty($sessionCart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Votre panier est vide.');
        }

        $productIds = collect($sessionCart)
            ->pluck('product_id')
            ->filter()
            ->unique();

        $products = Product::whereIn('id', $productIds)
            ->where('active', true)
            ->get()
            ->keyBy('id');

        $cart = collect($sessionCart)->map(function ($item) use ($products) {
            $product = $products->get((int) $item['product_id']);
            $quantity = (int) $item['quantity'];

            if (!$product || $quantity < 1) {
                return null;
            }

            $lineTotal = (float) $product->price * $quantity;

            return [
                'product' => $product,
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'total' => $lineTotal,
                'subtotal' => $lineTotal,
                'line_total' => $lineTotal,
                'age_restricted' => (bool) $product->age_restricted,
            ];
        })->filter()->values();

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Les produits de votre panier ne sont plus disponibles.');
        }

        $total = $cart->sum('total');

        $hasAgeRestrictedProducts = $cart->contains(function ($item) {
            return $item['age_restricted'] === true;
        });

        // Période de réservation : aujourd'hui + les 6 prochains jours.
        $today = Carbon::today();
        $lastDay = Carbon::today()->addDays(6);

        $slots = PickupSlot::whereBetween('date', [
                $today->toDateString(),
                $lastDay->toDateString(),
            ])
            ->where('active', true)
            ->where('max_orders', 30)
            ->where('start_time', '>=', '09:00:00')
            ->where('end_time', '<=', '22:00:00')
            ->withCount([
                'orders as active_orders_count' => function ($query) {
                    $query->where('status', '!=', 'cancelled');
                }
            ])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->filter(function ($slot) {

                // Vérification du créneau : une heure pile.
                $start = Carbon::parse($slot->start_time);
                $end = Carbon::parse($slot->end_time);

                if ($start->minute !== 0 || $end->minute !== 0) {
                    return false;
                }

                // Vérification exacte de la durée : 3600 secondes.
                if (($end->getTimestamp() - $start->getTimestamp()) !== 3600) {
                    return false;
                }

                // Vérification de l'heure minimale de réservation.
                $pickupDateTime = Carbon::parse(
                    $slot->date->toDateString() . ' ' . $slot->start_time
                );

                if ($pickupDateTime->lt(now()->addMinutes(10))) {
                    return false;
                }

                // Le créneau doit avoir encore de la place.
                return $slot->active_orders_count < $slot->max_orders;
            })
            ->values();

        return view('checkout.index', compact(
            'slots',
            'cart',
            'total',
            'hasAgeRestrictedProducts'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Votre panier est vide.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'pickup_slot_id' => ['required', 'integer', 'exists:pickup_slots,id'],
            'pickup_date' => ['required', 'date'],
        ], [
            'customer_name.required' => 'Veuillez saisir votre nom.',
            'customer_phone.required' => 'Veuillez saisir votre téléphone.',
            'pickup_slot_id.required' => 'Veuillez choisir un créneau.',
            'pickup_date.required' => 'Veuillez choisir une date.',
        ]);

        // Nettoyage et vérification du numéro de téléphone.
        $phone = preg_replace('/[^0-9+]/', '', $validated['customer_phone']);

        if (str_starts_with($phone, '0033')) {
            $phone = '0' . substr($phone, 4);
        } elseif (str_starts_with($phone, '+33')) {
            $phone = '0' . substr($phone, 3);
        }

        if (!preg_match('/^0[1-9][0-9]{8}$/', $phone)) {
            return back()->withInput()->withErrors([
                'customer_phone' => 'Veuillez saisir un numéro de téléphone français valide.',
            ]);
        }

        $order = null;

        try {
            $order = DB::transaction(function () use ($validated, $phone, $cart, $request) {

                // Verrouillage du créneau pour éviter les réservations simultanées.
                $slot = PickupSlot::whereKey($validated['pickup_slot_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $pickupDate = Carbon::parse($validated['pickup_date'])->startOfDay();

                // La date doit être comprise entre aujourd'hui et les 6 prochains jours.
                if (
                    $pickupDate->lt(Carbon::today()) ||
                    $pickupDate->gt(Carbon::today()->addDays(6))
                ) {
                    throw new \RuntimeException('La date de retrait sélectionnée est invalide.');
                }

                if ($slot->date->toDateString() !== $pickupDate->toDateString()) {
                    throw new \RuntimeException('Le créneau choisi ne correspond pas à cette date.');
                }

                if (!$slot->active) {
                    throw new \RuntimeException('Ce créneau n’est plus disponible.');
                }

                // Vérification du format exact : une heure entre 09h et 21h.
                $start = Carbon::parse($slot->start_time);
                $end = Carbon::parse($slot->end_time);

                if (
                    $start->minute !== 0 ||
                    $end->minute !== 0 ||
                    $start->hour < 9 ||
                    $start->hour > 21 ||
                    $end->hour !== $start->hour + 1 ||
                    ($end->getTimestamp() - $start->getTimestamp()) !== 3600
                ) {
                    throw new \RuntimeException('Ce créneau horaire est invalide.');
                }

                if ((int) $slot->max_orders !== 30) {
                    throw new \RuntimeException('Ce créneau n’est pas disponible.');
                }

                // L'heure enregistrée est celle du début du créneau.
                $pickupTime = $start->format('H:i');

                $pickupDateTime = Carbon::parse(
                    $pickupDate->toDateString() . ' ' . $pickupTime
                );

                if ($pickupDateTime->lt(now()->addMinutes(10))) {
                    throw new \RuntimeException('Le retrait doit être prévu au moins 10 minutes à l’avance.');
                }

                // Vérification de la capacité du créneau.
                $ordersCount = $slot->orders()
                    ->where('status', '!=', 'cancelled')
                    ->count();

                if ($ordersCount >= 30) {
                    throw new \RuntimeException('Ce créneau est complet.');
                }

                // Vérification des produits et du stock.
                $productIds = collect($cart)
                    ->pluck('product_id')
                    ->filter()
                    ->unique();

                $products = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $orderProducts = [];
                $hasAgeRestrictedProducts = false;

                foreach ($cart as $item) {
                    $productId = (int) $item['product_id'];
                    $quantity = (int) $item['quantity'];
                    $product = $products->get($productId);

                    if (!$product || !$product->active) {
                        throw new \RuntimeException('Un produit de votre panier n’est plus disponible.');
                    }

                    if ($quantity < 1 || $product->stock < $quantity) {
                        throw new \RuntimeException(
                            'Stock insuffisant pour le produit : ' . $product->name
                        );
                    }

                    if ((bool) $product->age_restricted) {
                        $hasAgeRestrictedProducts = true;
                    }

                    $lineTotal = (float) $product->price * $quantity;
                    $total += $lineTotal;

                    $orderProducts[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'line_total' => $lineTotal,
                    ];
                }

                // Vérification de la majorité si nécessaire.
                if ($hasAgeRestrictedProducts && !$request->boolean('age_confirmed')) {
                    throw new \RuntimeException('Vous devez confirmer votre majorité.');
                }

                $orderNumber = 'FLASH-' . Str::upper(Str::random(10));

                // Création de la commande.
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'pickup_slot_id' => $slot->id,
                    'order_number' => $orderNumber,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $phone,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'pickup_date' => $pickupDate->toDateString(),
                    'pickup_time' => $pickupTime,
                    'total' => $total,
                ]);

                // Enregistrement des articles et diminution du stock.
                foreach ($orderProducts as $item) {
                    $product = $item['product'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->price,
                        'total_price' => $item['line_total'],
                    ]);

                    $product->decrement('stock', $item['quantity']);
                }

                return $order;
            });

            /*
             * PAIEMENT SUR PLACE
             *
             * La commande est enregistrée.
             * Le paiement sera effectué directement au magasin.
             * Le statut payment_status reste donc à "pending".
             */

            // Impression automatique du ticket au magasin.
            // Une erreur d'impression ne doit pas annuler la commande.
            try {
                app(PrinterService::class)->printOrder($order);

            } catch (Throwable $e) {
                report($e);
            }

            session()->forget('cart');

            return redirect()->route('checkout.success', $order);

        } catch (Throwable $e) {
            report($e);

            if ($order) {
                $this->cancelAndRestoreStock($order);
            }

            return redirect()->route('checkout.index')
                ->withInput()
                ->with('error', 'Impossible de créer la commande. Vérifiez les informations et réessayez.');
        }
    }

    /*
     * ANCIENNE INTÉGRATION SUMUP CONSERVÉE
     *
     * Ces méthodes ne sont plus utilisées pour une nouvelle commande.
     * Elles pourront servir si le paiement en ligne est réactivé.
     */

    public function paymentReturn(Order $order): RedirectResponse
    {
        if (!$order->sumup_checkout_id) {
            return redirect()->route('checkout.index')
                ->with('error', 'Aucun paiement SumUp associé à cette commande.');
        }

        try {
            $response = Http::withToken(config('services.sumup.api_key'))
                ->acceptJson()
                ->timeout(20)
                ->get(
                    'https://api.sumup.com/v0.1/checkouts/' .
                    urlencode($order->sumup_checkout_id)
                );

            if (!$response->successful()) {
                throw new \RuntimeException('Impossible de vérifier le paiement auprès de SumUp.');
            }

            $payment = $response->json();

            $isValidPayment =
                ($payment['status'] ?? null) === 'PAID'
                && ($payment['checkout_reference'] ?? null) === $order->order_number
                && isset($payment['amount'])
                && abs((float) $payment['amount'] - (float) $order->total) < 0.01
                && ($payment['currency'] ?? null) === 'EUR'
                && ($payment['merchant_code'] ?? null) === config('services.sumup.merchant_code');

            if ($isValidPayment) {
                DB::transaction(function () use ($order) {
                    $lockedOrder = Order::whereKey($order->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($lockedOrder->payment_status === 'paid') {
                        return;
                    }

                    $lockedOrder->update([
                        'payment_status' => 'paid',
                        'status' => 'pending',
                    ]);
                });

                session()->forget('cart');

                return redirect()->route('checkout.success', $order);
            }

            $status = $payment['status'] ?? null;

            if (in_array($status, ['FAILED', 'EXPIRED'], true)) {
                $this->cancelAndRestoreStock($order);

                return redirect()->route('checkout.index')
                    ->with('error', 'Le paiement a échoué ou a expiré. Vous pouvez recommencer.');
            }

            return redirect()->route('checkout.index')
                ->with('error', 'Le paiement est encore en attente. Vérifiez son statut avant de recommencer.');

        } catch (Throwable $e) {
            report($e);

            return redirect()->route('checkout.index')
                ->with('error', 'La vérification du paiement a échoué. Votre commande n’est pas encore confirmée.');
        }
    }

    private function cancelAndRestoreStock(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedOrder || $lockedOrder->payment_status !== 'pending') {
                return;
            }

            $items = OrderItem::where('order_id', $lockedOrder->id)->get();

            foreach ($items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->update([
                'payment_status' => 'failed',
                'status' => 'cancelled',
            ]);
        });
    }

    public function success(Order $order): View|RedirectResponse
    {
        // Une commande annulée ou avec un paiement échoué
        // ne doit pas afficher la confirmation.
        if (
            $order->payment_status === 'failed' ||
            $order->status === 'cancelled'
        ) {
            return redirect()->route('checkout.index')
                ->with('error', 'Cette commande a été annulée ou a échoué.');
        }

        // Le paiement peut être pending : il sera effectué au magasin.
        $order->load(['items', 'pickupSlot']);

        return view('checkout.success', compact('order'));
    }
}
