<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class TabletOrderApiController extends Controller
{
    /**
     * Retourne les commandes actives destinées à la tablette du magasin.
     */
    public function index(): JsonResponse
    {
        $orders = Order::with(['items'])
            ->whereIn('status', ['pending', 'accepted', 'preparing', 'ready'])
            ->whereIn('payment_status', ['pending', 'paid'])
            ->orderBy('created_at')
            ->get()
            ->map(fn (Order $order) => $this->formatOrder($order));

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    /**
     * Applique une action autorisée sur une commande depuis la tablette.
     */
    public function update(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:accept_order,start_preparing,mark_ready,mark_paid,mark_picked_up'],
        ]);

        try {
            DB::transaction(function () use ($order, $validated): void {
                $lockedOrder = Order::query()
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (in_array($lockedOrder->status, ['cancelled', 'picked_up'], true)) {
                    throw new \RuntimeException('Cette commande ne peut plus être modifiée.');
                }

                if (! in_array($lockedOrder->payment_status, ['pending', 'paid'], true)) {
                    throw new \RuntimeException('Le paiement de cette commande doit être vérifié.');
                }

                $action = $validated['action'];

                $transitions = [
                    'accept_order' => ['pending', 'accepted', 'Le statut de la commande ne permet pas cette action.'],
                    'start_preparing' => ['accepted', 'preparing', 'Acceptez d’abord la commande.'],
                    'mark_ready' => ['preparing', 'ready', 'La commande doit être en préparation.'],
                ];

                if (isset($transitions[$action])) {
                    [$expected, $next, $message] = $transitions[$action];

                    if ($lockedOrder->status !== $expected) {
                        throw new \RuntimeException($message);
                    }

                    $lockedOrder->update(['status' => $next]);

                    return;
                }

                if ($action === 'mark_paid') {
                    if ($lockedOrder->status !== 'ready') {
                        throw new \RuntimeException('Le paiement se confirme lorsque la commande est prête et que le client vient la retirer.');
                    }

                    if ($lockedOrder->payment_status !== 'pending') {
                        throw new \RuntimeException('Le paiement est déjà confirmé.');
                    }

                    $lockedOrder->update(['payment_status' => 'paid']);

                    return;
                }

                if ($action === 'mark_picked_up') {
                    if ($lockedOrder->status !== 'ready') {
                        throw new \RuntimeException('La commande doit être prête avant le retrait.');
                    }

                    if ($lockedOrder->payment_status !== 'paid') {
                        throw new \RuntimeException('Confirmez d’abord le paiement du client.');
                    }

                    $lockedOrder->update(['status' => 'picked_up']);
                }
            });
        } catch (Throwable $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Commande mise à jour.',
            'data' => $this->formatOrder($order->fresh()->load('items')),
        ]);
    }

    private function formatOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'customer_phone' => $order->customer_phone,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'pickup_date' => $order->pickup_date?->format('Y-m-d'),
            'pickup_time' => $order->pickup_time,
            'total' => (float) $order->total,
            'created_at' => $order->created_at?->toIso8601String(),
            'items' => $order->items->map(fn (OrderItem $item) => [
                'name' => $item->product_name,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'total_price' => (float) $item->total_price,
            ])->values(),
        ];
    }
}
