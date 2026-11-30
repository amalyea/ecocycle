@extends('layouts.dashboard')
@section('title', 'Donate')

@section('content')
@php
    $field = 'block w-full rounded-xl border-forest/15 bg-white px-4 py-3 text-sm text-charcoal shadow-none placeholder:text-charcoal/40 focus:border-leaf focus:ring-1 focus:ring-leaf';
    $readonly = 'block w-full rounded-xl border-forest/10 bg-cream px-4 py-3 text-sm text-charcoal/70';
@endphp

{{-- Heading band --}}
<section class="rounded-[2rem] bg-forest px-6 pb-40 pt-14 text-center text-white md:pt-16">
    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-sage">
        <span class="h-2 w-2 rounded-full bg-sage"></span>
        Donate
    </span>
    <h1 class="mt-6 text-4xl font-extrabold tracking-tight md:text-5xl">Register your donation</h1>
    <p class="mx-auto mt-4 max-w-xl leading-8 text-white/70">
        Fill in the form below and we'll arrange everything.
    </p>
</section>

{{-- Form card --}}
<div class="relative mx-auto -mt-28 max-w-4xl rounded-[2rem] border border-mint bg-white p-7 shadow-sm md:p-12"
     x-data="donationForm(@js($ai), @js(old('condition')))">

    @if ($errors->any())
        <div class="mb-8 rounded-2xl border border-sand bg-sand/30 p-5 text-sm text-charcoal">
            <p class="font-bold text-forest">Please check the form again.</p>
            <p class="mt-1">For security reasons the browser clears the selected photo, so please choose it again.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('donations.store') }}" enctype="multipart/form-data" class="space-y-10">
        @csrf

        {{-- 01. Your details (from the logged-in account) --}}
        <fieldset>
            <legend class="text-xs font-extrabold uppercase tracking-widest text-leaf">01 · Your details</legend>
            <div class="mt-5 grid gap-6 md:grid-cols-2">
                <div>
                    <x-input-label for="name" value="Full name" />
                    <input id="name" type="text" value="{{ $user->name }}" readonly class="mt-2 {{ $readonly }}">
                </div>
                <div>
                    <x-input-label for="email" value="Email" />
                    <input id="email" type="email" value="{{ $user->email }}" readonly class="mt-2 {{ $readonly }}">
                </div>
            </div>
            <p class="mt-2 text-xs text-charcoal/60">
                Taken from your account. You can change them in
                <a href="{{ route('profile.edit') }}" class="font-semibold text-leaf hover:text-forest">your profile</a>.
            </p>
        </fieldset>

        {{-- 02. Clothing + AI --}}
        <fieldset>
            <legend class="text-xs font-extrabold uppercase tracking-widest text-leaf">02 · Your clothing</legend>

            <div class="mt-5 grid gap-6 md:grid-cols-2">
                {{-- Photo upload --}}
                <div>
                    <x-input-label for="photo" value="Clothing photo *" />
                    <label for="photo"
                           class="mt-2 flex h-64 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-sage bg-cream text-center transition hover:bg-mint">
                        <template x-if="preview">
                            <img :src="preview" alt="Selected clothing photo" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!preview">
                            <span class="px-6">
                                <span class="block text-3xl">📸</span>
                                <span class="mt-3 block text-sm font-semibold text-forest">Click to upload a photo</span>
                                <span class="mt-1 block text-xs text-charcoal/60">JPG, PNG or WEBP, max 5 MB</span>
                            </span>
                        </template>
                    </label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required
                           class="sr-only" @change="onPhoto($event)">
                    <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                </div>

                {{-- Clothing information --}}
                <div class="space-y-6">
                    <div>
                        <x-input-label for="category" value="Category *" />
                        <select id="category" name="category" required class="mt-2 {{ $field }}">
                            <option value="" disabled @selected(! old('category'))>Choose a category</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="material" value="Main material *" />
                        <select id="material" name="material" required class="mt-2 {{ $field }}">
                            <option value="" disabled @selected(! old('material'))>Choose a material</option>
                            @foreach ($materials as $value => $label)
                                <option value="{{ $value }}" @selected(old('material') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('material')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="weight_kg" value="Estimated weight (kg) *" />
                        <x-text-input id="weight_kg" name="weight_kg" type="number" step="0.01" min="0.05" max="50"
                                      class="mt-2" placeholder="e.g. 0.4" :value="old('weight_kg')" required />
                        <x-input-error :messages="$errors->get('weight_kg')" class="mt-2" />
                    </div>
                </div>
            </div>

            {{-- AI result --}}
            <div class="mt-6 rounded-2xl bg-mint p-6">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-xl">🤖</span>
                    <div class="text-sm leading-7">
                        <p class="font-bold text-forest">AI condition check</p>

                        <p x-show="aiStatus === 'idle'" class="text-charcoal">
                            Upload a photo and our AI will suggest whether it is still wearable or better suited for upcycling.
                        </p>
                        <p x-show="aiStatus === 'loading'" style="display: none;" class="text-charcoal">Analysing your photo…</p>
                        <p x-show="aiStatus === 'done'" style="display: none;" class="text-charcoal">
                            Prediction: <span class="font-bold text-forest" x-text="labelOf(prediction)"></span>
                            · <span x-text="confidence + '% confidence'"></span>
                        </p>
                        <p x-show="aiStatus === 'unavailable' || aiStatus === 'error'" style="display: none;" class="text-charcoal">
                            <span x-text="aiStatus === 'error' ? 'We could not analyse this photo.' : 'AI classification is not available right now.'"></span>
                            Choose the condition yourself, then an admin will verify it.
                        </p>

                        <p x-show="photoChosen && needsReview && aiStatus !== 'loading'" style="display: none;"
                           class="mt-2 inline-flex rounded-full bg-sand/60 px-3 py-1 text-xs font-semibold text-charcoal">
                            <span x-text="aiStatus === 'done' ? 'Confidence below ' + threshold + '%: an admin will review this item' : 'This item will be reviewed by an admin'"></span>
                        </p>
                    </div>
                </div>

                {{-- Accept or correct the prediction --}}
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border bg-white p-4 transition"
                           :class="condition === 'wearable' ? 'border-leaf ring-1 ring-leaf' : 'border-forest/10 hover:border-sage'">
                        <input type="radio" name="condition" value="wearable" x-model="condition" required
                               class="mt-1 border-forest/30 text-leaf focus:ring-leaf">
                        <span>
                            <span class="block text-sm font-bold text-forest">Wearable</span>
                            <span class="block text-xs leading-6 text-charcoal/70">Still in good condition, goes to donation.</span>
                        </span>
                    </label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border bg-white p-4 transition"
                           :class="condition === 'damaged' ? 'border-leaf ring-1 ring-leaf' : 'border-forest/10 hover:border-sage'">
                        <input type="radio" name="condition" value="damaged" x-model="condition"
                               class="mt-1 border-forest/30 text-leaf focus:ring-leaf">
                        <span>
                            <span class="block text-sm font-bold text-forest">Damaged</span>
                            <span class="block text-xs leading-6 text-charcoal/70">Torn or stained, goes to upcycling.</span>
                        </span>
                    </label>
                </div>
                <p x-show="aiStatus === 'done' && condition && condition !== prediction" style="display: none;" class="mt-3 text-xs text-charcoal/70">
                    You corrected the AI prediction. Your choice will be used.
                </p>
                <x-input-error :messages="$errors->get('condition')" class="mt-2" />

                <input type="hidden" name="ai_prediction" :value="prediction ?? ''">
                <input type="hidden" name="ai_confidence" :value="confidence ?? ''">
            </div>
        </fieldset>

        {{-- 03. Handover details (wearable only) --}}
        <fieldset x-show="condition === 'wearable'" style="display: none;">
            <legend class="text-xs font-extrabold uppercase tracking-widest text-leaf">03 · Handover details</legend>
            <div class="mt-5 grid gap-6 md:grid-cols-2">
                <div>
                    <x-input-label for="phone" value="Phone (optional)" />
                    <x-text-input id="phone" name="phone" type="tel" class="mt-2" placeholder="+62 ..." :value="old('phone')" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="city" value="City / location *" />
                    <x-text-input id="city" name="city" type="text" class="mt-2" placeholder="e.g. Jakarta, Bandung"
                                  :value="old('city')" x-bind:required="condition === 'wearable'" />
                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="method" value="Preferred method *" />
                    <select id="method" name="method" class="mt-2 {{ $field }}" x-bind:required="condition === 'wearable'">
                        @foreach ($methods as $value => $label)
                            <option value="{{ $value }}" @selected(old('method', 'dropoff') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('method')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="notes" value="Anything else? (optional)" />
                    <textarea id="notes" name="notes" rows="4" class="mt-2 {{ $field }}"
                              placeholder="Tell us about the item, preferred times, etc.">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>
            </div>
        </fieldset>

        {{-- Submit --}}
        <div>
            <x-primary-button class="w-full py-4" x-bind:disabled="aiStatus === 'loading'" x-bind:class="{ 'cursor-wait opacity-60': aiStatus === 'loading' }">
                <span x-text="submitLabel">Register my donation</span>
            </x-primary-button>
            <p class="mt-4 text-center text-sm text-charcoal/60" x-text="footnote">
                Our team will confirm drop-off or pickup details with you.
            </p>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@if ($ai['modelUrl'])
    {{-- Teachable Machine (same version as the official TM export snippet) --}}
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@1.3.1/dist/tf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@teachablemachine/image@0.8/dist/teachablemachine-image.min.js"></script>
@endif
<script>
    // Alpine component for the donation form.
    // The model is kept outside Alpine's reactive state so TensorFlow objects are not wrapped in a proxy.
    let tmModel = null;

    function donationForm(ai, oldCondition) {
        return {
            modelUrl: ai.modelUrl,
            threshold: ai.threshold,
            labels: ai.labels,
            preview: null,
            photoChosen: false,
            aiStatus: 'idle',      // idle | loading | done | unavailable | error
            prediction: null,      // 'wearable' | 'damaged'
            confidence: null,      // 0-100
            condition: oldCondition || '',

            get needsReview() {
                return this.prediction === null || this.confidence < this.threshold;
            },
            get submitLabel() {
                if (this.photoChosen && this.needsReview) return 'Submit for review';
                return this.condition === 'damaged' ? 'Send to upcycling' : 'Register my donation';
            },
            get footnote() {
                if (this.photoChosen && this.needsReview) return 'An admin will check the condition before your item moves to the next step.';
                if (this.condition === 'damaged') return 'Damaged items go to the upcycling path with local craftsmen.';
                return 'Our team will confirm drop-off or pickup details with you.';
            },

            labelOf(key) {
                return key === 'wearable' ? 'Wearable' : (key === 'damaged' ? 'Damaged' : '–');
            },

            // Map a Teachable Machine class name to 'wearable' / 'damaged'
            toKey(className) {
                const name = className.trim().toLowerCase();
                for (const [key, names] of Object.entries(this.labels)) {
                    if (names.some(n => n.toLowerCase() === name)) return key;
                }
                return null;
            },

            async onPhoto(event) {
                const file = event.target.files[0];
                if (this.preview) URL.revokeObjectURL(this.preview);
                this.preview = file ? URL.createObjectURL(file) : null;
                this.photoChosen = !!file;
                this.prediction = null;
                this.confidence = null;
                if (!file) { this.aiStatus = 'idle'; return; }

                if (!this.modelUrl || !window.tmImage) { this.aiStatus = 'unavailable'; return; }

                this.aiStatus = 'loading';
                try {
                    if (!tmModel) {
                        const base = this.modelUrl.endsWith('/') ? this.modelUrl : this.modelUrl + '/';
                        tmModel = await tmImage.load(base + 'model.json', base + 'metadata.json');
                    }

                    const img = new Image();
                    img.src = this.preview;
                    await img.decode();

                    const results = await tmModel.predict(img);
                    const best = results.reduce((a, b) => (b.probability > a.probability ? b : a));
                    const key = this.toKey(best.className);
                    if (!key) { this.aiStatus = 'error'; return; }

                    this.prediction = key;
                    this.confidence = Math.round(best.probability * 10000) / 100;
                    this.condition = key;    // default: accept the AI prediction
                    this.aiStatus = 'done';
                } catch (error) {
                    console.error('[EcoCycle AI]', error);
                    this.aiStatus = 'error';
                }
            },
        };
    }
</script>
@endpush