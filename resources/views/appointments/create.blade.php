@extends('layouts.app')

@section('title', 'Nouveau rendez-vous')
@section('page-title', 'Nouveau rendez-vous')

@section('header-action')
    <a href="{{ route('appointments.index') }}" class="btn-ghost">← Retour</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <x-card>
        <form method="POST" action="{{ route('appointments.store') }}" class="space-y-5">
            @csrf

            <div class="space-y-1">
                <label class="block text-sm font-medium text-ink-muted">Patient <span class="text-danger">*</span></label>
                <select name="patient_id" class="form-input {{ $errors->has('patient_id') ? 'form-input-error' : '' }}" required>
                    <option value="">— Sélectionner un patient —</option>
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}"
                            {{ old('patient_id', $prePatientId) == $p->id ? 'selected' : '' }}>
                            {{ $p->nom_complet }} {{ $p->cin ? '(' . $p->cin . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-medium text-ink-muted">Médecin <span class="text-danger">*</span></label>
                <select name="user_id" class="form-input {{ $errors->has('user_id') ? 'form-input-error' : '' }}" required>
                    @foreach($medecins as $med)
                        <option value="{{ $med->id }}" {{ old('user_id', auth()->id()) == $med->id ? 'selected' : '' }}>
                            Dr. {{ $med->name }} {{ $med->specialite ? '(' . $med->specialite . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
            </div>

            <x-form-input
                name="date_heure"
                label="Date et heure"
                type="datetime-local"
                :value="old('date_heure', $preDate ? $preDate . 'T09:00' : '')"
                :required="true"
            />

            <x-form-input
                name="motif"
                label="Motif de consultation"
                placeholder="Ex: Suivi diabète, Renouvellement ordonnance..."
                :required="true"
            />

            <div class="space-y-1">
                <label class="block text-sm font-medium text-ink-muted">Durée</label>
                <select name="duree_minutes" class="form-input">
                    @foreach([15 => '15 minutes', 20 => '20 minutes', 30 => '30 minutes', 45 => '45 minutes', 60 => '1 heure'] as $d => $l)
                        <option value="{{ $d }}" {{ old('duree_minutes', 30) == $d ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-medium text-ink-muted">Notes (optionnel)</label>
                <textarea name="notes" rows="3" placeholder="Informations complémentaires..."
                          class="form-input resize-none">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-btn type="submit" variant="primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Créer le rendez-vous
                </x-btn>
                <a href="{{ route('appointments.index') }}" class="btn-ghost">Annuler</a>
            </div>
        </form>
    </x-card>
</div>
@endsection
