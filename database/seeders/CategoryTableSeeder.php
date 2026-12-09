<?php

namespace Database\Seeders;

use App\Models\Products\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $categories = [
            'Hoodie',
            'Sweatshirt',
        ];

        $data = [];
        foreach ($categories as $categoryName) {
            $data[] = [
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'type' => Category::TYPE_OTHER,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('categories')->insert($data);
    }
}
