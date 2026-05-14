<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            ['name' => 'Serveur Web', 'status' => 'up', 'last_check' => now()],
            ['name' => 'Base de données MySQL', 'status' => 'up', 'last_check' => now()],
            ['name' => 'Pare-feu principal', 'status' => 'up', 'last_check' => now()],
            ['name' => 'Proxy inverse', 'status' => 'degraded', 'last_check' => now()],
            ['name' => 'DNS externe', 'status' => 'down', 'last_check' => now()->subMinutes(5)],
        ];
        foreach ($services as $svc) {
            Service::updateOrCreate(['name' => $svc['name']], $svc);
        }
    }
}