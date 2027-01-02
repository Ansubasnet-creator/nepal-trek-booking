<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">Regions</h1>
                <p class="mt-1 text-sage-800">Visitors see these regions on the website.</p>
            </div>
            <a href="{{ route('admin.regions.create') }}" class="rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sage-800">Add a region</a>
        </div>
    </x-slot>

    @if (session('status'))
        <p role="status" class="mb-4 break-words rounded-xl bg-sage-200 px-5 py-3 font-medium">{{ session('status') }}</p>
    @endif

    <x-input-error :messages="$errors->get('region')" class="mb-4" />

    <ul class="divide-y divide-sage-200 rounded-2xl border border-sage-200 bg-white">
        @forelse ($regions as $region)
            <li class="flex flex-col gap-3 px-5 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div class="min-w-0">
                    <p class="break-words font-semibold">{{ $region->name }}</p>
                    <p class="break-words text-sm text-sage-700">{{ $region->facts() }}</p>
                </div>

                <div class="flex shrink-0 gap-2">
                    <a href="{{ route('admin.regions.edit', $region) }}" aria-label="Edit {{ $region->name }}" class="rounded-xl bg-sage-100 px-5 py-2.5 text-sm font-semibold text-sage-800 hover:bg-sage-200">Edit</a>
                    <form method="POST" action="{{ route('admin.regions.destroy', $region) }}" onsubmit="return confirm('Delete this region?')">
                        @csrf
                        @method('DELETE')
                        <x-danger-button aria-label="Delete {{ $region->name }}">Delete</x-danger-button>
                    </form>
                </div>
            </li>
        @empty
            <li class="px-6 py-8 text-center text-sage-800">No regions yet. Add the first one.</li>
        @endforelse
    </ul>

    <div class="mt-6">{{ $regions->links() }}</div>
</x-app-layout>
