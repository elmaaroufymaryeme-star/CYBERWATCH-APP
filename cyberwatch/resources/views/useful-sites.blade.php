<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Sites utiles (OSINT / Cyber)</h1>
        @foreach($sites as $category => $sitesInCat)
            <div class="glass-card p-5">
                <h2 class="text-xl font-semibold text-cyan-400 mb-3">{{ $category }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($sitesInCat as $site)
                        <a href="{{ $site->url }}" target="_blank" class="flex justify-between items-center p-2 hover:bg-gray-800 rounded-lg transition">
                            <div>
                                <div class="font-medium text-white">{{ $site->name }}</div>
                                <div class="text-xs text-gray-400">{{ $site->description }}</div>
                            </div>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>