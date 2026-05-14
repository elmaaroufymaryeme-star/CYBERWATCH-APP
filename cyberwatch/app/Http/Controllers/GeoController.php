<?php

namespace App\Http\Controllers;

use App\Models\SecurityLog;
use Illuminate\Support\Facades\Http;

class GeoController extends Controller
{
    public function getAttackLocations()
    {
        $logs = SecurityLog::latest()->take(20)->get();
        $locations = [];

        $targets = [
            ['lat' => 48.8566, 'lon' => 2.3522, 'country' => 'France'],
            ['lat' => 40.7128, 'lon' => -74.0060, 'country' => 'USA'],
            ['lat' => 35.6895, 'lon' => 139.6917, 'country' => 'Japan'],
            ['lat' => 51.5074, 'lon' => -0.1278, 'country' => 'UK'],
            ['lat' => 55.7558, 'lon' => 37.6173, 'country' => 'Russia'],
        ];

        foreach ($logs as $log) {
            $response = Http::get("http://ip-api.com/json/{$log->ip_address}?fields=status,lat,lon,country");
            if ($response->successful() && $response->json('status') == 'success') {
                $data = $response->json();
                $randomTarget = $targets[array_rand($targets)];
                $locations[] = [
                    'origin' => [
                        'lat' => (float) $data['lat'],
                        'lon' => (float) $data['lon'],
                        'ip' => $log->ip_address,
                        'country' => $data['country'] ?? 'Inconnu',
                    ],
                    'target' => [
                        'lat' => $randomTarget['lat'],
                        'lon' => $randomTarget['lon'],
                        'country' => $randomTarget['country'],
                    ],
                    'type' => $log->event_type,
                    'time' => $log->created_at->diffForHumans(),
                ];
            }
        }
        return response()->json($locations);
    }
}