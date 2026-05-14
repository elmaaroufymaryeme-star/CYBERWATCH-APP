<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SecurityLog;
use Carbon\Carbon;

class SecurityLogSeeder extends Seeder
{
    public function run()
    {
        $logs = [

            [
                'event_type' => 'login_failure',
                'details' => 'Plusieurs tentatives de connexion échouées détectées.'
            ],

            [
                'event_type' => 'unauthorized_access',
                'details' => 'Tentative d’accès non autorisé détectée sur le serveur.'
            ],

            [
                'event_type' => 'file_change',
                'details' => 'Modification suspecte de fichiers système détectée.'
            ],

            [
                'event_type' => 'ddos_attack',
                'details' => 'Trafic réseau anormal correspondant à une attaque DDoS.'
            ],

            [
                'event_type' => 'ransomware_encryption',
                'details' => 'Activité de chiffrement ransomware détectée.'
            ],

            [
                'event_type' => 'phishing_email',
                'details' => 'Un email de phishing a été bloqué par le système.'
            ],

            [
                'event_type' => 'malware_infection',
                'details' => 'Un malware a été détecté sur un endpoint.'
            ],

            [
                'event_type' => 'zero_day_exploit',
                'details' => 'Tentative d’exploitation Zero-Day détectée.'
            ],
        ];

        for ($i = 0; $i < 300; $i++) {

            $log = fake()->randomElement($logs);

            SecurityLog::create([

                'event_type' => $log['event_type'],

                'details' => $log['details'],

                'ip_address' => fake()->ipv4(),

                'created_at' => Carbon::now()->subMinutes(rand(1, 43200)),
            ]);
        }
    }
}