<x-guest-layout>
    <h1 class="text-3xl font-bold">Forgot your password?</h1>
    <p class="mb-6 mt-2 text-sage-800">Enter your email and we will send you a link to choose a new one.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Email me the link</x-primary-button>
    </form>

    <p class="mt-6 text-center">
        <a href="{{ route('login') }}" class="font-semibold text-sage-700 underline hover:text-sage-900">Back to log in</a>
    </p>
</x-guest-layout>
