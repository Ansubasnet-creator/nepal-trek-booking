@props(['trek'])

<a href="{{ route('treks.show', $trek) }}" class="block min-w-0 overflow-hidden rounded-2xl border border-sage-200 bg-white hover:border-sage-500">
    <x-region-picture :region="$trek->region" class="h-28 w-full" />
    <div class="p-5">
        <p class="break-words text-sm text-sage-700">{{ $trek->region->name }}</p>
        <h2 class="break-words text-lg font-bold">{{ $trek->title }}</h2>
        <p class="mt-1 text-sm text-sage-800">{{ $trek->facts() }}</p>
        <p class="mt-2 font-semibold text-sage-700">{{ $trek->priceText() }} <span class="text-sm font-normal">per person</span></p>
    </div>
</a>
