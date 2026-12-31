@php
    // The three regions shown as cards. "facts" is the height and usual length of the trek, "peaks" is the mountain shape for that card
    $regions = [
        ['name' => 'Annapurna', 'text' => 'Terraced villages, rhododendron forest and the walk to Annapurna Base Camp.', 'facts' => 'Base camp 4,130 m · 7 to 10 days', 'sky' => '#DCEEF3', 'peaks' => 'M0 130 L55 75 L95 100 L160 35 L215 90 L260 60 L320 110 L400 70 V200 H0 Z'],
        ['name' => 'Everest', 'text' => 'Sherpa villages, high monasteries and the trail to Everest Base Camp.', 'facts' => 'Base camp 5,364 m · 11 to 14 days', 'sky' => '#FBE9DA', 'peaks' => 'M0 140 L70 105 L120 118 L215 22 L300 112 L345 88 L400 125 V200 H0 Z'],
        ['name' => 'Langtang', 'text' => 'A quiet valley of forest and yak pasture, north of Kathmandu.', 'facts' => 'Kyanjin Gompa 3,870 m · 7 to 8 days', 'sky' => '#F6F0D2', 'peaks' => 'M0 35 L60 70 L120 110 L195 138 L270 105 L330 60 L400 25 V200 H0 Z'],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nepal Trek Booking</title>
    <meta name="description" content="Plan your trek in Nepal. Compare the Annapurna, Everest and Langtang regions and create an account as a traveller or a trekking agency.">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-sage-50 font-sans text-sage-900 antialiased">
    <x-site-header />

    {{-- On a laptop everything fits on one screen: the welcome area takes the space the cards leave --}}
    <main class="flex flex-1 flex-col">
        {{-- Big welcome area with the mountain picture behind the text --}}
        <section class="relative overflow-hidden bg-sage-100 lg:flex-1">
            <x-mountain-scene preserveAspectRatio="xMidYMax meet" class="absolute inset-x-0 bottom-0 h-[43vw] w-full sm:h-[25vw] lg:h-[70%] lg:min-h-[22vw]" />

            <div class="relative mx-auto max-w-6xl px-4 pb-[38vw] pt-8 sm:px-6 sm:pb-[20vw] lg:pb-8 lg:pt-6">
                <h1 class="max-w-md text-3xl font-bold leading-tight sm:text-4xl">Find your next trek <span class="whitespace-nowrap">in Nepal</span></h1>
                <p class="mt-3 max-w-sm text-sage-800">From Annapurna to Everest and Langtang, start planning your walk in the Himalaya.</p>

                @guest
                    <div class="mt-5 flex flex-wrap gap-3 text-sm font-semibold">
                        <a href="{{ route('register') }}" class="rounded-xl bg-sage-700 px-5 py-2.5 text-white hover:bg-sage-800">Create your account</a>
                        <a href="{{ route('register', ['role' => 'agency']) }}" class="rounded-xl border border-sage-400 bg-white px-5 py-2.5 text-sage-800 hover:bg-sage-50">Join as an agency</a>
                    </div>
                @else
                    <a href="{{ route('dashboard') }}" class="mt-5 inline-block rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sage-800">Go to your dashboard</a>
                @endguest
            </div>
        </section>

        {{-- Region cards: 1 column on a phone, 3 columns from tablet size up --}}
        <section class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:py-4">
            <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1">
                <h2 class="text-2xl font-bold lg:text-xl">Three places to begin</h2>
                <p class="text-sm text-sage-800">Best months: March to May, and September to November</p>
            </div>

            <div class="mt-5 grid gap-5 lg:mt-3 md:grid-cols-3">
                @foreach ($regions as $region)
                    <article class="overflow-hidden rounded-2xl border border-sage-200 bg-white">
                        <svg viewBox="0 0 400 200" preserveAspectRatio="none" class="h-36 w-full lg:h-[12vh]" style="background: {{ $region['sky'] }}" aria-hidden="true">
                            <path d="{{ $region['peaks'] }}" fill="#AFD3B6" />
                            <path d="M0 150 Q110 105 220 145 Q310 178 400 130 V200 H0 Z" fill="#86B892" />
                            <path d="M0 180 Q130 140 250 172 Q320 190 400 160 V200 H0 Z" fill="#5F9A70" />
                        </svg>
                        <div class="p-5 lg:px-4 lg:py-3">
                            <h3 class="text-lg font-bold lg:text-base">{{ $region['name'] }}</h3>
                            <p class="mt-1 text-sm text-sage-800">{{ $region['text'] }}</p>
                            <p class="mt-2 text-sm font-semibold text-sage-700 lg:mt-1">{{ $region['facts'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="border-t border-sage-200 bg-sage-100 px-4 py-4 text-center text-sm lg:py-2 lg:text-xs text-sage-800">
        &copy; {{ date('Y') }} Nepal Trek and Tour Booking System
    </footer>
</body>
</html>
