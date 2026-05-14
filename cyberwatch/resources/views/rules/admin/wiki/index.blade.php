<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Wiki Cyber</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($pages as $page)
                <a href="{{ route('wiki.show', $page->slug) }}" class="glass-card p-5 hover:scale-[1.02] transition">
                    <h2 class="text-xl font-semibold text-white">{{ $page->title }}</h2>
                    <div class="text-cyan-400 text-sm">{{ $page->category }}</div>
                    <p class="text-gray-400 mt-2">{{ Str::limit(strip_tags($page->content), 100) }}</p>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>