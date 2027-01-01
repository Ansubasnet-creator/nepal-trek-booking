@props(['region'])

{{-- Small mountain picture for a region. There are 3 pictures, and the region's id picks one --}}
@php
    $pictures = [
        ['sky' => '#DCEEF3', 'peaks' => 'M0 130 L55 75 L95 100 L160 35 L215 90 L260 60 L320 110 L400 70 V200 H0 Z'],
        ['sky' => '#FBE9DA', 'peaks' => 'M0 140 L70 105 L120 118 L215 22 L300 112 L345 88 L400 125 V200 H0 Z'],
        ['sky' => '#F6F0D2', 'peaks' => 'M0 35 L60 70 L120 110 L195 138 L270 105 L330 60 L400 25 V200 H0 Z'],
    ];
    $picture = $pictures[($region->id + 2) % 3];
@endphp

<svg viewBox="0 0 400 200" preserveAspectRatio="none" style="background: {{ $picture['sky'] }}" aria-hidden="true" {{ $attributes }}>
    <path d="{{ $picture['peaks'] }}" fill="#AFD3B6" />
    <path d="M0 150 Q110 105 220 145 Q310 178 400 130 V200 H0 Z" fill="#86B892" />
    <path d="M0 180 Q130 140 250 172 Q320 190 400 160 V200 H0 Z" fill="#5F9A70" />
</svg>
