<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alert;
use Carbon\Carbon;

class AlertSeeder extends Seeder
{
    public function run()
    {
        $severities = ['low', 'medium', 'high', 'critical'];

        $titles = [
            'Tentative de connexion suspecte',
            'Détection de ransomware',
            'Exécution PowerShell suspecte',
            'Activité réseau anormale',
            'Détection de malware',
            'Tentative de brute force SSH',
            'Connexion depuis une IP blacklistée',
            'Détection de phishing',
            'Mouvement latéral suspect',
            'Communication avec serveur C2',
        ];

        $descriptions = [
            'Une activité inhabituelle a été détectée sur le réseau interne.',
            'Un comportement correspondant à un ransomware a été identifié.',
            'Le système a bloqué une tentative d’accès non autorisé.',
            'Une adresse IP malveillante a tenté de communiquer avec le serveur.',
            'Une exécution PowerShell encodée a été détectée.',
            'Le pare-feu a détecté un trafic réseau anormal.',
            'Une tentative de brute force a été identifiée sur le service SSH.',
            'Un email de phishing a été détecté et isolé.',
            'Une activité suspecte a été observée sur un endpoint.',
            'Le SIEM a généré une alerte critique liée à une compromission potentielle.',
        ];

        for ($i = 0; $i < 100; $i++) {

            Alert::create([
                'title' => fake()->randomElement($titles),

                'severity' => fake()->randomElement($severities),

                'description' => fake()->randomElement($descriptions),

                'source_ip' => fake()->ipv4(),

                'resolved' => fake()->boolean(30),

                'occurred_at' => Carbon::now()->subHours(rand(1, 720)),
            ]);
        }
    }
}