<x-app-layout>
    <div class="space-y-6">

        <!-- En‑tête + bouton -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-white">Tableau de bord</h1>
                <p class="text-gray-400 text-sm">Supervision en temps réel de la sécurité</p>
            </div>
            <button type="button" onclick="openModal()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-medium transition flex items-center gap-2 shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Simuler une attaque
            </button>
        </div>

        <!-- Modal de simulation -->
        <div id="simulateModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden">
            <div class="glass-card p-6 w-96">
                <h3 class="text-xl font-bold text-white mb-4">Simuler une attaque</h3>
                <form method="POST" action="{{ route('simulate.attack') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-300 mb-1">Type d'attaque</label>
                        <select name="attack_type" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                            <option value="ddos">DDoS</option>
                            <option value="ransomware">Ransomware</option>
                            <option value="phishing">Phishing</option>
                            <option value="malware">Malware</option>
                            <option value="zero-day">Zero‑Day</option>
                            <option value="login_failure">Force brute</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-300 mb-1">Nombre d'occurrences</label>
                        <input type="number" name="count" value="10" min="1" max="100" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-300 mb-1">Intervalle (secondes)</label>
                        <input type="number" name="interval" value="0" min="0" max="5" step="0.5" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-600 rounded">Annuler</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 rounded">Simuler</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Filtres -->
        <div class="glass-card p-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard', ['type' => 'all']) }}" class="px-3 py-1 rounded-full text-sm font-medium transition-all duration-200 {{ (!request()->has('type') || request()->get('type') == 'all') ? 'bg-cyan-600 text-white shadow-md' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                    🌐 Toutes les attaques
                </a>
                @php
                    $filters = ['DDoS' => 'ddos', 'Ransomware' => 'ransomware', 'Phishing' => 'phishing', 'Malware' => 'malware', 'Zero‑Day' => 'zero-day'];
                @endphp
                @foreach($filters as $label => $filterType)
                <a href="{{ route('dashboard', ['type' => $filterType]) }}" class="px-3 py-1 rounded-full text-sm font-medium transition-all duration-200 {{ (request()->get('type') == $filterType) ? 'bg-cyan-600 text-white shadow-md' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        <!-- KPI -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-card"><div class="flex items-center justify-between"><div class="text-gray-400 text-sm">Alertes totales</div><svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><div class="text-3xl font-bold text-white mt-2">{{ $totalAlerts }}</div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div class="text-gray-400 text-sm">Critiques non résolues</div><svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><div class="text-3xl font-bold text-red-500 mt-2">{{ $criticalAlerts }}</div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div class="text-gray-400 text-sm">Alertes résolues</div><svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><div class="text-3xl font-bold text-green-400 mt-2">{{ $resolvedAlerts }}</div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div class="text-gray-400 text-sm">Services en panne</div><svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M18.364 5.636L9.172 14.828m0 0l4.95 4.95-4.95-4.95z"/></svg></div><div class="text-3xl font-bold text-orange-500 mt-2">{{ $downServices }}</div></div>
        </div>

        <!-- Widgets stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="stat-card"><div class="text-gray-400 text-sm">Attaques / minute</div><div id="attack-rate-counter" class="text-3xl font-bold text-white">--</div></div>
            <div class="stat-card"><div class="text-gray-400 text-sm">Top origine</div><div id="top-origin-counter" class="text-xl font-bold text-white">--</div></div>
            <div class="stat-card"><div class="text-gray-400 text-sm">Top cible</div><div id="top-target-counter" class="text-xl font-bold text-white">--</div></div>
            <div class="stat-card"><div class="text-gray-400 text-sm">Total (session)</div><div id="total-attacks-counter" class="text-3xl font-bold text-white">--</div></div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="glass-card p-5">
                <h3 class="text-lg font-medium text-white mb-3">Évolution des alertes (7 derniers jours)</h3>
                <canvas id="alertsChart" height="200"></canvas>
            </div>
            <div class="glass-card p-5">
                <h3 class="text-lg font-medium text-white mb-3">Répartition par type d'attaque</h3>
                <canvas id="attackBreakdownChart" height="200"></canvas>
            </div>
        </div>

        <!-- Carte animée (lignes permanentes) -->
        <div class="glass-card p-5">
            <h3 class="text-lg font-medium text-white mb-3">Carte des menaces (lignes animées)</h3>
            <div id="attackMap" style="height: 400px; border-radius: 1rem; background: #1E1E2E;"></div>
        </div>

        <!-- Alertes actives -->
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

        <!-- Derniers logs -->
        <div class="glass-card p-5">
            <h3 class="text-lg font-medium text-white mb-3">Derniers événements de sécurité</h3>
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

        <!-- Assistant IA flottant -->
        <div id="chatAssistant" class="fixed bottom-6 right-6 z-50">
            <button id="chatToggle" class="bg-gradient-to-r from-cyan-600 to-blue-600 p-3 rounded-full shadow-lg hover:scale-110 transition">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            </button>
            <div id="chatWindow" class="hidden absolute bottom-16 right-0 w-96 h-96 bg-gray-900/95 backdrop-blur-lg rounded-xl shadow-2xl border border-cyan-500/30 flex flex-col overflow-hidden">
                <div class="bg-gray-800 p-3 flex justify-between items-center border-b border-gray-700">
                    <span class="font-semibold text-white">🤖 Assistant IA CyberWatch</span>
                    <button id="chatClose" class="text-gray-400 hover:text-white">&times;</button>
                </div>
                <div id="chatMessages" class="flex-1 overflow-y-auto p-3 space-y-2 text-sm">
                    <div class="text-gray-400 text-center">Bonjour ! Posez-moi une question sur la sécurité, les alertes, ou demandez des recommandations.</div>
                </div>
                <div class="p-3 border-t border-gray-700 flex gap-2">
                    <input type="text" id="chatInput" placeholder="Ex: Comment gérer une alerte critique ?" class="flex-1 bg-black/40 border border-gray-600 rounded-lg p-2 text-white text-sm">
                    <button id="chatSend" class="bg-cyan-600 px-3 rounded-lg hover:bg-cyan-700">↵</button>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        function openModal() { document.getElementById('simulateModal').classList.remove('hidden'); }
        function closeModal() { document.getElementById('simulateModal').classList.add('hidden'); }

        // Graphique évolution
        new Chart(document.getElementById('alertsChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($alertsPerDay->pluck('date')) !!},
                datasets: [{
                    label: 'Alertes',
                    data: {!! json_encode($alertsPerDay->pluck('total')) !!},
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { responsive: true, maintainAspectRatio: true }
        });

        // Graphique répartition
        fetch('/api/attack-breakdown')
            .then(res => res.json())
            .then(data => {
                new Chart(document.getElementById('attackBreakdownChart'), {
                    type: 'doughnut',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            data: data.values,
                            backgroundColor: ['#3B82F6', '#EF4444', '#F59E0B', '#8B5CF6', '#EC4899'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: { legend: { labels: { color: '#9CA3AF' } } }
                    }
                });
            });

        // Carte avec lignes et marqueurs PERMANENTS
        let map = L.map('attackMap').setView([20, 0], 2);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>'
        }).addTo(map);

        function animateAttack(origin, target, type) {
            // Marqueur source (permanent)
            const src = L.circleMarker([origin.lat, origin.lon], {
                radius: 8,
                fillColor: "#ff4444",
                color: "#fff",
                weight: 2,
                fillOpacity: 0.8
            }).addTo(map).bindPopup(`<b>Source : ${origin.ip}</b><br>${origin.country}<br>Type : ${type}`);

            // Marqueur cible (permanent)
            const tgt = L.circleMarker([target.lat, target.lon], {
                radius: 8,
                fillColor: "#ffaa44",
                color: "#fff",
                weight: 2,
                fillOpacity: 0.8
            }).addTo(map).bindPopup(`<b>Cible : ${target.country}</b><br>Attaque : ${type}`);

            // Ligne (permanente)
            const line = L.polyline([[origin.lat, origin.lon], [target.lat, target.lon]], {
                color: '#00ffff',
                weight: 2,
                opacity: 0.7,
                dashArray: '10, 10'
            }).addTo(map);

            // Animation de pulsation au moment de l’apparition (sans suppression)
            let count = 0;
            const interval = setInterval(() => {
                if (count >= 4) {
                    clearInterval(interval);
                    src.setStyle({ radius: 8, fillOpacity: 0.8 });
                    tgt.setStyle({ radius: 8, fillOpacity: 0.8 });
                    return;
                }
                src.setRadius(count % 2 === 0 ? 12 : 8);
                tgt.setRadius(count % 2 === 0 ? 12 : 8);
                count++;
            }, 400);
        }

        // Chargement initial
        fetch('/api/attack-locations')
            .then(res => res.json())
            .then(data => {
                data.forEach(attack => animateAttack(attack.origin, attack.target, attack.type));
            });

        // Nouvelles attaques périodiques
        setInterval(() => {
            fetch('/api/attack-locations')
                .then(res => res.json())
                .then(data => {
                    if (data.length > 0) {
                        const last = data[data.length - 1];
                        animateAttack(last.origin, last.target, last.type);
                    }
                });
        }, 30000);

        // Mise à jour des widgets stats
        function updateStats() {
            const currentType = new URLSearchParams(window.location.search).get('type') || 'all';
            fetch(`/api/stats?type=${currentType}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('attack-rate-counter').innerText = data.attacks_per_min;
                    document.getElementById('top-origin-counter').innerText = data.top_origin;
                    document.getElementById('top-target-counter').innerText = data.top_target;
                    document.getElementById('total-attacks-counter').innerText = data.total_session;
                });
        }
        updateStats();
        setInterval(updateStats, 10000);

        // Rafraîchissement des alertes actives
        function refreshActiveAlerts() {
            fetch('/api/unresolved-alerts')
                .then(res => res.json())
                .then(data => {
                    const container = document.querySelector('#active-alerts-list');
                    if (!container) return;
                    if (data.length === 0) {
                        container.innerHTML = '<div class="text-gray-400 text-center py-6">Aucune alerte en cours</div>';
                        return;
                    }
                    let html = '';
                    data.forEach(alert => {
                        let severityClass = '';
                        if (alert.severity === 'critical') severityClass = 'border-red-500 critical-alert';
                        else if (alert.severity === 'high') severityClass = 'border-orange-500';
                        else if (alert.severity === 'medium') severityClass = 'border-yellow-500';
                        else severityClass = 'border-blue-500';
                        html += `<div class="bg-black/30 rounded-xl p-3 border-l-4 ${severityClass}">
                                    <div class="flex justify-between items-start">
                                        <div><div class="font-semibold text-white">${alert.title}</div><div class="text-xs text-gray-400">${alert.description}</div></div>
                                        <span class="text-xs text-gray-500">${new Date(alert.occurred_at).toLocaleTimeString()}</span>
                                    </div>
                                </div>`;
                    });
                    container.innerHTML = html;
                });
        }
        refreshActiveAlerts();
        setInterval(refreshActiveAlerts, 10000);

        // Assistant IA chat
        const chatToggle = document.getElementById('chatToggle');
        const chatWindow = document.getElementById('chatWindow');
        const chatClose = document.getElementById('chatClose');
        const chatInput = document.getElementById('chatInput');
        const chatSend = document.getElementById('chatSend');
        const chatMessages = document.getElementById('chatMessages');

        chatToggle.addEventListener('click', () => chatWindow.classList.toggle('hidden'));
        chatClose.addEventListener('click', () => chatWindow.classList.add('hidden'));

        function addMessage(text, isUser = true) {
            const div = document.createElement('div');
            div.className = isUser ? 'text-right text-cyan-300' : 'text-left text-green-300';
            div.innerHTML = `<span class="inline-block p-2 rounded-lg ${isUser ? 'bg-gray-800' : 'bg-gray-800/60'}">${text}</span>`;
            chatMessages.appendChild(div);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        chatSend.addEventListener('click', async () => {
            const question = chatInput.value.trim();
            if (!question) return;
            addMessage(question, true);
            chatInput.value = '';
            addMessage('🤔 Réflexion en cours...', false);
            try {
                const res = await fetch('{{ route("ai.ask") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ question })
                });
                const data = await res.json();
                chatMessages.removeChild(chatMessages.lastChild);
                addMessage(data.answer, false);
            } catch (err) {
                chatMessages.removeChild(chatMessages.lastChild);
                addMessage('❌ Erreur de connexion au service IA', false);
            }
        });
        chatInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') chatSend.click(); });
    </script>
    @endpush
</x-app-layout>