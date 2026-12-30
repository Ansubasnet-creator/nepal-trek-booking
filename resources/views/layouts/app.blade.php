<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nepal Trek Booking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sage-50 font-sans text-sage-900 antialiased">
    @include('layouts.navigation')

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        @isset($header)
            <header class="mb-6">{{ $header }}</header>
        @endisset

        {{ $slot }}
    </main>
</body>
</html>
