<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold">Users</h1>
        <p class="mt-1 text-sage-800">Choose a role and press Save to change what someone can do.</p>
    </x-slot>

    @if (session('status'))
        <p role="status" class="mb-4 rounded-xl bg-sage-200 px-5 py-3 font-medium">{{ session('status') }}</p>
    @endif
    <x-input-error :messages="$errors->get('role')" class="mb-4" />

    {{-- Phone: name above the role. Tablet and up: side by side --}}
    <ul class="divide-y divide-sage-200 rounded-2xl border border-sage-200 bg-white">
        @foreach ($users as $user)
            <li class="flex flex-col gap-3 px-5 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div class="min-w-0">
                    <p class="break-words font-semibold">{{ $user->name }}</p>
                    <p class="break-words text-sm text-sage-700">{{ $user->email }}</p>
                </div>

                @if ($user->is(Auth::user()))
                    <p class="shrink-0 font-medium text-sage-700">{{ ucfirst($user->role) }} (you)</p>
                @else
                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex shrink-0 gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="role" aria-label="Role for {{ $user->name }}" class="flex-1 rounded-xl border-sage-400 py-2 text-sm focus:border-sage-600 focus:ring-sage-600 sm:w-40">
                            @foreach (App\Models\User::ROLES as $role)
                                <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        <x-secondary-button type="submit">Save</x-secondary-button>
                    </form>
                @endif
            </li>
        @endforeach
    </ul>

    <div class="mt-6">{{ $users->links() }}</div>
</x-app-layout>
