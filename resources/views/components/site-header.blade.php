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
