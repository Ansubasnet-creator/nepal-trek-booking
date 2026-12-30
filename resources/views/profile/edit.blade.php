<x-app-layout>
    <x-slot name="header">
        <h1 class="text-3xl font-bold">Your profile</h1>
    </x-slot>

    {{-- Three cards. Each form lives in its own file in profile/partials --}}
    <div class="grid items-start gap-6 lg:grid-cols-2">
        <div class="rounded-3xl border border-sage-200 bg-white p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-3xl border border-sage-200 bg-white p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="rounded-3xl border border-sage-200 bg-white p-6 sm:p-8 lg:col-span-2">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
