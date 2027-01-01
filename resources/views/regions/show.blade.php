<x-site-layout :title="$region->name">
    <a href="{{ route('regions.index') }}" class="text-sm font-semibold text-sage-700 underline hover:text-sage-900">All regions</a>

    <article class="mt-4 overflow-hidden rounded-2xl border border-sage-200 bg-white">
        <x-region-picture :region="$region" class="h-44 w-full sm:h-64" />

        <div class="p-5 sm:p-8">
            <h1 class="break-words text-2xl font-bold sm:text-3xl">{{ $region->name }}</h1>
            <p class="mt-2 max-w-2xl break-words text-sage-800">{{ $region->description }}</p>

            <dl class="mt-6 flex flex-wrap gap-x-12 gap-y-4">
                <div>
                    <dt class="text-sm text-sage-700">Main stop</dt>
                    <dd class="font-semibold">{{ $region->main_stop }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-sage-700">Height</dt>
                    <dd class="font-semibold">{{ number_format($region->altitude) }} m</dd>
                </div>
                <div>
                    <dt class="text-sm text-sage-700">Usual length</dt>
                    <dd class="font-semibold">{{ $region->days() }}</dd>
                </div>
            </dl>
        </div>
    </article>
</x-site-layout>
