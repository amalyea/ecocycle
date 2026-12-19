@extends('layouts.app')

@section('title', $craftsman->workshop_name.' | EcoCycle')

@section('content')
    @include('components.navbar')

    @php
        $nf = fn ($n, $d = 0) => number_format($n, $d, ',', '.');
    @endphp

    <section class="py-10 sm:py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6"><x-back-link :href="route('upcycle.index')" label="Back to craftsmen" /></div>

            {{-- Workshop header --}}
            <div class="rounded-3xl bg-[#203D2B] p-6 text-white sm:p-8 lg:p-10">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-4">
                        {{-- Craftsman's profile photo, or the first letter of the workshop name --}}
                        @if ($craftsman->user?->avatar_url)
                            <img src="{{ $craftsman->user->avatar_url }}" alt="{{ $craftsman->workshop_name }}"
                                 class="h-16 w-16 shrink-0 rounded-full object-cover sm:h-20 sm:w-20">
                        @else
                            <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-white text-2xl font-extrabold text-[#203D2B] sm:h-20 sm:w-20 sm:text-3xl">
                                {{ strtoupper(mb_substr($craftsman->workshop_name, 0, 1)) }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-[#A7B99A]">Craftsman</p>
                            <h1 class="text-2xl font-semibold leading-tight sm:text-3xl lg:text-4xl">{{ $craftsman->workshop_name }}</h1>
                            @if ($craftsman->specialty)
                                <p class="mt-1 text-sm text-white/70 sm:text-base">{{ $craftsman->specialty }}</p>
                            @endif
                        </div>
                    </div>
                    @if ($craftsman->city)
                        <p class="flex items-center gap-1.5 text-sm text-white/70">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11.5a7 7 0 1 1 14 0C19 14.8 12 21 12 21Z" />
                                <circle cx="12" cy="9.5" r="2.5" />
                            </svg>
                            {{ $craftsman->city }}
                        </p>
                    @endif
                </div>

                @if ($craftsman->accepted_material_labels)
                    <div class="mt-6 flex flex-wrap items-center gap-2">
                        <span class="text-xs text-white/60">Works with:</span>
                        @foreach ($craftsman->accepted_material_labels as $material)
                            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white">{{ $material }}</span>
                        @endforeach
                    </div>
                @endif

                {{-- Impact of this workshop --}}
                <div class="mt-8 grid grid-cols-3 gap-3 border-t border-white/15 pt-6 sm:gap-6">
                    <div>
                        <p class="text-2xl font-extrabold sm:text-3xl">{{ $impact['products'] }}</p>
                        <p class="text-xs text-white/70 sm:text-sm">{{ Str::plural('product', $impact['products']) }} made</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold sm:text-3xl">{{ $nf($impact['water']) }}<span class="text-sm font-semibold text-[#A7B99A]"> L</span></p>
                        <p class="text-xs text-white/70 sm:text-sm">water saved</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold sm:text-3xl">{{ $nf($impact['co2'], 1) }}<span class="text-sm font-semibold text-[#A7B99A]"> kg</span></p>
                        <p class="text-xs text-white/70 sm:text-sm">CO₂ avoided</p>
                    </div>
                </div>
            </div>

            {{-- Portfolio --}}
            <h2 class="mt-12 text-lg font-semibold text-[#203D2B] sm:mt-14 sm:text-xl">What they made</h2>
            <p class="mt-1 text-sm">Every product below started as a damaged piece of clothing donated through EcoCycle.</p>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @forelse ($products as $product)
                    @php $item = $product->item; @endphp
                    <article class="overflow-hidden rounded-3xl bg-white shadow-sm">
                        <div class="relative h-56 bg-[#E9EFE4]">
                            @if ($product->product_photo_url)
                                <img src="{{ $product->product_photo_url }}" alt="{{ $product->product_name }}" class="h-full w-full object-cover">
                            @elseif ($item?->photo_url)
                                {{-- No product photo yet: show the original clothing --}}
                                <img src="{{ $item->photo_url }}" alt="{{ $item->category_label }}" class="h-full w-full object-cover opacity-80">
                                <span class="absolute bottom-3 left-3 rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#203D2B]">Before photo</span>
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-[#203D2B]/60">No photo</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="font-semibold text-[#203D2B]">{{ $product->product_name ?: 'Upcycled product' }}</h3>
                            @if ($item)
                                <p class="mt-1 text-sm text-[#426B49]">
                                    Made from: {{ $item->category_label }}@if ($item->material_label) ({{ $item->material_label }})@endif
                                </p>
                            @endif
                            @if ($product->completed_at)
                                <p class="mt-3 text-xs opacity-60">Finished {{ $product->completed_at->translatedFormat('d M Y') }}</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl bg-[#E9EFE4] p-6 text-center sm:p-8">
                        <p class="font-medium text-[#203D2B]">No products yet</p>
                        <p class="mt-1 text-sm">Products made by this workshop will appear here once they finish their first upcycle.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </section>
@endsection