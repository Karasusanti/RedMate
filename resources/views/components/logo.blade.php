@props(['size' => 'md'])

@php
    $textClass = match($size) {
        'lg' => 'text-2xl',
        'sm' => 'text-base',
        default => 'text-xl',
    };
    $svgSize = match($size) {
        'lg' => 'w-[18px] h-[22px]',
        'sm' => 'w-[13px] h-[16px]',
        default => 'w-[15px] h-[19px]',
    };
@endphp

<span class="inline-flex items-baseline font-display font-semibold tracking-tight text-[#1E293B] select-none {{ $textClass }}">
    <span>RedM</span><svg class="inline-block {{ $svgSize }} mx-[0.5px] translate-y-[1.5px]" viewBox="0 0 20 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
        {{-- Kepala siluet manusia sekaligus aksen huruf a --}}
        <circle cx="10" cy="4.2" r="2.6" fill="#D32F2F"/>
        {{-- Lengkung bahu dan kaki membentuk huruf 'a' yang terbaca jelas tanpa perisai --}}
        <path d="M5.2 10.2C6.4 8.6 8.3 8 10.4 8C13.6 8 15.5 9.8 15.5 13V19.5M15.5 13.8C14.1 12.9 12.1 12.6 10.1 12.8C7.1 13.1 5 14.7 5 16.8C5 18.7 6.8 20 9.4 20C12 20 14.1 18.7 15.5 16.8" stroke="#D32F2F" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg><span>te</span>
</span>
