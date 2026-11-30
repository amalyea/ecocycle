<x-guest-layout>
    <h1 class="text-3xl font-extrabold tracking-tight text-forest">Welcome back</h1>
    <p class="mt-2 text-sm text-charcoal/70">Log in to track your impact and manage your clothes.</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-forest/30 text-leaf shadow-sm focus:ring-leaf">
                <span class="text-sm text-charcoal">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-leaf transition hover:text-forest">
                    Forgot password?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full">Log in</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-charcoal/70">
        New to EcoCycle?
        <a href="{{ route('register') }}" class="font-bold text-leaf transition hover:text-forest">Create an account</a>
    </p>
</x-guest-layout>