<?php

namespace App\Http\Controllers;

use App\Models\SecurityLog;
use Illuminate\Support\Facades\Http;

class ThreatMapController extends Controller
{
    public function index()
    {
        $logs = SecurityLog::latest()->take(50)->get();
        $locations = [];

        foreach ($logs as $log) {
            $geo = Http::get("http://ip-api.com/json/{$log->ip_address}?fields=status,lat,lon,country");
            if ($geo->successful() && $geo->json('status') == 'success') {
                $locations[] = [
                    'lat' => $geo->json('lat'),
                    'lon' => $geo->json('lon'),
                    'country' => $geo->json('country'),
                    'ip' => $log->ip_address,
                    'event' => $log->event_type,
                    'time' => $log->created_at->diffForHumans(),
                ];
            }
        }

        return view('threat-map', compact('locations'));
    }
}