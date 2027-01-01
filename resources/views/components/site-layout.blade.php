@props(['title'])

{{-- Page frame for visitors: top bar, content and footer --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Nepal Trek Booking</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-sage-50 font-sans text-sage-900 antialiased">
    <x-site-header />

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6">
        {{ $slot }}
    </main>

    <x-site-footer />
</body>
</html>
