@php
    // $impact is provided by HomeController. Fallback keeps the page safe if it is missing.
    $impact = $impact ?? ['items' => 0, 'water' => 0, 'co2' => 0];
@endphp

<section id="impact" class="bg-forest px-6 py-24 text-white lg:px-12">
    <div class="mx-auto max-w-7xl">

        <div class="mb-14 max-w-2xl">
            <span class="text-sm font-bold uppercase tracking-[0.2em] text-sage">Our Impact</span>
            <h2 class="mt-4 text-4xl font-extrabold leading-tight md:text-5xl">
                Small actions, <span class="text-sage">measurable impact.</span>
            </h2>
            <p class="mt-5 leading-8 text-white/70">
                Every clothing item that completes its journey adds to the water and CO₂ we help save.
            </p>
        </div>

        {{-- Live platform numbers --}}
        <div class="grid gap-6 md:grid-cols-3">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8">
                <p class="text-4xl font-extrabold">{{ number_format($impact['items']) }}</p>
                <p class="mt-2 text-sm text-white/70">Clothing items given a second life</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8">
                <p class="text-4xl font-extrabold">{{ number_format($impact['water']) }} <span class="text-lg font-semibold text-sage">L</span></p>
                <p class="mt-2 text-sm text-white/70">Water saved</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8">
                <p class="text-4xl font-extrabold">{{ number_format($impact['co2']) }} <span class="text-lg font-semibold text-sage">kg</span></p>
                <p class="mt-2 text-sm text-white/70">CO₂ emissions avoided</p>
            </div>
        </div>

        {{-- Why it matters --}}
        <div class="mt-6 rounded-3xl bg-mint p-8 text-forest md:flex md:items-center md:justify-between md:gap-10">
            <p class="leading-8">
                <span class="font-bold">Why it matters:</span>
                Indonesia produced about 2.3 million tons of clothing waste in 2021,
                and only around 0.3 million tons were recycled.
            </p>
            <p class="mt-4 shrink-0 text-xs text-charcoal/60 md:mt-0">Source: KLHK (SIPSN), via GoodStats, 2023</p>
        </div>

    </div>
</section>