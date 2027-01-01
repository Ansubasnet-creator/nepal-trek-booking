{{-- One form for both jobs: a region that exists is edited, a new one is added --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="break-words text-2xl font-bold">{{ $region->exists ? 'Edit '.$region->name : 'Add a region' }}</h1>
    </x-slot>

    <form method="POST" action="{{ $region->exists ? route('admin.regions.update', $region) : route('admin.regions.store') }}" class="max-w-2xl space-y-4 rounded-2xl border border-sage-200 bg-white p-5 sm:p-6">
        @csrf
        @if ($region->exists)
            @method('PUT')
        @endif

        <div>
            <x-input-label for="name" value="Name" />
            <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $region->name)" required maxlength="60" autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="description" value="Description" />
            <textarea id="description" name="description" rows="3" required maxlength="300" class="mt-1 block w-full rounded-xl border-sage-400 bg-white px-4 py-2 text-sage-900 focus:border-sage-600 focus:ring-sage-600">{{ old('description', $region->description) }}</textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="main_stop" value="Main stop, such as Base camp" />
                <x-text-input id="main_stop" name="main_stop" class="mt-1 block w-full" :value="old('main_stop', $region->main_stop)" required maxlength="40" />
                <x-input-error :messages="$errors->get('main_stop')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="altitude" value="Height in metres" />
                <x-text-input id="altitude" name="altitude" type="number" min="1" max="8849" class="mt-1 block w-full" :value="old('altitude', $region->altitude)" required />
                <x-input-error :messages="$errors->get('altitude')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="min_days" value="Shortest trek in days" />
                <x-text-input id="min_days" name="min_days" type="number" min="1" max="60" class="mt-1 block w-full" :value="old('min_days', $region->min_days)" required />
                <x-input-error :messages="$errors->get('min_days')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="max_days" value="Longest trek in days" />
                <x-text-input id="max_days" name="max_days" type="number" min="1" max="60" class="mt-1 block w-full" :value="old('max_days', $region->max_days)" required />
                <x-input-error :messages="$errors->get('max_days')" class="mt-2" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-1">
            <x-primary-button>Save region</x-primary-button>
            <a href="{{ route('admin.regions.index') }}" class="py-2 text-sm font-semibold text-sage-700 underline hover:text-sage-900">Cancel</a>
        </div>
    </form>
</x-app-layout>
