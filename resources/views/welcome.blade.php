<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nepal Trek Booking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-green-50 text-gray-800">
    <nav class="bg-white border-b border-green-100">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="font-bold text-lg text-emerald-800">Nepal Trek</a>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-emerald-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-emerald-700">Login</a>
                    <a href="{{ route('register') }}" class="bg-emerald-700 text-white px-4 py-2 rounded-lg hover:bg-emerald-800">Register</a>
                @endauth
            </div>
        </div>
    </nav>
    <main class="max-w-6xl mx-auto px-4">
        <section class="bg-green-100 rounded-2xl text-center px-4 py-14 sm:py-20 mt-6">
            <h1 class="text-3xl sm:text-5xl font-bold text-emerald-900">Find your next trek in Nepal</h1>
            <p class="mt-4 text-emerald-800">Compare treks, check the weather and book online.</p>
            @guest
                <a href="{{ route('register') }}" class="inline-block mt-8 bg-emerald-700 text-white font-semibold px-6 py-3 rounded-lg hover:bg-emerald-800">Get started</a>
            @endguest
        </section>
        <h2 class="mt-12 text-2xl font-bold text-emerald-900">Popular regions</h2>
        <section class="mt-6 mb-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="bg-white p-6 rounded-2xl border border-green-100">
                <h3 class="font-bold text-lg text-emerald-800">Annapurna</h3>
                <p class="mt-2 text-gray-600">Mountain views, villages and Annapurna Base Camp.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-green-100">
                <h3 class="font-bold text-lg text-emerald-800">Everest</h3>
                <p class="mt-2 text-gray-600">Sherpa villages and the route to Everest Base Camp.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-green-100">
                <h3 class="font-bold text-lg text-emerald-800">Langtang</h3>
                <p class="mt-2 text-gray-600">A quieter valley trek north of Kathmandu.</p>
            </div>
        </section>
    </main>
</body>
</html>