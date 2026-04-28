{{-- Section 1: Identité --}}
<x-card class="mb-5">
    <div class="flex items-center gap-3 mb-5 pb-5 border-b border-gray-100">
        <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center">
            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <h2 class="text-base font-semibold text-ink">Identité</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <x-form-input name="nom" label="Nom de famille" :value="$patient?->nom" :required="true" placeholder="MARTIN"/>
        <x-form-input name="prenom" label="Prénom" :value="$patient?->prenom" :required="true" placeholder="Jean"/>
        <x-form-input name="date_naissance" label="Date de naissance" type="date" :value="$patient?->date_naissance?->format('Y-m-d')"/>
        <div class="space-y-1">
            <label class="block text-sm font-medium text-ink-muted">Sexe <span class="text-danger">*</span></label>
            <select name="sexe" class="form-input {{ $errors->has('sexe') ? 'form-input-error' : '' }}">
                <option value="M" {{ old('sexe', $patient?->sexe) === 'M' ? 'selected' : '' }}>Homme</option>
                <option value="F" {{ old('sexe', $patient?->sexe) === 'F' ? 'selected' : '' }}>Femme</option>
                <option value="Autre" {{ old('sexe', $patient?->sexe) === 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
            @error('sexe')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
        </div>
        <x-form-input name="cin" label="Numéro CIN" :value="$patient?->cin" placeholder="AB123456"/>
    </div>
</x-card>

{{-- Section 2: Contact --}}
<x-card class="mb-5">
    <div class="flex items-center gap-3 mb-5 pb-5 border-b border-gray-100">
        <div class="w-8 h-8 rounded-lg bg-accent/20 flex items-center justify-center">
            <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
        </div>
        <h2 class="text-base font-semibold text-ink">Coordonnées</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <x-form-input name="telephone" label="Téléphone" type="tel" :value="$patient?->telephone" placeholder="+212 6xx xxx xxx"/>
        <x-form-input name="email" label="Email" type="email" :value="$patient?->email" placeholder="patient@example.com"/>
        <div class="md:col-span-2 space-y-1">
            <label class="block text-sm font-medium text-ink-muted">Adresse</label>
            <textarea name="adresse" rows="2" placeholder="Adresse complète..."
                      class="form-input resize-none">{{ old('adresse', $patient?->adresse) }}</textarea>
        </div>
    </div>
</x-card>

{{-- Section 3: Médical --}}
<x-card>
    <div class="flex items-center gap-3 mb-5 pb-5 border-b border-gray-100">
        <div class="w-8 h-8 rounded-lg bg-warning/20 flex items-center justify-center">
            <svg class="w-4 h-4 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </div>
        <h2 class="text-base font-semibold text-ink">Informations médicales</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="space-y-1">
            <label class="block text-sm font-medium text-ink-muted">Groupe sanguin</label>
            <select name="groupe_sanguin" class="form-input">
                <option value="">— Non renseigné —</option>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g)
                    <option value="{{ $g }}" {{ old('groupe_sanguin', $patient?->groupe_sanguin) === $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1">
            <label class="block text-sm font-medium text-ink-muted">Médecin traitant</label>
            <select name="medecin_traitant_id" class="form-input">
                <option value="">— Aucun —</option>
                @foreach($medecins as $med)
                    <option value="{{ $med->id }}"
                        {{ old('medecin_traitant_id', $patient?->medecin_traitant_id) == $med->id ? 'selected' : '' }}>
                        Dr. {{ $med->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2 space-y-1">
            <label class="block text-sm font-medium text-ink-muted">
                Antécédents médicaux
                <span class="text-xs text-ink-muted font-normal">(chiffré)</span>
            </label>
            <textarea name="antecedents" rows="3"
                      placeholder="Diabète, HTA, chirurgies passées..."
                      class="form-input resize-none">{{ old('antecedents', $patient?->antecedents) }}</textarea>
        </div>
        <div class="md:col-span-2 space-y-1">
            <label class="block text-sm font-medium text-ink-muted">
                Allergies connues
                <span class="text-xs text-ink-muted font-normal">(chiffré)</span>
            </label>
            <textarea name="allergies" rows="2"
                      placeholder="Pénicilline, aspirine, latex..."
                      class="form-input resize-none">{{ old('allergies', $patient?->allergies) }}</textarea>
        </div>
    </div>
</x-card>
