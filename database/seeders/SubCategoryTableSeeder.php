<?php

namespace Database\Seeders;

use App\Models\Products\Category;
use App\Models\Products\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubCategoryTableSeeder extends Seeder {
    public function run(): void {
        $subcategories = [
            'T-Shirts' => ['Round Neck T-Shirts', 'V-Neck T-Shirts', 'Oversized T-Shirts', 'Graphic T-Shirts', 'Full Sleeve T-Shirts'],
            'Polo Shirts' => ['Classic Polo Shirts', 'Slim Fit Polo Shirts', 'Striped Polo Shirts', 'Printed Polo Shirts', 'Long Sleeve Polo Shirts'],
            'Casual Shirts' => ['Oxford Shirts', 'Denim Shirts', 'Check Shirts', 'Printed Shirts', 'Linen Shirts'],
            'Panjabi' => ['Cotton Panjabi', 'Embroidered Panjabi', 'Premium Panjabi', 'Printed Panjabi', 'Festive Panjabi'],
            'Jeans & Trousers' => ['Slim Fit Jeans', 'Regular Fit Jeans', 'Cargo Pants', 'Chino Pants', 'Formal Trousers'],
            'Sarees' => ['Cotton Sarees', 'Silk Sarees', 'Jamdani Sarees', 'Georgette Sarees', 'Party Wear Sarees'],
            'Kurtis' => ['Cotton Kurtis', 'Printed Kurtis', 'Embroidered Kurtis', 'Long Kurtis', 'Party Wear Kurtis'],
            'Salwar Kameez' => ['Three Piece Sets', 'Unstitched Sets', 'Cotton Salwar Kameez', 'Embroidered Salwar Kameez', 'Party Wear Sets'],
            'Tops & Tunics' => ['Casual Tops', 'Crop Tops', 'Long Tunics', 'Blouses', 'Formal Tops'],
            'Gowns & Dresses' => ['Maxi Dresses', 'Midi Dresses', 'Casual Dresses', 'Party Gowns', 'Evening Dresses'],
        ];

        foreach ($subcategories as $categoryName => $names) {
            $category = Category::where('slug', Str::slug($categoryName))->firstOrFail();

            foreach ($names as $name) {
                SubCategory::firstOrCreate([
                    'category_id' => $category->id,
                    'slug' => Str::slug($name),
                ], [
                    'name' => $name,
                    'created_by' => 1,
                    'updated_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
