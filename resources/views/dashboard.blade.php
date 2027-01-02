<x-app-layout>
    {{-- Greeting on the left, mountain picture on the right (picture goes below on a phone) --}}
    <section class="flex flex-col overflow-hidden rounded-2xl bg-sage-200 md:flex-row">
        <div class="flex flex-col justify-center p-5 sm:p-8 md:w-1/2">
            <h1 class="break-words text-2xl font-bold sm:text-3xl">Namaste, {{ Auth::user()->name }}</h1>
            <p class="mt-1 text-sage-800">Good to see you at Nepal Trek.</p>
        </div>
        <x-mountain-scene preserveAspectRatio="xMidYMax meet" class="h-40 w-full bg-sage-100 md:h-48 md:w-1/2" />
    </section>

    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        <section class="rounded-2xl border border-sage-200 bg-white p-5 sm:p-6 lg:col-span-2">
            {{-- Each role sees its own box --}}
            @can('book-treks')
                <h2 class="text-lg font-bold">Your bookings</h2>
                <div class="mt-4 rounded-2xl bg-sage-50 px-6 py-6 text-center">
                    <x-application-logo class="mx-auto" />
                    <p class="mt-3 font-semibold">No bookings yet</p>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-sage-800">You can look at treks now. Booking opens later, and your trips will be listed here.</p>
                    <a href="{{ route('treks.index') }}" class="mt-4 inline-block rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sage-800">Find a trek</a>
                </div>
            @endcan

            @can('manage-treks')
                <h2 class="text-lg font-bold">Your treks</h2>
                <p class="mt-2 text-sage-800">Add, edit or delete the treks that visitors see.</p>
                <a href="{{ route('agency.treks.index') }}" class="mt-5 inline-block rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sage-800">Go to my treks</a>
            @endcan

            @can('manage-users')
                <h2 class="text-lg font-bold">Users</h2>
                <p class="mt-2 text-sage-800">See everyone who has an account and change their role.</p>
                <a href="{{ route('admin.users.index') }}" class="mt-5 inline-block rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sage-800">Manage users</a>
            @endcan

            @can('manage-regions')
                <h2 class="mt-6 border-t border-sage-200 pt-5 text-lg font-bold">Regions</h2>
                <p class="mt-2 text-sage-800">Add, edit or delete the regions that visitors see.</p>
                <a href="{{ route('admin.regions.index') }}" class="mt-5 inline-block rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sage-800">Manage regions</a>
            @endcan
        </section>

        <section class="min-w-0 rounded-2xl border border-sage-200 bg-white p-5 sm:p-6">
            <h2 class="text-lg font-bold">Your account</h2>
            <dl class="mt-4 space-y-3">
                <div>
                    <dt class="text-sm text-sage-700">Email</dt>
                    <dd class="break-words font-medium">{{ Auth::user()->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-sage-700">Role</dt>
                    <dd class="font-medium">{{ ucfirst(Auth::user()->role) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-sage-700">Joined</dt>
                    <dd class="font-medium">{{ Auth::user()->created_at->format('j F Y') }}</dd>
                </div>
            </dl>
            <a href="{{ route('profile.edit') }}" class="mt-5 inline-block rounded-xl bg-sage-100 px-5 py-2.5 text-sm font-semibold text-sage-800 hover:bg-sage-200">Edit profile</a>
        </section>
    </div>
</x-app-layout>
