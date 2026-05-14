<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Vulnérabilités (CVE) – NVD</h1>
        <div class="glass-card p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr><th class="text-left py-3">CVE ID</th><th>CVSS</th><th>Description</th><th>Machine</th><th>Statut</th></tr>
                    </thead>
                    <tbody>
                        @forelse($vulnerabilities as $vuln)
                            <tr class="border-b border-gray-700">
                                <td class="py-2 font-mono">{{ $vuln->cve_id }}</td>
                                <td class="py-2">{{ $vuln->cvss_score }}</td>
                                <td class="py-2">{{ Str::limit($vuln->description, 80) }}</td>
                                <td class="py-2">{{ $vuln->affected_machine ?? 'Générique' }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-1 rounded-full text-xs 
                                        @if($vuln->status == 'open') bg-red-500/20 text-red-300
                                        @elseif($vuln->status == 'in_progress') bg-yellow-500/20 text-yellow-300
                                        @else bg-green-500/20 text-green-300 @endif">
                                        {{ $vuln->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4">Aucune CVE importée. Lancez <code class="bg-black/30 px-1">php artisan cve:fetch</code></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $vulnerabilities->links() }}
        </div>
    </div>
</x-app-layout>