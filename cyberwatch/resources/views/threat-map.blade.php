<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Carte des menaces</h1>
        <div class="glass-card p-5">
            <div id="worldMap" style="height: 550px; border-radius: 1rem;"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="glass-card p-5">
                <h3 class="text-lg font-medium text-white mb-3">Dernières attaques</h3>
                <ul class="space-y-2">
                    @forelse($locations as $loc)
                        <li class="border-b border-gray-700 py-2">
                            <strong>{{ $loc['ip'] }}</strong> · {{ $loc['country'] }}<br>
                            <small class="text-gray-400">{{ $loc['event'] }} – {{ $loc['time'] }}</small>
                        </li>
                    @empty
                        <li class="text-gray-400">Aucune donnée pour le moment. Cliquez sur "Simuler une attaque".</li>
                    @endforelse
                </ul>
            </div>
            <div class="glass-card p-5">
                <h3 class="text-lg font-medium text-white mb-3">Statistiques / heure</h3>
                <canvas id="liveChart" height="250"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const map = L.map('worldMap').setView([20, 0], 2);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>'
        }).addTo(map);

        const locations = @json($locations);
        locations.forEach(loc => {
            L.circleMarker([loc.lat, loc.lon], {
                radius: 6,
                fillColor: "#ff4444",
                color: "#fff",
                weight: 1,
                fillOpacity: 0.8
            }).bindPopup(`<b>${loc.ip}</b><br>${loc.country}<br>${loc.event}<br>${loc.time}`).addTo(map);
        });

        new Chart(document.getElementById('liveChart'), {
            type: 'line',
            data: {
                labels: ['00h', '04h', '08h', '12h', '16h', '20h'],
                datasets: [{ label: 'Attaques', data: [3, 1, 4, 12, 8, 5], borderColor: '#0ff', fill: false }]
            }
        });
    </script>
    @endpush
</x-app-layout>