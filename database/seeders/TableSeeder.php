<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Table::truncate();

        $tables = [
            ['numero_table' => 'T1', 'capacite' => 2, 'emplacement' => 'Standard', 'statut' => 'libre'],
            ['numero_table' => 'T2', 'capacite' => 2, 'emplacement' => 'Standard', 'statut' => 'reservee'],
            ['numero_table' => 'T3', 'capacite' => 4, 'emplacement' => 'Standard', 'statut' => 'occupee'],
            ['numero_table' => 'T4', 'capacite' => 2, 'emplacement' => 'Standard', 'statut' => 'libre'],
            ['numero_table' => 'T5', 'capacite' => 2, 'emplacement' => 'Standard', 'statut' => 'reservee'],
            ['numero_table' => 'T6', 'capacite' => 2, 'emplacement' => 'Standard', 'statut' => 'occupee'],
            ['numero_table' => 'M1', 'capacite' => 8, 'emplacement' => 'Standard', 'statut' => 'reservee'],
            ['numero_table' => 'M2', 'capacite' => 6, 'emplacement' => 'Standard', 'statut' => 'occupee'],
            ['numero_table' => 'M3', 'capacite' => 6, 'emplacement' => 'Standard', 'statut' => 'libre'],
            ['numero_table' => 'G1', 'capacite' => 8, 'emplacement' => 'Gold', 'statut' => 'libre'],
            ['numero_table' => 'G2', 'capacite' => 2, 'emplacement' => 'Gold', 'statut' => 'libre'],
            ['numero_table' => 'G3', 'capacite' => 8, 'emplacement' => 'Gold', 'statut' => 'reservee'],
            ['numero_table' => 'G4', 'capacite' => 10, 'emplacement' => 'Gold', 'statut' => 'occupee'],
            ['numero_table' => 'V1', 'capacite' => 4, 'emplacement' => 'VIP', 'statut' => 'reservee'],
            ['numero_table' => 'V2', 'capacite' => 4, 'emplacement' => 'VIP', 'statut' => 'libre'],
            ['numero_table' => 'V3', 'capacite' => 6, 'emplacement' => 'VIP', 'statut' => 'occupee'],
            ['numero_table' => 'P1', 'capacite' => 12, 'emplacement' => 'Private', 'statut' => 'occupee'],
            ['numero_table' => 'E1', 'capacite' => 4, 'emplacement' => 'Terrace', 'statut' => 'libre'],
        ];

        foreach ($tables as $table) {
            Table::create($table);
        }
    }
}
