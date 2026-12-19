@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-xl border border-forest/15 bg-white px-4 py-3 text-sm text-charcoal shadow-none placeholder:text-charcoal/40 focus:border-leaf focus:ring-1 focus:ring-leaf']) }}>