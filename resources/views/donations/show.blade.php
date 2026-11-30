@extends('layouts.dashboard')
@section('title', 'Donation submitted')

@section('content')
@php
    // Message per path (items.status)
    $paths = [
        'donation' => [
            'badge' => ['Donation path', 'bg-mint text-leaf'],
            'title' => 'Thank you, your donation is registered.',
            'text'  => 'Your item is in the donation path. Our team will confirm the drop-off or pickup details with you.',
        ],
        'upcycle' => [
            'badge' => ['Upcycle path', 'bg-sage/30 text-forest'],
            'title' => 'Your item is heading to upcycling.',
            'text'  => 'Damaged clothing is given a new purpose by local craftsmen. You can follow its progress from your dashboard.',
        ],
        'pending_review' => [
            'badge' => ['Needs review', 'bg-sand/60 text-charcoal'],
            'title' => 'Thank you, we will double-check this item.',
            'text'  => 'The AI was not confident enough about the condition, so an admin will review it before it moves to the next step.',
        ],
    ];
    $path = $paths[$item->status] ?? $paths['pending_review'];
    $categories = config('ecocycle.categories');
    $materials = config('ecocycle.materials');
    $claim = $item->donationClaim;
@endphp

<div class="mx-auto max-w-4xl">
    <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wider {{ $path['badge'][1] }}">
        <span class="h-2 w-2 rounded-full bg-current"></span>
        {{ $path['badge'][0] }}
    </span>
    <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-forest md:text-5xl">{{ $path['title'] }}</h1>
    <p class="mt-3 max-w-2xl leading-8 text-charcoal">{{ $path['text'] }}</p>

    <section class="mt-10 grid gap-5 md:grid-cols-5">
        {{-- Photo --}}
        <div class="overflow-hidden rounded-3xl border border-mint bg-white shadow-sm md:col-span-2">
            @if ($item->photo_url)
                <img src="{{ $item->photo_url }}" alt="{{ $categories[$item->category] ?? $item->category }}" class="h-72 w-full object-cover md:h-full">
            @endif
        </div>

        {{-- Summary --}}
        <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm md:col-span-3">
            <h2 class="font-bold text-forest">Item summary</h2>
            <dl class="mt-5 grid grid-cols-2 gap-x-6 gap-y-5 text-sm">
                <div>
                    <dt class="text-charcoal/60">Category</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $categories[$item->category] ?? $item->category }}</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Material</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $materials[$item->material] ?? $item->material }}</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Weight</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ rtrim(rtrim(number_format($item->weight_kg, 2, ',', '.'), '0'), ',') }} kg</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">AI prediction</dt>
                    <dd class="mt-1 font-semibold text-forest">
                        @if ($item->ai_prediction)
                            {{ $item->ai_prediction }}
                            <span class="font-normal text-charcoal/60">({{ round($item->ai_confidence) }}%)</span>
                        @else
                            Not available
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Submitted</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</dd>
                </div>
            </dl>

            @if ($claim)
                <div class="mt-7 rounded-2xl bg-cream p-5 text-sm">
                    <h3 class="font-bold text-forest">Handover details</h3>
                    <p class="mt-2 text-charcoal">
                        {{ $methods[$claim->method] ?? $claim->method }} · {{ $claim->city }}
                        @if ($claim->phone) · {{ $claim->phone }} @endif
                    </p>
                    @if ($claim->notes)
                        <p class="mt-2 text-charcoal/70">{{ $claim->notes }}</p>
                    @endif
                </div>
            @endif

            <p class="mt-6 text-xs text-charcoal/60">
                Environmental impact (water and CO₂ saved) is added to your dashboard once this item is completed or verified.
            </p>
        </div>
    </section>

    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('dashboard.user') }}"
           class="rounded-full bg-forest px-7 py-3 text-sm font-bold text-white transition hover:bg-leaf">Back to dashboard</a>
        <a href="{{ route('donations.create') }}"
           class="rounded-full border border-forest/20 px-7 py-3 text-sm font-semibold text-forest transition hover:bg-mint">Donate another item</a>
    </div>
</div>
@endsection