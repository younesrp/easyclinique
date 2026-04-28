@props(['id', 'title', 'size' => 'max-w-lg'])

<div id="{{ $id }}"
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4"
     role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">

    {{-- Overlay --}}
    <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm"
         onclick="closeModal('{{ $id }}')"></div>

    {{-- Box --}}
    <div class="relative bg-white rounded-2xl shadow-modal w-full {{ $size }} z-10">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <h2 id="{{ $id }}-title" class="text-lg font-semibold text-ink">{{ $title }}</h2>
            <button onclick="closeModal('{{ $id }}')"
                    class="p-1.5 text-ink-muted hover:text-ink hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>
