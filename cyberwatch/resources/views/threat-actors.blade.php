<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Acteurs de menace (APT / Ransomware)</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($actors as $actor)
                <div class="glass-card p-5 hover:scale-[1.02] transition">
                    <div class="flex justify-between items-start">
                        <h2 class="text-xl font-semibold text-white">{{ $actor->name }}</h2>
                        <span class="px-2 py-1 text-xs rounded-full bg-red-500/20 text-red-300">{{ $actor->status }}</span>
                    </div>
                    <div class="text-sm text-gray-400">Pays : {{ $actor->country }}</div>
                    <p class="text-gray-300 mt-2">{{ $actor->description }}</p>
                    <div class="mt-3">
                        <div class="text-sm text-cyan-400">Malware utilisés :</div>
                        <div class="flex flex-wrap gap-1 mt-1">{{ implode(', ', $actor->malware_used ?? []) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>