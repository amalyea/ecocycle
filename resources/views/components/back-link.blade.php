{{--
    Back button used on every feature page.
    Usage: <x-back-link :href="route('dashboard')" label="Back to dashboard" />
--}}
@props(['href' => url('/'), 'label' => 'Back'])

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => 'group inline-flex items-center gap-2 rounded-full border border-forest/15 bg-white px-4 py-2 text-sm font-semibold text-forest transition hover:bg-mint']) }}>
    <svg class="h-4 w-4 transition group-hover:-translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
    </svg>
    {{ $label }}
</a>
