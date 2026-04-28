@extends('layouts.app')

@section('title', 'Rendez-vous')
@section('page-title', 'Rendez-vous')
@section('page-subtitle', 'Calendrier et liste des consultations planifiées')

@section('header-action')
    <div class="flex items-center gap-2">
        {{-- Switcher vue --}}
        <div class="flex bg-surface rounded-xl border border-gray-200 p-1">
            <a href="{{ request()->fullUrlWithQuery(['view' => 'calendar']) }}"
               class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors
                      {{ $view === 'calendar' ? 'bg-white text-ink shadow-sm' : 'text-ink-muted hover:text-ink' }}">
                📅 Calendrier
            </a>
            <a href="{{ request()->fullUrlWithQuery(['view' => 'list']) }}"
               class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors
                      {{ $view === 'list' ? 'bg-white text-ink shadow-sm' : 'text-ink-muted hover:text-ink' }}">
                📋 Liste
            </a>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau RDV
        </a>
    </div>
@endsection

@section('content')

{{-- ===== VUE CALENDRIER ===== --}}
@if($view === 'calendar')
<div class="grid grid-cols-1 xl:grid-cols-4 gap-5">
    {{-- Calendar --}}
    <div class="xl:col-span-3">
        <x-card>
            <div id="calendar" class="min-h-[600px]"></div>
        </x-card>
    </div>

    {{-- Légende + RDV du jour --}}
    <div class="space-y-5">
        <x-card title="Légende">
            <div class="space-y-2 text-sm">
                @foreach(['en_attente' => ['🟠', 'En attente'], 'confirme' => ['🟢', 'Confirmé'], 'annule' => ['🔴', 'Annulé'], 'termine' => ['🔵', 'Terminé']] as $s => $info)
                    <div class="flex items-center gap-2">
                        <span>{{ $info[0] }}</span>
                        <span class="text-ink-muted">{{ $info[1] }}</span>
                    </div>
                @endforeach
            </div>
        </x-card>
        <x-card title="Actions rapides">
            <a href="{{ route('appointments.create') }}" class="btn-primary w-full justify-center">
                + Nouveau rendez-vous
            </a>
        </x-card>
    </div>
</div>

{{-- Modal détail RDV (FullCalendar event click) --}}
<x-modal id="modal-event-detail" title="Détail du rendez-vous">
    <div id="modal-event-content" class="space-y-4 text-sm">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Patient</p>
                <p id="ev-patient" class="font-semibold text-ink"></p>
            </div>
            <div>
                <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Statut</p>
                <div id="ev-statut"></div>
            </div>
            <div>
                <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Date & Heure</p>
                <p id="ev-date" class="font-medium text-ink"></p>
            </div>
            <div>
                <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Durée</p>
                <p id="ev-duree" class="font-medium text-ink"></p>
            </div>
        </div>
        <div>
            <p class="text-xs text-ink-muted uppercase tracking-wider mb-1">Motif</p>
            <p id="ev-motif" class="font-medium text-ink"></p>
        </div>
    </div>
</x-modal>

{{-- Modal création rapide --}}
<x-modal id="modal-create-appointment" title="Nouveau rendez-vous">
    <form method="POST" action="{{ route('appointments.store') }}" class="space-y-4">
        @csrf
        <div class="space-y-1">
            <label class="block text-sm font-medium text-ink-muted">Patient <span class="text-danger">*</span></label>
            <select name="patient_id" class="form-input" required>
                <option value="">— Sélectionner un patient —</option>
                @foreach($patients as $p)
                    <option value="{{ $p->id }}">{{ $p->nom_complet }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1">
            <label class="block text-sm font-medium text-ink-muted">Médecin <span class="text-danger">*</span></label>
            <select name="user_id" class="form-input" required>
                @foreach($medecins as $med)
                    <option value="{{ $med->id }}" {{ auth()->id() == $med->id ? 'selected' : '' }}>Dr. {{ $med->name }}</option>
                @endforeach
            </select>
        </div>
        <x-form-input name="date_heure" label="Date et heure" type="datetime-local" id="modal-date-heure" :required="true"/>
        <x-form-input name="motif" label="Motif" placeholder="Raison de la consultation..." :required="true"/>
        <div class="space-y-1">
            <label class="block text-sm font-medium text-ink-muted">Durée</label>
            <select name="duree_minutes" class="form-input">
                @foreach([15, 20, 30, 45, 60] as $d)
                    <option value="{{ $d }}" {{ $d === 30 ? 'selected' : '' }}>{{ $d }} minutes</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <x-btn type="submit" variant="primary" class="flex-1 justify-center">Créer</x-btn>
            <x-btn type="button" variant="ghost" onclick="closeModal('modal-create-appointment')">Annuler</x-btn>
        </div>
    </form>
</x-modal>
@endif

{{-- ===== VUE LISTE ===== --}}
@if($view === 'list')
<div class="space-y-5">
    {{-- Filtres --}}
    <form method="GET" action="{{ route('appointments.index') }}" class="card flex flex-wrap items-end gap-4">
        <input type="hidden" name="view" value="list">
        <div class="space-y-1">
            <label class="block text-xs font-medium text-ink-muted">Statut</label>
            <select name="statut" class="form-input w-40">
                <option value="">Tous</option>
                @foreach(['en_attente' => 'En attente', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'] as $k => $v)
                    <option value="{{ $k }}" {{ request('statut') === $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1">
            <label class="block text-xs font-medium text-ink-muted">Date</label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-input w-40">
        </div>
        <x-btn type="submit" variant="outline">Filtrer</x-btn>
        <a href="{{ route('appointments.index', ['view' => 'list']) }}" class="btn-ghost">Réinitialiser</a>
    </form>

    {{-- Table --}}
    <x-card>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Patient</th>
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Date & Heure</th>
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Motif</th>
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Durée</th>
                        <th class="pb-3 text-left text-xs font-semibold text-ink-muted uppercase tracking-wider">Statut</th>
                        <th class="pb-3 text-right text-xs font-semibold text-ink-muted uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($appointments as $rdv)
                        <tr class="hover:bg-surface/60 transition-colors">
                            <td class="py-3">
                                <a href="{{ route('patients.show', $rdv->patient) }}" class="font-medium text-ink hover:text-primary">
                                    {{ $rdv->patient->nom_complet }}
                                </a>
                            </td>
                            <td class="py-3 font-mono text-xs text-ink-muted">
                                {{ $rdv->date_heure->format('d/m/Y') }}<br>
                                <span class="text-ink font-semibold">{{ $rdv->date_heure->format('H:i') }}</span>
                            </td>
                            <td class="py-3 text-ink-muted max-w-[200px] truncate">{{ $rdv->motif }}</td>
                            <td class="py-3 text-ink-muted">{{ $rdv->duree_minutes }}min</td>
                            <td class="py-3"><x-badge :status="$rdv->statut" /></td>
                            <td class="py-3">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Changer statut --}}
                                    <form method="POST" action="{{ route('appointments.status', $rdv) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <select name="statut" onchange="this.form.submit()"
                                                class="text-xs border border-gray-200 rounded-lg px-2 py-1 text-ink-muted focus:outline-none focus:ring-1 focus:ring-primary">
                                            @foreach(['en_attente' => 'En attente', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'] as $k => $v)
                                                <option value="{{ $k }}" {{ $rdv->statut === $k ? 'selected' : '' }}>{{ $v }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                    @if(auth()->user()->isMedecin() && $rdv->statut !== 'annule')
                                        <a href="{{ route('consultations.create', ['appointment_id' => $rdv->id]) }}"
                                           class="btn-primary px-3 py-1.5 text-xs">
                                            Démarrer
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('appointments.destroy', $rdv) }}"
                                          data-confirm="Supprimer ce rendez-vous ?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-ghost px-3 py-1.5 text-xs text-danger hover:bg-danger/10">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-ink-muted">
                                Aucun rendez-vous trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($appointments->hasPages())
            <div class="mt-4">{{ $appointments->links() }}</div>
        @endif
    </x-card>
</div>
@endif

@endsection

@if($view === 'calendar')
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        buttonText: { today: "Aujourd'hui", month: 'Mois', week: 'Semaine', day: 'Jour' },
        height: 'auto',
        themeSystem: 'standard',
        eventSources: [{
            url: '{{ route("appointments.json") }}',
            method: 'GET',
            extraParams: function() {
                const view = calendar.getDate();
                return {
                    month: view.getMonth() + 1,
                    year: view.getFullYear(),
                };
            },
        }],
        eventClick: function(info) {
            const props = info.event.extendedProps;
            document.getElementById('ev-patient').textContent = props.patient || info.event.title;
            document.getElementById('ev-motif').textContent = props.motif || '—';
            document.getElementById('ev-date').textContent = info.event.start.toLocaleString('fr-FR', {
                dateStyle: 'long', timeStyle: 'short'
            });
            document.getElementById('ev-duree').textContent = (props.duree || 30) + ' minutes';
            const statutBadges = {
                en_attente: '<span class="badge-en_attente">En attente</span>',
                confirme:   '<span class="badge-confirme">Confirmé</span>',
                annule:     '<span class="badge-annule">Annulé</span>',
                termine:    '<span class="badge-termine">Terminé</span>',
            };
            document.getElementById('ev-statut').innerHTML = statutBadges[props.statut] || props.statut;
            openModal('modal-event-detail');
        },
        dateClick: function(info) {
            window.handleCalendarDateClick(info.dateStr);
        },
        eventDidMount: function(info) {
            info.el.style.cursor = 'pointer';
        }
    });
    calendar.render();
});
</script>
@endpush
@endif
