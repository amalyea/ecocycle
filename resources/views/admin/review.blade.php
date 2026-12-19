@extends('layouts.dashboard')
@section('title', 'Review item')

@section('content')
@php
    $claim = $item->donationClaim;
    $upcycle = $item->upcycleRequest;
    $aiKey = array_search($item->ai_prediction, $conditions, true) ?: null;   // 'wearable' | 'damaged' | null
    $pending = $item->status === 'pending_review';
    $statusLabel = ['pending_review' => 'Needs review', 'donation' => 'Donation path', 'upcycle' => 'Upcycle path'][$item->status] ?? $item->status;
@endphp

<div class="mx-auto max-w-5xl">
    <x-back-link :href="route('dashboard.admin')" label="Back to admin dashboard" class="mb-6" />

    <span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
        <span class="h-2 w-2 rounded-full bg-leaf"></span>
        Admin review
    </span>
    <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl">
        {{ $item->name ?: $item->category_label }} <span class="text-charcoal/40">#{{ $item->id }}</span>
    </h1>
    <p class="mt-3 max-w-2xl text-charcoal">
        Check the photo, then confirm or correct the AI prediction. Your decision is saved in the AI review log.
    </p>

    <section class="mt-8 grid gap-5 md:grid-cols-5">
        {{-- Photo --}}
        <div class="overflow-hidden rounded-3xl border border-mint bg-white shadow-sm md:col-span-2">
            @if ($item->photo_url)
                <img src="{{ $item->photo_url }}" alt="{{ $item->category_label }}" class="h-72 w-full object-cover md:h-full">
            @else
                <div class="flex h-72 items-center justify-center bg-cream text-sm text-charcoal/60 md:h-full">No photo</div>
            @endif
        </div>

        {{-- Details --}}
        <div class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7 md:col-span-3">
            <dl class="grid grid-cols-2 gap-x-6 gap-y-5 text-sm">
                <div>
                    <dt class="text-charcoal/60">Donor</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $item->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Status</dt>
                    <dd class="mt-1"><span class="rounded-full bg-sand/60 px-3 py-1 text-xs font-semibold text-charcoal">{{ $statusLabel }}</span></dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Category</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $item->category_label }}</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Material</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $item->material_label ?? '–' }}</dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">AI prediction</dt>
                    <dd class="mt-1 font-semibold text-forest">
                        {{ $item->ai_prediction ?? 'Not available' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-charcoal/60">Submitted</dt>
                    <dd class="mt-1 font-semibold text-forest">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</dd>
                </div>
            </dl>

            @if ($claim)
                <div class="mt-6 rounded-2xl bg-cream p-4 text-sm">
                    <p class="font-bold text-forest">Handover details</p>
                    <p class="mt-1 text-charcoal">{{ $methods[$claim->method] ?? $claim->method }} · {{ $claim->city }}@if ($claim->phone) · {{ $claim->phone }}@endif</p>
                    @if ($claim->notes)<p class="mt-1 text-charcoal/70">{{ $claim->notes }}</p>@endif
                </div>
            @elseif ($upcycle && $upcycle->notes)
                <div class="mt-6 rounded-2xl bg-cream p-4 text-sm">
                    <p class="font-bold text-forest">Notes for the craftsman</p>
                    <p class="mt-1 text-charcoal/70">{{ $upcycle->notes }}</p>
                </div>
            @endif
        </div>
    </section>

    @if ($pending)
        {{-- Decision form --}}
        <form method="POST" action="{{ route('admin.review.update', $item) }}"
              x-data="{ decision: @js(old('decision', $aiKey)), ai: @js($aiKey) }"
              class="mt-5 rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
            @csrf
            <h2 class="font-bold text-forest">Your decision</h2>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach (['wearable' => ['Wearable', 'Send to the donation path.'], 'damaged' => ['Damaged', 'Send to the upcycle path.']] as $key => [$label, $hint])
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border bg-white p-4 transition"
                           :class="decision === '{{ $key }}' ? 'border-leaf ring-1 ring-leaf' : 'border-forest/10 hover:border-sage'">
                        <input type="radio" name="decision" value="{{ $key }}" x-model="decision" required class="mt-1 h-4 w-4 shrink-0 accent-leaf">
                        <span>
                            <span class="block text-sm font-bold text-forest">{{ $label }}</span>
                            <span class="block text-xs leading-6 text-charcoal/70">{{ $hint }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('decision')" class="mt-2" />

            <div class="mt-5">
                <x-input-label for="reason">
                    Reason <span x-show="ai && decision && decision !== ai" class="text-leaf">(required: you are overriding the AI)</span>
                    <span x-show="!(ai && decision && decision !== ai)" class="font-normal text-charcoal/60">(optional)</span>
                </x-input-label>
                <textarea id="reason" name="reason" rows="3" x-bind:required="ai && decision && decision !== ai"
                          class="mt-2 block w-full rounded-xl border border-forest/15 bg-white px-4 py-3 text-sm text-charcoal placeholder:text-charcoal/40 focus:border-leaf focus:outline-none focus:ring-1 focus:ring-leaf"
                          placeholder="e.g. Small stain only, still wearable">{{ old('reason') }}</textarea>
                <x-input-error :messages="$errors->get('reason')" class="mt-2" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('dashboard.admin') }}"
                   class="rounded-full border border-forest/20 px-7 py-3 text-center text-sm font-semibold text-forest transition hover:bg-mint">Cancel</a>
                <x-primary-button>Save decision</x-primary-button>
            </div>
        </form>
    @endif

    {{-- Review history --}}
    @if ($item->aiReviewLogs->isNotEmpty())
        <section class="mt-5 rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7">
            <h2 class="font-bold text-forest">Review history</h2>
            <ul class="mt-4 divide-y divide-mint text-sm">
                @foreach ($item->aiReviewLogs as $log)
                    <li class="py-3">
                        <span class="font-semibold text-forest">AI: {{ $log->prediksi_ai }} → Admin: {{ $log->keputusan_admin }}</span>
                        <span class="text-charcoal/60">· {{ $log->created_at->translatedFormat('d M Y, H:i') }}</span>
                        @if ($log->alasan)<p class="mt-1 text-charcoal/70">{{ $log->alasan }}</p>@endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
@endsection
