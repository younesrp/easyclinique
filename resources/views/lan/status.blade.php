@extends('layouts.app')

@section('title', 'État du réseau')
@section('page-title', 'État du réseau local')
@section('page-subtitle', 'Supervision de la connexion LAN du cabinet')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    {{-- Mode --}}
    <div class="card">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl {{ $networkInfo['mode'] === 'Serveur' ? 'bg-accent/10 text-accent' : 'bg-primary-light text-primary' }} flex items-center justify-center">
                @if($networkInfo['mode'] === 'Serveur')
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
                </svg>
                @else
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                @endif
            </div>
            <div>
                <p class="text-xs text-ink-muted">Mode</p>
                <p class="text-lg font-bold text-ink">{{ $networkInfo['mode'] }}</p>
            </div>
        </div>
    </div>

    {{-- IP Address --}}
    <div class="card">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl bg-primary-light text-primary flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-ink-muted">Adresse IP</p>
                <p class="text-lg font-bold text-ink font-mono">{{ $networkInfo['local_ip'] ?? 'Non détectée' }}</p>
            </div>
        </div>
    </div>

    {{-- Port --}}
    <div class="card">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl bg-warning/10 text-warning flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-ink-muted">Port</p>
                <p class="text-lg font-bold text-ink font-mono">{{ $networkInfo['port'] }}</p>
            </div>
        </div>
    </div>

    {{-- Status --}}
    <div class="card">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl {{ $networkInfo['is_reachable'] ? 'bg-accent/10 text-accent' : 'bg-danger/10 text-danger' }} flex items-center justify-center">
                @if($networkInfo['is_reachable'])
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                @else
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                @endif
            </div>
            <div>
                <p class="text-xs text-ink-muted">État</p>
                <p class="text-lg font-bold {{ $networkInfo['is_reachable'] ? 'text-accent' : 'text-danger' }}">
                    {{ $networkInfo['is_reachable'] ? 'Connecté' : 'Déconnecté' }}
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Connection Info Card --}}
<div class="card mb-6">
    <h2 class="text-lg font-semibold text-ink mb-4">
        @if($networkInfo['mode'] === 'Serveur')
            🖥️ Informations pour connecter les autres PC
        @else
            💻 Connexion au serveur
        @endif
    </h2>

    @if($networkInfo['mode'] === 'Serveur')
    <div class="bg-primary-light rounded-xl p-5">
        <p class="text-sm text-ink mb-3">
            Partagez cette adresse avec les autres PC du cabinet pour qu'ils puissent se connecter :
        </p>
        <div class="flex items-center gap-3 bg-white rounded-xl px-4 py-3 border border-primary/20">
            <code class="text-lg font-mono font-bold text-primary flex-1" id="server-url">
                {{ $networkInfo['server_url'] }}
            </code>
            <button onclick="copyUrl()" class="btn-primary text-xs" id="copy-btn">
                📋 Copier
            </button>
        </div>
        <p class="text-xs text-ink-muted mt-3">
            💡 Les autres PC doivent être connectés au <strong>même réseau Wi-Fi/routeur</strong> que ce serveur.
        </p>
    </div>
    @else
    <div class="bg-primary-light rounded-xl p-5">
        <p class="text-sm text-ink mb-2">
            <strong>Serveur connecté :</strong>
            <code class="font-mono text-primary">{{ $networkInfo['server_url'] }}</code>
        </p>
        <p class="text-sm text-ink">
            <strong>Nom de la machine :</strong> {{ $networkInfo['hostname'] }}
        </p>
    </div>
    @endif
</div>

{{-- Real-time Sync Status --}}
<div class="card" id="sync-status">
    <h2 class="text-lg font-semibold text-ink mb-4">🔄 Synchronisation en temps réel</h2>

    <div class="flex items-center gap-3 mb-4">
        <div class="w-3 h-3 rounded-full bg-accent animate-pulse" id="sync-indicator"></div>
        <span class="text-sm text-ink" id="sync-text">Synchronisation active</span>
        <span class="text-xs text-ink-muted ml-auto" id="last-sync">—</span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4" id="sync-counters">
        <div class="bg-surface rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-primary" id="sync-patients">—</p>
            <p class="text-xs text-ink-muted">Patients mis à jour</p>
        </div>
        <div class="bg-surface rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-primary" id="sync-appointments">—</p>
            <p class="text-xs text-ink-muted">Rendez-vous mis à jour</p>
        </div>
        <div class="bg-surface rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-primary" id="sync-consultations">—</p>
            <p class="text-xs text-ink-muted">Consultations mises à jour</p>
        </div>
        <div class="bg-surface rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-primary" id="sync-vitals">—</p>
            <p class="text-xs text-ink-muted">Constantes mises à jour</p>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function copyUrl() {
        const url = document.getElementById('server-url').textContent.trim();
        navigator.clipboard.writeText(url).then(() => {
            const btn = document.getElementById('copy-btn');
            btn.textContent = '✅ Copié !';
            setTimeout(() => btn.textContent = '📋 Copier', 2000);
        });
    }

    // Poll for sync updates every 3 seconds
    let lastPollTime = new Date().toISOString();

    function pollForUpdates() {
        fetch(`/lan/poll?since=${encodeURIComponent(lastPollTime)}`)
            .then(r => r.json())
            .then(data => {
                lastPollTime = data.server_time;
                document.getElementById('last-sync').textContent =
                    'Dernière vérification : ' + new Date().toLocaleTimeString('fr-FR');

                document.getElementById('sync-patients').textContent = data.updates.patients;
                document.getElementById('sync-appointments').textContent = data.updates.appointments;
                document.getElementById('sync-consultations').textContent = data.updates.consultations;
                document.getElementById('sync-vitals').textContent = data.updates.vital_signs;

                if (data.has_updates) {
                    document.getElementById('sync-indicator').className = 'w-3 h-3 rounded-full bg-warning animate-pulse';
                    document.getElementById('sync-text').textContent = 'Nouvelles données détectées';

                    // Auto-refresh the page if there are significant updates
                    // This ensures the doctor sees nurse-entered data immediately
                    setTimeout(() => {
                        document.getElementById('sync-indicator').className = 'w-3 h-3 rounded-full bg-accent animate-pulse';
                        document.getElementById('sync-text').textContent = 'Synchronisation active';
                    }, 3000);
                }
            })
            .catch(() => {
                document.getElementById('sync-indicator').className = 'w-3 h-3 rounded-full bg-danger';
                document.getElementById('sync-text').textContent = 'Connexion perdue';
            });
    }

    setInterval(pollForUpdates, {{ config('lan.polling_interval', 3000) }});
    pollForUpdates();
</script>
@endpush
