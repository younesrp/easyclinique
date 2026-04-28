@extends('layouts.app')

@section('title', 'Nouvelle consultation')
@section('page-title', 'Nouvelle consultation')
@section('page-subtitle', $prePatient ? 'Patient : ' . $prePatient->nom_complet : 'Saisie du dossier clinique')

@section('header-action')
    <a href="{{ route('consultations.index') }}" class="btn-ghost">← Retour</a>
@endsection

@section('content')
<form method="POST" action="{{ route('consultations.store') }}" id="consultation-form">
    @csrf

    <div class="space-y-5 max-w-5xl">

        {{-- Section A: En-tête --}}
        <x-card>
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
                <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center">
                    <span class="text-white text-sm font-bold">A</span>
                </div>
                <h2 class="font-semibold text-ink">Informations générales</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-ink-muted">Patient <span class="text-danger">*</span></label>
                    <select name="patient_id" class="form-input {{ $errors->has('patient_id') ? 'form-input-error' : '' }}" required>
                        <option value="">— Sélectionner —</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}"
                                {{ old('patient_id', $prePatient?->id ?? $appointment?->patient_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->nom_complet }}
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-ink-muted">Médecin <span class="text-danger">*</span></label>
                    <select name="medecin_id" class="form-input" required>
                        @foreach($medecins as $med)
                            <option value="{{ $med->id }}" {{ old('medecin_id', auth()->id()) == $med->id ? 'selected' : '' }}>
                                Dr. {{ $med->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <x-form-input name="date" label="Date" type="date" :value="old('date', now()->format('Y-m-d'))" :required="true"/>
                @if($appointment)
                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                @endif
            </div>
        </x-card>

        {{-- Section B: Constantes vitales --}}
        <x-card>
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
                <div class="w-8 h-8 rounded-lg bg-accent/20 flex items-center justify-center">
                    <span class="text-accent text-sm font-bold">B</span>
                </div>
                <h2 class="font-semibold text-ink">Constantes vitales</h2>
                <div class="ml-auto text-sm">
                    IMC : <span id="imc-display" class="font-bold text-ink">—</span>
                    <input type="hidden" name="imc" id="imc" value="{{ old('imc') }}">
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-ink-muted">Tension sys. (mmHg)</label>
                    <input type="number" id="tension_systolique" name="tension_systolique"
                           value="{{ old('tension_systolique') }}" min="60" max="250"
                           oninput="checkTension()"
                           class="form-input" placeholder="120">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-ink-muted">Tension dia. (mmHg)</label>
                    <input type="number" id="tension_diastolique" name="tension_diastolique"
                           value="{{ old('tension_diastolique') }}" min="40" max="150"
                           oninput="checkTension()"
                           class="form-input" placeholder="80">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-ink-muted">Poids (kg)</label>
                    <input type="number" id="poids" name="poids" step="0.1"
                           value="{{ old('poids') }}" min="1" max="300"
                           oninput="calculateIMC()"
                           class="form-input" placeholder="70">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-ink-muted">Taille (cm)</label>
                    <input type="number" id="taille" name="taille"
                           value="{{ old('taille') }}" min="50" max="250"
                           oninput="calculateIMC()"
                           class="form-input" placeholder="170">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-ink-muted">Température (°C)</label>
                    <input type="number" name="temperature" step="0.1"
                           value="{{ old('temperature') }}" min="34" max="42"
                           class="form-input" placeholder="37.0">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-ink-muted">Pouls (bpm)</label>
                    <input type="number" name="pouls"
                           value="{{ old('pouls') }}" min="30" max="250"
                           class="form-input" placeholder="72">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-medium text-ink-muted">SpO2 (%)</label>
                    <input type="number" name="saturation"
                           value="{{ old('saturation') }}" min="50" max="100"
                           class="form-input" placeholder="98">
                </div>
            </div>
        </x-card>

        {{-- Section C: Clinique --}}
        <x-card>
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
                <div class="w-8 h-8 rounded-lg bg-warning/20 flex items-center justify-center">
                    <span class="text-warning text-sm font-bold">C</span>
                </div>
                <h2 class="font-semibold text-ink">Données cliniques</h2>
            </div>
            <div class="space-y-5">
                <x-form-input name="motif_principal" label="Motif principal" :required="true"
                              placeholder="Raison principale de la consultation..."/>
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-ink-muted">Observations / Examen clinique</label>
                    <textarea name="observations" rows="4"
                              class="form-input resize-y min-h-[120px]"
                              placeholder="Résultats de l'examen clinique...">{{ old('observations') }}</textarea>
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-ink-muted">Diagnostic</label>
                    <textarea name="diagnostic" rows="3"
                              class="form-input resize-y"
                              placeholder="Diagnostic retenu...">{{ old('diagnostic') }}</textarea>
                </div>
                @if(auth()->user()->isMedecin())
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-ink-muted">
                        Notes confidentielles
                        <span class="text-xs bg-primary-light text-primary px-2 py-0.5 rounded-full ml-1">Médecin uniquement</span>
                    </label>
                    <textarea name="notes_confidentielles" rows="3"
                              class="form-input resize-y border-primary/20"
                              placeholder="Notes internes, observations personnelles...">{{ old('notes_confidentielles') }}</textarea>
                </div>
                @endif
            </div>
        </x-card>

        {{-- Section D: Ordonnance --}}
        <x-card>
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
                <div class="w-8 h-8 rounded-lg bg-danger/10 flex items-center justify-center">
                    <span class="text-danger text-sm font-bold">D</span>
                </div>
                <h2 class="font-semibold text-ink">Ordonnance médicale</h2>
            </div>
            <livewire:prescription-builder />
        </x-card>

        {{-- Section E: Certificat médical --}}
        <x-card>
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                    <span class="text-primary text-sm font-bold">E</span>
                </div>
                <h2 class="font-semibold text-ink">Certificat médical</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-ink-muted">Motif du certificat</label>
                    <input type="text" name="certificat_motif" class="form-input" placeholder="Ex: Repos médical, Aptitude sportive..." value="{{ old('certificat_motif') }}">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-ink-muted">Nombre de jours d'arrêt/repos</label>
                    <input type="number" name="certificat_jours" class="form-input" value="{{ old('certificat_jours', 1) }}" min="1" max="90">
                </div>
            </div>
        </x-card>

        {{-- Footer actions --}}
        <div class="flex items-center gap-3 pb-4">
            <button type="submit" name="action" value="save"
                    class="btn-primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Enregistrer
            </button>
            <button type="submit" name="action" value="save_pdf"
                    class="btn-outline">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Ordonnance PDF
            </button>
            <button type="submit" name="action" value="save_certificat_pdf"
                    class="btn-outline">
                📋 Certificat PDF
            </button>
            <a href="{{ route('consultations.index') }}" class="btn-ghost">Annuler</a>
        </div>
    </div>
</form>
@endsection
