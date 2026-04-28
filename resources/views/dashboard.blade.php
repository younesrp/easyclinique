@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Bienvenue, ' . auth()->user()->name)

@section('header-action')
    <a href="{{ route('appointments.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nouveau RDV
    </a>
@endsection

@section('content')

{{-- Row 1 — Stat Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

    <x-stat-card
        label="Patients actifs"
        :value="number_format($totalPatients)"
        color="bg-primary-light"
        :trend="$patientTrend"
        icon='<svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'
    />

    <x-stat-card
        label="RDV aujourd'hui"
        :value="number_format($appointmentsToday)"
        color="bg-accent/10"
        icon='<svg class="w-6 h-6 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>'
    />

    <x-stat-card
        label="Consultations ce mois"
        :value="number_format($consultationsThisMonth)"
        color="bg-warning/10"
        :trend="$consultationTrend"
        icon='<svg class="w-6 h-6 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>'
    />

    <x-stat-card
        label="Nouveaux patients"
        :value="number_format($newPatientsThisMonth)"
        color="bg-danger/10"
        icon='<svg class="w-6 h-6 text-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>'
    />

</div>

{{-- Row 2 — Chart + RDV du jour --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">

    {{-- Chart évolution consultations --}}
    

    {{-- RDV du jour --}}
    <div>
        <x-card title="Rendez-vous du jour">
            @if($todayAppointments->isEmpty())
                <div class="flex flex-col items-center justify-center py-8 text-ink-muted">
                    <svg class="w-10 h-10 opacity-30 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-sm">Aucun rendez-vous aujourd'hui</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($todayAppointments as $rdv)
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-surface hover:bg-gray-50 transition-colors">
                            <div class="text-center min-w-[48px]">
                                <p class="text-sm font-bold text-ink font-mono">
                                    {{ $rdv->date_heure->format('H:i') }}
                                </p>
                                <p class="text-xs text-ink-muted">{{ $rdv->duree_minutes }}min</p>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-ink truncate">
                                    {{ $rdv->patient->nom_complet }}
                                </p>
                                <p class="text-xs text-ink-muted truncate">{{ $rdv->motif }}</p>
                            </div>
                            <div class="flex flex-col items-end gap-1.5">
                                <x-badge :status="$rdv->statut" />
                                @if(auth()->user()->isMedecin())
                                    <a href="{{ route('consultations.create', ['appointment_id' => $rdv->id]) }}"
                                       class="text-xs text-primary hover:underline font-medium">
                                        Démarrer →
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('appointments.index') }}" class="text-sm text-primary hover:underline font-medium">
                        Voir tous les rendez-vous →
                    </a>
                </div>
            @endif
        </x-card>
    </div>
</div>

{{-- Row 3 — Derniers patients --}}
<x-card title="Derniers patients enregistrés">
    <x-slot name="action">
        <a href="{{ route('patients.index') }}" class="text-sm text-primary hover:underline font-medium">
            Voir tous →
        </a>
    </x-slot>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Patient</th>
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">CIN</th>
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Téléphone</th>
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Gr. sanguin</th>
                    <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Inscrit le</th>
                    <th class="pb-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($recentPatients as $patient)
                    <tr class="hover:bg-surface/60 transition-colors">
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary-light flex items-center justify-center text-primary font-bold text-xs flex-shrink-0">
                                    {{ $patient->initiales }}
                                </div>
                                <span class="font-medium text-ink">{{ $patient->nom_complet }}</span>
                            </div>
                        </td>
                        <td class="py-3 text-ink-muted font-mono text-xs">{{ $patient->cin ?? '—' }}</td>
                        <td class="py-3 text-ink-muted">{{ $patient->telephone ?? '—' }}</td>
                        <td class="py-3">
                            @if($patient->groupe_sanguin)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-danger/10 text-danger">
                                    {{ $patient->groupe_sanguin }}
                                </span>
                            @else
                                <span class="text-ink-muted">—</span>
                            @endif
                        </td>
                        <td class="py-3 text-ink-muted text-xs">{{ $patient->created_at->format('d/m/Y') }}</td>
                        <td class="py-3">
                            <a href="{{ route('patients.show', $patient) }}"
                               class="text-xs text-primary hover:underline font-medium">
                                Voir →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-ink-muted text-sm">
                            Aucun patient enregistré.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const monthlyData = @json($monthlyData);
    const labels = monthlyData.map(d => d.label);
    const counts = monthlyData.map(d => d.count);

    const ctx = document.getElementById('consultationsChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Consultations',
                    data: counts,
                    borderColor: '#1A6B8A',
                    backgroundColor: 'rgba(26, 107, 138, 0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#1A6B8A',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#172B4D',
                        titleColor: '#fff',
                        bodyColor: 'rgba(255,255,255,0.8)',
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: ctx => `${ctx.parsed.y} consultation(s)`,
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#6B7A99', font: { size: 12 } }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#6B7A99',
                            stepSize: 1,
                            font: { size: 12 }
                        },
                        grid: { color: 'rgba(107, 122, 153, 0.08)' }
                    }
                }
            }
        });
    }
</script>
@endpush
