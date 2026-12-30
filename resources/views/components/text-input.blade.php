@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-sage-400 bg-white px-4 py-2 text-sage-900 focus:border-sage-600 focus:ring-sage-600']) }}>
