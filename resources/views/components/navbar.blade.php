<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-mint bg-cream/95 backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-12">

        {{-- Logo --}}
        <a href="/" class="text-2xl font-extrabold tracking-tight text-forest">
            Eco<span class="text-leaf">Cycle</span>
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-8 md:flex">
            <a href="/" class="text-sm font-semibold text-forest">Home</a>
            <a href="/#about" class="text-sm font-medium text-charcoal transition hover:text-leaf">About Us</a>
            <a href="/#how-it-works" class="text-sm font-medium text-charcoal transition hover:text-leaf">How It Works</a>
            <a href="/#impact" class="text-sm font-medium text-charcoal transition hover:text-leaf">Our Impact</a>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="rounded-full bg-forest px-6 py-3 text-sm font-semibold text-white transition hover:bg-leaf">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="hidden text-sm font-semibold text-forest transition hover:text-leaf sm:inline-block">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-full bg-forest px-6 py-3 text-sm font-semibold text-white transition hover:bg-leaf">
                    Get Started
                </a>
            @endauth

            {{-- Mobile menu button --}}
            <button type="button" @click="open = !open" class="rounded-full p-2 text-forest hover:bg-mint md:hidden" aria-label="Toggle menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile menu --}}
    <div x-show="open" style="display: none;" class="border-t border-mint px-6 pb-5 pt-3 md:hidden">
        <div class="flex flex-col gap-4">
            <a href="/#about" @click="open = false" class="text-sm font-medium text-charcoal">About Us</a>
            <a href="/#how-it-works" @click="open = false" class="text-sm font-medium text-charcoal">How It Works</a>
            <a href="/#impact" @click="open = false" class="text-sm font-medium text-charcoal">Our Impact</a>
            @guest
                <a href="{{ route('login') }}" class="text-sm font-semibold text-forest">Login</a>
            @endguest
        </div>
    </div>
</header>