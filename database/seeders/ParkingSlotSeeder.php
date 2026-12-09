<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParkingSlotSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $slots = ['A1', 'A2', 'A3', 'A4'];

        foreach ($slots as $slot) {
            DB::table('parking_slots')->insertOrIgnore([
                'slot_code' => $slot,
                'slot_name' => 'Parking Slot ' . $slot,
                'status' => 'AVAILABLE',
                'sensor_occupied' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
