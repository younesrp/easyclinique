<div>
    {{-- Search bar --}}
    <div class="mb-6 flex items-center gap-4">
        <div class="flex-1 relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-ink-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                wire:model.live.debounce.300ms="search"
                type="text"
                placeholder="Rechercher par nom, CIN, téléphone..."
                class="form-input pl-10"
                id="patient-search"
            />
        </div>
        <a href="{{ route('patients.create') }}" class="btn-primary whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau patient
        </a>
    </div>

    {{-- Loading indicator --}}
    <div wire:loading class="mb-3">
        <div class="flex items-center gap-2 text-sm text-ink-muted">
            <svg class="animate-spin w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Recherche en cours...
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto rounded-2xl border border-gray-100">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-surface border-b border-gray-100">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Patient</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">CIN</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Téléphone</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Gr. sanguin</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Âge</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-ink-muted uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($patients as $patient)
                    <tr class="hover:bg-surface/60 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-primary-light flex items-center justify-center text-primary font-bold text-sm flex-shrink-0">
                                    {{ $patient->initiales }}
                                </div>
                                <div>
                                    <p class="font-medium text-ink">{{ $patient->nom_complet }}</p>
                                    <p class="text-xs text-ink-muted capitalize">{{ $patient->sexe === 'M' ? 'Homme' : ($patient->sexe === 'F' ? 'Femme' : 'Autre') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-ink-muted font-mono text-xs">{{ $patient->cin ?? '—' }}</td>
                        <td class="px-4 py-3 text-ink-muted">{{ $patient->telephone ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if($patient->groupe_sanguin)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-danger/10 text-danger">
                                    {{ $patient->groupe_sanguin }}
                                </span>
                            @else
                                <span class="text-ink-muted">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-ink-muted">{{ $patient->age ? $patient->age . ' ans' : '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('patients.show', $patient) }}"
                                   class="btn-ghost px-3 py-1.5 text-xs">
                                    Voir
                                </a>
                                <a href="{{ route('patients.edit', $patient) }}"
                                   class="btn-outline px-3 py-1.5 text-xs">
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('patients.archive', $patient) }}"
                                      data-confirm="Confirmer l'archivage du patient {{ $patient->nom_complet }} ?">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-ghost px-3 py-1.5 text-xs text-warning hover:bg-warning/10">
                                        Archiver
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-3 text-ink-muted">
                                <svg class="w-10 h-10 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <p class="font-medium">Aucun patient trouvé</p>
                                @if($search)
                                    <p class="text-xs">Aucun résultat pour "{{ $search }}"</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($patients->hasPages())
        <div class="mt-4">
            {{ $patients->links() }}
        </div>
    @endif
</div>
