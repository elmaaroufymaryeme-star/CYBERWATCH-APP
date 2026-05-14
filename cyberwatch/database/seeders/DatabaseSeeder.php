<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Créer un utilisateur admin
        User::firstOrCreate(
            ['email' => 'admin@cyberwatch.com'],
            [
                'name' => 'Administrateur',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]
        );

        $this->call([
            AlertSeeder::class,
            SecurityLogSeeder::class,
            RuleSeeder::class,
            ServiceSeeder::class,
            VulnerabilitySeeder::class,
            WikiPagesSeeder::class,
            UsefulSitesSeeder::class,
            ThreatActorsSeeder::class,
            NotificationsSeeder::class,
        ]);
    }
}