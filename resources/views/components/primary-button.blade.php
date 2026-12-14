<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2 bg-merah border border-transparent rounded-full font-bold text-sm text-white hover:bg-merah-dark focus:outline-none focus:ring-2 focus:ring-merah focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
