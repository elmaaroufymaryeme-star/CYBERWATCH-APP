<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white">Gestion des notifications</h1>
            <a href="{{ route('admin.notifications.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-white transition">+ Envoyer une notification</a>
        </div>

        <div class="glass-card p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-400 border-b border-gray-800">
                        <tr><th class="text-left py-3">Titre</th><th class="text-left py-3">Type</th><th class="text-left py-3">Utilisateur</th><th class="text-left py-3">Lue ?</th><th class="text-left py-3">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($notifications as $notif)
                            <tr class="border-b border-gray-800/50 hover:bg-white/5">
                                <td class="py-2">{{ $notif->title }}</td>
                                <td class="py-2">{{ $notif->type }}</td>
                                <td class="py-2">{{ $notif->user_id ?? 'Tous' }}</td>
                                <td class="py-2">{{ $notif->is_read ? 'Oui' : 'Non' }}</td>
                                <td class="py-2">
                                    <form method="POST" action="{{ route('admin.notifications.destroy', $notif) }}" onsubmit="return confirm('Supprimer cette notification ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:underline">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-8 text-gray-400">Aucune notification.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>