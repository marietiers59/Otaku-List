@use('App\Models\Oeuvre')
@props(['oeuvre' => null, 'studios' => []])

<div>
    <label for="titre" class="block text-sm font-medium">Titre</label>
    <input id="titre" name="titre" type="text" value="{{ old('titre', $oeuvre?->titre) }}" required
           class="mt-1 w-full rounded border border-gray-300 p-2">
</div>

<div>
    <label for="type" class="block text-sm font-medium">Type</label>
    <select id="type" name="type" required class="mt-1 w-full rounded border border-gray-300 p-2">
        @foreach (Oeuvre::TYPES as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected(old('type', $oeuvre?->type) === $valeur)>{{ $libelle }}</option>
        @endforeach
    </select>
</div>

<div>
    <label for="synopsis" class="block text-sm font-medium">Synopsis</label>
    <textarea id="synopsis" name="synopsis" rows="4" required
              class="mt-1 w-full rounded border border-gray-300 p-2">{{ old('synopsis', $oeuvre?->synopsis) }}</textarea>
</div>

<div class="grid gap-4 md:grid-cols-3">
    <div>
        <label for="annee" class="block text-sm font-medium">Année</label>
        <input id="annee" name="annee" type="number" value="{{ old('annee', $oeuvre?->annee) }}" required
               class="mt-1 w-full rounded border border-gray-300 p-2">
    </div>
    <div>
        <label for="status" class="block text-sm font-medium">Statut</label>
        <select id="status" name="status" required class="mt-1 w-full rounded border border-gray-300 p-2">
            @foreach (Oeuvre::STATUTS as $valeur => $libelle)
                <option value="{{ $valeur }}" @selected(old('status', $oeuvre?->status) === $valeur)>{{ $libelle }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="nb_episodes_tomes" class="block text-sm font-medium">Épisodes ou tomes</label>
        <input id="nb_episodes_tomes" name="nb_episodes_tomes" type="number" min="1"
               value="{{ old('nb_episodes_tomes', $oeuvre?->nb_episodes_tomes) }}"
               class="mt-1 w-full rounded border border-gray-300 p-2">
    </div>
</div>

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label for="studio_id" class="block text-sm font-medium">Studio</label>
        <select id="studio_id" name="studio_id" class="mt-1 w-full rounded border border-gray-300 p-2">
            <option value="">Non renseigné</option>
            @foreach ($studios as $studio)
                <option value="{{ $studio->id }}" @selected(old('studio_id', $oeuvre?->studio_id) == $studio->id)>{{ $studio->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="note" class="block text-sm font-medium">Note (de 0 à 5)</label>
        <input id="note" name="note" type="number" step="0.1" min="0" max="5"
               value="{{ old('note', $oeuvre?->note) }}" required
               class="mt-1 w-full rounded border border-gray-300 p-2">
    </div>
</div>

<div class="space-y-3">
    <div>
        <label for="image_fichier" class="block text-sm font-medium">Image : fichier (jpg, png, gif ou webp, 2 Mo maximum)</label>
        <input id="image_fichier" name="image_fichier" type="file" accept="image/jpeg,image/png,image/gif,image/webp"
               class="mt-1 w-full rounded border border-gray-300 p-2">
    </div>

    <div>
        <label for="image" class="block text-sm font-medium">ou adresse d'une image (facultatif ; le fichier est prioritaire)</label>
        {{-- Un fichier local n'est pas une adresse : on ne le met pas dans ce champ de type « url » --}}
        <input id="image" name="image" type="url"
               value="{{ old('image', $oeuvre?->aImageLocale() ? null : $oeuvre?->image) }}"
               class="mt-1 w-full rounded border border-gray-300 p-2">
    </div>

    @if ($oeuvre?->image)
        <div class="flex items-center gap-3">
            <div class="w-20"><x-oeuvre-image :oeuvre="$oeuvre" /></div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="supprimer_image" value="1" class="rounded border-gray-300">
                Supprimer l'image actuelle
            </label>
        </div>
    @endif
</div>
