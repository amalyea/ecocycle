@php
    // Icon files must be inside public/images/. Change only the file names.
    // $missionIcon = 'star.png';

    $values = [
        [
            'icon'  => 'icon11.png',
            'title' => 'Sustainability',
            'text'  => 'Reduce textile waste by giving clothes a longer life.',
        ],
        [
            'icon'  => 'icon12.png',
            'title' => 'Community',
            'text'  => 'Connect donors, recipients, and local craftsmen.',
        ],
        [
            'icon'  => 'icon14.png',
            'title' => 'Circular Fashion',
            'text'  => 'Encourage reuse and upcycling instead of disposal.',
        ],
    ];

    // Value card icons: the rounded box and the image inside it
    $iconBox = 'h-16 w-16';   // box size: h-14 w-14 (smaller), h-20 w-20 (bigger)
    $iconImg = 'h-10 w-10';   // image size: h-8 w-8 (smaller), h-12 w-12 (bigger)

    // Mission icon (top right of the green card)
    $missionBox = 'h-16 w-16';
    $missionImg = 'h-10 w-10';
@endphp

<section id="about" class="bg-white px-6 py-24 lg:px-12">
    <div class="mx-auto max-w-7xl">

        {{-- Section Heading --}}
        <div class="mb-16 max-w-2xl">
            <span class="text-sm font-bold uppercase tracking-[0.2em] text-leaf">
                About EcoCycle
            </span>

            <h2 class="mt-4 text-4xl font-extrabold leading-tight text-forest md:text-5xl">
                A better future starts with
                <span class="text-leaf">what we wear.</span>
            </h2>
        </div>

        {{-- Main Content --}}
        <div class="grid items-center gap-14 md:grid-cols-2">

            {{-- Left Content --}}
            <div>
                <p class="text-lg leading-9 text-charcoal">
                    Every year, countless clothes end up unused or thrown away.
                    EcoCycle gives them another chance by connecting people
                    with meaningful ways to extend the life of their clothing.
                </p>

                <p class="mt-6 leading-8 text-charcoal/70">
                    Whether your clothes are still wearable or no longer in
                    good condition, we help you find the right next step.
                    Donate what can be reused, or transform what cannot.
                </p>

                <a href="#how-it-works"
                   class="mt-8 inline-flex items-center gap-3 font-bold text-leaf transition hover:gap-5">
                    Discover our process
                    <span>→</span>
                </a>
            </div>

            {{-- Right Content --}}
            <div class="relative rounded-[2rem] bg-mint p-8 md:p-12">

                {{-- Mission icon in a white rounded box --}}
                {{-- <div class="absolute right-8 top-8 flex {{ $missionBox }} items-center justify-center rounded-2xl bg-white">
                    <img src="{{ asset('images/' . $missionIcon) }}"
                         alt=""
                         class="{{ $missionImg }} object-contain">
                </div> --}}

                <p class="text-sm font-bold uppercase tracking-widest text-leaf">
                    Our Mission
                </p>

                <h3 class="mt-5 text-3xl font-extrabold leading-snug text-forest">
                    Turning unwanted clothes into new opportunities.
                </h3>

                <p class="mt-5 leading-8 text-charcoal">
                    We believe every piece of clothing deserves a second
                    chance, whether through donation or creative upcycling.
                </p>

                <div class="mt-10 border-t border-forest/10 pt-6">
                    <p class="text-sm font-semibold text-forest">
                        Reduce waste. Create value. Inspire change.
                    </p>
                </div>

            </div>

        </div>

        {{-- Value Cards --}}
        <div class="mt-20 grid gap-6 md:grid-cols-3">
            @foreach ($values as $value)
                <div class="rounded-2xl bg-cream p-8 transition hover:-translate-y-1">

                    {{-- Icon in a rounded mint box --}}
                    <div class="flex {{ $iconBox }} items-center justify-center rounded-2xl bg-mint">
                        <img src="{{ asset('images/' . $value['icon']) }}"
                             alt="{{ $value['title'] }}"
                             class="{{ $iconImg }} object-contain mix-blend-multiply">
                    </div>

                    <h4 class="mt-5 text-xl font-bold text-forest">
                        {{ $value['title'] }}
                    </h4>
                    <p class="mt-3 text-sm leading-7 text-charcoal/70">
                        {{ $value['text'] }}
                    </p>
                </div>
            @endforeach
        </div>

    </div>
</section>