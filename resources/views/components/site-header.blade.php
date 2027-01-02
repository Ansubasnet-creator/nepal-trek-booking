{{-- Top bar for the homepage and the login pages --}}
<header class="border-b border-sage-200 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-2 sm:px-6">
        <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-3">
            <x-application-logo />
            <span class="whitespace-nowrap text-lg font-bold text-sage-900">Nepal Trek</span>
        </a>

        <nav class="flex items-center gap-1 text-sm font-semibold sm:gap-2">
            <a href="{{ route('regions.index') }}" class="hidden rounded-xl px-4 py-2.5 text-sage-800 hover:bg-sage-100 sm:block">Regions</a>
            <a href="{{ route('treks.index') }}" class="hidden rounded-xl px-4 py-2.5 text-sage-800 hover:bg-sage-100 sm:block">Treks</a>
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-xl bg-sage-700 px-4 py-2.5 text-white hover:bg-sage-800">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="rounded-xl px-3 py-2.5 text-sage-800 hover:bg-sage-100 sm:px-4">Log in</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-sage-700 px-3 py-2.5 text-white hover:bg-sage-800 sm:px-4">Register</a>
            @endauth
        </nav>
    </div>
</header>
