@extends('layouts.dashboard')
@section('title', 'Workshop profile')

@section('content')
@php
    $field = 'mt-2 block w-full rounded-xl border border-forest/15 bg-white px-4 py-3 text-sm text-charcoal placeholder:text-charcoal/40 focus:border-leaf focus:outline-none focus:ring-1 focus:ring-leaf';
    $selected = old('accepted_materials', $craftsman?->accepted_materials ?? []);
@endphp

<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <x-back-link :href="$craftsman ? route('craftsman.requests.index') : url('/')"
                     :label="$craftsman ? 'Back to upcycle queue' : 'Back to home'" />
    </div>

    <x-flash class="mb-6" />

    <!-- <span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
        <span class="h-2 w-2 rounded-full bg-leaf"></span>
        Craftsman
    </span> -->
    <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl">
        {{ $craftsman ? 'Your workshop' : 'Set up your workshop' }}
    </h1>
    <p class="mt-3 max-w-xl text-charcoal">
        Tell donors who you are, and choose the materials you work with. We use them to show you matching clothes first.
    </p>

    <form method="POST" action="{{ route('craftsman.profile.update') }}"
          class="mt-8 space-y-6 rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <x-input-label for="workshop_name" value="Workshop name *" />
            <input id="workshop_name" name="workshop_name" type="text" required maxlength="100" class="{{ $field }}"
                   value="{{ old('workshop_name', $craftsman?->workshop_name) }}" placeholder="e.g. Sari Upcycle Studio">
            <x-input-error :messages="$errors->get('workshop_name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="specialty" value="Specialty (optional)" />
            <input id="specialty" name="specialty" type="text" maxlength="150" class="{{ $field }}"
                   value="{{ old('specialty', $craftsman?->specialty) }}" placeholder="e.g. Tote bags from old denim">
            <x-input-error :messages="$errors->get('specialty')" class="mt-2" />
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <x-input-label for="city" value="City (optional)" />
                <input id="city" name="city" type="text" maxlength="100" class="{{ $field }}"
                       value="{{ old('city', $craftsman?->city) }}" placeholder="e.g. Denpasar">
                <x-input-error :messages="$errors->get('city')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="phone" value="Phone (optional)" />
                <input id="phone" name="phone" type="tel" maxlength="20" class="{{ $field }}"
                       value="{{ old('phone', $craftsman?->phone) }}" placeholder="+62 ...">
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
        </div>

        <fieldset>
            <legend class="block text-sm font-semibold text-forest">Materials you accept</legend>
            <p class="mt-1 text-xs text-charcoal/60">Leave everything unchecked to see every material.</p>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($materials as $value => $label)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="accepted_materials[]" value="{{ $value }}" class="peer sr-only"
                               @checked(in_array($value, $selected, true))>
                        <span class="inline-flex items-center gap-2 rounded-full border border-forest/15 bg-white px-4 py-2 text-sm font-medium text-charcoal transition hover:border-sage peer-checked:border-leaf peer-checked:bg-mint peer-checked:text-forest peer-focus-visible:ring-2 peer-focus-visible:ring-leaf">
                            {{ $label }}
                        </span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('accepted_materials')" class="mt-2" />
        </fieldset>

        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
            @if ($craftsman)
                <a href="{{ route('craftsman.requests.index') }}"
                   class="rounded-full border border-forest/20 px-7 py-3 text-center text-sm font-semibold text-forest transition hover:bg-mint">Cancel</a>
            @endif
            <x-primary-button>{{ $craftsman ? 'Save changes' : 'Save and see requests' }}</x-primary-button>
        </div>
    </form>
</div>
@endsection