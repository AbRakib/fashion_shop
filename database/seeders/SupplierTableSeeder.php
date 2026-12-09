<?php

namespace Database\Seeders;

use App\Models\Purchase\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $supplier = new Supplier();
        $supplier->name = 'Default Supplier';
        $supplier->company_name = 'Default Supplier';
        $supplier->created_at = now();
        $supplier->updated_at = now();
        $supplier->created_by = 1;
        $supplier->updated_by = 1;
        $supplier->save();
    }
}
