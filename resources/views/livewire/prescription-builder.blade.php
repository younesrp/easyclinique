<div>
    <div class="space-y-3" id="prescription-lines">
        @foreach($lignes as $index => $ligne)
            <div class="flex items-start gap-3 p-4 bg-surface rounded-xl border border-gray-100">
                <div class="flex-1 grid grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-ink-muted">Médicament</label>
                        <input
                            wire:model="lignes.{{ $index }}.medicament"
                            type="text"
                            name="prescriptions[{{ $index }}][medicament]"
                            placeholder="Nom du médicament..."
                            class="form-input text-sm"
                        />
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-ink-muted">Posologie</label>
                        <input
                            wire:model="lignes.{{ $index }}.posologie"
                            type="text"
                            name="prescriptions[{{ $index }}][posologie]"
                            placeholder="Ex: 1 cp matin et soir"
                            class="form-input text-sm"
                        />
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-ink-muted">Durée</label>
                        <input
                            wire:model="lignes.{{ $index }}.duree"
                            type="text"
                            name="prescriptions[{{ $index }}][duree]"
                            placeholder="Ex: 7 jours"
                            class="form-input text-sm"
                        />
                    </div>
                </div>
                <button
                    type="button"
                    wire:click="removeLigne({{ $index }})"
                    class="mt-6 p-2 text-danger hover:bg-danger/10 rounded-lg transition-colors flex-shrink-0"
                    title="Supprimer cette ligne"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endforeach
    </div>

    <button
        type="button"
        wire:click="addLigne"
        class="mt-3 btn-outline w-full justify-center"
    >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Ajouter un médicament
    </button>

    {{-- Hidden inputs for form submission (synced via wire:model) --}}
    @foreach($lignes as $index => $ligne)
        <input type="hidden" name="prescriptions[{{ $index }}][medicament]" value="{{ $ligne['medicament'] }}">
        <input type="hidden" name="prescriptions[{{ $index }}][posologie]" value="{{ $ligne['posologie'] }}">
        <input type="hidden" name="prescriptions[{{ $index }}][duree]" value="{{ $ligne['duree'] }}">
    @endforeach
</div>
