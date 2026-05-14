<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rule;

class RuleSeeder extends Seeder
{
    public function run()
    {
        Rule::updateOrCreate(
            ['name' => 'Force brute'],
            [
                'event_type'  => 'login_failure',
                'threshold'   => 5,
                'time_window' => 10,
                'severity'    => 'high',
                'message'     => '5 échecs de connexion en 10 minutes',
                'active'      => true,
            ]
        );
        Rule::updateOrCreate(
            ['name' => 'DDoS suspect'],
            [
                'event_type'  => 'ddos_attack',
                'threshold'   => 100,
                'time_window' => 1,
                'severity'    => 'critical',
                'message'     => '100 paquets par seconde détectés',
                'active'      => true,
            ]
        );
        Rule::updateOrCreate(
            ['name' => 'Modifications de fichiers multiples'],
            [
                'event_type'  => 'file_change',
                'threshold'   => 20,
                'time_window' => 5,
                'severity'    => 'medium',
                'message'     => '20 modifications de fichiers en 5 minutes',
                'active'      => true,
            ]
        );
    }
}