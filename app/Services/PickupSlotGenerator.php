<?php

namespace App\Services;

use App\Models\PickupSlot;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PickupSlotGenerator
{
    public function generate(): void
    {
        $now = now();

        for ($day = 0; $day < 7; $day++) {
            $date = Carbon::today()->addDays($day);

            $slots = [];

            // Créneaux de 09h00 à 22h00.
            // Le dernier créneau est 21h00 - 22h00.
            for ($hour = 9; $hour < 22; $hour++) {
                $start = sprintf('%02d:00:00', $hour);
                $end = sprintf('%02d:00:00', $hour + 1);

                $slots[] = [
                    'date' => $date->toDateString(),
                    'start_time' => $start,
                    'end_time' => $end,
                    'max_orders' => 30,
                    'active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // Évite de créer deux fois le même créneau.
            DB::table('pickup_slots')->insertOrIgnore($slots);

            // Garantit une capacité de 30 commandes.
            // Ne réactive pas les créneaux désactivés.
            PickupSlot::whereDate('date', $date->toDateString())
                ->where('start_time', '>=', '09:00:00')
                ->where('end_time', '<=', '22:00:00')
                ->update([
                    'max_orders' => 30,
                ]);
        }
    }
}
