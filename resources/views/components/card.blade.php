@props(['title' => null, 'action' => null, 'footer' => null])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl shadow-card p-6']) }}>
    @if($title)
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-semibold text-ink text-base">{{ $title }}</h3>
            @if($action)
                {{ $action }}
            @endif
        </div>
    @endif
    {{ $slot }}
    @if($footer)
        <div class="mt-4 pt-4 border-t border-gray-100">{{ $footer }}</div>
    @endif
</div>
