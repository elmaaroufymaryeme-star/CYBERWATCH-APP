<x-app-layout>
    <div class="glass-card p-6 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-white mb-6">Ajouter un acteur de menace</h1>

        <form method="POST" action="{{ route('admin.actors.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 mb-1">Nom *</label>
                    <input type="text" name="name" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Pays</label>
                    <input type="text" name="country" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-300 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></textarea>
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Malware utilisés (JSON)</label>
                    <input type="text" name="malware_used" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white" placeholder='["WellMess","WellMail"]'>
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Techniques MITRE (JSON)</label>
                    <input type="text" name="techniques" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white" placeholder='["T1566","T1190"]'>
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Cibles (JSON)</label>
                    <input type="text" name="targets" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white" placeholder='["Gouvernements","Secteur énergétique"]'>
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Statut</label>
                    <select name="status" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                        <option value="active">Actif</option>
                        <option value="inactive">Inactif</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admin.actors.index') }}" class="px-4 py-2 bg-gray-600 rounded text-white">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Enregistrer</button>
            </div>
        </form>
    </div>
</x-app-layout>