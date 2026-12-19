@extends('layouts.dashboard')
@section('title', 'Your item')

@section('content')
@php
    // Message per path (items.status)
    $paths = [
        'donation' => [
            'badge' => ['Donation', 'bg-mint text-leaf'],
            'title' => 'Thank you, your donation is registered.',
            'text'  => 'Your item is in the donation path. Our team will confirm the drop-off or pickup details with you.',
        ],
        'upcycle' => [
            'badge' => ['Upcycle', 'bg-sage/30 text-forest'],
            'title' => 'Your item is heading to upcycling.',
            'text'  => 'Damaged clothing is given a new purpose by local craftsmen. You can follow its progress from your profile.',
        ],
        'pending_review' => [
            'badge' => ['Needs review', 'bg-sand/60 text-charcoal'],
            'title' => 'Thank you, we will double-check this item.',
            'text'  => 'The AI was not confident enough about the condition, so an admin will review it before it moves to the next step.',
        ],
    ];
    $path = $paths[$item->status] ?? $paths['pending_review'];
    $claim = $item->donationClaim;
    $upcycle = $item->upcycleRequest;
    $impact = $item->impactLog;

    if ($impact) {
        $path['title'] = 'Your clothes have a new life.';
        $path['text'] = $item->status === 'upcycle'
            ? 'A local craftsman turned your item into something new. Thank you for keeping it out of the landfill.'
            : 'Your donation has been received and will be worn again. Thank you!';
    }

    // Progress steps: [label, done, detail]
    $done = fn (?string $status, array $statuses) => in_array($status, $statuses, true);
    if ($item->status === 'donation') {
        $steps = [
            ['Uploaded and sorted by AI', true, $item->created_at->translatedFormat('d M Y')],
            ['Handover scheduled', $done($claim?->status, ['scheduled', 'completed']) || (bool) $impact, $claim ? ($methods[$claim->method] ?? $claim->method).' · '.$claim->city : null],
            ['Donation received', (bool) $impact, $claim?->completed_at?->translatedFormat('d M Y')],
        ];
    } elseif ($item->status === 'upcycle') {
        $steps = [
            ['Uploaded and sorted by AI', true, $item->created_at->translatedFormat('d M Y')],
            ['Accepted by a craftsman', $done($upcycle?->status, ['accepted', 'in_progress', 'completed']), $upcycle?->craftsman?->workshop_name],
            ['Being upcycled', $done($upcycle?->status, ['in_progress', 'completed']), null],
            ['New product finished', $upcycle?->status === 'completed', $upcycle?->product_name],
        ];
    } else {
        $steps = [
            ['Uploaded', true, $item->created_at->translatedFormat('d M Y')],
            ['Admin checks the photo', false, 'You will see the chosen path here afterwards'],
        ];
    }
@endphp

<div class="mx-auto max-w-4xl">
    <div class="mb-6"><x-back-link :href="route('profile.edit').'#my-items'" label="Back to my items" /></div>
    <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wider {{ $path['badge'][1] }}">
        <span class="h-2 w-2 rounded-full bg-current"></span>
        {{ $path['badge'][0] }}
    </span>
    <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl md:text-5xl">{{ $path['title'] }}</h1>
    <p class="mt-3 max-w-2xl leading-8 text-charcoal">{{ $path['text'] }}</p>

    <section class="mt-10 grid gap-5 md:grid-cols-5">
        {{-- Photo --}}
        <div class="overflow-hidden rounded-3xl border border-mint bg-white shadow-sm md:col-span-2">
            @if ($item->photo_url)
                <img src="{{ $item->photo_url }}" alt="{{ $item->category_label }}" class="h-72 w-full object-cover md:h-full">
            @else
                <div class="flex h-72 items-center justify-center bg-cream text-sm text-charcoal/60 md:h-full">No photo</div>
            @endif
        </div>

        {{-- Summary --}}
        <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7 md:col-span-3">
            <h2 class="font-bold text-forest">{{ $item->name ?: 'Item summary' }}</h2>
            <dl class="mt-5 grid grid-cols-2 gap-x-6 gap-y-5 text-sm">
                <div>
                    <dt class="text-charcoal/60">Category</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $item->category_label }}</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Material</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $item->material_label ?? '–' }}</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Weight</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ rtrim(rtrim(number_format($item->weight_kg, 2, ',', '.'), '0'), ',') }} kg</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">AI prediction</dt>
                    <dd class="mt-1 font-semibold text-forest">
                        {{ $item->ai_prediction ?? 'Not available' }}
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

            @if ($upcycle && $upcycle->notes)
                <div class="mt-7 rounded-2xl bg-cream p-5 text-sm">
                    <h3 class="font-bold text-forest">Notes for the craftsman</h3>
                    <p class="mt-2 text-charcoal/70">{{ $upcycle->notes }}</p>
                </div>
            @endif

            <p class="mt-6 text-xs text-charcoal/60">
                Environmental impact (water and CO₂ saved) is added to your dashboard once this item is completed or verified.
            </p>
        </div>
    </section>

    {{-- Progress --}}
    <section class="mt-5 rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <h2 class="font-bold text-forest">Progress</h2>
        <ol class="mt-5 space-y-0">
            @foreach ($steps as [$label, $isDone, $detail])
                <li class="relative flex gap-4 pb-6 last:pb-0">
                    @unless ($loop->last)
                        <span class="absolute left-[0.6875rem] top-7 h-[calc(100%-1.75rem)] w-0.5 {{ $isDone ? 'bg-leaf' : 'bg-mint' }}"></span>
                    @endunless
                    <span class="relative flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $isDone ? 'bg-leaf text-white' : 'border-2 border-sage bg-white' }}">
                        @if ($isDone)
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 5 5L20 7" /></svg>
                        @endif
                    </span>
                    <div class="-mt-0.5">
                        <p class="text-sm font-semibold {{ $isDone ? 'text-forest' : 'text-charcoal/60' }}">{{ $label }}</p>
                        @if ($detail)<p class="text-xs text-charcoal/60">{{ $detail }}</p>@endif
                    </div>
                </li>
            @endforeach
        </ol>

        @if ($upcycle?->status === 'completed' && $upcycle->product_photo_url)
            <div class="mt-6 flex items-center gap-4 rounded-2xl bg-cream p-4">
                <img src="{{ $upcycle->product_photo_url }}" alt="{{ $upcycle->product_name }}" class="h-20 w-20 rounded-xl object-cover">
                <p class="text-sm text-charcoal">Your clothes became <span class="font-bold text-forest">{{ $upcycle->product_name }}</span>.</p>
            </div>
        @endif

        @if ($impact)
            <div class="mt-6 grid grid-cols-2 gap-3">
                <div class="rounded-2xl bg-forest p-4 text-white">
                    <p class="text-2xl font-extrabold">{{ number_format($impact->water_saved, 0, ',', '.') }} <span class="text-sm font-semibold text-sage">L</span></p>
                    <p class="text-xs text-white/70">water saved</p>
                </div>
                <div class="rounded-2xl bg-mint p-4">
                    <p class="text-2xl font-extrabold text-forest">{{ number_format($impact->co2_reduced, 1, ',', '.') }} <span class="text-sm font-semibold text-leaf">kg</span></p>
                    <p class="text-xs text-leaf">CO₂ avoided</p>
                </div>
            </div>
        @endif
    </section>

    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('profile.edit') }}#my-items"
           class="rounded-full bg-forest px-7 py-3 text-center text-sm font-bold text-white transition hover:bg-leaf">See all my items</a>
        <a href="{{ route('donations.create') }}"
           class="rounded-full border border-forest/20 px-7 py-3 text-center text-sm font-semibold text-forest transition hover:bg-mint">Upload another item</a>
    </div>
</div>
@endsection