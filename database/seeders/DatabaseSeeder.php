<?php

namespace Database\Seeders;

use App\Models\Products\SubCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call(UserTableSeeder::class);
        $this->call(AccountingSeeder::class);
        $this->call(CategoryTableSeeder::class);
        $this->call(SubCategoryTableSeeder::class);
        $this->call(UnitTableSeeder::class);
        $this->call(BrandTableSeeder::class);
        $this->call(SupplierTableSeeder::class);
        $this->call(DeliveryChargeTableSeeder::class);
        $this->call(PaymentMethodTableSeeder::class);
        $this->call(PageSeeder::class);
    }
}
