<x-site-layout :title="$trek->title">
    <a href="{{ route('treks.index') }}" class="text-sm font-semibold text-sage-700 underline hover:text-sage-900">All treks</a>

    <article class="mt-4 overflow-hidden rounded-2xl border border-sage-200 bg-white">
        <x-region-picture :region="$trek->region" class="h-36 w-full sm:h-48" />

        <div class="p-5 sm:p-8">
            <h1 class="break-words text-2xl font-bold sm:text-3xl">{{ $trek->title }}</h1>
            <p class="mt-1 break-words text-sage-700">Run by {{ $trek->agency->name }}</p>

            <dl class="mt-5 flex flex-wrap gap-x-12 gap-y-4">
                <div>
                    <dt class="text-sm text-sage-700">Region</dt>
                    <dd class="break-words font-semibold"><a href="{{ route('regions.show', $trek->region) }}" class="underline hover:text-sage-700">{{ $trek->region->name }}</a></dd>
                </div>
                <div>
                    <dt class="text-sm text-sage-700">Length</dt>
                    <dd class="font-semibold">{{ $trek->days }} {{ $trek->days === 1 ? 'day' : 'days' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-sage-700">Difficulty</dt>
                    <dd class="font-semibold">{{ ucfirst($trek->difficulty) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-sage-700">Price per person</dt>
                    <dd class="font-semibold">{{ $trek->priceText() }}</dd>
                </div>
            </dl>

            <p class="mt-6 max-w-2xl whitespace-pre-line break-words text-sage-800">{{ $trek->description }}</p>
        </div>
    </article>
</x-site-layout>
