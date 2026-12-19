
@props([
    'totalWaterSaved' => 0,
    'totalCo2Reduced' => 0,
    'totalItems' => 0,
    'impactLogs' => [],
])

<section class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#426B49]">
                EcoCycle / Your Impact
            </p>

            <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#203D2B]">
                Small actions, lasting impact.
            </h2>

            <p class="mt-2 text-sm text-[#657365]">
                See how your contribution helps create a more sustainable future.
            </p>
        </div>

        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#E9EFE4]">
            <i data-lucide="sprout" class="h-6 w-6 text-[#426B49]"></i>
        </div>
    </div>

    {{-- Impact Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        {{-- Water Saved --}}
        <div class="rounded-2xl border border-[#E9EFE4] bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF3F6]">
                    <i data-lucide="droplets" class="h-5 w-5 text-[#5689A0]"></i>
                </div>

                <span class="text-xs font-medium text-[#657365]">
                    Water Saved
                </span>
            </div>

            <p class="mt-5 text-3xl font-bold text-[#203D2B]">
                {{ number_format($totalWaterSaved, 0, ',', '.') }}
                <span class="text-base font-medium">L</span>
            </p>

            <p class="mt-2 text-sm text-[#657365]">
                Estimated water savings from your contributions.
            </p>
        </div>

        {{-- CO2 Reduced --}}
        <div class="rounded-2xl border border-[#E9EFE4] bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E9EFE4]">
                    <i data-lucide="cloud" class="h-5 w-5 text-[#426B49]"></i>
                </div>

                <span class="text-xs font-medium text-[#657365]">
                    CO₂ Reduced
                </span>
            </div>

            <p class="mt-5 text-3xl font-bold text-[#203D2B]">
                {{ number_format($totalCo2Reduced, 2, ',', '.') }}
                <span class="text-base font-medium">kg</span>
            </p>

            <p class="mt-2 text-sm text-[#657365]">
                Estimated reduction in carbon emissions.
            </p>
        </div>
    </div>

    {{-- Contribution Summary --}}
    <div class="flex items-center justify-between rounded-2xl bg-[#203D2B] p-6 text-white">
        <div>
            <p class="text-sm text-[#DCE8D7]">
                Successfully processed items
            </p>

            <p class="mt-2 text-3xl font-bold">
                {{ number_format($totalItems) }}
                <span class="text-base font-medium">items</span>
            </p>
        </div>

        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white/10">
            <i data-lucide="recycle" class="h-7 w-7 text-[#A7B99A]"></i>
        </div>
    </div>

    {{-- Impact History --}}
    <div class="overflow-hidden rounded-2xl border border-[#E9EFE4] bg-white">

        <div class="border-b border-[#E9EFE4] p-6">
            <h3 class="text-lg font-bold text-[#203D2B]">
                Impact History
            </h3>

            <p class="mt-1 text-sm text-[#657365]">
                Your completed donation and upcycle contributions.
            </p>
        </div>

        @forelse ($impactLogs as $log)
            <div class="flex items-center justify-between gap-4 border-b border-[#E9EFE4] p-5 last:border-0">

                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E9EFE4]">
                        <i data-lucide="shirt" class="h-5 w-5 text-[#426B49]"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate font-semibold text-[#203D2B]">
                            {{ $log->item?->category_label ?? 'Clothing item' }}
                        </p>

                        <p class="text-xs text-[#657365]">
                            {{ $log->created_at?->format('d M Y') ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="shrink-0 text-right">
                    <p class="font-semibold text-[#426B49]">
                        {{ number_format($log->water_saved, 0, ',', '.') }} L
                    </p>

                    <p class="text-xs text-[#657365]">
                        {{ number_format($log->co2_reduced, 2, ',', '.') }} kg CO₂
                    </p>
                </div>
            </div>
        @empty
            <div class="px-6 py-12 text-center">
                <i data-lucide="leaf" class="mx-auto h-10 w-10 text-[#A7B99A]"></i>

                <p class="mt-3 font-semibold text-[#203D2B]">
                    No impact recorded yet
                </p>

                <p class="mt-1 text-sm text-[#657365]">
                    Complete your first donation or upcycle to see your impact here.
                </p>
            </div>
        @endforelse

    </div>

    {{-- Information --}}
    <div class="rounded-xl border border-[#E9EFE4] bg-[#F7F7F1] p-5">
        <div class="flex items-start gap-3">
            <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-[#426B49]"></i>

            <div>
                <p class="font-semibold text-[#203D2B]">
                    About your environmental impact
                </p>

                <p class="mt-1 text-sm leading-relaxed text-[#657365]">
                    Environmental impact values are estimates based on
                    clothing-specific factors and the selected reuse pathway.
                    Impact is recorded only after an item has been completed
                    and verified.
                </p>
            </div>
        </div>
    </div>

</section>
