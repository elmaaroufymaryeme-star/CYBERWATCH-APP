<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CyberWatch') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0A0A0A; color: #EDEDED; }
        .sidebar {
            background: rgba(10, 10, 15, 0.95);
            backdrop-filter: blur(16px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            width: 280px;
            flex-shrink: 0;
            padding: 1.5rem;
            overflow-y: auto;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            color: #9CA3AF;
            transition: all 0.2s;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(59, 130, 246, 0.15);
            color: white;
        }
        .glass-card {
            background: rgba(20, 20, 30, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.25rem;
        }
        .stat-card {
            background: linear-gradient(135deg, rgba(28, 28, 40, 0.9) 0%, rgba(18, 18, 26, 0.8) 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 1.25rem;
            padding: 1.25rem;
            transition: transform 0.2s, border-color 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); border-color: rgba(59, 130, 246, 0.3); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #1E1E2E; }
        ::-webkit-scrollbar-thumb { background: #3B82F6; border-radius: 10px; }
        /* Toast notifications */
        .toast-notify {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            background: #1E1E2E;
            border-left: 4px solid #0ff;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,255,255,0.2);
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <aside class="sidebar hidden md:flex flex-col">
            <div class="flex items-center gap-3 mb-8 pb-2 border-b border-gray-800">
                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <span class="text-xl font-bold tracking-tight text-white">CyberWatch<span class="text-blue-500">•SOC</span></span>
            </div>
            <nav class="flex-1 space-y-1">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('threat-map') }}" class="nav-link">
                    🌐 Carte des menaces
                </a>
                <a href="{{ route('live-feeds') }}" class="nav-link">
                    📰 Flux live
                </a>
                <a href="{{ route('vulnerabilities.index') }}" class="nav-link">
                    🔥 Vulnérabilités
                </a>
                <a href="{{ route('alerts.index') }}" class="nav-link">
                    🚨 Alertes
                </a>
                <a href="{{ route('logs.index') }}" class="nav-link">
                    📜 Logs
                </a>
                <a href="{{ route('rules.index') }}" class="nav-link">
                    ⚙️ Règles
                </a>
                <a href="{{ route('news') }}" class="nav-link">
                    📰 Actualités
                </a>
                <!-- NOUVEAUX LIENS -->
                <a href="{{ route('wiki.index') }}" class="nav-link">
                    📖 Wiki Cyber
                </a>
                <a href="{{ route('useful-sites') }}" class="nav-link">
                    🔗 Sites utiles
                </a>
                <a href="{{ route('threat-actors') }}" class="nav-link">
                    💀 Acteurs de menace
                </a>
                <a href="{{ route('notifications') }}" class="nav-link">
                    🔔 Notifications
                </a>
               
            </nav>
            <div class="pt-4 mt-6 border-t border-gray-800 text-xs text-gray-500">
                <div>CyberWatch v2.0</div>
                <div id="liveClock" class="mt-1 font-mono"></div>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto bg-gradient-to-br from-[#0A0A0F] to-[#12121A] p-6">
            @if (isset($header))
                <div class="mb-6">{{ $header }}</div>
            @endif
            {{ $slot }}
        </main>
    </div>

    <!-- Modal de recherche globale -->
    <div id="searchModal" class="fixed inset-0 bg-black/80 z-50 hidden items-center justify-center">
        <div class="w-full max-w-2xl bg-gray-900 rounded-xl shadow-2xl border border-cyan-500/30">
            <div class="p-4 border-b border-gray-800">
                <input type="text" id="searchInput" placeholder="Rechercher CVE, outils, logs, règles... (⌘K)" class="w-full bg-transparent text-white text-lg outline-none">
            </div>
            <div id="searchResults" class="max-h-96 overflow-y-auto p-2 space-y-2"></div>
            <div class="p-2 text-xs text-gray-500 border-t border-gray-800">Raccourci : Ctrl+K / ⌘K</div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Horloge temps réel
        function updateClock() {
            const now = new Date();
            document.getElementById('liveClock').innerHTML = now.toUTCString() + '<br>' + now.toLocaleTimeString();
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Search modal
        const modal = document.getElementById('searchModal');
        const searchInput = document.getElementById('searchInput');
        const resultsDiv = document.getElementById('searchResults');
        function openSearch() { modal.classList.remove('hidden'); modal.classList.add('flex'); searchInput.focus(); }
        function closeSearch() { modal.classList.add('hidden'); modal.classList.remove('flex'); resultsDiv.innerHTML = ''; searchInput.value = ''; }
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') { e.preventDefault(); openSearch(); }
            if (e.key === 'Escape') closeSearch();
        });
        let debounce;
        searchInput.addEventListener('input', () => {
            clearTimeout(debounce);
            debounce = setTimeout(() => {
                const q = searchInput.value;
                if (q.length < 2) { resultsDiv.innerHTML = '<div class="text-gray-500 p-4">Tapez au moins 2 caractères</div>'; return; }
                fetch(`/api/search?q=${encodeURIComponent(q)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.length === 0) { resultsDiv.innerHTML = '<div class="text-gray-500 p-4">Aucun résultat</div>'; return; }
                        resultsDiv.innerHTML = data.map(item => `
                            <a href="${item.url}" class="block p-3 hover:bg-gray-800 rounded-lg transition">
                                <div class="flex items-center gap-2"><span class="text-xs text-cyan-400">${item.type}</span><span class="font-medium text-white">${item.title}</span></div>
                                <div class="text-sm text-gray-400">${item.description}</div>
                            </a>
                        `).join('');
                    });
            }, 300);
        });
    </script>
    @stack('scripts')
</body>
</html>