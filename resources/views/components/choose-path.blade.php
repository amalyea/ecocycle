
<section class="bg-cream px-6 py-24 lg:px-12">
    <div class="mx-auto max-w-7xl">

        {{-- Section Heading --}}
        <div class="mx-auto mb-14 max-w-2xl text-center">
            <span class="text-sm font-bold uppercase tracking-[0.2em] text-leaf">
                Give Your Clothes a New Purpose
            </span>

            <h2 class="mt-4 text-4xl font-extrabold text-forest md:text-5xl">
                What would you like to do?
            </h2>

            <p class="mt-3 leading-8 text-gray-500">
                Every piece of clothing has potential.
                Choose the path that gives yours a better future.
            </p>
        </div>

        {{-- Path Cards --}}
        <div class="grid gap-8 md:grid-cols-2">

            {{-- DONATE CARD --}}
            <div class="group overflow-hidden rounded-[2rem] bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                <div class="relative h-72 overflow-hidden">
                    <img
                        src="{{ asset('images/donate-clothes.jpg') }}"
                        alt="Clothes prepared for donation"
                        class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                    >
                </div>

                <div class="p-8 md:p-10">
                    <span class="text-sm font-bold uppercase tracking-widest text-leaf">
                        Still wearable?
                    </span>

                    <h3 class="mt-3 text-3xl font-extrabold text-forest">
                        Give. Share. Donate.
                    </h3>

                    <p class="mt-3 leading-8 text-gray-500">
                        Your wearable clothes can find a new home.
                        Share what you no longer need and make a difference
                        in someone else's life.
                    </p>

                    <a href="{{ auth()->check() ? (auth()->user()->role === 'donor' ? route('donations.create') : route('dashboard')) : route('register') }}"
                       class="mt-8 inline-flex items-center gap-3 rounded-full bg-forest px-7 py-3.5 text-sm font-bold text-white transition hover:bg-leaf">
                        Explore Donation
                        <span>→</span>
                    </a>
                </div>
            </div>

            {{-- UPCYCLE CARD --}}
            <div class="group overflow-hidden rounded-[2rem] bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                <div class="relative h-72 overflow-hidden">
                    <img
                        src="{{ asset('images/upcycle-clothes.jpg') }}"
                        alt="Creative clothing upcycling"
                        class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                    >
                </div>

                <div class="p-8 md:p-10">
                    <span class="text-sm font-bold uppercase tracking-widest text-leaf">
                        Damaged or unusable?
                    </span>

                    <h3 class="mt-3 text-3xl font-extrabold text-forest">
                        Create. Transform. Renew.
                    </h3>

                    <p class="mt-3 leading-8 text-gray-500">
                        Don't throw damaged clothes away.
                        Turn old fabrics into something useful through
                        creative upcycling with local craftsmen.
                    </p>

                    <a href="{{ route('upcycle.index') }}"
                       class="mt-8 inline-flex items-center gap-3 rounded-full border border-forest px-7 py-3.5 text-sm font-bold text-forest transition hover:bg-forest hover:text-white">
                        Explore Upcycling
                        <span>→</span>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>
