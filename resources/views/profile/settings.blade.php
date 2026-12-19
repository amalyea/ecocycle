<x-app-layout>
    <x-slot name="header">
        <div class="mb-6"><x-back-link :href="route('profile.edit')" label="Back to profile" /></div>
        <!-- <span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
            <span class="h-2 w-2 rounded-full bg-leaf"></span>
            Account
        </span> -->
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl md:text-5xl">Settings</h1>
        <p class="mt-3 max-w-xl text-charcoal">Keep your account secure, or remove it if you no longer need it.</p>
    </x-slot>

    <div class="max-w-3xl space-y-5">
        <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>