{{-- The mountain picture. Used on the homepage, the login pages and the dashboard --}}
@php
    $flagColours = ['#A9CBE3', '#FFFFFF', '#F2B5AC', '#6FB585', '#F8E3A3'];
    $trees = [[70, 452, 1.1], [112, 462, 0.8], [150, 456, 1.3], [905, 470, 0.9], [945, 462, 1.2], [1000, 458, 1.5], [1050, 455, 1], [1110, 440, 1.3]];
@endphp

<svg viewBox="0 0 1200 520" preserveAspectRatio="xMidYMax slice" aria-hidden="true" {{ $attributes }}>
    <circle cx="840" cy="130" r="58" fill="#FBE0C8" />

    {{-- Far mountains with snow --}}
    <path d="M0 330 L120 215 L190 265 L330 130 L450 250 L540 190 L690 60 L830 220 L910 170 L1040 280 L1120 225 L1200 290 V520 H0 Z" fill="#C5DFCB" />
    <path d="M330 130 L388 188 L360 180 L338 204 L312 178 L284 175 Z" fill="#FFFFFF" />
    <path d="M690 60 L760 140 L728 130 L700 162 L668 128 L622 119 Z" fill="#FFFFFF" />
    <path d="M910 170 L950 204 L926 200 L908 216 L880 189 Z" fill="#FFFFFF" />

    {{-- Hills, from back to front --}}
    <path d="M0 370 Q160 270 340 345 T700 325 Q860 240 1200 340 V520 H0 Z" fill="#A6CDAE" />
    <path d="M0 420 Q220 345 460 405 T880 385 T1200 385 V520 H0 Z" fill="#86B892" />
    <path d="M0 470 Q260 405 560 455 T1200 435 V520 H0 Z" fill="#5F9A70" />

    {{-- Walking trail --}}
    <path d="M700 520 Q770 480 730 440 T790 385 T770 345" fill="none" stroke="#F4F9F4" stroke-width="5" stroke-linecap="round" stroke-dasharray="1 13" />

    {{-- Pine trees: x, y and size come from the list at the top --}}
    @foreach ($trees as [$x, $y, $size])
        <path transform="translate({{ $x }} {{ $y }}) scale({{ $size }})" d="M0 -58 L15 -32 H8 L20 -10 H3 V4 H-3 V-10 H-20 L-8 -32 H-15 Z" fill="#386648" />
    @endforeach

    {{-- Prayer flags: 15 flags along a rope that sags in the middle --}}
    <path d="M180 450 V262 M620 440 V292" stroke="#2C4F39" stroke-width="5" stroke-linecap="round" />
    <path d="M180 266 Q400 390 620 296" fill="none" stroke="#2C4F39" stroke-width="2" />
    @for ($i = 1; $i <= 15; $i++)
        @php
            $t = $i / 16;
            $x = 180 + 440 * $t;
            $y = 266 * (1 - $t) ** 2 + 780 * $t * (1 - $t) + 296 * $t ** 2;
        @endphp
        <rect x="{{ round($x - 10) }}" y="{{ round($y) }}" width="20" height="24" rx="1" fill="{{ $flagColours[$i % 5] }}" />
    @endfor
</svg>
