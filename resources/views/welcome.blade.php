<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nepal Trek Booking</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-sky-50 font-sans text-gray-900 antialiased">

    {{-- Top bar: logo on the left, account links on the right --}}
    <header class="bg-white shadow-sm">
        <nav class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="text-lg font-semibold text-cyan-900 sm:text-xl">Nepal Trek</a>

            <div class="flex items-center gap-1 text-sm font-medium sm:gap-3 sm:text-base">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-md bg-cyan-800 px-4 py-3 text-white hover:bg-cyan-900">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-md px-4 py-3 text-cyan-900 hover:bg-cyan-50">Login</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-cyan-800 px-4 py-3 text-white hover:bg-cyan-900">Register</a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- Main message: text gets bigger on laptop (sm, lg) screens --}}
    <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col items-center justify-center px-4 py-12 text-center sm:px-6 sm:py-16 lg:px-8">
        <h1 class="max-w-3xl text-3xl font-semibold leading-tight sm:text-5xl lg:text-6xl">Nepal Trek and Tour Booking System</h1>
        <p class="mt-4 max-w-xl text-base text-gray-700 sm:mt-6 sm:text-xl">Find, compare and book treks in Nepal.</p>
    </main>

    {{-- Mountain picture, drawn with SVG so it stretches to any screen width --}}
    <svg class="block h-40 w-full sm:h-56 lg:h-72" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true">
        <path class="fill-cyan-200" d="M0 190 L160 90 L280 160 L470 30 L640 150 L800 60 L960 160 L1080 100 L1200 170 V300 H0 Z" />
        <path class="fill-cyan-700" d="M0 250 L200 160 L380 230 L600 130 L780 220 L980 150 L1200 240 V300 H0 Z" />
        <path class="fill-cyan-900" d="M0 280 L260 225 L520 275 L820 215 L1200 275 V300 H0 Z" />
    </svg>

</body>
</html>
