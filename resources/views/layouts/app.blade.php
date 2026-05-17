<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EasyClinique - Gestion de cabinet médical">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EasyClinique') — EasyClinique</title>
    {{-- Fonts bundled locally for offline use. See public/fonts/ --}}
    <link href="{{ asset('fonts/dm-sans.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-surface font-sans text-ink h-full">
<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <aside id="sidebar"
           class="w-64 bg-sidebar flex-shrink-0 flex flex-col h-screen sticky top-0 overflow-y-auto transition-transform duration-300 z-30">

        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-white/10">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <span class="text-2xl">🏥</span>
                <span class="text-white font-bold text-xl tracking-tight">EasyClinique</span>
            </a>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-1">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Tableau de bord</span>
            </a>

            {{-- Patients --}}
            <a href="{{ route('patients.index') }}"
               class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Patients</span>
            </a>

            {{-- Rendez-vous --}}
            <a href="{{ route('appointments.index') }}"
               class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Rendez-vous</span>
            </a>

            {{-- Consultations (médecin/admin uniquement) --}}
            @if(auth()->user()->isMedecin())
            <a href="{{ route('consultations.index') }}"
               class="nav-link {{ request()->routeIs('consultations.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Consultations</span>
            </a>
            @endif

            {{-- Paramètres (médecin uniquement) --}}
            @if(auth()->user()->isMedecin())
            <a href="{{ route('settings.index') }}"
               class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Paramètres</span>
            </a>
            @endif

            {{-- Séparateur --}}
            <div class="pt-3 pb-2">
                <p class="px-4 text-xs font-semibold text-white/30 uppercase tracking-widest">Réseau</p>
            </div>

            {{-- Network Status --}}
            <a href="{{ route('lan.status') }}"
               class="nav-link {{ request()->routeIs('lan.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"/>
                </svg>
                <span>Réseau local</span>
                <span class="ml-auto w-2 h-2 rounded-full {{ config('lan.is_server') ? 'bg-accent' : 'bg-primary' }}" title="{{ config('lan.is_server') ? 'Serveur' : 'Client' }}"></span>
            </a>

        </nav>

        {{-- User card --}}
        <div class="px-4 py-4 border-t border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ auth()->user()->initiales }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="text-white/50 text-xs truncate capitalize">{{ auth()->user()->role }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-white/40 hover:text-danger transition-colors p-1"
                            title="Se déconnecter">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ===== ZONE PRINCIPALE ===== --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Header --}}
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-6 sticky top-0 z-10 shadow-sm">
            <div class="flex items-center gap-3">
                {{-- Mobile toggle --}}
                <button id="sidebar-toggle" class="lg:hidden text-ink-muted hover:text-ink">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h1 class="text-lg font-semibold text-ink">@yield('page-title', 'Tableau de bord')</h1>
                    @hasSection('page-subtitle')
                        <p class="text-xs text-ink-muted">@yield('page-subtitle')</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-ink-muted hidden md:block">
                    {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                </span>
                @yield('header-action')
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div data-toast
                 class="toast-enter fixed top-5 right-5 z-50 flex items-center gap-3 bg-white border-l-4 border-accent rounded-xl shadow-modal px-5 py-4 max-w-sm transition-all duration-300">
                <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-ink font-medium flex-1">{{ session('success') }}</p>
                <button onclick="this.closest('[data-toast]').remove()" class="text-ink-muted hover:text-ink ml-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div data-toast
                 class="toast-enter fixed top-5 right-5 z-50 flex items-center gap-3 bg-white border-l-4 border-danger rounded-xl shadow-modal px-5 py-4 max-w-sm transition-all duration-300">
                <svg class="w-5 h-5 text-danger flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-ink font-medium flex-1">{{ session('error') }}</p>
                <button onclick="this.closest('[data-toast]').remove()" class="text-ink-muted hover:text-ink ml-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        {{-- Main content --}}
        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            @yield('content')
        </main>

    </div>
</div>

@livewireScripts
@stack('scripts')

{{-- Real-time LAN sync: auto-refresh when data changes --}}
<script>
(function() {
    const POLL_INTERVAL = {{ config('lan.polling_interval', 3000) }};
    let lastCheck = new Date().toISOString();
    let consecutiveErrors = 0;

    function checkForUpdates() {
        fetch('/lan/poll?since=' + encodeURIComponent(lastCheck))
            .then(r => r.json())
            .then(data => {
                consecutiveErrors = 0;
                lastCheck = data.server_time;

                // If data changed, fire a custom event for Livewire/page refresh
                if (data.has_updates) {
                    // Dispatch event for Livewire components
                    if (window.Livewire) {
                        window.Livewire.dispatch('lan-data-updated', data.updates);
                    }

                    // Show a subtle notification
                    showSyncNotification(data.updates);
                }
            })
            .catch(() => {
                consecutiveErrors++;
                // If we can't reach the server for 10+ checks, show a warning
                if (consecutiveErrors > 10) {
                    showConnectionLost();
                }
            });
    }

    function showSyncNotification(updates) {
        const total = Object.values(updates).reduce((a, b) => a + b, 0);
        if (total === 0) return;

        // Check if notification already exists
        const existing = document.getElementById('lan-sync-notification');
        if (existing) existing.remove();

        const div = document.createElement('div');
        div.id = 'lan-sync-notification';
        div.className = 'fixed bottom-5 right-5 z-50 bg-white border-l-4 border-primary rounded-xl shadow-modal px-5 py-4 max-w-sm transition-all duration-300 cursor-pointer';
        div.innerHTML = '<div class="flex items-center gap-3">' +
            '<div class="w-8 h-8 rounded-full bg-primary-light text-primary flex items-center justify-center">🔄</div>' +
            '<div><p class="text-sm font-medium text-ink">Données mises à jour</p>' +
            '<p class="text-xs text-ink-muted">' + total + ' modification(s) reçue(s)</p></div></div>';
        div.onclick = function() {
            location.reload();
        };
        document.body.appendChild(div);

        // Auto-remove after 5 seconds
        setTimeout(() => div.remove(), 5000);
    }

    function showConnectionLost() {
        const existing = document.getElementById('lan-connection-lost');
        if (existing) return;

        const div = document.createElement('div');
        div.id = 'lan-connection-lost';
        div.className = 'fixed bottom-5 left-5 z-50 bg-white border-l-4 border-danger rounded-xl shadow-modal px-5 py-4 max-w-sm';
        div.innerHTML = '<div class="flex items-center gap-3">' +
            '<div class="w-8 h-8 rounded-full bg-danger/10 text-danger flex items-center justify-center">⚠️</div>' +
            '<div><p class="text-sm font-medium text-danger">Connexion perdue</p>' +
            '<p class="text-xs text-ink-muted">Impossible de joindre le serveur</p></div></div>';
        document.body.appendChild(div);
    }

    // Only poll if we're authenticated (check for sidebar presence)
    if (document.getElementById('sidebar')) {
        setInterval(checkForUpdates, POLL_INTERVAL);
        // First check after a short delay
        setTimeout(checkForUpdates, 1000);
    }
})();
</script>
</body>
</html>
