@php
    // The three regions shown as cards. "peaks" is the mountain shape for that card
    $regions = [
        ['name' => 'Annapurna', 'text' => 'Terraced villages, rhododendron forest and the walk to Annapurna Base Camp.', 'sky' => '#DCEEF3', 'peaks' => 'M0 130 L55 75 L95 100 L160 35 L215 90 L260 60 L320 110 L400 70 V200 H0 Z'],
        ['name' => 'Everest', 'text' => 'Sherpa villages, high monasteries and the trail to Everest Base Camp.', 'sky' => '#FBE9DA', 'peaks' => 'M0 140 L70 105 L120 118 L215 22 L300 112 L345 88 L400 125 V200 H0 Z'],
        ['name' => 'Langtang', 'text' => 'A quiet valley of forest and yak pasture, north of Kathmandu.', 'sky' => '#F6F0D2', 'peaks' => 'M0 35 L60 70 L120 110 L195 138 L270 105 L330 60 L400 25 V200 H0 Z'],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nepal Trek Booking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-sage-50 font-sans text-sage-900 antialiased">
    <x-site-header />

    <main>
        {{-- Big welcome area with the mountain picture behind the text --}}
        <section class="relative overflow-hidden bg-sage-100">
            <x-mountain-scene class="absolute inset-x-0 bottom-0 h-72 w-full sm:h-96 lg:h-auto" />

            <div class="relative mx-auto max-w-6xl px-4 pb-72 pt-12 sm:px-6 sm:pb-96 sm:pt-16 lg:pb-[33vw]">
                <h1 class="max-w-xl text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">Find your next trek in Nepal</h1>
                <p class="mt-4 max-w-md text-lg text-sage-800">From Annapurna to Everest and Langtang, start planning your walk in the Himalaya.</p>

                @guest
                    <a href="{{ route('register') }}" class="mt-7 inline-block rounded-xl bg-sage-700 px-6 py-3 font-semibold text-white hover:bg-sage-800">Create your account</a>
                @else
                    <a href="{{ route('dashboard') }}" class="mt-7 inline-block rounded-xl bg-sage-700 px-6 py-3 font-semibold text-white hover:bg-sage-800">Go to your dashboard</a>
                @endguest
            </div>
        </section>

        {{-- Region cards: 1 column on a phone, 3 columns from tablet size up --}}
        <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20">
            <h2 class="text-3xl font-bold">Three places to begin</h2>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($regions as $region)
                    <article class="overflow-hidden rounded-3xl border border-sage-200 bg-white">
                        <svg viewBox="0 0 400 200" preserveAspectRatio="xMidYMax slice" class="h-44 w-full" style="background: {{ $region['sky'] }}" aria-hidden="true">
                            <path d="{{ $region['peaks'] }}" fill="#AFD3B6" />
                            <path d="M0 150 Q110 105 220 145 Q310 178 400 130 V200 H0 Z" fill="#86B892" />
                            <path d="M0 180 Q130 140 250 172 Q320 190 400 160 V200 H0 Z" fill="#5F9A70" />
                        </svg>
                        <div class="p-6">
                            <h3 class="text-xl font-bold">{{ $region['name'] }}</h3>
                            <p class="mt-2 text-sage-800">{{ $region['text'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="border-t border-sage-200 bg-sage-100 px-4 py-6 text-center text-sm text-sage-800">
        Nepal Trek and Tour Booking System
    </footer>
</body>
</html>
