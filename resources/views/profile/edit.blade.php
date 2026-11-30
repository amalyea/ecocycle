<x-app-layout>
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
            <span class="h-2 w-2 rounded-full bg-leaf"></span>
            Account
        </span>
        <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-forest md:text-5xl">Profile</h1>
    </x-slot>

    <div class="max-w-3xl space-y-5">
        <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-3xl border border-mint bg-white p-7 shadow-sm sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>