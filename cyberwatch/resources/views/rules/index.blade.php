<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white">Moteur de règles</h1>
            <a href="{{ route('rules.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm">+ Nouvelle règle</a>
        </div>
        <div class="glass-card p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-400 border-b border-gray-800">
                        <tr><th class="text-left py-3">Nom</th><th>Événement</th><th>Seuil</th><th>Fenêtre (min)</th><th>Sévérité</th><th>Actif</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($rules as $rule)
                        <tr class="border-b border-gray-800/50 hover:bg-white/5">
                            <td class="py-2">{{ $rule->name }}</td>
                            <td>{{ $rule->event_type }}</td>
                            <td>{{ $rule->threshold }}</td>
                            <td>{{ $rule->time_window }}</td>
                            <td><span class="px-2 py-1 rounded-full text-xs font-medium @if($rule->severity=='critical') bg-red-500/20 text-red-300 @elseif($rule->severity=='high') bg-orange-500/20 text-orange-300 @elseif($rule->severity=='medium') bg-yellow-500/20 text-yellow-300 @else bg-blue-500/20 text-blue-300 @endif">{{ $rule->severity }}</span></td>
                            <td>{{ $rule->active ? 'Oui' : 'Non' }}</td>
                            <td class="flex gap-2">
                                <a href="{{ route('rules.edit', $rule) }}" class="text-blue-400 hover:underline">Modifier</a>
                                <form method="POST" action="{{ route('rules.destroy', $rule) }}" onsubmit="return confirm('Supprimer cette règle ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:underline">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-8 text-gray-400">Aucune règle.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>