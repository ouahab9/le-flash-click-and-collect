<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class TabletOrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AFFICHAGE DES COMMANDES
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $orders = Order::with([
            'items',
            'pickupSlot',
        ])
            ->whereIn('status', [
                'pending',
                'accepted',
                'preparing',
                'ready',
            ])
            ->whereIn('payment_status', [
                'pending',
                'paid',
            ])
            ->orderBy('created_at', 'asc')
            ->get();

        $counts = [
            'to_accept' => Order::where('status', 'pending')
                ->whereIn('payment_status', ['pending', 'paid'])
                ->count(),

            'accepted' => Order::where('status', 'accepted')
                ->whereIn('payment_status', ['pending', 'paid'])
                ->count(),

            'preparing' => Order::where('status', 'preparing')
                ->whereIn('payment_status', ['pending', 'paid'])
                ->count(),

            'ready' => Order::where('status', 'ready')
                ->whereIn('payment_status', ['pending', 'paid'])
                ->count(),

            'payment_to_receive' => Order::where('status', 'ready')
                ->where('payment_status', 'pending')
                ->count(),
        ];

        return view('admin.tablet.index', [
            'orders' => $orders,
            'counts' => $counts,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIONS DEPUIS LA TABLETTE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Order $order
    ): RedirectResponse {

        $validated = $request->validate([
            'action' => [
                'required',
                'in:accept_order,start_preparing,mark_ready,mark_paid,mark_picked_up',
            ],
        ]);

        $action = $validated['action'];

        try {

            DB::transaction(function () use ($order, $action) {

                $lockedOrder = Order::where('id', $order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (in_array($lockedOrder->status, [
                    'cancelled',
                    'picked_up',
                ], true)) {
                    throw new \RuntimeException(
                        'Cette commande ne peut plus être modifiée.'
                    );
                }

                if (! in_array($lockedOrder->payment_status, [
                    'pending',
                    'paid',
                ], true)) {
                    throw new \RuntimeException(
                        'Le paiement de cette commande doit être vérifié.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | ACCEPTER LA COMMANDE
                |--------------------------------------------------------------------------
                */

                if ($action === 'accept_order') {

                    if ($lockedOrder->status !== 'pending') {
                        throw new \RuntimeException(
                            'Cette commande a déjà été acceptée ou traitée.'
                        );
                    }

                    $lockedOrder->update([
                        'status' => 'accepted',
                    ]);

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | COMMENCER LA PRÉPARATION
                |--------------------------------------------------------------------------
                */

                if ($action === 'start_preparing') {

                    if ($lockedOrder->status !== 'accepted') {
                        throw new \RuntimeException(
                            'Acceptez d’abord la commande avant de commencer sa préparation.'
                        );
                    }

                    $lockedOrder->update([
                        'status' => 'preparing',
                    ]);

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | MARQUER LA COMMANDE PRÊTE
                |--------------------------------------------------------------------------
                */

                if ($action === 'mark_ready') {

                    if ($lockedOrder->status !== 'preparing') {
                        throw new \RuntimeException(
                            'La commande doit être en préparation.'
                        );
                    }

                    $lockedOrder->update([
                        'status' => 'ready',
                    ]);

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | CONFIRMER LE PAIEMENT AU RETRAIT
                |--------------------------------------------------------------------------
                */

                if ($action === 'mark_paid') {

                    if ($lockedOrder->status !== 'ready') {
                        throw new \RuntimeException(
                            'Le paiement est à confirmer lorsque la commande est prête et que le client vient la retirer.'
                        );
                    }

                    if ($lockedOrder->payment_status === 'paid') {
                        throw new \RuntimeException(
                            'Le paiement est déjà confirmé.'
                        );
                    }

                    $lockedOrder->update([
                        'payment_status' => 'paid',
                    ]);

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | CONFIRMER LE RETRAIT
                |--------------------------------------------------------------------------
                */

                if ($action === 'mark_picked_up') {

                    if ($lockedOrder->status !== 'ready') {
                        throw new \RuntimeException(
                            'La commande doit être prête avant le retrait.'
                        );
                    }

                    if ($lockedOrder->payment_status !== 'paid') {
                        throw new \RuntimeException(
                            'Confirmez d’abord le paiement du client.'
                        );
                    }

                    $lockedOrder->update([
                        'status' => 'picked_up',
                    ]);

                    return;
                }
            });

        } catch (Throwable $exception) {

            return back()->with(
                'error',
                $exception->getMessage()
            );
        }

        return back()->with(
            'success',
            'Commande mise à jour avec succès.'
        );
    }
}
