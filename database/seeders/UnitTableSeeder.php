<?php

namespace Database\Seeders;

use App\Models\Products\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $unitTypes = [
            1  => 'Box',
            2  => 'CM',
            3  => 'DZ',
            4  => 'FT',
            5  => 'G',
            6  => 'IN',
            7  => 'KG',
            8  => 'KM',
            9  => 'LB',
            10 => 'MG',
            11 => 'ML',
            12 => 'M',
            13 => 'PCS',
            14 => 'SET',
            15 => 'YD',
            16 => 'SQ FT',
        ];

        foreach ($unitTypes as $key => $value) {
            $unit = new Unit();
            $unit->name = $value;
            $unit->type = 1;
            $unit->created_by = 1;
            $unit->updated_by = 1;
            $unit->created_at = now();
            $unit->updated_at = now();
            $unit->save();
        }
    }
}
