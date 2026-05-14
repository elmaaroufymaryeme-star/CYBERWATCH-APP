<x-app-layout>
    <div class="glass-card p-6 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-white mb-6">Modifier l’acteur</h1>

        <form method="POST" action="{{ route('admin.actors.update', $threatActor) }}">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 mb-1">Nom *</label>
                    <input type="text" name="name" value="{{ $threatActor->name }}" required class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Pays</label>
                    <input type="text" name="country" value="{{ $threatActor->country }}" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-300 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">{{ $threatActor->description }}</textarea>
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Malware utilisés (JSON)</label>
                    <input type="text" name="malware_used" value="{{ json_encode($threatActor->malware_used) }}" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Techniques MITRE (JSON)</label>
                    <input type="text" name="techniques" value="{{ json_encode($threatActor->techniques) }}" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Cibles (JSON)</label>
                    <input type="text" name="targets" value="{{ json_encode($threatActor->targets) }}" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Statut</label>
                    <select name="status" class="w-full bg-black/40 border border-gray-700 rounded p-2 text-white">
                        <option value="active" @if($threatActor->status == 'active') selected @endif>Actif</option>
                        <option value="inactive" @if($threatActor->status == 'inactive') selected @endif>Inactif</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admin.actors.index') }}" class="px-4 py-2 bg-gray-600 rounded text-white">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Mettre à jour</button>
            </div>
        </form>
    </div>
</x-app-layout>