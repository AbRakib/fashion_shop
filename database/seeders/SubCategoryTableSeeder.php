<?php

namespace Database\Seeders;

use App\Models\Products\Category;
use App\Models\Products\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubCategoryTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $subcategories = [
            '1' => [
                'Basic Hoodie',
                'Drop Shoulder Hoodie',
                'Acid Washed Hoodie',
            ],
            '2' => [
                'Basic Sweatshirt',
                'Drop Shoulder Sweatshirt',
                'Acid Washed Sweatshirt',
                'Premium Contrast Sweatshirt',
            ],
        ];

        foreach ($subcategories as $categoryId => $subcategories) {
            foreach ($subcategories as $subcategoryName) {
                SubCategory::create([
                    'name' => $subcategoryName,
                    'slug' => Str::slug($subcategoryName),
                    'category_id' => $categoryId,
                    'created_by' => 1,
                    'updated_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
