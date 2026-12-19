@extends('layouts.app')

@section('title', 'EcoCycle | Upcycle')

@section('content')
    @include('components.navbar')

    <section class="py-10 sm:py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <x-back-link :href="route('dashboard')" label="Back to dashboard" class="mb-6" />

            @if (session('success'))
                <div class="mb-6 rounded-2xl bg-[#E9EFE4] p-4 text-sm text-[#203D2B]">
                    {{ session('success') }}
                </div>
            @endif
            {{-- Header --}}
            <p class="text-sm font-medium text-[#426B49]">Upcycle</p>
            <h1 class="mt-2 max-w-2xl text-2xl font-semibold leading-tight text-[#203D2B] sm:text-3xl lg:text-4xl">
                Damaged clothes become something new
            </h1>
            <p class="mt-3 max-w-xl text-sm sm:text-base">
                Clothes that can no longer be worn are turned into new products by local craftsmen.
            </p>

            {{-- How it works --}}
            <div class="mt-8 grid gap-4 sm:mt-10 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @foreach ([
                    ['1', 'Upload your clothes', 'Share a photo and details. Our AI checks the condition.'],
                    ['2', 'A craftsman accepts', 'Damaged items are sent to a local craftsman.'],
                    ['3', 'See your impact', 'Once completed, water and CO₂ savings are added to your profile.'],
                ] as [$number, $title, $text])
                    <div class="rounded-3xl bg-white p-5 shadow-sm sm:p-6 {{ $loop->last ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#E9EFE4] text-sm font-semibold text-[#203D2B]">
                            {{ $number }}
                        </span>
                        <h2 class="mt-4 font-semibold text-[#203D2B]">{{ $title }}</h2>
                        <p class="mt-1 text-sm">{{ $text }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Craftsmen --}}
            <h2 class="mt-12 text-lg font-semibold text-[#203D2B] sm:mt-14 sm:text-xl">Our craftsmen</h2>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                 @forelse ($craftsmen as $craftsman)
                    {{-- Whole card opens the craftsman's portfolio --}}
                    <a href="{{ route('upcycle.craftsman', $craftsman) }}"
                       class="group flex flex-col rounded-3xl border border-transparent bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-[#A7B99A] hover:shadow-md sm:p-6">
                        <h3 class="font-semibold text-[#203D2B]">{{ $craftsman->workshop_name }}</h3>
                        @if ($craftsman->specialty)
                            <p class="mt-1 text-sm text-[#426B49]">{{ $craftsman->specialty }}</p>
                        @endif
                        @if ($craftsman->city)
                            <p class="mt-3 text-sm opacity-70">{{ $craftsman->city }}</p>
                        @endif
                        <div class="mt-auto flex items-center justify-between gap-3 pt-5 text-sm">
                            <span class="rounded-full bg-[#E9EFE4] px-3 py-1 text-xs font-semibold text-[#203D2B]">
                                {{ $craftsman->products_count }} {{ Str::plural('product', $craftsman->products_count) }} made
                            </span>
                            <span class="font-semibold text-[#426B49] transition group-hover:text-[#203D2B]">View works →</span>
                        </div>
                    </a>
                @empty
                
                    <div class="col-span-full rounded-3xl bg-[#E9EFE4] p-6 text-center sm:p-8">
                        <p class="font-medium text-[#203D2B]">No craftsmen yet</p>
                        <p class="mt-1 text-sm">Craftsmen who join EcoCycle will appear here.</p>
                    </div>
                @endforelse
            </div>

            {{-- CTA --}}
            <div class="mt-12 rounded-3xl bg-[#203D2B] px-5 py-8 text-center sm:mt-14 sm:p-10">
                <h2 class="text-lg font-semibold text-white sm:text-xl">
                    Ready to give your clothes a new life?
                </h2>
                @php
                    // This page is login-only. Only donors upload clothes; other roles go to their dashboard.
                    $isDonor = auth()->user()->role === 'donor';
                    $ctaUrl = $isDonor ? route('donations.create') : route('dashboard');
                    $ctaLabel = $isDonor ? 'Start upcycling' : 'Go to dashboard';
                @endphp
                <a href="{{ $ctaUrl }}"
                   class="mt-5 inline-block w-full rounded-full bg-[#F7F7F1] px-6 py-3 text-sm font-medium text-[#203D2B] transition hover:bg-mint sm:w-auto">
                    {{ $ctaLabel }}
                </a>
                <p class="mt-3 text-xs text-white/60">Our AI checks the photo first, so wearable pieces can still be donated.</p>
            </div>

        </div>
    </section>
@endsection