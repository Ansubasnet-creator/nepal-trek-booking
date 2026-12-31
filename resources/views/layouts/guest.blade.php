<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nepal Trek Booking</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-sage-50 font-sans text-sage-900 antialiased">
    <x-site-header />

    {{-- Phone: picture on top, form below. Laptop (lg): picture on the left, form on the right --}}
    <main class="flex flex-1 flex-col lg:flex-row">
        <div class="relative h-36 overflow-hidden bg-sage-100 sm:h-52 lg:h-auto lg:w-1/2">
            <x-mountain-scene class="absolute inset-0 h-full w-full" />
        </div>

        <div class="flex flex-1 items-start justify-center px-4 py-8 lg:items-center">
            <div class="w-full max-w-sm">
                {{-- The login, register or password form goes here --}}
                {{ $slot }}
            </div>
        </div>
    </main>
</body>
</html>
