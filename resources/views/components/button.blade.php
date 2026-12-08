@props([
    'variant' => 'primary',
    'heartbeat' => false,
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'min-h-11 inline-flex items-center justify-center gap-2 px-5 rounded-xl text-sm font-medium rm-transition rm-btn';
    $variants = [
        'primary' => 'bg-[#D32F2F] hover:bg-[#B71C1C] text-white',
        'accent' => 'bg-[#FBC02D] hover:bg-[#F9A825] text-[#1E293B]',
        'secondary' => 'border border-slate-900/15 bg-white hover:bg-slate-50 text-[#1E293B]',
        'ghost' => 'text-slate-700 hover:bg-slate-100',
    ];
    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ($heartbeat ? ' rm-heartbeat' : '');
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
