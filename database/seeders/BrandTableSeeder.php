<?php

namespace Database\Seeders;

use App\Models\Products\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandTableSeeder extends Seeder {
    public function run(): void {
        $brands = [
            'Zara',
            'H&M',
            'Uniqlo',
            "Levi's",
            'Tommy Hilfiger',
            'Calvin Klein',
            'Adidas',
            'Nike',
            'Aarong',
            'Yellow',
        ];

        foreach ($brands as $name) {
            Brand::firstOrCreate(
                ['name' => $name],
                [
                    'slug' => Str::slug($name),
                    'type' => Brand::TYPE_OTHER,
                    'created_by' => 1,
                    'updated_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
