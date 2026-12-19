{{-- Success / info message after an action (session('success') or session('info')) --}}
@if (session('success'))
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-sage/40 bg-mint p-4 text-sm font-semibold text-forest']) }} role="status">
        {{ session('success') }}
    </div>
@elseif (session('info'))
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-sand bg-sand/30 p-4 text-sm font-semibold text-charcoal']) }} role="status">
        {{ session('info') }}
    </div>
@endif