<?php

namespace Database\Seeders;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account for /login. CHANGE THE PASSWORD after the first login.
        User::updateOrCreate(
            ['email' => 'admin@armadaprima-logistic.com'],
            ['name' => 'Admin', 'password' => 'Armada#2026']
        );

        // Sample tracking codes for the Track Delivery page: TRK-001 and TRK-002.
        $air = Shipment::create([
            'tracking_no' => 'TRK-001',
            'mode' => 'Air Freight',
            'origin' => 'Jakarta (CGK)',
            'destination' => 'Singapore (SIN)',
            'status' => 'On Time',
            'eta' => now()->addDays(2),
        ]);
        foreach ([
            ['Jakarta', 'Shipment received at warehouse', now()->subDays(2)],
            ['Soekarno-Hatta Airport', 'Document check completed', now()->subDay()],
            ['Soekarno-Hatta Airport', 'Shipment departed', now()->subHours(5)],
        ] as [$location, $description, $at]) {
            $air->events()->create(['location' => $location, 'description' => $description, 'occurred_at' => $at]);
        }

        $sea = Shipment::create([
            'tracking_no' => 'TRK-002',
            'mode' => 'Sea Freight',
            'origin' => 'Surabaya (SUB)',
            'destination' => 'Rotterdam (RTM)',
            'status' => 'Processing',
            'eta' => now()->addDays(24),
        ]);
        foreach ([
            ['Surabaya', 'Booking confirmed', now()->subDays(3)],
            ['Tanjung Perak Port', 'Container loaded onto vessel', now()->subDay()],
        ] as [$location, $description, $at]) {
            $sea->events()->create(['location' => $location, 'description' => $description, 'occurred_at' => $at]);
        }
    }
}
