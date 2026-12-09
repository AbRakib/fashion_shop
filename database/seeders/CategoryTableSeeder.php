<?php

namespace Database\Seeders;

use App\Models\Products\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoryTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $categories = [
            'T-Shirts',
            'Polo Shirts',
            'Casual Shirts',
            'Panjabi',
            'Jeans & Trousers',
            'Sarees',
            'Kurtis',
            'Salwar Kameez',
            'Tops & Tunics',
            'Gowns & Dresses',
        ];

        foreach ($categories as $categoryName) {
            Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                [
                    'name' => $categoryName,
                    'type' => Category::TYPE_OTHER,
                    'created_by' => 1,
                    'updated_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
