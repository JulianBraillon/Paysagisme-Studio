<?php

namespace Database\Seeders;

use App\Models\Devis;
use Illuminate\Database\Seeder;

class DevisSeeder extends Seeder
{
    public function run(): void
    {
        Devis::create([
            'client_id' => 2,
            'description' => 'Taille haie + pelouse avant',
            'montant' => 120.00,
            'statut' => 'En attente',
            'date_creation' => now()
        ]);

        Devis::create([
            'client_id' => 2,
            'description' => 'Création jardin méditerranéen',
            'montant' => 2800.00,
            'statut' => 'Accepté',
            'date_creation' => now()
        ]);

        Devis::create([
            'client_id' => 3,
            'description' => 'Aménagement terrasse bois',
            'montant' => 1400.00,
            'statut' => 'En attente',
            'date_creation' => now()
        ]);
    }
}