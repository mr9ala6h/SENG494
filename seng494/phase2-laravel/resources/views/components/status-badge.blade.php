{{-- Usage: <x-status-badge :status="$appointment->status" /> --}}
@props(['status'])

@php
    $colors = [
        'scheduled' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800',
    ][$status] ?? 'bg-gray-100 text-gray-800';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {$colors}"]) }}>
    {{ ucfirst($status) }}
</span>
