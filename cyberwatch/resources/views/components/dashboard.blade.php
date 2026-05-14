<x-app-layout>
    <div class="space-y-6">
        <!-- En-tête + Bouton simuler -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-white">Tableau de bord</h1>
                <p class="text-gray-400 text-sm">Vue d'ensemble de la sécurité en temps réel</p>
            </div>
            <form method="POST" action="{{ route('simulate.attack') }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-medium transition flex items-center gap-2 shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Simuler une attaque
                </button>
            </form>
        </div>

        <!-- 4 cartes KPI -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-card"><div class="flex items-center justify-between"><div class="text-gray-400 text-sm">Alertes totales</div><svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><div class="text-3xl font-bold text-white mt-2">{{ $totalAlerts }}</div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div class="text-gray-400 text-sm">Critiques non résolues</div><svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><div class="text-3xl font-bold text-red-500 mt-2">{{ $criticalAlerts }}</div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div class="text-gray-400 text-sm">Alertes résolues</div><svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><div class="text-3xl font-bold text-green-400 mt-2">{{ $resolvedAlerts }}</div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div class="text-gray-400 text-sm">Services down</div><svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636L9.172 14.828m0 0l4.95 4.95-4.95-4.95z"/></svg></div><div class="text-3xl font-bold text-orange-500 mt-2">{{ $downServices }}</div></div>
        </div>

        <!-- Graphique + Alertes actives -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="glass-card p-5">
                <h3 class="text-lg font-medium text-white mb-3">Évolution des alertes (7 jours)</h3>
                <canvas id="alertsChart" height="200"></canvas>
            </div>
            <div class="glass-card p-5">
                <h3 class="text-lg font-medium text-white mb-3">Alertes actives</h3>
                <div id="active-alerts-list" class="space-y-3">
                    @forelse($unresolvedAlerts as $alert)
                        <div class="bg-black/30 rounded-xl p-3 border-l-4 @if($alert->severity == 'critical') border-red-500 @elseif($alert->severity == 'high') border-orange-500 @elseif($alert->severity == 'medium') border-yellow-500 @else border-blue-500 @endif">
                            <div class="flex justify-between items-start">
                                <div><div class="font-semibold text-white">{{ $alert->title }}</div><div class="text-xs text-gray-400">{{ $alert->description }}</div></div>
                                <span class="text-xs text-gray-500">{{ $alert->occurred_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-gray-400 text-center py-6">Aucune alerte en cours</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Carte -->
        <div class="glass-card p-5">
            <h3 class="text-lg font-medium text-white mb-3">Carte des menaces</h3>
            <div id="attackMap" style="height: 380px; border-radius: 1rem; background: #1E1E2E;"></div>
        </div>

        <!-- Derniers logs -->
        <div class="glass-card p-5">
            <h3 class="text-lg font-medium text-white mb-3">Flux des événements sécurité</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-400 border-b border-gray-800">
                        <tr><th class="text-left py-3">Type</th><th class="text-left py-3">Détails</th><th class="text-left py-3">IP</th><th class="text-left py-3">Date</th></tr>
                    </thead>
                    <tbody>
                        @foreach($recentLogs as $log)
                        <tr class="border-b border-gray-800/50 hover:bg-white/5">
                            <td class="py-2"><span class="px-2 py-1 rounded-full text-xs font-medium @if($log->event_type == 'login_failure') bg-red-500/20 text-red-300 @elseif($log->event_type == 'unauthorized_access') bg-orange-500/20 text-orange-300 @else bg-blue-500/20 text-blue-300 @endif">{{ $log->event_type }}</span></td>
                            <td class="py-2 text-gray-300">{{ Str::limit($log->details, 60) }}</td>
                            <td class="py-2 font-mono text-xs">{{ $log->ip_address }}</td>
                            <td class="py-2 text-gray-400 text-xs">{{ $log->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Graphique
        const ctx = document.getElementById('alertsChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($alertsPerDay->pluck('date')) !!},
                datasets: [{
                    label: 'Alertes',
                    data: {!! json_encode($alertsPerDay->pluck('total')) !!},
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#3B82F6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { labels: { color: '#9CA3AF' } } },
                scales: { y: { grid: { color: '#1E1E2E' }, ticks: { color: '#9CA3AF' } }, x: { ticks: { color: '#9CA3AF' } } }
            }
        });

        // Carte
        fetch('/api/attack-locations')
            .then(res => res.json())
            .then(data => {
                const map = L.map('attackMap').setView([20, 0], 2);
                L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>'
                }).addTo(map);
                if (data.length === 0) {
                    L.marker([48.8566, 2.3522]).addTo(map).bindPopup('Aucune IP suspecte pour le moment');
                } else {
                    data.forEach(loc => {
                        L.circleMarker([loc.lat, loc.lon], {
                            radius: 8,
                            fillColor: "#ef4444",
                            color: "#fff",
                            weight: 1,
                            fillOpacity: 0.8
                        }).addTo(map).bindPopup(`<b>${loc.ip}</b><br>${loc.country}<br>Attaques: ${loc.count}`);
                    });
                }
            });
    </script>
    @endpush
</x-app-layout>