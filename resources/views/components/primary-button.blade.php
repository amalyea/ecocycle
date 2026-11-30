<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full bg-forest px-7 py-3 text-sm font-bold text-white transition hover:bg-leaf focus:outline-none focus:ring-2 focus:ring-leaf focus:ring-offset-2']) }}>
    {{ $slot }}
</button>