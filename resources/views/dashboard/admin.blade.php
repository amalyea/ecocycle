@extends('layouts.dashboard')
@section('title', 'Admin Dashboard')

@section('content')
@php $fmt = fn ($n) => number_format($n, 0, ',', '.'); @endphp

<span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
    <span class="h-2 w-2 rounded-full bg-leaf"></span>
    Admin
</span>
<h1 class="mt-5 text-4xl font-extrabold tracking-tight text-forest md:text-5xl">Admin dashboard</h1>
<p class="mt-3 max-w-xl text-charcoal">
    Monitor all transactions and review clothing items with uncertain AI predictions.
</p>

{{-- Stats --}}
<section class="mt-10 grid grid-cols-2 gap-5 lg:grid-cols-4">
    <div class="rounded-3xl bg-forest p-7 text-white shadow-lg shadow-forest/10">
        <p class="text-sm text-white/70">Needs review</p>
        <p class="mt-3 text-4xl font-extrabold">{{ $stats['flagged'] }}</p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm">
        <p class="text-sm text-charcoal/60">Total items</p>
        <p class="mt-3 text-4xl font-extrabold text-forest">{{ $stats['total'] }}</p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm">
        <p class="text-sm text-charcoal/60">Donation path</p>
        <p class="mt-3 text-4xl font-extrabold text-forest">{{ $stats['donation'] }}</p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm">
        <p class="text-sm text-charcoal/60">Upcycle path</p>
        <p class="mt-3 text-4xl font-extrabold text-forest">{{ $stats['upcycle'] }}</p>
    </div>
</section>

<section class="mt-5 grid gap-5 lg:grid-cols-3">
    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm lg:col-span-2">
        <h2 class="font-bold text-forest">Total platform impact</h2>
        <div class="mt-5 grid grid-cols-2 gap-4">
            <p class="text-3xl font-extrabold text-forest">{{ $fmt($stats['co2']) }} <span class="text-base font-semibold text-leaf">kg CO₂</span></p>
            <p class="text-3xl font-extrabold text-forest">{{ $fmt($stats['air']) }} <span class="text-base font-semibold text-leaf">liters water</span></p>
        </div>
    </div>

    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm">
        <h2 class="font-bold text-forest">AI accuracy</h2>
        @if ($ai['accepted_pct'] !== null)
            <p class="mt-3 text-4xl font-extrabold text-forest">{{ $ai['accepted_pct'] }}%</p>
            <p class="mt-1 text-sm text-charcoal">
                of predictions accepted without changes ({{ $ai['override'] }} of {{ $ai['total'] }} overridden).
            </p>
        @else
            <p class="mt-3 text-sm text-charcoal/60">No review data yet. Statistics appear after the first admin review.</p>
        @endif
    </div>
</section>

{{-- Review queue --}}
<section class="mt-5 rounded-3xl border border-mint bg-white p-7 shadow-sm">
    <h2 class="font-bold text-forest">Review queue</h2>

    <div class="mt-5 overflow-x-auto">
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
                        <td class="pr-4">{{ $item->category }}, {{ $item->material }}</td>
                        <td class="whitespace-nowrap pr-4">
                            {{ $item->ai_prediction ?? '–' }}
                            @if ($item->ai_confidence)
                                <span class="text-charcoal/60">({{ round($item->ai_confidence) }}%)</span>
                            @endif
                        </td>
                        <td class="pr-4">
                            <span class="whitespace-nowrap rounded-full bg-sand/60 px-3 py-1 text-xs font-semibold text-charcoal">Needs review</span>
                        </td>
                        <td class="text-right">
                            {{-- TODO: link to the review page (Admin Review module) --}}
                            <a href="#" class="rounded-full border border-forest/20 px-4 py-2 text-xs font-semibold text-forest transition hover:bg-mint">Review</a>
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