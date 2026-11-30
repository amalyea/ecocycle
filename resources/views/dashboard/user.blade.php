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

{{-- Heading --}}
<span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
    <span class="h-2 w-2 rounded-full bg-leaf"></span>
    Your impact
</span>
<h1 class="mt-5 text-4xl font-extrabold tracking-tight text-forest md:text-5xl">
    Hello, {{ Str::before(auth()->user()->name, ' ') }}.
</h1>
<p class="mt-3 max-w-xl text-charcoal">
    See the real difference your clothes have made through EcoCycle.
</p>

{{-- 1. Summary cards --}}
<section class="mt-10 grid gap-5 md:grid-cols-3">
    <div class="rounded-3xl bg-forest p-7 text-white shadow-lg shadow-forest/10">
        <p class="text-sm text-white/70">CO₂ saved</p>
        <p class="mt-3 text-4xl font-extrabold">
            {{ $fmt($summary['co2']) }} <span class="text-lg font-semibold text-sage">kg</span>
        </p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm">
        <p class="text-sm text-charcoal/60">Water saved</p>
        <p class="mt-3 text-4xl font-extrabold text-forest">
            {{ $fmt($summary['air']) }} <span class="text-lg font-semibold text-leaf">liters</span>
        </p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm">
        <p class="text-sm text-charcoal/60">Clothes given a second life</p>
        <p class="mt-3 text-4xl font-extrabold text-forest">
            {{ $summary['items'] }} <span class="text-lg font-semibold text-leaf">items</span>
        </p>
    </div>
</section>

{{-- 2. Charts --}}
<section class="mt-5 grid gap-5 lg:grid-cols-3">
    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm lg:col-span-2">
        <h2 class="font-bold text-forest">Monthly impact trend</h2>
        <div class="mt-5 flex h-64 items-center justify-center">
            @if ($trend['labels']->isEmpty())
                <p class="text-center text-sm text-charcoal/60">No impact data yet. Your first donation or upcycle will appear here.</p>
            @else
                <canvas id="trendChart"></canvas>
            @endif
        </div>
    </div>

    <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm">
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

{{-- 3. Certificate (placeholder until Stage 6) --}}
<section class="mt-5 flex flex-col justify-between gap-4 rounded-3xl bg-mint p-7 sm:flex-row sm:items-center">
    <div>
        <h2 class="font-bold text-forest">Impact certificate</h2>
        <p class="mt-1 text-sm text-charcoal">Download a certificate with the total CO₂ and water you have saved.</p>
    </div>
    <button id="btnCertificate" type="button"
            class="rounded-full bg-forest px-7 py-3 text-sm font-bold text-white transition hover:bg-leaf">
        Download certificate
    </button>
</section>

{{-- 4. History table --}}
<section class="mt-5 rounded-3xl border border-mint bg-white p-7 shadow-sm">
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-forest">Clothing history</h2>
        {{-- TODO: point to the upload route when the Donation module is ready --}}
        <a href="{{ route('donations.create') }}" class="rounded-full border border-forest/20 px-5 py-2.5 text-sm font-semibold text-forest transition hover:bg-mint">
            Upload clothes
        </a>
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
                        <td class="pr-4">{{ $item->category }}</td>
                        <td class="pr-4">{{ $item->material }}</td>
                        <td class="pr-4">
                            <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $cls }}">{{ $label }}</span>
                        </td>
                        <td class="pr-4 text-right">{{ $item->impactLog ? $fmt($item->impactLog->kg_co2) : '–' }}</td>
                        <td class="text-right">{{ $item->impactLog ? $fmt($item->impactLog->liter_air) : '–' }}</td>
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
                { label: 'CO₂ (kg)', data: @json($trend['co2']), borderColor: palette.forest, backgroundColor: palette.forest, tension: 0.35 },
                { label: 'Water (liters)', data: @json($trend['air']), borderColor: palette.leaf, backgroundColor: palette.leaf, tension: 0.35, yAxisID: 'y1' }
            ]
        },
        options: {
            maintainAspectRatio: false,
            scales: { y1: { position: 'right', grid: { drawOnChartArea: false } } }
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

    // Placeholder: replace with html2canvas certificate generation (Stage 6)
    document.getElementById('btnCertificate').addEventListener('click', () => {
        alert('The certificate feature is coming in Stage 6.');
    });
</script>
@endpush