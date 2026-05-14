<x-app-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-white">Modifier la règle</h1>
        <div class="glass-card p-5">
            <form method="POST" action="{{ route('rules.update', $rule) }}" class="space-y-4">
                @csrf @method('PUT')
                <div><label class="block text-sm text-gray-300">Nom</label><input type="text" name="name" value="{{ $rule->name }}" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></div>
                <div><label class="block text-sm text-gray-300">Type d'événement</label><input type="text" name="event_type" value="{{ $rule->event_type }}" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></div>
                <div><label class="block text-sm text-gray-300">Seuil</label><input type="number" name="threshold" value="{{ $rule->threshold }}" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></div>
                <div><label class="block text-sm text-gray-300">Fenêtre (minutes)</label><input type="number" name="time_window" value="{{ $rule->time_window }}" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white"></div>
                <div><label class="block text-sm text-gray-300">Sévérité</label>
                    <select name="severity" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                        <option value="low" @if($rule->severity=='low') selected @endif>Low</option>
                        <option value="medium" @if($rule->severity=='medium') selected @endif>Medium</option>
                        <option value="high" @if($rule->severity=='high') selected @endif>High</option>
                        <option value="critical" @if($rule->severity=='critical') selected @endif>Critical</option>
                    </select>
                </div>
                <div><label class="block text-sm text-gray-300">Message</label><textarea name="message" rows="3" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">{{ $rule->message }}</textarea></div>
                <div><label class="flex items-center gap-2"><input type="checkbox" name="active" value="1" @if($rule->active) checked @endif> Actif</label></div>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Mettre à jour</button>
            </form>
        </div>
    </div>
</x-app-layout>