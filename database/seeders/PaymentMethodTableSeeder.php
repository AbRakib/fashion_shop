<?php

namespace Database\Seeders;

use App\Models\Settings\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $paymentMethods = [
            [
                'name' => 'Cash on Delivery', 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1
            ]
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethod::updateOrCreate(
                ['name' => $method['name']],
                ['status' => $method['status']]
            );
        }
    }
}
