<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Créer une règle</h1>
        <div class="glass-card p-5">
            <form method="POST" action="{{ route('rules.store') }}" class="space-y-4">
                @csrf
                <div><label class="block text-sm text-gray-300">Nom</label><input type="text" name="name" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></div>
                <div><label class="block text-sm text-gray-300">Type d'événement</label><input type="text" name="event_type" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></div>
                <div><label class="block text-sm text-gray-300">Seuil (occurrences)</label><input type="number" name="threshold" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></div>
                <div><label class="block text-sm text-gray-300">Fenêtre (minutes)</label><input type="number" name="time_window" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></div>
                <div><label class="block text-sm text-gray-300">Sévérité</label>
                    <select name="severity" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                        <option value="low">Low</option><option value="medium">Medium</option><option value="high">High</option><option value="critical">Critical</option>
                    </select>
                </div>
                <div><label class="block text-sm text-gray-300">Message</label><textarea name="message" rows="3" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></textarea></div>
                <div><label class="flex items-center gap-2"><input type="checkbox" name="active" value="1" checked> Actif</label></div>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Créer</button>
            </form>
        </div>
    </div>
</x-app-layout>