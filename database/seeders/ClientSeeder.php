<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::create([
            'nom' => 'Admin',
            'prenom' => 'System',
            'telephone' => '0000000000',
            'email' => 'admin@paysagisme.fr',
            'adresse' => 'Lyon',
            'role' => 'admin',
            'mot_de_passe' => Hash::make('admin1234')
        ]);

        Client::create([
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'telephone' => '0612345601',
            'email' => 'jean.dupont@mail.fr',
            'adresse' => '12 rue des Lilas, Lyon',
            'role' => 'client',
            'mot_de_passe' => Hash::make('jean1234')
        ]);

        Client::create([
            'nom' => 'Martin',
            'prenom' => 'Claire',
            'telephone' => '0612345602',
            'email' => 'claire.martin@mail.fr',
            'adresse' => '8 avenue Foch, Paris',
            'role' => 'client',
            'mot_de_passe' => Hash::make('claire1234')
        ]);
    }
}