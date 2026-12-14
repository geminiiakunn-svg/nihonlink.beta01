<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-5 py-2 bg-white border border-garis rounded-full font-bold text-sm text-tinta hover:bg-krem focus:outline-none focus:ring-2 focus:ring-merah focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
