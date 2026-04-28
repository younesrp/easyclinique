@props(['status'])

@php
$styles = [
    'en_attente' => 'bg-orange-100 text-warning',
    'confirme'   => 'bg-green-100 text-accent',
    'annule'     => 'bg-red-100 text-danger',
    'termine'    => 'bg-blue-100 text-primary',
];
$labels = [
    'en_attente' => 'En attente',
    'confirme'   => 'Confirmé',
    'annule'     => 'Annulé',
    'termine'    => 'Terminé',
];
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $styles[$status] ?? 'bg-gray-100 text-gray-600' }}">
    {{ $labels[$status] ?? $status }}
</span>
