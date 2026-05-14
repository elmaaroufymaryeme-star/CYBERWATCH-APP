<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white">Gestion des acteurs de menace</h1>
            <a href="{{ route('admin.actors.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-white transition">+ Ajouter un acteur</a>
        </div>

        <div class="glass-card p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-400 border-b border-gray-800">
                        <tr><th class="text-left py-3">Nom</th><th class="text-left py-3">Pays</th><th class="text-left py-3">Statut</th><th class="text-left py-3">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($actors as $actor)
                            <tr class="border-b border-gray-800/50 hover:bg-white/5">
                                <td class="py-2">{{ $actor->name }}</td>
                                <td class="py-2">{{ $actor->country ?? '-' }}</td>
                                <td class="py-2"><span class="px-2 py-1 text-xs rounded-full bg-red-500/20 text-red-300">{{ $actor->status }}</span></td>
                                <td class="py-2 flex gap-2">
                                    <a href="{{ route('admin.actors.edit', $actor) }}" class="text-blue-400 hover:underline">Modifier</a>
                                    <form method="POST" action="{{ route('admin.actors.destroy', $actor) }}" onsubmit="return confirm('Supprimer cet acteur ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:underline">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-8 text-gray-400">Aucun acteur enregistré.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>