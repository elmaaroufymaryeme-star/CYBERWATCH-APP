<x-app-layout>
    <div class="glass-card p-6 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-white mb-6">Modifier le site</h1>

        <form method="POST" action="{{ route('admin.sites.update', $usefulSite) }}">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 mb-1">Nom *</label>
                    <input type="text" name="name" value="{{ $usefulSite->name }}" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">URL *</label>
                    <input type="url" name="url" value="{{ $usefulSite->url }}" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Catégorie *</label>
                    <input type="text" name="category" value="{{ $usefulSite->category }}" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">{{ $usefulSite->description }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-300 mb-1">Tags (JSON)</label>
                    <input type="text" name="tags" value="{{ json_encode($usefulSite->tags) }}" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admin.sites.index') }}" class="px-4 py-2 bg-gray-600 rounded text-white">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Mettre à jour</button>
            </div>
        </form>
    </div>
</x-app-layout>