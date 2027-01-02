<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">My treks</h1>
                <p class="mt-1 text-sage-800">Visitors see these treks on the website.</p>
            </div>
            <a href="{{ route('agency.treks.create') }}" class="rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sage-800">Add a trek</a>
        </div>
    </x-slot>

    @if (session('status'))
        <p role="status" class="mb-4 break-words rounded-xl bg-sage-200 px-5 py-3 font-medium">{{ session('status') }}</p>
    @endif

    <ul class="divide-y divide-sage-200 rounded-2xl border border-sage-200 bg-white">
        @forelse ($treks as $trek)
            <li class="flex flex-col gap-3 px-5 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div class="min-w-0">
                    <a href="{{ route('treks.show', $trek) }}" class="break-words font-semibold underline hover:text-sage-700">{{ $trek->title }}</a>
                    <p class="break-words text-sm text-sage-700">{{ $trek->region->name }} · {{ $trek->facts() }} · {{ $trek->priceText() }}</p>
                </div>

                <div class="flex shrink-0 gap-2">
                    <a href="{{ route('agency.treks.edit', $trek) }}" aria-label="Edit {{ $trek->title }}" class="rounded-xl bg-sage-100 px-5 py-2.5 text-sm font-semibold text-sage-800 hover:bg-sage-200">Edit</a>
                    <form method="POST" action="{{ route('agency.treks.destroy', $trek) }}" onsubmit="return confirm('Delete this trek?')">
                        @csrf
                        @method('DELETE')
                        <x-danger-button aria-label="Delete {{ $trek->title }}">Delete</x-danger-button>
                    </form>
                </div>
            </li>
        @empty
            <li class="px-6 py-8 text-center text-sage-800">No treks yet. Add your first one.</li>
        @endforelse
    </ul>

    <div class="mt-6">{{ $treks->links() }}</div>
</x-app-layout>
