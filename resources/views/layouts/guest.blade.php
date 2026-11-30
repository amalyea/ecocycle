<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EcoCycle') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream font-sans text-charcoal antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">

        {{-- Brand panel --}}
        <div class="relative hidden flex-col justify-between overflow-hidden bg-forest p-12 text-white lg:flex">
            <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-sage/20 blur-3xl"></div>

            <a href="/" class="relative text-2xl font-extrabold tracking-tight">
                Eco<span class="text-sage">Cycle</span>
            </a>

            <div class="relative">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-sage">
                    <span class="h-2 w-2 rounded-full bg-sage"></span>
                    Sustainable Fashion Movement
                </span>
                <h2 class="mt-7 text-5xl font-extrabold leading-tight tracking-tight">
                    Give your clothes <span class="text-sage">a second life.</span>
                </h2>
                <p class="mt-6 max-w-md leading-8 text-white/70">
                    Donate wearable pieces or turn damaged clothing into something new,
                    and see the real impact of every item you share.
                </p>
            </div>

            <p class="relative text-sm text-white/50">Small actions, meaningful impact.</p>
        </div>

        {{-- Form panel --}}
        <div class="flex flex-col justify-center px-6 py-12 sm:px-12">
            <div class="mx-auto w-full max-w-md">
                <a href="/" class="mb-10 inline-block text-2xl font-extrabold tracking-tight text-forest lg:hidden">
                    Eco<span class="text-leaf">Cycle</span>
                </a>

                <a href="/" class="mb-8 hidden text-sm font-semibold text-leaf transition hover:text-forest lg:inline-block">
                    ← Back to home
                </a>

                {{ $slot }}
            </div>
        </div>

    </div>
</body>
</html>