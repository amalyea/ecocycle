@extends('layouts.dashboard')
@section('title', 'Admin Dashboard')

@section('content')
@php $fmt = fn ($n) => number_format($n, 0, ',', '.'); @endphp

<div class="mb-6"><x-back-link :href="url('/')" label="Back to home" /></div>

<x-flash class="mb-6" />

<span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
    <span class="h-2 w-2 rounded-full bg-leaf"></span>
    Admin
</span>
<h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl md:text-5xl">Admin dashboard</h1>
<p class="mt-3 max-w-xl text-charcoal">
    Monitor all transactions and review clothing items with uncertain AI predictions.
</p>

{{-- Stats --}}
<section class="mt-10 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
    <div class="rounded-3xl bg-forest p-5 text-white sm:p-7 shadow-lg shadow-forest/10">
        <p class="text-sm text-white/70">Needs review</p>
        <p class="mt-3 text-3xl font-extrabold sm:text-4xl">{{ $stats['flagged'] }}</p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <p class="text-sm text-charcoal/60">Total items</p>
        <p class="mt-3 text-3xl font-extrabold sm:text-4xl text-forest">{{ $stats['total'] }}</p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <p class="text-sm text-charcoal/60">Donation path</p>
        <p class="mt-3 text-3xl font-extrabold sm:text-4xl text-forest">{{ $stats['donation'] }}</p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <p class="text-sm text-charcoal/60">Upcycle path</p>
        <p class="mt-3 text-3xl font-extrabold sm:text-4xl text-forest">{{ $stats['upcycle'] }}</p>
    </div>
</section>

{{-- Work to do --}}
<section class="mt-5 grid gap-5 sm:grid-cols-2">
    <a href="{{ route('admin.donations.index') }}"
       class="group flex items-center justify-between gap-4 rounded-3xl border border-mint bg-white p-5 shadow-sm transition hover:border-sage sm:p-7">
        <div>
            <p class="text-sm text-charcoal/60">Donations to hand over</p>
            <p class="mt-2 text-3xl font-extrabold text-forest">{{ $stats['donations_open'] }}</p>
        </div>
        <span class="rounded-full bg-forest px-5 py-2.5 text-sm font-bold text-white transition group-hover:bg-leaf">Manage →</span>
    </a>
    <div class="flex items-center justify-between gap-4 rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <div>
            <p class="text-sm text-charcoal/60">Upcycle requests in progress</p>
            <p class="mt-2 text-3xl font-extrabold text-forest">{{ $stats['upcycle_open'] }}</p>
        </div>
        <span class="text-right text-xs text-charcoal/60">Handled by craftsmen<br>in their upcycle queue</span>
    </div>
</section>

<section class="mt-5 grid gap-5 lg:grid-cols-3">
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7 lg:col-span-2">
        <h2 class="font-bold text-forest">Total platform impact</h2>
        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <p class="text-2xl font-extrabold text-forest sm:text-3xl">{{ $fmt($stats['co2']) }} <span class="text-base font-semibold text-leaf">kg CO₂</span></p>
            <p class="text-2xl font-extrabold text-forest sm:text-3xl">{{ $fmt($stats['air']) }} <span class="text-base font-semibold text-leaf">liters water</span></p>
        </div>
    </div>

    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <h2 class="font-bold text-forest">AI accuracy</h2>
        @if ($ai['accepted_pct'] !== null)
            <p class="mt-3 text-3xl font-extrabold sm:text-4xl text-forest">{{ $ai['accepted_pct'] }}%</p>
            <p class="mt-1 text-sm text-charcoal">
                of predictions accepted without changes ({{ $ai['override'] }} of {{ $ai['total'] }} overridden).
            </p>
        @else
            <p class="mt-3 text-sm text-charcoal/60">No review data yet. Statistics appear after the first admin review.</p>
        @endif
    </div>
</section>

{{-- Review queue --}}
<section class="mt-5 rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
    <h2 class="font-bold text-forest">Review queue</h2>

    {{-- Mobile: stacked cards so the Review button is always visible --}}
    <div class="mt-5 space-y-3 md:hidden">
        @forelse ($queue as $item)
            <a href="{{ route('admin.review.show', $item) }}" class="block rounded-2xl border border-mint p-4 transition hover:bg-mint/50">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold text-forest">{{ $item->category_label }}@if($item->material_label), {{ $item->material_label }}@endif</p>
                        <p class="mt-1 text-xs text-charcoal/60">{{ $item->user->name }} · {{ $item->created_at->translatedFormat('d M Y') }}</p>
                        <p class="mt-2 text-sm text-charcoal">
                            AI: {{ $item->ai_prediction ?? '–' }}
                            <!-- @if ($item->ai_confidence)<span class="text-charcoal/60">({{ round($item->ai_confidence) }}%)</span>@endif -->
                        </p>
                    </div>
                    <span class="shrink-0 rounded-full border border-forest/20 px-4 py-2 text-xs font-semibold text-forest">Review</span>
                </div>
            </a>
        @empty
            <p class="py-8 text-center text-sm text-charcoal/60">No items need review.</p>
        @endforelse
    </div>

    <div class="mt-5 hidden overflow-x-auto md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-mint text-charcoal/60">
                <tr>
                    <th class="py-3 pr-4 font-semibold">Date</th>
                    <th class="pr-4 font-semibold">Donor</th>
                    <th class="pr-4 font-semibold">Clothing</th>
                    <th class="pr-4 font-semibold">AI prediction</th>
                    <th class="pr-4 font-semibold">Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($queue as $item)
                    <tr class="border-b border-mint/70">
                        <td class="whitespace-nowrap py-3 pr-4">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td class="pr-4">{{ $item->user->name }}</td>
                        <td class="pr-4">{{ $item->category_label }}@if($item->material_label), {{ $item->material_label }}@endif</td>
                        <td class="whitespace-nowrap pr-4">
                            {{ $item->ai_prediction ?? '–' }}
                            <!-- @if ($item->ai_confidence)
                                <span class="text-charcoal/60">({{ round($item->ai_confidence) }}%)</span>
                            @endif -->
                        </td>
                        <td class="pr-4">
                            <span class="whitespace-nowrap rounded-full bg-sand/60 px-3 py-1 text-xs font-semibold text-charcoal">Needs review</span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.review.show', $item) }}" class="rounded-full border border-forest/20 px-4 py-2 text-xs font-semibold text-forest transition hover:bg-mint">Review</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-charcoal/60">No items need review.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $queue->links() }}</div>
</section>
@endsection