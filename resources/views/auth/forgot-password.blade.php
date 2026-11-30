<x-guest-layout>
    <h1 class="text-3xl font-extrabold tracking-tight text-forest">Forgot your password?</h1>
    <p class="mt-2 text-sm leading-6 text-charcoal/70">
        Enter your email and we will send you a link to choose a new password.
    </p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">Send reset link</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-charcoal/70">
        <a href="{{ route('login') }}" class="font-bold text-leaf transition hover:text-forest">← Back to login</a>
    </p>
</x-guest-layout>