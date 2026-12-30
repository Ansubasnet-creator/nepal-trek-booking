<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold">Your profile</h1>
    </x-slot>

    {{-- Three cards. Each form lives in its own file in profile/partials --}}
    <div class="grid items-start gap-5 lg:grid-cols-2">
        <div class="rounded-2xl border border-sage-200 bg-white p-5 sm:p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-2xl border border-sage-200 bg-white p-5 sm:p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="rounded-2xl border border-sage-200 bg-white p-5 sm:p-6 lg:col-span-2">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
