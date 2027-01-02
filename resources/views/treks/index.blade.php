<x-site-layout title="Treks">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Treks</h1>
            <p class="mt-1 text-sage-800">Trips run by trekking agencies in Nepal.</p>
        </div>

        {{-- The chosen region goes into the address, such as /treks?region=2 --}}
        <form method="GET" action="{{ route('treks.index') }}" class="flex w-full gap-2 sm:w-auto">
            <select name="region" aria-label="Region" class="min-w-0 flex-1 rounded-xl border-sage-400 py-2 text-sm focus:border-sage-600 focus:ring-sage-600 sm:w-52">
                <option value="">All regions</option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected($region->id === $regionId)>{{ $region->name }}</option>
                @endforeach
            </select>
            <x-secondary-button type="submit">Show</x-secondary-button>
        </form>
    </div>

    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($treks as $trek)
            <x-trek-card :trek="$trek" />
        @empty
            <p class="rounded-2xl border border-sage-200 bg-white p-6 text-sage-800 sm:col-span-2 lg:col-span-3">No treks here yet. Agencies can add them from their account.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $treks->links() }}</div>
</x-site-layout>
