@extends('layouts.dashboard')
@section('title', 'Dashboard')

@section('content')
@php
    $fmt = fn ($n) => number_format($n, 1, ',', '.');
    $badge = [
        'pending_review' => ['Pending review', 'bg-sand/60 text-charcoal'],
        'donation'       => ['Donation', 'bg-mint text-leaf'],
        'upcycle'        => ['Upcycle', 'bg-sage/30 text-forest'],
    ];
@endphp

<x-back-link :href="url('/')" label="Back to home" class="mb-6" />

{{-- Heading --}}
<div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
<div>
<!-- <span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
    <span class="h-2 w-2 rounded-full bg-leaf"></span>
    Your impact
</span> -->
<h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl md:text-5xl">
    Hello, {{ Str::before(auth()->user()->name, ' ') ?: auth()->user()->name }}.
</h1>
<p class="mt-3 max-w-xl text-charcoal">
    See the real difference your clothes have made through EcoCycle.
</p>
</div>
@if (auth()->user()->role === 'donor')
    <a href="{{ route('donations.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-forest/10 transition hover:bg-leaf">
        Upload clothes <span>→</span>
    </a>
@endif
</div>

{{-- 1. Summary cards --}}
<section class="mt-10 grid gap-5 md:grid-cols-3">
    <div class="rounded-3xl bg-forest p-6 text-white sm:p-7 shadow-lg shadow-forest/10">
        <p class="text-sm text-white/70">CO₂ saved</p>
        <p class="mt-3 text-3xl font-extrabold sm:text-4xl">
            {{ $fmt($summary['co2']) }} <span class="text-lg font-semibold text-sage">kg</span>
        </p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <p class="text-sm text-charcoal/60">Water saved</p>
        <p class="mt-3 text-3xl font-extrabold sm:text-4xl text-forest">
            {{ $fmt($summary['air']) }} <span class="text-lg font-semibold text-leaf">liters</span>
        </p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <p class="text-sm text-charcoal/60">Clothes given a second life</p>
        <p class="mt-3 text-3xl font-extrabold sm:text-4xl text-forest">
            {{ $summary['items'] }} <span class="text-lg font-semibold text-leaf">items</span>
        </p>
        <p class="mt-1 text-xs text-charcoal/50">Completed, out of {{ $summary['uploaded'] }} uploaded</p>
    </div>
</section>

{{-- 2. Charts --}}
<section class="mt-5 grid gap-5 lg:grid-cols-3">
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7 lg:col-span-2">
        <h2 class="font-bold text-forest">Monthly impact trend</h2>
        <div class="mt-5 flex h-64 items-center justify-center">
            @if ($trend['labels']->isEmpty())
                <p class="text-center text-sm text-charcoal/60">No impact data yet. Your first donation or upcycle will appear here.</p>
            @else
                <canvas id="trendChart"></canvas>
            @endif
        </div>
    </div>

    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <h2 class="font-bold text-forest">Clothing categories</h2>
        <div class="mt-5 flex h-64 items-center justify-center">
            @if ($categories->isEmpty())
                <p class="text-center text-sm text-charcoal/60">No data yet. Upload your first clothing item to get started.</p>
            @else
                <canvas id="categoryChart"></canvas>
            @endif
        </div>
    </div>
</section>

{{-- 4. History table --}}
<section class="mt-5 rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-bold text-forest">Clothing history</h2>
        @if (auth()->user()->role === 'donor')
            <a href="{{ route('donations.create') }}" class="rounded-full border border-forest/20 px-5 py-2.5 text-sm font-semibold text-forest transition hover:bg-mint">
                Upload clothes
            </a>
        @endif
    </div>

    <div class="mt-5 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-mint text-charcoal/60">
                <tr>
                    <th class="py-3 pr-4 font-semibold">Date</th>
                    <th class="pr-4 font-semibold">Category</th>
                    <th class="pr-4 font-semibold">Material</th>
                    <th class="pr-4 font-semibold">Status</th>
                    <th class="pr-4 text-right font-semibold">CO₂ (kg)</th>
                    <th class="text-right font-semibold">Water (L)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    @php [$label, $cls] = $badge[$item->status] ?? [$item->status, 'bg-mint text-charcoal']; @endphp
                    <tr class="border-b border-mint/70">
                        <td class="whitespace-nowrap py-3 pr-4">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td class="pr-4">
                            @if (auth()->user()->role === 'donor')
                                <a href="{{ route('donations.show', $item) }}" class="font-semibold text-forest underline-offset-4 hover:text-leaf hover:underline">{{ $item->category_label }}</a>
                            @else
                                {{ $item->category_label }}
                            @endif
                        </td>
                        <td class="pr-4">{{ $item->material_label ?? '–' }}</td>
                        <td class="pr-4">
                            <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $cls }}">{{ $label }}</span>
                            {{-- Progress inside the path (donation_claims / upcycle_requests status) --}}
                            @php $step = $item->status === 'donation' ? $item->donationClaim : ($item->status === 'upcycle' ? $item->upcycleRequest : null); @endphp
                            @if ($step)
                                <span class="mt-1 block whitespace-nowrap text-xs {{ $step->status === 'completed' ? 'font-semibold text-leaf' : 'text-charcoal/60' }}">{{ $step->status_label }}</span>
                            @endif
                        </td>
                        <td class="pr-4 text-right">{{ $item->impactLog ? $fmt($item->impactLog->co2_reduced) : '–' }}</td>
                        <td class="text-right">{{ $item->impactLog ? $fmt($item->impactLog->water_saved) : '–' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-charcoal/60">No history yet. Upload your first clothing item to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $items->links() }}</div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const palette = { forest: '#203D2B', leaf: '#426B49', sage: '#A7B99A', sand: '#D9CBB7', mint: '#E9EFE4' };

    @if ($trend['labels']->isNotEmpty())
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: @json($trend['labels']),
            datasets: [
                { label: 'CO₂ (kg)', data: @json($trend['co2']), borderColor: palette.forest, backgroundColor: palette.forest, tension: 0.35, yAxisID: 'y' },
                { label: 'Water (liters)', data: @json($trend['air']), borderColor: palette.leaf, backgroundColor: palette.leaf, tension: 0.35, yAxisID: 'y1' }
            ]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { position: 'left', beginAtZero: true, title: { display: true, text: 'kg CO₂' } },
                y1: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, title: { display: true, text: 'liters' } }
            }
        }
    });
    @endif

    @if ($categories->isNotEmpty())
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: @json($categories->keys()),
            datasets: [{
                data: @json($categories->values()),
                backgroundColor: [palette.forest, palette.leaf, palette.sage, palette.sand, palette.mint]
            }]
        },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
    @endif
</script>
@endpush