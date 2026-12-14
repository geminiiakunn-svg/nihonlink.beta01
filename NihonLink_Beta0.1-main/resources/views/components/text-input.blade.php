@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-garis bg-white text-tinta focus:border-merah focus:ring-merah rounded-lg']) }}>
