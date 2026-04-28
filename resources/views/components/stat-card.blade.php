@props(['label', 'value', 'icon', 'trend' => null, 'color' => 'bg-primary-light'])

<div class="bg-white rounded-2xl shadow-card p-6 flex items-center gap-4">
    <div class="w-12 h-12 rounded-xl {{ $color }} flex items-center justify-center flex-shrink-0">
        {!! $icon !!}
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-ink-muted text-sm">{{ $label }}</p>
        <p class="text-2xl font-bold text-ink font-mono">{{ $value }}</p>
        @if($trend)
            <p class="text-xs mt-0.5 {{ str_starts_with($trend, '+') ? 'text-accent' : 'text-danger' }}">
                {{ $trend }} ce mois
            </p>
        @endif
    </div>
</div>
