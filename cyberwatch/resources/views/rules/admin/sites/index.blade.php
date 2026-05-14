<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white">Gestion des sites utiles</h1>
            <a href="{{ route('admin.sites.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-white transition">+ Ajouter un site</a>
        </div>

        <div class="glass-card p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-400 border-b border-gray-800">
                        <tr><th class="text-left py-3">Nom</th><th class="text-left py-3">URL</th><th class="text-left py-3">Catégorie</th><th class="text-left py-3">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($sites as $site)
                            <tr class="border-b border-gray-800/50 hover:bg-white/5">
                                <td class="py-2">{{ $site->name }}</td>
                                <td class="py-2"><a href="{{ $site->url }}" target="_blank" class="text-cyan-400 hover:underline">{{ Str::limit($site->url, 40) }}</a></td>
                                <td class="py-2">{{ $site->category }}</td>
                                <td class="py-2 flex gap-2">
                                    <a href="{{ route('admin.sites.edit', $site) }}" class="text-blue-400 hover:underline">Modifier</a>
                                    <form method="POST" action="{{ route('admin.sites.destroy', $site) }}" onsubmit="return confirm('Supprimer ce site ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:underline">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-8 text-gray-400">Aucun site enregistré.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>