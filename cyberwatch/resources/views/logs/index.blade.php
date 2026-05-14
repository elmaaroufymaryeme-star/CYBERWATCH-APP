<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Logs de sécurité</h1>
        <div class="glass-card p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-400 border-b border-gray-800">
                        <tr><th class="text-left py-3">Type</th><th>Détails</th><th>IP</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr class="border-b border-gray-800/50 hover:bg-white/5">
                            <td class="py-2"><span class="px-2 py-1 rounded-full text-xs font-medium @if($log->event_type=='login_failure') bg-red-500/20 text-red-300 @elseif($log->event_type=='unauthorized_access') bg-orange-500/20 text-orange-300 @else bg-blue-500/20 text-blue-300 @endif">{{ $log->event_type }}</span></td>
                            <td>{{ $log->details }}</td>
                            <td class="font-mono">{{ $log->ip_address }}</td>
                            <td class="text-xs">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        @empty
                        <td><td colspan="4" class="text-center py-8 text-gray-400">Aucun log.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>