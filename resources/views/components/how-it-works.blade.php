@php
    // Icon files must be inside public/images/. Change only the file names.
    $steps = [
        [
            'icon'  => 'icon6.png',
            'title' => 'Upload Your Clothes',
            'text'  => 'Take a photo of your clothing, then provide details such as category, material, and weight.',
        ],
        [
            'icon'  => 'icon7.png',
            'title' => 'AI Classification',
            'text'  => 'Our AI helps identify whether your clothes are still wearable or better suited for upcycling.',
        ],
        [
            'icon'  => 'icon8.png',
            'title' => 'Find a New Purpose',
            'text'  => 'Donate wearable clothes or send damaged fabrics to the upcycling process with local craftsmen.',
        ],
        [
            'icon'  => 'icon9.png',
            'title' => 'Track Your Impact',
            'text'  => 'Follow your clothing journey and see the environmental impact of successfully processed items.',
        ],
    ];

    // Icon display: the box is the visible area, the scale zooms in on the drawing
    // (the zoom clips the empty margins that exist inside the PNG files).
    $iconBox   = 'h-52';       // visible height
    $iconScale = 'scale-150';  // scale-125, scale-150, scale-175, scale-200
@endphp

<section id="how-it-works" class="bg-white px-6 py-24 lg:px-12">
    <div class="mx-auto max-w-7xl">

        {{-- Section Heading --}}
        <div class="mx-auto mb-16 max-w-2xl text-center">
            <span class="text-sm font-bold uppercase tracking-[0.2em] text-leaf">
                Simple Process, Meaningful Impact
            </span>

            <h2 class="mt-4 text-4xl font-extrabold leading-tight text-forest md:text-5xl">
                A new life for your clothes,
                <span class="text-leaf">in four steps.</span>
            </h2>

            <p class="mt-5 leading-8 text-charcoal/70">
                Making sustainable fashion easier, one clothing item at a time.
            </p>
        </div>

        {{-- Steps --}}
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $step)
                <div class="relative rounded-3xl bg-cream p-8 text-center transition duration-300 hover:-translate-y-2 hover:shadow-lg">

                    <div class="{{ $iconBox }} flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/' . $step['icon']) }}"
                             alt="{{ $step['title'] }}"
                             class="{{ $iconScale }} h-full w-auto max-w-none object-contain mix-blend-multiply">
                    </div>

                    <span class="mt-8 block text-xs font-extrabold uppercase tracking-widest text-leaf">
                        Step {{ sprintf('%02d', $loop->iteration) }}
                    </span>

                    <h3 class="mt-3 text-xl font-extrabold text-forest">
                        {{ $step['title'] }}
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-charcoal/70">
                        {{ $step['text'] }}
                    </p>

                </div>
            @endforeach
        </div>
    </div>
</section>
