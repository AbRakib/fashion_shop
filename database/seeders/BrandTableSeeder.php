<?php

namespace Database\Seeders;

use App\Models\Products\Brand;
use Illuminate\Database\Seeder;

class BrandTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $brands = [
            1 => 'Adidas',
            2 => 'Puma',
            3 => 'Nike',
        ];

        foreach ($brands as $key => $value) {
            $brand = new Brand();
            $brand->name = $value;
            $brand->type = 1;
            $brand->created_by = 1;
            $brand->updated_by = 1;
            $brand->created_at = now();
            $brand->updated_at = now();
            $brand->save();
        }
    }
}
