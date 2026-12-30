<x-guest-layout>
    <h1 class="text-2xl font-bold">Welcome back</h1>
    <p class="mb-5 mt-1 text-sage-800">Log in to your Nepal Trek account.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <label for="remember_me" class="inline-flex items-center gap-2 py-2">
                <input id="remember_me" type="checkbox" class="h-5 w-5 rounded border-sage-400 text-sage-700 focus:ring-sage-500" name="remember">
                {{ __('Remember me') }}
            </label>
            <a href="{{ route('password.request') }}" class="py-2 font-semibold text-sage-700 underline hover:text-sage-900">{{ __('Forgot your password?') }}</a>
        </div>

        <x-primary-button class="w-full">{{ __('Log in') }}</x-primary-button>
    </form>

    <p class="mt-5 text-center text-sm text-sage-800">
        New here?
        <a href="{{ route('register') }}" class="font-semibold text-sage-700 underline hover:text-sage-900">Create an account</a>
    </p>
</x-guest-layout>
