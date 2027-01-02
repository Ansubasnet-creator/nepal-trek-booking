{{-- Top bar after logging in. "open" remembers if the phone menu is open (Alpine.js) --}}
<nav x-data="{ open: false }" class="border-b border-sage-200 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-2 sm:px-6">
        <div class="flex items-center gap-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <x-application-logo />
                <span class="text-lg font-bold text-sage-900">Nepal Trek</span>
            </a>

            <div class="hidden gap-6 sm:flex">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Dashboard') }}</x-nav-link>
                {{-- @can uses the same Gates as the routes, so people only see their own links --}}
                @can('manage-treks')
                    <x-nav-link :href="route('agency.treks.index')" :active="request()->routeIs('agency.*')">My treks</x-nav-link>
                @endcan
                @can('manage-users')
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">Users</x-nav-link>
                @endcan
                @can('manage-regions')
                    <x-nav-link :href="route('admin.regions.index')" :active="request()->routeIs('admin.regions.*')">Regions</x-nav-link>
                @endcan
            </div>
        </div>

        {{-- Laptop: name with a small dropdown menu --}}
        <div class="hidden sm:block">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-sage-800 hover:bg-sage-100 focus:outline-none focus:ring-2 focus:ring-sage-500">
                        <span class="max-w-48 truncate">{{ Auth::user()->name }}</span>
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5" /></svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        {{-- Phone: menu button --}}
        <button @click="open = ! open" :aria-expanded="open" aria-label="Menu" class="rounded-xl p-2.5 text-sage-800 hover:bg-sage-100 focus:outline-none focus:ring-2 focus:ring-sage-500 sm:hidden">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path x-show="! open" d="M4 7h16M4 12h16M4 17h16" />
                <path x-show="open" style="display: none" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Phone: the menu itself --}}
    <div x-show="open" style="display: none" class="border-t border-sage-200 py-2 sm:hidden">
        <div class="px-4 py-2">
            <div class="font-semibold">{{ Auth::user()->name }}</div>
            <div class="break-words text-sm text-sage-700">{{ Auth::user()->email }}</div>
        </div>

        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Dashboard') }}</x-responsive-nav-link>
        @can('manage-treks')
            <x-responsive-nav-link :href="route('agency.treks.index')" :active="request()->routeIs('agency.*')">My treks</x-responsive-nav-link>
        @endcan
        @can('manage-users')
            <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">Users</x-responsive-nav-link>
        @endcan
        @can('manage-regions')
            <x-responsive-nav-link :href="route('admin.regions.index')" :active="request()->routeIs('admin.regions.*')">Regions</x-responsive-nav-link>
        @endcan
        <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-responsive-nav-link>
        </form>
    </div>
</nav>
