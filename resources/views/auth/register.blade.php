<x-guest-layout>
    <h1 class="text-3xl font-extrabold tracking-tight text-forest">Join EcoCycle</h1>
    <p class="mt-2 text-sm text-charcoal/70">Create an account and give your clothes a second life.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Full name')" />
            <x-text-input id="name" class="mt-1.5" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
            <x-text-input id="password_confirmation" class="mt-1.5" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <fieldset>
            <legend class="block text-sm font-semibold text-forest">I want to join as</legend>
            <div class="mt-2 grid grid-cols-2 gap-3">
                @foreach (['donor' => ['Donor', 'Upload clothes'], 'craftsman' => ['Craftsman', 'Upcycle clothes']] as $value => [$label, $hint])
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="{{ $value }}" class="peer sr-only" required
                               @checked(old('role', 'donor') === $value)>
                        <span class="block rounded-2xl border border-forest/15 bg-white p-4 transition hover:border-sage peer-checked:border-leaf peer-checked:bg-mint peer-checked:ring-1 peer-checked:ring-leaf peer-focus-visible:ring-2 peer-focus-visible:ring-leaf">
                            <span class="block text-sm font-bold text-forest">{{ $label }}</span>
                            <span class="block text-xs text-charcoal/60">{{ $hint }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </fieldset>

        <x-primary-button class="w-full">Create account</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-charcoal/70">
        Already have an account?
        <a href="{{ route('login') }}" class="font-bold text-leaf transition hover:text-forest">Log in</a>
    </p>
</x-guest-layout>