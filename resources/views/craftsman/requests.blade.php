@extends('layouts.dashboard')
@section('title', 'Upcycle queue')

@section('content')
@php
    $statusBadge = [
        'accepted'    => 'bg-sand/60 text-charcoal',
        'in_progress' => 'bg-sage/30 text-forest',
        'completed'   => 'bg-mint text-leaf',
    ];
    $kg = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
@endphp

<div class="mb-6"><x-back-link :href="url('/')" label="Back to home" /></div>

<x-flash class="mb-6" />

<div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
            <span class="h-2 w-2 rounded-full bg-leaf"></span>
            {{ $craftsman->workshop_name }}
        </span>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl md:text-5xl">Upcycle queue</h1>
        <p class="mt-3 max-w-xl text-charcoal">
            Pick damaged clothes to turn into something new. When you finish, the donor's impact is added automatically.
        </p>
    </div>
    <a href="{{ route('craftsman.profile.edit') }}"
       class="inline-flex items-center justify-center rounded-full border border-forest/20 bg-white px-6 py-3 text-sm font-semibold text-forest transition hover:bg-mint">
        Edit workshop
    </a>
</div>

{{-- Summary cards --}}
<section class="mt-8 grid grid-cols-3 gap-3 sm:gap-5">
    <div class="rounded-3xl bg-forest p-5 text-white shadow-lg shadow-forest/10 sm:p-7">
        <p class="text-xs text-white/70 sm:text-sm">Matching requests</p>
        <p class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ $stats['available'] }}</p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <p class="text-xs text-charcoal/60 sm:text-sm">In progress</p>
        <p class="mt-2 text-3xl font-extrabold text-forest sm:text-4xl">{{ $stats['active'] }}</p>
    </div>
    <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
        <p class="text-xs text-charcoal/60 sm:text-sm">Completed</p>
        <p class="mt-2 text-3xl font-extrabold text-forest sm:text-4xl">{{ $stats['completed'] }}</p>
    </div>
</section>

{{-- Available requests --}}
<section class="mt-10">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-xl font-extrabold text-forest">Available requests</h2>
        <div class="inline-flex rounded-full border border-forest/15 bg-white p-1 text-sm font-semibold">
            <a href="{{ route('craftsman.requests.index', ['show' => 'matching']) }}"
               class="rounded-full px-4 py-2 transition {{ $show === 'matching' ? 'bg-forest text-white' : 'text-forest hover:bg-mint' }}">My materials</a>
            <a href="{{ route('craftsman.requests.index', ['show' => 'all']) }}"
               class="rounded-full px-4 py-2 transition {{ $show === 'all' ? 'bg-forest text-white' : 'text-forest hover:bg-mint' }}">All</a>
        </div>
    </div>
    @if ($craftsman->accepted_material_labels)
        <p class="mt-2 text-sm text-charcoal/60">You accept: {{ implode(', ', $craftsman->accepted_material_labels) }}</p>
    @endif

    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($available as $req)
            @php $item = $req->item; $match = $craftsman->accepts($item->material); @endphp
            <article class="flex flex-col overflow-hidden rounded-3xl border border-mint bg-white shadow-sm">
                <div class="relative h-48 bg-cream">
                    @if ($item->photo_url)
                        <img src="{{ $item->photo_url }}" alt="{{ $item->category_label }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-sm text-charcoal/50">No photo</div>
                    @endif
                    @if ($match)
                        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-leaf">Matches your materials</span>
                    @endif
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <h3 class="font-bold text-forest">{{ $item->name ?: $item->category_label }}</h3>
                    <p class="mt-1 text-sm text-charcoal/70">
                        {{ $item->category_label }} · {{ $item->material_label ?? '–' }}@if ($item->weight_kg) · {{ $kg($item->weight_kg) }} kg @endif
                    </p>
                    <p class="mt-1 text-xs text-charcoal/50">From {{ Str::before($item->user->name, ' ') ?: $item->user->name }} · {{ $req->created_at->diffForHumans() }}</p>
                    @if ($req->notes)
                        <p class="mt-3 rounded-2xl bg-cream p-3 text-sm text-charcoal/80">“{{ $req->notes }}”</p>
                    @endif
                    <form method="POST" action="{{ route('craftsman.requests.accept', $req) }}" class="mt-auto pt-5">
                        @csrf
                        <x-primary-button class="w-full">Accept request</x-primary-button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-3xl bg-mint p-8 text-center">
                <p class="font-bold text-forest">No requests right now</p>
                <p class="mt-1 text-sm text-charcoal">
                    @if ($show === 'matching')
                        Nothing matches your materials yet.
                        <a href="{{ route('craftsman.requests.index', ['show' => 'all']) }}" class="font-semibold text-leaf hover:text-forest">See all requests</a>
                    @else
                        New damaged clothes will appear here after donors upload them.
                    @endif
                </p>
            </div>
        @endforelse
    </div>
</section>

{{-- My jobs --}}
<section class="mt-12">
    <h2 class="text-xl font-extrabold text-forest">My jobs</h2>

    <div class="mt-5 space-y-4">
        @forelse ($jobs as $job)
            @php $item = $job->item; @endphp
            <article x-data="{ finishing: {{ $errors->any() && old('job_id') == $job->id ? 'true' : 'false' }} }"
                     class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl bg-cream">
                        @if ($job->status === 'completed' && $job->product_photo_url)
                            <img src="{{ $job->product_photo_url }}" alt="{{ $job->product_name }}" class="h-full w-full object-cover">
                        @elseif ($item->photo_url)
                            <img src="{{ $item->photo_url }}" alt="{{ $item->category_label }}" class="h-full w-full object-cover">
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-bold text-forest">{{ $item->name ?: $item->category_label }}</h3>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge[$job->status] ?? 'bg-mint text-charcoal' }}">{{ $job->status_label }}</span>
                        </div>
                        <p class="mt-1 text-sm text-charcoal/70">{{ $item->category_label }} · {{ $item->material_label ?? '–' }}</p>
                        @if ($job->status === 'completed')
                            <p class="mt-1 text-sm text-leaf">
                                @if ($job->product_name)Became: <span class="font-semibold">{{ $job->product_name }}</span> · @endif{{ $job->completed_at?->translatedFormat('d M Y') }}
                            </p>
                        @elseif ($job->notes)
                            <p class="mt-1 truncate text-sm text-charcoal/60">“{{ $job->notes }}”</p>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col gap-2 sm:w-48">
                        @if ($job->status === 'accepted')
                            <form method="POST" action="{{ route('craftsman.requests.start', $job) }}">
                                @csrf
                                <button type="submit" class="w-full rounded-full border border-forest/20 px-5 py-2.5 text-sm font-semibold text-forest transition hover:bg-mint">Start working</button>
                            </form>
                        @endif
                        @if (in_array($job->status, ['accepted', 'in_progress']))
                            <button type="button" @click="finishing = !finishing"
                                    class="w-full rounded-full bg-forest px-5 py-2.5 text-sm font-bold text-white transition hover:bg-leaf">
                                <span x-text="finishing ? 'Close' : 'Mark as completed'">Mark as completed</span>
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Finish form: what did the clothes become? --}}
                @if (in_array($job->status, ['accepted', 'in_progress']))
                    <form x-show="finishing" style="display: none;" method="POST" enctype="multipart/form-data"
                          action="{{ route('craftsman.requests.complete', $job) }}"
                          class="mt-5 grid gap-4 rounded-2xl bg-cream p-4 sm:grid-cols-2 sm:p-5">
                        @csrf
                        <input type="hidden" name="job_id" value="{{ $job->id }}">
                        <div>
                            <x-input-label for="product_name_{{ $job->id }}" value="New product name *" />
                            <input id="product_name_{{ $job->id }}" name="product_name" type="text" required maxlength="100"
                                   value="{{ old('job_id') == $job->id ? old('product_name') : '' }}" placeholder="e.g. Denim tote bag"
                                   class="mt-2 block w-full rounded-xl border border-forest/15 bg-white px-4 py-3 text-sm focus:border-leaf focus:outline-none focus:ring-1 focus:ring-leaf">
                            @if (old('job_id') == $job->id)<x-input-error :messages="$errors->get('product_name')" class="mt-2" />@endif
                        </div>
                        <div>
                            <x-input-label for="product_photo_{{ $job->id }}" value="Product photo (optional)" />
                            <input id="product_photo_{{ $job->id }}" name="product_photo" type="file" accept="image/jpeg,image/png,image/webp"
                                   class="mt-2 block w-full rounded-xl border border-forest/15 bg-white px-3 py-2.5 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-mint file:px-4 file:py-1.5 file:text-sm file:font-semibold file:text-forest">
                            @if (old('job_id') == $job->id)<x-input-error :messages="$errors->get('product_photo')" class="mt-2" />@endif
                        </div>
                        <div class="sm:col-span-2">
                            <x-primary-button class="w-full sm:w-auto">Complete and record impact</x-primary-button>
                        </div>
                    </form>
                @endif
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-sage bg-white p-8 text-center text-sm text-charcoal/70">
                You have not accepted any requests yet.
            </div>
        @endforelse
    </div>
</section>
@endsection