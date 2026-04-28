@extends('layouts.app')

@section('title', 'Consultation du ' . $consultation->date->format('d/m/Y'))
@section('page-title', 'Consultation clinique')
@section('page-subtitle', $consultation->patient->nom_complet . ' — ' . $consultation->date->format('d/m/Y'))

@section('header-action')
    <div class="flex items-center gap-2">
        <a href="{{ route('documents.generate', [$consultation, 'ordonnance']) }}"
           target="_blank"
           class="btn-outline">
            💊 Ordonnance PDF
        </a>
        <a href="{{ route('documents.generate', [$consultation, 'compte_rendu']) }}"
           target="_blank"
           class="btn-outline">
            📄 Compte-rendu PDF
        </a>
        <button onclick="openModal('modal-certificat')" class="btn-outline">
            📋 Certificat médical
        </button>
        <a href="{{ route('patients.show', $consultation->patient) }}" class="btn-ghost">← Dossier patient</a>
    </div>
@endsection

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    {{-- Colonne principale --}}
    <div class="xl:col-span-2 space-y-5">

        {{-- Constantes vitales --}}
        @if($consultation->vitalSigns)
        @php $vs = $consultation->vitalSigns; @endphp
        <x-card title="Constantes vitales">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                <div class="p-4 rounded-xl {{ $vs->tension_systolique > 140 ? 'bg-danger/10' : 'bg-surface' }} text-center">
                    <p class="text-xs text-ink-muted mb-1">Tension</p>
                    <p class="text-lg font-bold {{ $vs->tension_color }} font-mono">
                        {{ $vs->tension_systolique ?? '—' }}/{{ $vs->tension_diastolique ?? '—' }}
                    </p>
                    <p class="text-xs text-ink-muted">mmHg</p>
                </div>

                <div class="p-4 rounded-xl bg-surface text-center">
                    <p class="text-xs text-ink-muted mb-1">Poids / IMC</p>
                    <p class="text-lg font-bold text-ink font-mono">{{ $vs->poids ?? '—' }} kg</p>
                    @if($vs->imc)
                        <p class="text-xs text-ink-muted">IMC: {{ $vs->imc }} — {{ $vs->imc_category }}</p>
                    @endif
                </div>

                <div class="p-4 rounded-xl {{ $vs->temperature > 38 ? 'bg-warning/10' : 'bg-surface' }} text-center">
                    <p class="text-xs text-ink-muted mb-1">Température</p>
                    <p class="text-lg font-bold {{ $vs->temperature > 38 ? 'text-warning' : 'text-ink' }} font-mono">
                        {{ $vs->temperature ?? '—' }}°C
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-surface text-center">
                    <p class="text-xs text-ink-muted mb-1">Pouls / SpO2</p>
                    <p class="text-lg font-bold text-ink font-mono">{{ $vs->pouls ?? '—' }} bpm</p>
                    <p class="text-xs text-ink-muted">SpO2: {{ $vs->saturation ?? '—' }}%</p>
                </div>
            </div>
        </x-card>
        @endif

        {{-- Données cliniques --}}
        <x-card title="Données cliniques">
            <div class="space-y-5">
                <div>
                    <p class="text-xs font-semibold text-ink-muted uppercase tracking-wider mb-2">Motif principal</p>
                    <p class="text-ink font-medium">{{ $consultation->motif_principal }}</p>
                </div>
                @if($consultation->observations)
                <div>
                    <p class="text-xs font-semibold text-ink-muted uppercase tracking-wider mb-2">Observations / Examen clinique</p>
                    <p class="text-ink whitespace-pre-wrap text-sm leading-relaxed">{{ $consultation->observations }}</p>
                </div>
                @endif
                @if($consultation->diagnostic)
                <div class="p-4 rounded-xl bg-primary-light border border-primary/20">
                    <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-2">Diagnostic</p>
                    <p class="text-ink font-medium whitespace-pre-wrap">{{ $consultation->diagnostic }}</p>
                </div>
                @endif
                @if(auth()->user()->isMedecin() && $consultation->notes_confidentielles)
                <div class="p-4 rounded-xl bg-warning/5 border border-warning/20">
                    <p class="text-xs font-semibold text-warning uppercase tracking-wider mb-2">🔒 Notes confidentielles</p>
                    <p class="text-ink text-sm whitespace-pre-wrap">{{ $consultation->notes_confidentielles }}</p>
                </div>
                @endif
            </div>
        </x-card>

        {{-- Ordonnance --}}
        @if($consultation->prescriptions->isNotEmpty())
        <x-card title="Ordonnance médicale">
            <div class="space-y-3">
                @foreach($consultation->prescriptions as $i => $rx)
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-surface border border-gray-100">
                        <div class="w-7 h-7 rounded-full bg-primary/10 flex items-center justify-center text-primary text-xs font-bold flex-shrink-0">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-ink">{{ $rx->medicament }}</p>
                            <p class="text-sm text-ink-muted">{{ $rx->posologie }}</p>
                            <p class="text-xs text-ink-muted mt-0.5">⏱ {{ $rx->duree }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('documents.generate', [$consultation, 'ordonnance']) }}"
                   target="_blank"
                   class="btn-primary">
                    💊 Imprimer l'ordonnance
                </a>
            </div>
        </x-card>
        @endif
    </div>

    {{-- Colonne droite --}}
    <div class="space-y-5">
        <x-card title="Informations">
            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-xs text-ink-muted mb-1">Patient</p>
                    <a href="{{ route('patients.show', $consultation->patient) }}"
                       class="font-semibold text-primary hover:underline">
                        {{ $consultation->patient->nom_complet }}
                    </a>
                </div>
                <div>
                    <p class="text-xs text-ink-muted mb-1">Médecin</p>
                    <p class="font-medium text-ink">Dr. {{ $consultation->medecin->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-ink-muted mb-1">Date</p>
                    <p class="font-medium text-ink font-mono">{{ $consultation->date->format('d/m/Y') }}</p>
                </div>
                @if($consultation->appointment)
                <div>
                    <p class="text-xs text-ink-muted mb-1">Rendez-vous lié</p>
                    <p class="text-xs text-ink-muted">{{ $consultation->appointment->date_heure->format('d/m/Y à H:i') }}</p>
                </div>
                @endif
            </div>
        </x-card>

        <x-card title="Documents PDF">
            <div class="space-y-2">
                <a href="{{ route('documents.generate', [$consultation, 'ordonnance']) }}"
                   target="_blank"
                   class="btn-outline w-full justify-center">
                    💊 Ordonnance
                </a>
                <a href="{{ route('documents.generate', [$consultation, 'compte_rendu']) }}"
                   target="_blank"
                   class="btn-outline w-full justify-center">
                    📄 Compte-rendu
                </a>
                <button onclick="openModal('modal-certificat')" class="btn-outline w-full justify-center">
                    📋 Certificat médical
                </button>
            </div>
        </x-card>
    </div>
</div>

{{-- Modal certificat --}}
<x-modal id="modal-certificat" title="Générer un certificat médical">
    <form method="GET" action="{{ route('documents.generate', [$consultation, 'certificat']) }}" target="_blank">
        <div class="space-y-4">
            <div class="space-y-1">
                <label class="block text-sm font-medium text-ink-muted">Motif du certificat</label>
                <input type="text" name="motif" class="form-input" placeholder="Ex: Repos médical, Aptitude sportive...">
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-ink-muted">Nombre de jours</label>
                <input type="number" name="jours" value="1" min="1" max="90" class="form-input">
            </div>
            <div class="flex gap-3">
                <x-btn type="submit" variant="primary" class="flex-1 justify-center">Générer le PDF</x-btn>
                <x-btn type="button" variant="ghost" onclick="closeModal('modal-certificat')">Annuler</x-btn>
            </div>
        </div>
    </form>
</x-modal>

@endsection
