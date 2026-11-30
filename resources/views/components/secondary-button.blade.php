<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-full border border-forest/20 bg-white px-7 py-3 text-sm font-bold text-forest transition hover:bg-mint focus:outline-none focus:ring-2 focus:ring-leaf focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>