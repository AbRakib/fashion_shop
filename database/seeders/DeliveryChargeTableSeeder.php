<?php

namespace Database\Seeders;

use App\Models\Settings\DeliveryCharge;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeliveryChargeTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $deliveryCharges = [
            [
                'name' => 'Inside Dhaka',
                'amount' => 50.00,
                'status' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Outside Dhaka',
                'amount' => 100.00,
                'status' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($deliveryCharges as $charge) {
            DeliveryCharge::firstOrCreate(
                ['name' => $charge['name']],
                $charge
            );
        }
    }
}
