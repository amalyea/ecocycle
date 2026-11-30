
<section class="relative overflow-hidden bg-cream">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 md:grid-cols-2 md:py-24 lg:px-12">

        {{-- LEFT: Hero Content --}}
        <div class="relative z-10">

            <span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
                <span class="h-2 w-2 rounded-full bg-leaf"></span>
                Sustainable Fashion Movement
            </span>

            <h1 class="mt-7 text-5xl font-extrabold leading-tight tracking-tight text-forest md:text-6xl lg:text-7xl">
                Give Your Clothes
                <span class="text-leaf">a Second Life.</span>
            </h1>

            <p class="mt-6 max-w-lg text-base leading-8 text-charcoal md:text-lg">
                Don't let your unused clothes go to waste.
                Donate wearable pieces or transform damaged
                clothing into something meaningful with EcoCycle.
            </p>

            {{-- CTA Buttons --}}
            <div class="mt-9 flex flex-wrap gap-4">

<a href="{{ auth()->check() ? route('dashboard') : route('register') }}"                   class="rounded-full bg-forest px-8 py-4 text-sm font-bold text-white shadow-lg shadow-forest/10 transition hover:-translate-y-1 hover:bg-leaf">
                    Start Recycling
                    <span class="ml-2">→</span>
                </a>

                <a href="#how-it-works"
                   class="rounded-full border border-forest/20 px-8 py-4 text-sm font-bold text-forest transition hover:bg-mint">
                    Discover How
                </a>

            </div>

            {{-- Small Supporting Text --}}
            <div class="mt-12 flex items-center gap-4">
                <div class="flex -space-x-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-cream bg-sage text-sm">🌱</div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-cream bg-sand text-sm">♻️</div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-cream bg-mint text-sm">🌍</div>
                </div>

                <p class="text-xs leading-5 text-charcoal">
                    Small actions, <br>
                    <span class="font-bold text-forest">meaningful impact.</span>
                </p>
            </div>

        </div>

        {{-- RIGHT: Hero Image --}}
        <div class="relative">

            <div class="absolute -right-5 -top-5 h-40 w-40 rounded-full bg-sage/30 blur-3xl"></div>

            <div class="relative overflow-hidden rounded-[2rem] bg-mint shadow-xl shadow-forest/10">
                <img
                    src="{{ asset('images/hero-clothes.jpg') }}"
                    alt="Sustainable clothing collection"
                    class="h-[420px] w-full object-cover md:h-[560px]"
                >
            </div>

            {{-- Floating Information Card --}}
            <div class="absolute -bottom-6 -left-5 rounded-2xl border border-white/60 bg-white p-5 shadow-xl md:-left-10">
                <p class="text-xs font-medium text-gray-500">
                    Every piece matters
                </p>
                <p class="mt-1 text-lg font-extrabold text-forest">
                    Wear. Reuse. Renew.
                </p>
            </div>

        </div>

    </div>
</section>