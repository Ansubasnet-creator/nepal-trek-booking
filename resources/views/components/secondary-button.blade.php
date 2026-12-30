<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-xl bg-sage-100 px-5 py-2.5 text-sm font-semibold text-sage-800 hover:bg-sage-200 focus:outline-none focus:ring-2 focus:ring-sage-500 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
