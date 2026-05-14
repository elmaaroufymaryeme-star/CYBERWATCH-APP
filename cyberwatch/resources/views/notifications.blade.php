<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Notifications</h1>
        <div class="glass-card p-5 space-y-3">
            @forelse($notifications as $notif)
                <div class="border-b border-gray-800 pb-3 flex justify-between items-start">
                    <div>
                        <div class="font-semibold text-white">{{ $notif->title }}</div>
                        <div class="text-sm text-gray-400">{{ $notif->message }}</div>
                        <div class="text-xs text-gray-500">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                    @if(!$notif->is_read)
                        <form method="POST" action="{{ route('notifications.mark', $notif->id) }}">
                            @csrf
                            <button type="submit" class="text-xs text-cyan-400">Marquer lue</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="text-gray-400 text-center">Aucune notification</div>
            @endforelse
        </div>
    </div>
</x-app-layout>