<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE DES COMMANDES
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $status = $request->query('status');

        $allowedStatuses = [
            'pending',
            'accepted',
            'preparing',
            'ready',
            'picked_up',
            'cancelled',
        ];

        if (
            $status !== null &&
            ! in_array($status, $allowedStatuses, true)
        ) {
            $status = null;
        }

        $query = Order::with([
            'items',
            'pickupSlot',
        ]);

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query
                    ->where('order_number', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('customer_phone', 'like', '%'.$search.'%');
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'accepted' => Order::where('status', 'accepted')->count(),
            'preparing' => Order::where('status', 'preparing')->count(),
            'ready' => Order::where('status', 'ready')->count(),
            'picked_up' => Order::where('status', 'picked_up')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', [
            'orders' => $orders,
            'search' => $search,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DÉTAIL D'UNE COMMANDE
    |--------------------------------------------------------------------------
    */

    public function show(Order $order): View
    {
        $order->load([
            'items',
            'pickupSlot',
        ]);

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFICATION DU STATUT DE LA COMMANDE
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        Order $order
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,accepted,preparing,ready,picked_up,cancelled',
            ],
        ]);

        $newStatus = $validated['status'];

        try {
            DB::transaction(function () use ($order, $newStatus) {
                $lockedOrder = Order::where('id', $order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldStatus = $lockedOrder->status;

                if ($oldStatus === $newStatus) {
                    return;
                }

                if (
                    $oldStatus === 'cancelled' &&
                    $newStatus !== 'cancelled'
                ) {
                    throw new \Exception(
                        'Une commande annulée ne peut pas être réactivée.'
                    );
                }

                // Remise en stock lors de la première annulation.

                if (
                    $oldStatus !== 'cancelled' &&
                    $newStatus === 'cancelled'
                ) {
                    $lockedOrder->load('items');

                    foreach ($lockedOrder->items as $item) {
                        if (! $item->product_id) {
                            continue;
                        }

                        $product = Product::where('id', $item->product_id)
                            ->lockForUpdate()
                            ->first();

                        if (! $product) {
                            continue;
                        }

                        $product->increment('stock', $item->quantity);
                    }
                }

                $lockedOrder->update([
                    'status' => $newStatus,
                ]);
            });
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }

        if ($newStatus === 'cancelled') {
            return back()->with(
                'success',
                'Commande annulée. Les produits ont été remis en stock.'
            );
        }

        return back()->with(
            'success',
            'Statut de la commande mis à jour.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER UN PAIEMENT REÇU AU MAGASIN
    |--------------------------------------------------------------------------
    */

    public function markPaymentReceived(Order $order): RedirectResponse
    {
        try {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::where('id', $order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status === 'cancelled') {
                    throw new \Exception(
                        'Impossible d’enregistrer le paiement d’une commande annulée.'
                    );
                }

                if ($lockedOrder->status !== 'ready') {
                    throw new \Exception(
                        'Le paiement peut être enregistré uniquement lorsque la commande est prête.'
                    );
                }

                if ($lockedOrder->payment_status === 'paid') {
                    throw new \Exception(
                        'Le paiement de cette commande est déjà enregistré.'
                    );
                }

                $lockedOrder->update([
                    'payment_status' => 'paid',
                ]);
            });
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with(
            'success',
            'Paiement reçu et enregistré.'
        );
    }
}
