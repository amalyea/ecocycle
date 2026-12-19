@extends('layouts.app')

@section('title', 'EcoCycle | Impact')

@section('content')
    @include('components.navbar')

    <section class="py-12">
        <div class="mx-auto max-w-6xl px-6">

            <p class="text-sm font-medium text-[#426B49]">Your impact</p>
            <h1 class="mt-2 text-3xl font-semibold text-[#203D2B] sm:text-4xl">
                Every piece gets a second life
            </h1>
            <p class="mt-3 max-w-xl">
                Impact is counted only for items that have been completed and verified.
            </p>

            {{-- Stat cards --}}
            <div class="mt-10 grid gap-5 sm:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm">Water saved</p>
                    <p class="mt-2 text-3xl font-semibold text-[#203D2B]">
                        {{ number_format($totals['water']) }}
                        <span class="text-lg font-medium">L</span>
                    </p>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm">CO₂ reduced</p>
                    <p class="mt-2 text-3xl font-semibold text-[#203D2B]">
                        {{ number_format($totals['co2'], 1) }}
                        <span class="text-lg font-medium">kg</span>
                    </p>
                </div>

                <div class="rounded-3xl bg-[#203D2B] p-6 shadow-sm">
                    <p class="text-sm text-[#E9EFE4]">Items completed</p>
                    <p class="mt-2 text-3xl font-semibold text-white">{{ $totals['items'] }}</p>
                </div>
            </div>

            {{-- Recent activity --}}
            <div class="mt-10 rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-[#203D2B]">Recent activity</h2>

                @forelse ($recent as $log)
                    <div class="mt-4 flex items-center justify-between border-t border-[#E9EFE4] pt-4">
                        <div>
                            <p class="font-medium">
                                {{ $log->pathway === 'upcycle' ? 'Upcycled' : 'Donated' }} item #{{ $log->item_id }}
                            </p>
                            <p class="text-sm opacity-70">{{ $log->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right text-sm text-[#426B49]">
                            <p>{{ number_format($log->water_saved) }} L water</p>
                            <p>{{ number_format($log->co2_reduced, 1) }} kg CO₂</p>
                        </div>
                    </div>
                @empty
                    <div class="mt-4 rounded-2xl bg-[#E9EFE4] p-6 text-center">
                        <p class="font-medium text-[#203D2B]">No impact yet</p>
                        <p class="mt-1 text-sm">
                            Your impact appears here once an item is completed.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>
@endsection