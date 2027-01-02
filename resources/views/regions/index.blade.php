<x-site-layout title="Trekking regions">
    <h1 class="text-2xl font-bold">Trekking regions</h1>
    <p class="mt-1 text-sage-800">Choose a region to read more about it, or <a href="{{ route('treks.index') }}" class="font-semibold text-sage-700 underline hover:text-sage-900">see all treks</a>.</p>

    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($regions as $region)
            <a href="{{ route('regions.show', $region) }}" class="block overflow-hidden rounded-2xl border border-sage-200 bg-white hover:border-sage-500">
                <x-region-picture :region="$region" class="h-36 w-full" />
                <div class="p-5">
                    <h2 class="break-words text-lg font-bold">{{ $region->name }}</h2>
                    <p class="mt-1 line-clamp-3 break-words text-sm text-sage-800">{{ $region->description }}</p>
                    <p class="mt-2 break-words text-sm font-semibold text-sage-700">{{ $region->facts() }}</p>
                </div>
            </a>
        @empty
            <p class="rounded-2xl border border-sage-200 bg-white p-6 text-sage-800">No regions have been added yet.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $regions->links() }}</div>
</x-site-layout>
