@extends('layouts.app')

@section('title', 'Paramètres réseau')
@section('page-title', 'Paramètres réseau')
@section('page-subtitle', 'Configuration de la connexion LAN')

@section('content')
<div class="max-w-3xl">

    {{-- Current Configuration --}}
    <div class="card mb-6">
        <h2 class="text-lg font-semibold text-ink mb-4">⚙️ Configuration actuelle</h2>

        <div class="space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                <div>
                    <p class="text-sm font-medium text-ink">Mode de fonctionnement</p>
                    <p class="text-xs text-ink-muted">Détermine si ce PC est le serveur ou un client</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $networkInfo['mode'] === 'Serveur' ? 'bg-accent/10 text-accent' : 'bg-primary-light text-primary' }}">
                    {{ $networkInfo['mode'] }}
                </span>
            </div>

            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                <div>
                    <p class="text-sm font-medium text-ink">Adresse IP locale</p>
                    <p class="text-xs text-ink-muted">Adresse détectée automatiquement</p>
                </div>
                <code class="text-sm font-mono text-primary bg-primary-light px-3 py-1 rounded-lg">
                    {{ $networkInfo['local_ip'] ?? 'Non détectée' }}
                </code>
            </div>

            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                <div>
                    <p class="text-sm font-medium text-ink">Port du serveur</p>
                    <p class="text-xs text-ink-muted">Port utilisé pour la communication</p>
                </div>
                <code class="text-sm font-mono text-primary bg-primary-light px-3 py-1 rounded-lg">
                    {{ $networkInfo['port'] }}
                </code>
            </div>

            <div class="flex justify-between items-center py-3">
                <div>
                    <p class="text-sm font-medium text-ink">Nom de la machine</p>
                    <p class="text-xs text-ink-muted">Nom réseau de ce PC</p>
                </div>
                <code class="text-sm font-mono text-ink bg-surface px-3 py-1 rounded-lg">
                    {{ $networkInfo['hostname'] }}
                </code>
            </div>
        </div>
    </div>

    {{-- Test Connection --}}
    <div class="card mb-6">
        <h2 class="text-lg font-semibold text-ink mb-4">🔌 Tester une connexion</h2>
        <p class="text-sm text-ink-muted mb-4">
            Entrez l'adresse IP d'un autre PC du cabinet pour vérifier la connectivité.
        </p>

        <div class="flex gap-3">
            <input type="text"
                   id="test-ip"
                   class="form-input flex-1"
                   placeholder="Ex: 192.168.1.100"
                   pattern="\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}">
            <button onclick="testConnection()" class="btn-primary" id="test-btn">
                Tester
            </button>
        </div>
        <div id="test-result" class="mt-3 hidden">
            <div class="flex items-center gap-2 p-3 rounded-xl text-sm" id="test-result-content">
            </div>
        </div>
    </div>

    {{-- Instructions --}}
    <div class="card">
        <h2 class="text-lg font-semibold text-ink mb-4">📋 Guide de configuration</h2>

        <div class="space-y-4 text-sm text-ink">
            <div class="flex gap-3">
                <div class="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs flex-shrink-0">1</div>
                <div>
                    <p class="font-medium">Choisir le PC serveur</p>
                    <p class="text-ink-muted">Le PC principal du cabinet (celui qui reste toujours allumé) doit être configuré en mode <strong>Serveur</strong>.</p>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs flex-shrink-0">2</div>
                <div>
                    <p class="font-medium">Connecter au même réseau</p>
                    <p class="text-ink-muted">Tous les PC doivent être connectés au <strong>même routeur Wi-Fi ou câble Ethernet</strong>.</p>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs flex-shrink-0">3</div>
                <div>
                    <p class="font-medium">Installer l'application client</p>
                    <p class="text-ink-muted">Sur les autres PC, installez EasyClinique en mode <strong>Client</strong> et entrez l'adresse IP du serveur.</p>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="w-7 h-7 rounded-full bg-accent text-white flex items-center justify-center font-bold text-xs flex-shrink-0">✓</div>
                <div>
                    <p class="font-medium">Prêt !</p>
                    <p class="text-ink-muted">Les données saisies par les infirmières apparaîtront instantanément sur l'écran du médecin.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function testConnection() {
        const ip = document.getElementById('test-ip').value.trim();
        if (!ip) return;

        const btn = document.getElementById('test-btn');
        const result = document.getElementById('test-result');
        const content = document.getElementById('test-result-content');

        btn.textContent = 'Test en cours...';
        btn.disabled = true;

        fetch('/lan/test-connection', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
            },
            body: JSON.stringify({ ip })
        })
        .then(r => r.json())
        .then(data => {
            result.classList.remove('hidden');
            if (data.reachable) {
                content.className = 'flex items-center gap-2 p-3 rounded-xl text-sm bg-accent/10 text-accent';
                content.innerHTML = '✅ <strong>' + ip + '</strong> est accessible sur le réseau.';
            } else {
                content.className = 'flex items-center gap-2 p-3 rounded-xl text-sm bg-danger/10 text-danger';
                content.innerHTML = '❌ <strong>' + ip + '</strong> n\'est pas accessible. Vérifiez que le PC est allumé et connecté au même réseau.';
            }
        })
        .catch(() => {
            result.classList.remove('hidden');
            content.className = 'flex items-center gap-2 p-3 rounded-xl text-sm bg-danger/10 text-danger';
            content.innerHTML = '❌ Erreur lors du test de connexion.';
        })
        .finally(() => {
            btn.textContent = 'Tester';
            btn.disabled = false;
        });
    }
</script>
@endpush
