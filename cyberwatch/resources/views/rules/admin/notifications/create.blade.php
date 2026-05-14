<x-app-layout>
    <div class="glass-card p-6 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-white mb-6">Envoyer une notification</h1>

        <form method="POST" action="{{ route('admin.notifications.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-gray-300 mb-1">Type</label>
                    <select name="type" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                        <option value="critical_cve">CVE critique</option>
                        <option value="new_attack">Nouvelle attaque</option>
                        <option value="ioc">IOC détecté</option>
                        <option value="admin_message">Message admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Titre</label>
                    <input type="text" name="title" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Message</label>
                    <textarea name="message" rows="4" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></textarea>
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Destinataire (ID utilisateur, laisser vide pour tous)</label>
                    <input type="number" name="user_id" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white" placeholder="Ex: 1">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admin.notifications.index') }}" class="px-4 py-2 bg-gray-600 rounded text-white">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Envoyer</button>
            </div>
        </form>
    </div>
</x-app-layout>