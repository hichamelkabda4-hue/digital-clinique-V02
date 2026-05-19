<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentSeeder extends Seeder
{
    public function run()
    {
        $dents = [
            // Quadrant 1 (11 → 18)
            11,12,13,14,15,16,17,18,

            // Quadrant 2 (21 → 28)
            21,22,23,24,25,26,27,28,

            // Quadrant 3 (31 → 38)
            31,32,33,34,35,36,37,38,

            // Quadrant 4 (41 → 48)
            41,42,43,44,45,46,47,48,
        ];

        foreach ($dents as $numero) {
            DB::table('dents')->insert([
                'numero' => $numero,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}