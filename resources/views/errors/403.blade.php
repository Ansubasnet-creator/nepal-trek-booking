{{-- Shown when a Gate says no --}}
<x-guest-layout>
    <h1 class="text-3xl font-bold">You can't open this page</h1>
    <p class="mb-6 mt-2 text-sage-800">Your account doesn't have permission for it.</p>
    <a href="{{ url('/') }}" class="inline-block rounded-xl bg-sage-700 px-5 py-3 font-semibold text-white hover:bg-sage-800">Back to the homepage</a>
</x-guest-layout>
