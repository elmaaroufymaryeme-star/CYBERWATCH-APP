<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GeoController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\VulnerabilityController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\ThreatMapController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\LiveFeedsController;
use App\Http\Controllers\WikiController;
use App\Http\Controllers\UsefulSiteController;
use App\Http\Controllers\ThreatActorController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Page d’accueil
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Routes protégées par authentification
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ==================== DASHBOARD & SIMULATION ====================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/simulate-attack', [DashboardController::class, 'simulateAttack'])->name('simulate.attack');

    // ==================== ALERTES ====================
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::patch('/alerts/{alert}/resolve', [AlertController::class, 'resolve'])->name('alerts.resolve');

    // ==================== LOGS ====================
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');

    // ==================== RÈGLES (CRUD complet) ====================
    Route::resource('rules', RuleController::class);

    // ==================== VULNÉRABILITÉS (CVE) ====================
    Route::resource('vulnerabilities', VulnerabilityController::class)->only(['index', 'update', 'destroy']);

    // ==================== API (données dynamiques) ====================
    Route::get('/api/attack-locations', [GeoController::class, 'getAttackLocations'])->name('api.attack.locations');

    Route::get('/api/attack-breakdown', function () {
        $counts = \App\Models\SecurityLog::select('event_type', \DB::raw('count(*) as total'))
            ->groupBy('event_type')
            ->pluck('total', 'event_type');
        $labels = [
            'ddos_attack' => 'DDoS',
            'ransomware_encryption' => 'Ransomware',
            'phishing_email' => 'Phishing',
            'malware_infection' => 'Malware',
            'zero_day_exploit' => 'Zero‑Day'
        ];
        return response()->json([
            'labels' => array_values(array_intersect_key($labels, $counts->toArray())),
            'values' => $counts->values()->toArray()
        ]);
    })->name('api.breakdown');

    Route::get('/api/unresolved-alerts', function () {
        return response()->json(\App\Models\Alert::where('resolved', false)->latest()->take(5)->get());
    })->name('api.unresolved');

    Route::get('/api/stats', function (Request $request) {
        $type = $request->query('type', 'all');
        $query = \App\Models\SecurityLog::query();
        if ($type !== 'all') {
            $eventMap = ['ddos' => 'ddos_attack', 'ransomware' => 'ransomware_encryption', 'phishing' => 'phishing_email', 'malware' => 'malware_infection', 'zero-day' => 'zero_day_exploit'];
            if (isset($eventMap[$type])) $query->where('event_type', $eventMap[$type]);
        }
        $totalSession = $query->count();
        $attacksPerMin = round($query->where('created_at', '>=', now()->subMinutes(5))->count() / 5, 1);
        $topOrigin = $query->clone()->select('ip_address', \DB::raw('count(*) as total'))->groupBy('ip_address')->orderByDesc('total')->first();
        $topOriginCountry = 'Inconnu';
        if ($topOrigin) {
            $geo = Http::get("http://ip-api.com/json/{$topOrigin->ip_address}?fields=country");
            if ($geo->successful()) $topOriginCountry = $geo->json('country') ?? 'Inconnu';
        }
        $targets = ['France', 'USA', 'Japan', 'UK', 'Russia'];
        $topTarget = $targets[array_rand($targets)];
        return response()->json([
            'attacks_per_min' => $attacksPerMin,
            'top_origin' => $topOriginCountry,
            'top_target' => $topTarget,
            'total_session' => $totalSession,
        ]);
    })->name('api.stats');

    Route::get('/api/search', function (Request $request) {
        $query = $request->get('q');
        if (strlen($query) < 2) return response()->json([]);
        $results = [];
        foreach (\App\Models\Vulnerability::where('cve_id', 'like', "%{$query}%")->orWhere('description', 'like', "%{$query}%")->limit(5)->get() as $cve) {
            $results[] = ['type' => 'CVE', 'title' => $cve->cve_id, 'description' => \Illuminate\Support\Str::limit($cve->description, 100), 'url' => route('vulnerabilities.index')];
        }
        foreach (\App\Models\SecurityLog::where('event_type', 'like', "%{$query}%")->orWhere('details', 'like', "%{$query}%")->orWhere('ip_address', 'like', "%{$query}%")->limit(5)->get() as $log) {
            $results[] = ['type' => 'Log', 'title' => $log->event_type, 'description' => \Illuminate\Support\Str::limit($log->details, 100), 'url' => route('logs.index')];
        }
        foreach (\App\Models\Rule::where('name', 'like', "%{$query}%")->orWhere('event_type', 'like', "%{$query}%")->limit(5)->get() as $rule) {
            $results[] = ['type' => 'Règle', 'title' => $rule->name, 'description' => "Seuil: {$rule->threshold} en {$rule->time_window} min", 'url' => route('rules.index')];
        }
        return response()->json($results);
    })->name('api.search');

    // ==================== PAGES PUBLIQUES (contenu) ====================
    Route::get('/threat-map', [ThreatMapController::class, 'index'])->name('threat-map');
    Route::get('/news', [NewsController::class, 'index'])->name('news');
    Route::get('/live-feeds', [LiveFeedsController::class, 'index'])->name('live-feeds');

    // ==================== NOUVEAUX MODULES ====================
    // Wiki
    Route::get('/wiki', [WikiController::class, 'index'])->name('wiki.index');
    Route::get('/wiki/{slug}', [WikiController::class, 'show'])->name('wiki.show');
    // Sites utiles
    Route::get('/useful-sites', [UsefulSiteController::class, 'index'])->name('useful-sites');
    // Acteurs de menace
    Route::get('/threat-actors', [ThreatActorController::class, 'index'])->name('threat-actors');
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/mark/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.mark');

    // ==================== ASSISTANT IA ====================
    Route::post('/ai/ask', [AIController::class, 'ask'])->name('ai.ask');
});

/*
|--------------------------------------------------------------------------
| Routes d’administration – DÉSACTIVÉES (commentées pour éviter erreur)
|--------------------------------------------------------------------------
*/
// Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
//     // Accueil admin
//     Route::get('/', function () { return view('admin.index'); })->name('dashboard');
//
//     // Wiki
//     Route::get('/wiki', [WikiController::class, 'adminIndex'])->name('wiki.index');
//     Route::get('/wiki/create', [WikiController::class, 'create'])->name('wiki.create');
//     Route::post('/wiki', [WikiController::class, 'store'])->name('wiki.store');
//     Route::get('/wiki/{wikiPage}/edit', [WikiController::class, 'edit'])->name('wiki.edit');
//     Route::put('/wiki/{wikiPage}', [WikiController::class, 'update'])->name('wiki.update');
//     Route::delete('/wiki/{wikiPage}', [WikiController::class, 'destroy'])->name('wiki.destroy');
//
//     // Sites utiles
//     Route::get('/sites', [UsefulSiteController::class, 'adminIndex'])->name('sites.index');
//     Route::get('/sites/create', [UsefulSiteController::class, 'create'])->name('sites.create');
//     Route::post('/sites', [UsefulSiteController::class, 'store'])->name('sites.store');
//     Route::get('/sites/{usefulSite}/edit', [UsefulSiteController::class, 'edit'])->name('sites.edit');
//     Route::put('/sites/{usefulSite}', [UsefulSiteController::class, 'update'])->name('sites.update');
//     Route::delete('/sites/{usefulSite}', [UsefulSiteController::class, 'destroy'])->name('sites.destroy');
//
//     // Acteurs de menace
//     Route::get('/actors', [ThreatActorController::class, 'adminIndex'])->name('actors.index');
//     Route::get('/actors/create', [ThreatActorController::class, 'create'])->name('actors.create');
//     Route::post('/actors', [ThreatActorController::class, 'store'])->name('actors.store');
//     Route::get('/actors/{threatActor}/edit', [ThreatActorController::class, 'edit'])->name('actors.edit');
//     Route::put('/actors/{threatActor}', [ThreatActorController::class, 'update'])->name('actors.update');
//     Route::delete('/actors/{threatActor}', [ThreatActorController::class, 'destroy'])->name('actors.destroy');
//
//     // Notifications
//     Route::get('/notifications', [NotificationController::class, 'adminIndex'])->name('notifications.index');
//     Route::get('/notifications/create', [NotificationController::class, 'adminCreate'])->name('notifications.create');
//     Route::post('/notifications', [NotificationController::class, 'adminStore'])->name('notifications.store');
//     Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
// });

/*
|--------------------------------------------------------------------------
| Inclusion des routes d’authentification
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';