@extends('layouts.app')

@section('title', 'Consultations')
@section('page-title', 'Consultations cliniques')
@section('page-subtitle', 'Historique de toutes les consultations')

@section('header-action')
    <a href="{{ route('consultations.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nouvelle consultation
    </a>
@endsection

@section('content')
<x-card>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Date</th>
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Patient</th>
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Motif</th>
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Médecin</th>
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Diagnostic</th>
                    <th class="pb-3 text-right text-xs font-semibold text-ink-muted uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($consultations as $consultation)
                    <tr class="hover:bg-surface/60 transition-colors">
                        <td class="py-3 font-mono text-xs text-ink-muted">{{ $consultation->date->format('d/m/Y') }}</td>
                        <td class="py-3">
                            <a href="{{ route('patients.show', $consultation->patient) }}" class="font-medium text-ink hover:text-primary">
                                {{ $consultation->patient->nom_complet }}
                            </a>
                        </td>
                        <td class="py-3 text-ink-muted max-w-[180px] truncate">{{ $consultation->motif_principal }}</td>
                        <td class="py-3 text-ink-muted">Dr. {{ $consultation->medecin->name }}</td>
                        <td class="py-3 text-ink-muted text-xs max-w-[200px] truncate">
                            {{ Str::limit($consultation->diagnostic, 60) ?? '—' }}
                        </td>
                        <td class="py-3 text-right">
                            <a href="{{ route('consultations.show', $consultation) }}" class="btn-ghost px-3 py-1.5 text-xs">
                                Voir →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-ink-muted">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-10 h-10 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="font-medium">Aucune consultation enregistrée</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($consultations->hasPages())
        <div class="mt-4">{{ $consultations->links() }}</div>
    @endif
</x-card>
@endsection
