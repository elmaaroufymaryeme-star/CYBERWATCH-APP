<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Actualités cybersécurité</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($articles as $article)
                <div class="glass-card p-5 hover:scale-[1.02] transition">
                    <div class="text-xs text-cyan-400 mb-1">{{ $article['source'] }} · {{ $article['pubDateFormatted'] }}</div>
                    <a href="{{ $article['link'] }}" target="_blank" class="block">
                        <h3 class="text-lg font-semibold text-white">{{ $article['title'] }}</h3>
                        <p class="text-gray-400 text-sm mt-2">{{ Str::limit(strip_tags($article['description']), 120) }}</p>
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-400 py-10">
                    Aucune actualité disponible pour le moment.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>