{{-- Shown when a Gate says no --}}
<x-guest-layout>
    <h1 class="text-2xl font-bold">You can't open this page</h1>
    <p class="mb-5 mt-1 text-sage-800">Your account doesn't have permission for it.</p>
    <a href="{{ url('/') }}" class="inline-block rounded-xl bg-sage-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sage-800">Back to the homepage</a>
</x-guest-layout>
