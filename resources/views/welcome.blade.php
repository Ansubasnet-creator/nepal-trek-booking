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

        {{-- The first 3 regions from the database: 1 column on a phone, 3 columns from tablet size up --}}
        <section class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:py-4">
            <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1">
                <h2 class="text-2xl font-bold lg:text-xl">Places to begin</h2>
                <p class="text-sm text-sage-800">
                    Best months: March to May, and September to November.
                    <a href="{{ route('regions.index') }}" class="whitespace-nowrap font-semibold text-sage-700 underline hover:text-sage-900">See all regions</a>
                </p>
            </div>

            <div class="mt-5 grid gap-5 lg:mt-3 md:grid-cols-3">
                @forelse ($regions as $region)
                    <a href="{{ route('regions.show', $region) }}" class="block overflow-hidden rounded-2xl border border-sage-200 bg-white hover:border-sage-500">
                        <x-region-picture :region="$region" class="h-36 w-full lg:h-[12vh]" />
                        <div class="p-5 lg:px-4 lg:py-3">
                            <h3 class="truncate text-lg font-bold lg:text-base">{{ $region->name }}</h3>
                            <p class="mt-1 line-clamp-2 break-words text-sm text-sage-800">{{ $region->description }}</p>
                            <p class="mt-2 truncate text-sm font-semibold text-sage-700 lg:mt-1">{{ $region->facts() }}</p>
                        </div>
                    </a>
                @empty
                    <p class="text-sage-800">Regions are coming soon.</p>
                @endforelse
            </div>
        </section>
    </main>

    <x-site-footer />
</body>
</html>
