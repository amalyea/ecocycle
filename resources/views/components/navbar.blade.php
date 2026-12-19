{{--
    EcoCycle navbar: ONE navbar for every page (landing, upcycle, dashboards, upload, profile).
    - Guests see the landing sections; logged-in users see links for their role.
    - Desktop (lg and up): inline links + profile menu (Profile, Settings, Log out).
    - Mobile/tablet: hamburger button opens a full-width panel with every link.
    Uses Alpine.js (already loaded in resources/js/app.js).
--}}
@php
    $user = auth()->user();
    $role = $user?->role;

    // [label, url, isActive]
    if (! $user) {
        $links = [
            ['Home', url('/'), request()->routeIs('home')],
            ['About Us', url('/#about'), false],
            ['How It Works', url('/#how-it-works'), false],
            ['Our Impact', url('/#impact'), false],
            ['Upcycle', route('upcycle.index'), request()->routeIs('upcycle.*')],
        ];
    } elseif ($role === 'craftsman') {
        $links = [
            ['Home', url('/'), request()->routeIs('home')],
            ['Upcycle Queue', route('craftsman.requests.index'), request()->routeIs('dashboard', 'dashboard.user', 'craftsman.requests.*')],
            ['My Workshop', route('craftsman.profile.edit'), request()->routeIs('craftsman.profile.*')],
            ['Upcycle', route('upcycle.index'), request()->routeIs('upcycle.*')],
        ];
    } elseif ($role === 'admin') {
        $links = [
            ['Home', url('/'), request()->routeIs('home')],
            ['Dashboard', route('dashboard'), request()->routeIs('dashboard', 'dashboard.admin', 'admin.review.*')],
            ['Donations', route('admin.donations.index'), request()->routeIs('admin.donations.*')],
            ['Upcycle', route('upcycle.index'), request()->routeIs('upcycle.*')],
        ];
    } else {
        // donor
        $links = [
            ['Home', url('/'), request()->routeIs('home')],
            ['Dashboard', route('dashboard'), request()->routeIs('dashboard', 'dashboard.user')],
            ['Donate', route('donations.create'), request()->routeIs('donations.create')],
            ['Upcycle', route('upcycle.index'), request()->routeIs('upcycle.*')],
            ['My Impact', route('dashboard.impact'), request()->routeIs('dashboard.impact')],
        ];
    }

    $roleLabel = ['donor' => 'Donor', 'craftsman' => 'Craftsman', 'admin' => 'Admin'][$role] ?? null;

    $desktopLink = fn (bool $active) => $active
        ? 'text-sm font-semibold text-forest'
        : 'text-sm font-medium text-charcoal transition hover:text-leaf';

    $mobileLink = fn (bool $active) => $active
        ? 'flex items-center justify-between rounded-2xl bg-mint px-4 py-3 text-base font-semibold text-forest'
        : 'flex items-center justify-between rounded-2xl px-4 py-3 text-base font-medium text-charcoal transition hover:bg-mint/60';

    // Profile menu: Profile = personal data + item tracking (incl. item detail page), Settings = password + delete account
    $onProfile = request()->routeIs('profile.edit', 'donations.show');
    $onSettings = request()->routeIs('profile.settings');
@endphp

<header x-data="{ open: false }"
        @keydown.escape.window="open = false"
        @resize.window="if (window.innerWidth >= 1024) open = false"
        class="sticky top-0 z-50 border-b border-mint bg-cream/95 backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-12 lg:py-5">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="shrink-0 text-2xl font-extrabold tracking-tight text-forest">
            Eco<span class="text-leaf">Cycle</span>
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-8 lg:flex">
            @foreach ($links as [$label, $href, $active])
                <a href="{{ $href }}" class="{{ $desktopLink($active) }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-2 sm:gap-3">
            @auth
                {{-- Profile menu (desktop) --}}
                <div x-data="{ menu: false }" @click.outside="menu = false" class="relative hidden lg:block">
                    <button type="button" @click="menu = !menu" :aria-expanded="menu.toString()"
                            class="flex items-center gap-3 rounded-full border border-forest/15 py-1.5 pl-1.5 pr-4 transition hover:bg-mint {{ $onProfile || $onSettings ? 'bg-mint' : 'bg-white' }}">
                        <x-avatar :user="$user" class="h-9 w-9 text-sm" />
                        <span class="text-sm font-semibold text-forest">{{ Str::limit($user->name, 16) }}</span>
                        <svg class="h-4 w-4 text-forest/60 transition" :class="menu && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div x-show="menu" x-transition.origin.top.right style="display: none;"
                         class="absolute right-0 mt-3 w-64 overflow-hidden rounded-2xl border border-mint bg-white shadow-lg shadow-forest/10">
                        <div class="border-b border-mint px-5 py-4">
                            <p class="truncate text-sm font-semibold text-forest">{{ $user->name }}</p>
                            <p class="truncate text-xs text-charcoal/60">{{ $user->email }}</p>
                            @if ($roleLabel)
                                <span class="mt-2 inline-flex rounded-full bg-mint px-3 py-1 text-xs font-semibold text-leaf">{{ $roleLabel }}</span>
                            @endif
                        </div>
                        <div class="p-2">
                            <a href="{{ route('profile.edit') }}"
                               class="block rounded-xl px-3 py-2.5 text-sm font-medium transition hover:bg-mint {{ $onProfile ? 'bg-mint text-forest' : 'text-charcoal' }}">
                                Profile
                                <span class="block text-xs font-normal text-charcoal/50">{{ $role === 'donor' ? 'Personal data and item tracking' : 'Personal data' }}</span>
                            </a>
                            <a href="{{ route('profile.settings') }}"
                               class="block rounded-xl px-3 py-2.5 text-sm font-medium transition hover:bg-mint {{ $onSettings ? 'bg-mint text-forest' : 'text-charcoal' }}">
                                Settings
                                <span class="block text-xs font-normal text-charcoal/50">Password and account</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-mint pt-1">
                                @csrf
                                <button type="submit" class="block w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-charcoal transition hover:bg-mint">Log out</button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Avatar shortcut (mobile) --}}
                <a href="{{ route('profile.edit') }}" title="Profile" class="lg:hidden">
                    <x-avatar :user="$user" class="h-10 w-10 text-sm" />
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="hidden text-sm font-semibold text-forest transition hover:text-leaf lg:inline-block">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="hidden rounded-full bg-forest px-6 py-3 text-sm font-semibold text-white transition hover:bg-leaf sm:inline-flex">
                    Get Started
                </a>
            @endauth

            {{-- Hamburger (mobile + tablet) --}}
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu"
                    class="flex h-10 w-10 items-center justify-center rounded-full text-forest transition hover:bg-mint lg:hidden"
                    aria-label="Toggle menu">
                <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="open" style="display: none;" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile / tablet menu --}}
    <div id="mobile-menu" x-show="open" x-transition.opacity.duration.150ms style="display: none;"
         class="max-h-[calc(100dvh-4.5rem)] overflow-y-auto border-t border-mint bg-cream lg:hidden">
        <div class="mx-auto max-w-7xl px-4 pb-6 pt-3 sm:px-6">
            <div class="flex flex-col gap-1">
                @foreach ($links as [$label, $href, $active])
                    <a href="{{ $href }}" @click="open = false" class="{{ $mobileLink($active) }}">
                        {{ $label }}
                        @if ($active)<span class="h-2 w-2 rounded-full bg-leaf"></span>@endif
                    </a>
                @endforeach
            </div>

            <div class="mt-4 border-t border-mint pt-4">
                @auth
                    <div class="flex items-center gap-3 px-4">
                        <x-avatar :user="$user" class="h-10 w-10 text-sm" />
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-forest">{{ $user->name }}</p>
                            <p class="truncate text-xs text-charcoal/60">{{ $user->email }}@if ($roleLabel) · {{ $roleLabel }}@endif</p>
                        </div>
                    </div>

                    {{-- Profile, Settings, Log out --}}
                    <div class="mt-3 flex flex-col gap-1">
                        <a href="{{ route('profile.edit') }}" @click="open = false" class="{{ $mobileLink($onProfile) }}">
                            Profile
                            @if ($onProfile)<span class="h-2 w-2 rounded-full bg-leaf"></span>@endif
                        </a>
                        <a href="{{ route('profile.settings') }}" @click="open = false" class="{{ $mobileLink($onSettings) }}">
                            Settings
                            @if ($onSettings)<span class="h-2 w-2 rounded-full bg-leaf"></span>@endif
                        </a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="w-full rounded-full bg-forest px-5 py-3 text-sm font-semibold text-white transition hover:bg-leaf">
                            Log out
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}"
                           class="rounded-full border border-forest/20 px-5 py-3 text-center text-sm font-semibold text-forest transition hover:bg-mint">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="rounded-full bg-forest px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-leaf">
                            Get Started
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>