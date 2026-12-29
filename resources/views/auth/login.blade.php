<x-guest-layout>
    <h1 class="text-2xl font-semibold text-cyan-900">Log in</h1>
    <p class="mb-6 mt-1 text-gray-600">Welcome back to Nepal Trek.</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-cyan-800 shadow-sm focus:ring-cyan-700" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <x-primary-button class="mt-6 w-full">
            {{ __('Log in') }}
        </x-primary-button>

        <div class="mt-4 flex flex-wrap justify-between gap-x-4 text-sm">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="rounded-md py-2 font-medium text-cyan-800 underline hover:text-cyan-900 focus:outline-none focus:ring-2 focus:ring-cyan-700 focus:ring-offset-2">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <a href="{{ route('register') }}" class="rounded-md py-2 font-medium text-cyan-800 underline hover:text-cyan-900 focus:outline-none focus:ring-2 focus:ring-cyan-700 focus:ring-offset-2">
                {{ __('Create an account') }}
            </a>
        </div>
    </form>
</x-guest-layout>
