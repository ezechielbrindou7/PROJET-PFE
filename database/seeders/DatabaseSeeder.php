<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Zone;
use App\Models\Densite;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crée un utilisateur de test
        User::create([
            'name'     => 'Yasmine',
            'email'    => 'yasmine@test.com',
            'password' => Hash::make('monpass123'),
        ]);

        // Crée les zones
        $zones = [
            ['nom' => 'Châtelet-Les Halles', 'latitude' => 48.8607, 'longitude' => 2.3471],
            ['nom' => 'Gare du Nord',         'latitude' => 48.8809, 'longitude' => 2.3553],
            ['nom' => 'Montmartre',           'latitude' => 48.8867, 'longitude' => 2.3431],
            ['nom' => 'Champs-Élysées',       'latitude' => 48.8698, 'longitude' => 2.3078],
            ['nom' => 'Bastille',             'latitude' => 48.8533, 'longitude' => 2.3692],
        ];

        foreach ($zones as $z) {
            $zone = Zone::create($z);

            // Crée une densité pour chaque zone
            Densite::create([
                'zone_id' => $zone->id,
                'heure'   => now(),
                'densite' => rand(1, 10) / 10, // valeur aléatoire entre 0.1 et 1.0
            ]);
        }
    }
}