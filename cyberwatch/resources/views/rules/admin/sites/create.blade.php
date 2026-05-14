<x-app-layout>
    <div class="glass-card p-6 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-white mb-6">Ajouter un site utile</h1>

        <form method="POST" action="{{ route('admin.sites.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 mb-1">Nom *</label>
                    <input type="text" name="name" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">URL *</label>
                    <input type="url" name="url" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Catégorie *</label>
                    <input type="text" name="category" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white" placeholder="Ex: Malware Analysis, OSINT...">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-300 mb-1">Tags (JSON)</label>
                    <input type="text" name="tags" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white" placeholder='["osint","recon"]'>
                    <div class="text-xs text-gray-500 mt-1">Format JSON, ex: ["malware","scan"]</div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admin.sites.index') }}" class="px-4 py-2 bg-gray-600 rounded text-white">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Enregistrer</button>
            </div>
        </form>
    </div>
</x-app-layout>