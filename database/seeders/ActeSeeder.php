<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ActeSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        $actes = [
            [
                'nom' => 'Consultation générale',
                'prix' => 100,
                'couleur' => '#0d6efd',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nom' => 'Détartrage et prophylaxie',
                'prix' => 150,
                'couleur' => '#198754',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nom' => 'Obturation / Plombage',
                'prix' => 200,
                'couleur' => '#fd7e14',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nom' => 'Extraction dentaire',
                'prix' => 250,
                'couleur' => '#dc3545',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nom' => 'Traitement de canal (endodontie)',
                'prix' => 400,
                'couleur' => '#6f42c1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('actes')->insert($actes);
    }
}
