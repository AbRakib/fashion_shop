<?php

namespace Database\Seeders;

use App\Models\Products\Unit;
use Illuminate\Database\Seeder;

class UnitTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $unitTypes = [
            'Piece (Pcs)',
            'Pair (Pr)',
            'Set (Set)',
            'Pack (Pk)',
            'Dozen (Dzn)',
            'Bundle (Bdl)',
            'Box (Box)',
            'Meter (Mtr)',
            'Yard (Yd)',
            'Roll (Roll)',
        ];

        foreach ($unitTypes as $value) {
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
