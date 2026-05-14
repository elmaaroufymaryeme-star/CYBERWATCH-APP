<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Flux live cyber</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($allItems as $item)
                <div class="glass-card p-4 hover:scale-[1.02] transition">
                    <div class="text-xs text-cyan-400 mb-1">{{ $item['source'] }} · {{ $item['pubDate'] }}</div>
                    <a href="{{ $item['link'] }}" target="_blank" class="text-white font-semibold hover:underline">{{ $item['title'] }}</a>
                    <p class="text-gray-400 text-sm mt-2">{{ Str::limit(strip_tags($item['description']), 120) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>