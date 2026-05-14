<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\SecurityLog;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Events\NewLog;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalAlerts = Alert::count();
        $criticalAlerts = Alert::where('severity','critical')->where('resolved',false)->count();
        $resolvedAlerts = Alert::where('resolved',true)->count();
        $downServices = Service::where('status','down')->count();
        $recentLogs = SecurityLog::latest()->limit(10)->get();
        $unresolvedAlerts = Alert::where('resolved', false)->latest()->take(5)->get();

        $alertsPerDay = Alert::selectRaw('DATE(occurred_at) as date, count(*) as total')
            ->where('occurred_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->get();

        return view('dashboard', compact(
            'totalAlerts','criticalAlerts','resolvedAlerts','downServices',
            'recentLogs','unresolvedAlerts','alertsPerDay'
        ));
    }

    public function simulateAttack(Request $request)
    {
        $attackType = $request->input('attack_type', 'login_failure');
        $count = (int) $request->input('count', 10);
        $interval = (int) $request->input('interval', 0);

        $eventMap = [
            'ddos' => 'ddos_attack',
            'ransomware' => 'ransomware_encryption',
            'phishing' => 'phishing_email',
            'malware' => 'malware_infection',
            'zero-day' => 'zero_day_exploit',
            'login_failure' => 'login_failure',
        ];
        $eventType = $eventMap[$attackType] ?? 'login_failure';

        for ($i = 0; $i < $count; $i++) {
            $log = SecurityLog::create([
                'event_type' => $eventType,
                'details' => "Simulation d’attaque de type {$attackType}",
                'ip_address' => fake()->ipv4(),
                'created_at' => now(),
            ]);
            event(new NewLog($log));
            if ($interval > 0 && $i < $count - 1) {
                usleep($interval * 1000000);
            }
        }
        return redirect()->route('dashboard')->with('success', "Attaque {$attackType} simulée {$count} fois.");
    }
}