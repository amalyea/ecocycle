@extends('layouts.dashboard')
@section('title', 'Donations')

@section('content')
@php
    $badge = [
        'pending'   => 'bg-sand/60 text-charcoal',
        'scheduled' => 'bg-sage/30 text-forest',
        'completed' => 'bg-mint text-leaf',
    ];
    $kg = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
@endphp

<div class="mb-6"><x-back-link :href="route('dashboard.admin')" label="Back to admin dashboard" /></div>

<x-flash class="mb-6" />

<span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
    <span class="h-2 w-2 rounded-full bg-leaf"></span>
    Admin
</span>
<h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl md:text-5xl">Donations</h1>
<p class="mt-3 max-w-2xl text-charcoal">
    Arrange the handover of wearable clothes. Mark a donation as completed once it is received: the donor's impact is recorded at that moment.
</p>

{{-- Tabs --}}
<div class="mt-8 inline-flex rounded-full border border-forest/15 bg-white p-1 text-sm font-semibold">
    <a href="{{ route('admin.donations.index', ['tab' => 'open']) }}"
       class="rounded-full px-4 py-2 transition sm:px-5 {{ $tab === 'open' ? 'bg-forest text-white' : 'text-forest hover:bg-mint' }}">
        To hand over ({{ $counts['open'] }})
    </a>
    <a href="{{ route('admin.donations.index', ['tab' => 'completed']) }}"
       class="rounded-full px-4 py-2 transition sm:px-5 {{ $tab === 'completed' ? 'bg-forest text-white' : 'text-forest hover:bg-mint' }}">
        Completed ({{ $counts['completed'] }})
    </a>
</div>

<div class="mt-6 space-y-4">
    @forelse ($items as $item)
        @php $claim = $item->donationClaim; @endphp
        <article class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-center">
                <div class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl bg-cream">
                    @if ($item->photo_url)
                        <img src="{{ $item->photo_url }}" alt="{{ $item->category_label }}" class="h-full w-full object-cover">
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-bold text-forest">{{ $item->name ?: $item->category_label }} <span class="font-normal text-charcoal/40">#{{ $item->id }}</span></h2>
                        @if ($claim)
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge[$claim->status] ?? 'bg-mint text-charcoal' }}">{{ $claim->status_label }}</span>
                        @endif
                    </div>
                    <p class="mt-1 text-sm text-charcoal/70">
                        {{ $item->category_label }} · {{ $item->material_label ?? '–' }}@if ($item->weight_kg) · {{ $kg($item->weight_kg) }} kg @endif
                        · from <span class="font-semibold text-forest">{{ $item->user->name }}</span>
                    </p>
                    <p class="mt-1 text-sm text-charcoal/70">
                        @if ($claim)
                            {{ $methods[$claim->method] ?? $claim->method }} · {{ $claim->city }}@if ($claim->phone) · {{ $claim->phone }}@endif
                        @else
                            No handover details: contact the donor at {{ $item->user->email }}.
                        @endif
                    </p>
                    @if ($claim?->notes)
                        <p class="mt-1 text-sm text-charcoal/50">“{{ $claim->notes }}”</p>
                    @endif
                    @if ($item->impactLog)
                        <p class="mt-2 text-sm font-semibold text-leaf">
                            Impact recorded: {{ number_format($item->impactLog->water_saved, 0, ',', '.') }} L water ·
                            {{ number_format($item->impactLog->co2_reduced, 1, ',', '.') }} kg CO₂
                        </p>
                    @endif
                </div>

                @if ($tab !== 'completed')
                    <div class="flex flex-col gap-2 sm:flex-row md:w-auto md:flex-col">
                        @if ($claim && $claim->status === 'pending')
                            <form method="POST" action="{{ route('admin.donations.schedule', $item) }}">
                                @csrf
                                <button type="submit" class="w-full rounded-full border border-forest/20 px-5 py-2.5 text-sm font-semibold text-forest transition hover:bg-mint md:w-48">
                                    Mark as scheduled
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.donations.complete', $item) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-full bg-forest px-5 py-2.5 text-sm font-bold text-white transition hover:bg-leaf md:w-48">
                                Mark as completed
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </article>
    @empty
        <div class="rounded-3xl bg-mint p-8 text-center">
            <p class="font-bold text-forest">{{ $tab === 'completed' ? 'No completed donations yet' : 'Nothing to hand over' }}</p>
            <p class="mt-1 text-sm text-charcoal">Wearable clothes uploaded by donors will appear here.</p>
        </div>
    @endforelse
</div>

<div class="mt-6">{{ $items->links() }}</div>
@endsection