<x-app-layout>
    <div class="glass-card p-5 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-white mb-4">Créer une page wiki</h1>
        <form method="POST" action="{{ route('admin.wiki.store') }}">
            @csrf
            <div class="mb-3"><label class="block text-gray-300">Titre</label><input type="text" name="title" class="w-full bg-black/40 border p-2 rounded" required></div>
            <div class="mb-3"><label class="block text-gray-300">Slug (unique)</label><input type="text" name="slug" class="w-full bg-black/40 border p-2 rounded" required></div>
            <div class="mb-3"><label class="block text-gray-300">Catégorie</label><input type="text" name="category" class="w-full bg-black/40 border p-2 rounded"></div>
            <div class="mb-3"><label class="block text-gray-300">Contenu</label><textarea name="content" rows="10" class="w-full bg-black/40 border p-2 rounded" required></textarea></div>
            <div class="mb-3"><label class="block text-gray-300">Tags (JSON)</label><input type="text" name="tags" class="w-full bg-black/40 border p-2 rounded" placeholder='["tag1","tag2"]'></div>
            <button type="submit" class="px-4 py-2 bg-blue-600 rounded">Enregistrer</button>
        </form>
    </div>
</x-app-layout>