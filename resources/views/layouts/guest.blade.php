<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Nepal Trek Booking</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-sky-50 font-sans text-gray-900 antialiased">
        <x-site-header />

        {{-- White card: full width on a phone, fixed width in the middle on bigger screens --}}
        <main class="flex flex-1 flex-col items-center px-4 py-8 sm:justify-center sm:py-12">
            <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-md sm:p-8">
                {{ $slot }}
            </div>
        </main>
    </body>
</html>
