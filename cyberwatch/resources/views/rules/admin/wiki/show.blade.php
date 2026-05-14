<x-app-layout>
    <div class="glass-card p-6">
        <h1 class="text-3xl font-bold text-white">{{ $page->title }}</h1>
        <div class="text-gray-400 text-sm mt-1">Catégorie : {{ $page->category }}</div>
        <div class="prose prose-invert mt-4 max-w-none">
            {!! nl2br(e($page->content)) !!}
        </div>
    </div>
</x-app-layout>