<x-app-layout>
    <div class="glass-card p-5 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-white mb-4">Modifier la page wiki</h1>
        <form method="POST" action="{{ route('admin.wiki.update', $wikiPage) }}">
            @csrf @method('PUT')
            <div class="mb-3"><label class="block text-gray-300">Titre</label><input type="text" name="title" value="{{ $wikiPage->title }}" class="w-full bg-black/40 border p-2 rounded" required></div>
            <div class="mb-3"><label class="block text-gray-300">Slug</label><input type="text" name="slug" value="{{ $wikiPage->slug }}" class="w-full bg-black/40 border p-2 rounded" required></div>
            <div class="mb-3"><label class="block text-gray-300">Catégorie</label><input type="text" name="category" value="{{ $wikiPage->category }}" class="w-full bg-black/40 border p-2 rounded"></div>
            <div class="mb-3"><label class="block text-gray-300">Contenu</label><textarea name="content" rows="10" class="w-full bg-black/40 border p-2 rounded" required>{{ $wikiPage->content }}</textarea></div>
            <div class="mb-3"><label class="block text-gray-300">Tags (JSON)</label><input type="text" name="tags" value="{{ json_encode($wikiPage->tags) }}" class="w-full bg-black/40 border p-2 rounded"></div>
            <button type="submit" class="px-4 py-2 bg-blue-600 rounded">Mettre à jour</button>
        </form>
    </div>
</x-app-layout>