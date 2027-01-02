{{-- One form for both jobs: a trek that exists is edited, a new one is added --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="break-words text-2xl font-bold">{{ $trek->exists ? 'Edit '.$trek->title : 'Add a trek' }}</h1>
    </x-slot>

    <form method="POST" action="{{ $trek->exists ? route('agency.treks.update', $trek) : route('agency.treks.store') }}" class="max-w-2xl rounded-2xl border border-sage-200 bg-white p-5 sm:p-6">
        @csrf
        @if ($trek->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label for="title" value="Name of the trek" />
                <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title', $trek->title)" required maxlength="80" autofocus />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="region_id" value="Region" />
                <select id="region_id" name="region_id" required class="mt-1 block w-full rounded-xl border-sage-400 py-2 focus:border-sage-600 focus:ring-sage-600">
                    <option value="">Choose a region</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}" @selected((string) old('region_id', $trek->region_id) === (string) $region->id)>{{ $region->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('region_id')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="difficulty" value="Difficulty" />
                <select id="difficulty" name="difficulty" required class="mt-1 block w-full rounded-xl border-sage-400 py-2 focus:border-sage-600 focus:ring-sage-600">
                    @foreach (App\Models\Trek::DIFFICULTIES as $difficulty)
                        <option value="{{ $difficulty }}" @selected(old('difficulty', $trek->difficulty) === $difficulty)>{{ ucfirst($difficulty) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('difficulty')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="days" value="Length in days" />
                <x-text-input id="days" name="days" type="number" min="1" max="60" class="mt-1 block w-full" :value="old('days', $trek->days)" required />
                <x-input-error :messages="$errors->get('days')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="price" value="Price per person in rupees" />
                <x-text-input id="price" name="price" type="number" min="1" max="10000000" class="mt-1 block w-full" :value="old('price', $trek->price)" required />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="5" required maxlength="2000" class="mt-1 block w-full rounded-xl border-sage-400 bg-white px-4 py-2 text-sage-900 focus:border-sage-600 focus:ring-sage-600">{{ old('description', $trek->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>
        </div>

        <div class="mt-5 flex items-center gap-4">
            <x-primary-button>Save trek</x-primary-button>
            <a href="{{ route('agency.treks.index') }}" class="py-2 text-sm font-semibold text-sage-700 underline hover:text-sage-900">Cancel</a>
        </div>
    </form>
</x-app-layout>
