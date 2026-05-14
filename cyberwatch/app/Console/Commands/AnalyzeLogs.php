<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Rule;
use App\Models\SecurityLog;
use App\Models\Alert;
use Carbon\Carbon;
use App\Events\NewAlert;

class AnalyzeLogs extends Command
{
    protected $signature = 'logs:analyze';
    protected $description = 'Analyse les logs de sécurité et génère des alertes selon les règles';

    public function handle()
    {
        $rules = Rule::where('active', true)->get();

        foreach ($rules as $rule) {
            $since = Carbon::now()->subMinutes($rule->time_window);
            $count = SecurityLog::where('event_type', $rule->event_type)
                ->where('created_at', '>=', $since)
                ->count();

            if ($count >= $rule->threshold) {
                // Vérifie si une alerte similaire n'a pas déjà été créée dans la dernière heure
                $recentAlert = Alert::where('title', $rule->name)
                    ->where('occurred_at', '>=', Carbon::now()->subHour())
                    ->first();

                if (!$recentAlert) {
                    $alert = Alert::create([
                        'title' => $rule->name,
                        'severity' => $rule->severity,
                        'description' => $rule->message . " ({$count} occurrences)",
                        'source_ip' => null,
                        'resolved' => false,
                        'occurred_at' => Carbon::now(),
                    ]);
                    event(new NewAlert($alert));
                    $this->info("Alerte créée : {$rule->name}");
                }
            }
        }
    }
}