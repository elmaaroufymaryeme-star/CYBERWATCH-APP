<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Centre d'alertes</h1>
        <div class="glass-card p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-400 border-b border-gray-800">
                        <tr><th class="text-left py-3">Titre</th><th>Sévérité</th><th>Description</th><th>Date</th><th>Statut</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        @forelse($alerts as $alert)
                        <tr class="border-b border-gray-800/50 hover:bg-white/5">
                            <td class="py-2">{{ $alert->title }}</td>
                            <td><span class="px-2 py-1 rounded-full text-xs font-medium @if($alert->severity=='critical') bg-red-500/20 text-red-300 @elseif($alert->severity=='high') bg-orange-500/20 text-orange-300 @elseif($alert->severity=='medium') bg-yellow-500/20 text-yellow-300 @else bg-blue-500/20 text-blue-300 @endif">{{ $alert->severity }}</span></td>
                            <td>{{ Str::limit($alert->description, 60) }}</td>
                            <td>{{ $alert->occurred_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $alert->resolved ? 'Résolue' : 'Active' }}</td>
                            <td>
                                @if(!$alert->resolved)
                                <form method="POST" action="{{ route('alerts.resolve', $alert) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-green-500 hover:underline text-xs">Résoudre</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <td><td colspan="6" class="text-center py-8 text-gray-400">Aucune alerte.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $alerts->links() }}
        </div>
    </div>
</x-app-layout>