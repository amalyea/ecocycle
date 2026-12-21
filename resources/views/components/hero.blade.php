
<section class="relative overflow-hidden bg-cream">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-6 md:grid-cols-2 md:py-10 lg:px-12">

        {{-- LEFT: Hero Content --}}
        <div class="relative z-10">

            <h1 class="text-5xl font-extrabold leading-tight tracking-tight text-forest md:text-6xl lg:text-7xl">
                Give Your Clothes
                <span class="text-leaf">a Second Life.</span>
            </h1>

            <p class="mt-6 max-w-lg text-base leading-8 text-charcoal md:text-lg">
                Donate, upcycle, and make a difference with EcoCycle
            </p>

            {{-- CTA Buttons --}}
            <div class="mt-9 flex flex-wrap gap-4">

                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
                   class="rounded-full bg-forest px-8 py-4 text-sm font-bold text-white shadow-lg shadow-forest/10 transition hover:-translate-y-1 hover:bg-leaf">
                    Start Recycling
                    <span class="ml-2">→</span>
                </a>

                <a href="#how-it-works"
                   class="rounded-full border border-forest/20 px-8 py-4 text-sm font-bold text-forest transition hover:bg-mint">
                    Discover How
                </a>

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

        </div>

    </div>
</section>
