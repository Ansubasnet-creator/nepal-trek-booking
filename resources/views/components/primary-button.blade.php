<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-md bg-cyan-800 px-4 py-3 text-base font-medium text-white hover:bg-cyan-900 focus:outline-none focus:ring-2 focus:ring-cyan-700 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
