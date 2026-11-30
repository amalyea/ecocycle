@php
    $user = auth()->user();
    $dashboardRoute = $user->role === 'admin' ? 'dashboard.admin' : 'dashboard.user';
    $onProfile = request()->routeIs('profile.*');

    $link = fn (bool $active) => $active
        ? 'text-sm font-semibold text-forest'
        : 'text-sm font-medium text-charcoal transition hover:text-leaf';
@endphp

<header class="sticky top-0 z-50 border-b border-mint bg-cream/95 backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-12">

        <a href="/" class="text-2xl font-extrabold tracking-tight text-forest">
            Eco<span class="text-leaf">Cycle</span>
        </a>

        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ route($dashboardRoute) }}" class="{{ $link(request()->routeIs('dashboard*')) }}">Dashboard</a>
            <a href="/" class="{{ $link(false) }}">Home</a>
        </div>

        <div class="flex items-center gap-3">

            {{-- Profile pill: avatar + name --}}
            <a href="{{ route('profile.edit') }}" title="Edit profile"
               class="flex items-center gap-3 rounded-full border border-forest/15 py-1.5 pl-1.5 pr-1.5 transition hover:bg-mint sm:pr-5 {{ $onProfile ? 'bg-mint' : 'bg-white' }}">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-forest text-sm font-bold text-white">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <span class="hidden text-left sm:block">
                    <span class="block text-sm font-semibold leading-tight text-forest">{{ Str::limit($user->name, 18) }}</span>
                </span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="rounded-full border border-forest/20 px-5 py-2.5 text-sm font-semibold text-forest transition hover:bg-mint">
                    Log out
                </button>
            </form>
        </div>
    </nav>

    {{-- Mobile links --}}
    <div class="flex gap-6 border-t border-mint px-6 py-3 md:hidden">
        <a href="{{ route($dashboardRoute) }}" class="{{ $link(request()->routeIs('dashboard*')) }}">Dashboard</a>
        <a href="/" class="{{ $link(false) }}">Home</a>
    </div>
</header>