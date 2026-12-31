<x-guest-layout>
    <h1 class="text-2xl font-bold">Create your account</h1>
    <p class="mb-5 mt-1 text-sage-800">It only takes a minute.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Traveller or agency. Admin is not a choice here. The homepage link ?role=agency picks agency first --}}
        <fieldset>
            <legend class="text-sm font-medium text-sage-700">I am a</legend>
            <div class="mt-1 grid grid-cols-2 gap-3">
                @foreach (['traveller' => 'Book treks', 'agency' => 'List my treks'] as $role => $label)
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-sage-400 bg-white px-4 py-2 has-[:checked]:border-sage-700 has-[:checked]:bg-sage-100">
                        <input type="radio" name="role" value="{{ $role }}" class="text-sage-700 focus:ring-sage-500" @checked(old('role', request('role') === 'agency' ? 'agency' : 'traveller') === $role)>
                        <span>
                            <span class="block font-semibold">{{ ucfirst($role) }}</span>
                            <span class="block text-xs text-sage-800">{{ $label }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </fieldset>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">{{ __('Register') }}</x-primary-button>
    </form>

    <p class="mt-5 text-center text-sm text-sage-800">
        Already registered?
        <a href="{{ route('login') }}" class="font-semibold text-sage-700 underline hover:text-sage-900">Log in</a>
    </p>
</x-guest-layout>
