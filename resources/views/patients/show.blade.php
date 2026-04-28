@extends('layouts.app')

@section('title', $patient->nom_complet)
@section('page-title', $patient->nom_complet)
@section('page-subtitle', 'Dossier patient • ' . ($patient->age ? $patient->age . ' ans' : 'Âge inconnu') . ' • ' . ($patient->sexe === 'M' ? 'Homme' : ($patient->sexe === 'F' ? 'Femme' : 'Autre')))

@section('header-action')
    <div class="flex items-center gap-2">
        @if(auth()->user()->isMedecin())
            <a href="{{ route('consultations.create', ['patient_id' => $patient->id]) }}"
               class="btn-primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvelle consultation
            </a>
        @endif
        <a href="{{ route('patients.edit', $patient) }}" class="btn-outline">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Modifier
        </a>
        <a href="{{ route('patients.index') }}" class="btn-ghost">← Retour</a>
    </div>
@endsection

@section('content')

{{-- Onglets --}}
@php $tab = request('tab', 'infos'); @endphp
<div class="flex gap-1 mb-6 bg-white rounded-xl shadow-card p-1 w-fit">
    @foreach(['infos' => 'Informations', 'historique' => 'Historique', 'documents' => 'Documents'] as $key => $label)
        <a href="{{ request()->fullUrlWithQuery(['tab' => $key]) }}"
           class="px-5 py-2 rounded-lg text-sm font-medium transition-colors
                  {{ $tab === $key ? 'bg-primary text-white shadow-sm' : 'text-ink-muted hover:text-ink hover:bg-surface' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

{{-- Tab: Informations --}}
@if($tab === 'infos')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    {{-- Colonne gauche: Infos perso --}}
    <div class="xl:col-span-2 space-y-5">
        <x-card title="Informations personnelles">
            <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                <div>
                    <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Nom complet</p>
                    <p class="font-medium text-ink">{{ $patient->nom_complet }}</p>
                </div>
                <div>
                    <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">CIN</p>
                    <p class="font-medium text-ink font-mono">{{ $patient->cin ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Date de naissance</p>
                    <p class="font-medium text-ink">
                        {{ $patient->date_naissance?->format('d/m/Y') ?? '—' }}
                        @if($patient->age) <span class="text-ink-muted">({{ $patient->age }} ans)</span> @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Sexe</p>
                    <p class="font-medium text-ink">{{ $patient->sexe === 'M' ? 'Homme' : ($patient->sexe === 'F' ? 'Femme' : 'Autre') }}</p>
                </div>
                <div>
                    <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Téléphone</p>
                    <p class="font-medium text-ink">{{ $patient->telephone ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Email</p>
                    <p class="font-medium text-ink">{{ $patient->email ?? '—' }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Adresse</p>
                    <p class="font-medium text-ink">{{ $patient->adresse ?? '—' }}</p>
                </div>
            </div>
        </x-card>

        @if(auth()->user()->isMedecin())
        <x-card title="Antécédents médicaux">
            @if($patient->antecedents)
                <p class="text-sm text-ink whitespace-pre-wrap">{{ $patient->antecedents }}</p>
            @else
                <p class="text-sm text-ink-muted italic">Aucun antécédent renseigné.</p>
            @endif
        </x-card>

        <x-card title="Allergies connues">
            @if($patient->allergies)
                <div class="flex flex-wrap gap-2">
                    @foreach(explode(',', $patient->allergies) as $allergie)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-danger/10 text-danger font-medium">
                            ⚠ {{ trim($allergie) }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-ink-muted italic">Aucune allergie renseignée.</p>
            @endif
        </x-card>
        @endif
    </div>

    {{-- Colonne droite: Résumé --}}
    <div class="space-y-5">
        <x-card>
            <div class="flex flex-col items-center text-center pb-5 mb-5 border-b border-gray-100">
                <div class="w-16 h-16 rounded-full bg-primary flex items-center justify-center text-white font-bold text-xl mb-3">
                    {{ $patient->initiales }}
                </div>
                <h3 class="font-semibold text-ink text-lg">{{ $patient->nom_complet }}</h3>
                @if($patient->groupe_sanguin)
                    <span class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-danger/10 text-danger">
                        🩸 {{ $patient->groupe_sanguin }}
                    </span>
                @endif
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-ink-muted">Consultations</span>
                    <span class="font-semibold text-ink">{{ $patient->consultations->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ink-muted">Médecin traitant</span>
                    <span class="font-semibold text-ink">{{ $patient->medecinTraitant?->name ?? '—' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ink-muted">Inscrit le</span>
                    <span class="font-semibold text-ink">{{ $patient->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </x-card>

        <x-card title="Actions rapides">
            <div class="space-y-2">
                <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}"
                   class="btn-outline w-full justify-center">
                    📅 Prendre RDV
                </a>
                @if(auth()->user()->isMedecin())
                    <a href="{{ route('consultations.create', ['patient_id' => $patient->id]) }}"
                       class="btn-primary w-full justify-center">
                        🩺 Nouvelle consultation
                    </a>
                @endif
                <form method="POST" action="{{ route('patients.archive', $patient) }}"
                      data-confirm="Confirmer l'archivage du patient {{ $patient->nom_complet }} ?">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-ghost w-full justify-center text-warning hover:bg-warning/10">
                        📦 Archiver le patient
                    </button>
                </form>
            </div>
        </x-card>
    </div>
</div>
@endif

{{-- Tab: Historique --}}
@if($tab === 'historique')
<x-card title="Historique des consultations">
    @if($patient->consultations->isEmpty())
        <div class="text-center py-10 text-ink-muted">
            <svg class="w-10 h-10 mx-auto mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="font-medium">Aucune consultation enregistrée</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Date</th>
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Motif</th>
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Médecin</th>
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Diagnostic (résumé)</th>
                        <th class="pb-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($patient->consultations->sortByDesc('date') as $consultation)
                        <tr class="hover:bg-surface/60 transition-colors">
                            <td class="py-3 font-mono text-xs text-ink-muted">
                                {{ $consultation->date->format('d/m/Y') }}
                            </td>
                            <td class="py-3 font-medium text-ink">{{ $consultation->motif_principal }}</td>
                            <td class="py-3 text-ink-muted">Dr. {{ $consultation->medecin->name }}</td>
                            <td class="py-3 text-ink-muted text-xs max-w-xs truncate">
                                {{ Str::limit($consultation->diagnostic, 80) ?? '—' }}
                            </td>
                            <td class="py-3">
                                @if(auth()->user()->isMedecin())
                                    <a href="{{ route('consultations.show', $consultation) }}"
                                       class="text-xs text-primary hover:underline font-medium">
                                        Voir →
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-card>
@endif

{{-- Tab: Documents --}}
@if($tab === 'documents')
<x-card title="Documents médicaux">
    @if($patient->documents->isEmpty())
        <div class="text-center py-10 text-ink-muted">
            <svg class="w-10 h-10 mx-auto mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <p class="font-medium">Aucun document généré</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($patient->documents->sortByDesc('created_at') as $doc)
                <div class="p-4 border border-gray-100 rounded-xl hover:border-primary/30 hover:bg-primary-light/30 transition-colors">
                    <div class="flex items-start gap-3">
                        <span class="text-2xl">{{ $doc->type_icon }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-ink text-sm">{{ $doc->type_label }}</p>
                            <p class="text-xs text-ink-muted">{{ $doc->created_at->format('d/m/Y') }}</p>
                            <p class="text-xs text-ink-muted truncate">{{ $doc->nom_fichier }}</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('documents.generate', [$doc->consultation_id, $doc->type]) }}"
                           target="_blank"
                           class="btn-outline w-full justify-center text-xs py-2">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Télécharger
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-card>
@endif

@endsection
