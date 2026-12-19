@extends('layouts.dashboard')
@section('title', 'Upload clothes')

@section('content')
@php
    $field = 'block w-full rounded-xl border border-forest/15 bg-white px-4 py-3 text-sm text-charcoal shadow-none placeholder:text-charcoal/40 focus:border-leaf focus:ring-1 focus:ring-leaf';
    $readonly = 'block w-full rounded-xl border border-forest/10 bg-cream px-4 py-3 text-sm text-charcoal/70';
@endphp

<x-back-link :href="route('dashboard')" label="Back to dashboard" class="mb-6" />

{{-- Heading band --}}
<section class="rounded-[2rem] bg-forest px-5 pb-36 pt-10 text-center text-white sm:px-6 sm:pb-40 sm:pt-14 md:pt-16">
    <!-- <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-sage">
        <span class="h-2 w-2 rounded-full bg-sage"></span>
        Donate or upcycle
    </span> -->
    <h1 class="mt-6 text-3xl font-extrabold tracking-tight sm:text-4xl md:text-5xl">Upload your clothes</h1>
    <p class="mx-auto mt-4 max-w-xl leading-8 text-white/70">
        Just add a photo. Our AI sorts it automatically: wearable clothes go to donation, damaged ones go to upcycling.
    </p>
</section>

{{-- Form card --}}
<div class="relative mx-auto -mt-28 max-w-4xl rounded-[1.5rem] border border-mint bg-white p-5 shadow-sm sm:rounded-[2rem] sm:p-7 md:p-12"
     x-data="donationForm(@js($ai))">

    @if ($errors->any())
        <div class="mb-8 rounded-2xl border border-sand bg-sand/30 p-5 text-sm text-charcoal">
            <p class="font-bold text-forest">Please check the form again.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
            <p class="mt-2 text-charcoal/70">For security reasons the browser clears the selected photo, so please choose it again.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('donations.store') }}" enctype="multipart/form-data" class="space-y-10">
        @csrf

        {{-- 01. Your details (from the logged-in account) --}}
        <fieldset>
            <legend class="text-xs font-extrabold uppercase tracking-widest text-leaf">01 · Your details</legend>
            <div class="mt-5 grid gap-6 md:grid-cols-2">
                <div>
                    <x-input-label for="account_name" value="Full name" />
                    <input id="account_name" type="text" value="{{ $user->name }}" readonly class="mt-2 {{ $readonly }}">
                </div>
                <div>
                    <x-input-label for="account_email" value="Email" />
                    <input id="account_email" type="email" value="{{ $user->email }}" readonly class="mt-2 {{ $readonly }}">
                </div>
            </div>
            <p class="mt-2 text-xs text-charcoal/60">
                Taken from your account. You can change them in
                <a href="{{ route('profile.edit') }}" class="font-semibold text-leaf hover:text-forest">your profile</a>.
            </p>
        </fieldset>

        {{-- 02. Clothing + automatic AI classification --}}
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
                                <span class="block text-3xl"></span>
                                <span class="mt-3 block text-sm font-semibold text-forest">Click to upload a photo</span>
                                <span class="mt-1 block text-xs text-charcoal/60">JPG, PNG or WEBP, max 5 MB</span>
                            </span>
                        </template>
                    </label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required
                           class="sr-only" @change="onPhoto($event)">
                    <p x-show="preview" style="display: none;" class="mt-2 text-xs text-charcoal/60">
                        Wrong photo? <label for="photo" class="cursor-pointer font-semibold text-leaf hover:text-forest">Choose another one</label>
                    </p>
                    <p x-show="fileError" x-text="fileError" style="display: none;" class="mt-2 text-sm text-red-600"></p>
                    <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                    </div>

                {{-- Clothing information --}}
                <div class="space-y-6">
                    <div>
                        <x-input-label for="name" value="Item name (optional)" />
                        <x-text-input id="name" name="name" type="text" class="mt-2" placeholder="e.g. Old denim jacket" :value="old('name')" maxlength="100" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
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

            {{-- AI result: read-only, the AI decides the path automatically --}}
            <div class="mt-6 rounded-2xl bg-mint p-5 sm:p-6" aria-live="polite">
                <div class="flex items-start gap-4">
                    <!-- <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-xl">🤖</span> -->
                    <div class="min-w-0 flex-1 text-sm leading-7">

                        {{-- Waiting for a photo --}}
                        <p x-show="aiStatus === 'idle'" class="text-charcoal">
                            Upload a photo and our AI will decide whether it goes to donation or upcycling.
                        </p>

                        {{-- Analysing --}}
                        <p x-show="aiStatus === 'loading'" style="display: none;" class="flex items-center gap-2 text-charcoal">
                            <svg class="h-4 w-4 animate-spin text-leaf" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>
                                <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
                            </svg>
                            Analysing your photo…
                        </p>

                        {{-- Result --}}
                        <div x-show="aiStatus === 'done'" style="display: none;">
                            <p class="text-charcoal">
                                Condition: <span class="font-bold text-forest" x-text="labelOf(prediction)"></span>
                            </p>
                            <p class="mt-3 inline-flex items-center gap-2 rounded-full bg-white px-4 py-1.5 text-xs font-bold text-forest">
                                <span class="h-2 w-2 rounded-full bg-leaf"></span>
                                <span x-text="prediction === 'wearable' ? 'Goes to: Donation' : 'Goes to: Upcycling'"></span>
                            </p>
                        </div>

                        {{-- AI could not run --}}
                        <p x-show="aiStatus === 'unavailable' || aiStatus === 'error'" style="display: none;" class="text-charcoal">
                            <span x-text="aiStatus === 'error' ? 'We could not analyse this photo.' : 'AI sorting is not available right now.'"></span>
                            You can still submit it: an admin will check the photo and choose the path.
                        </p>

                        {{-- Low confidence -> admin review --}}
                        <p x-show="aiStatus === 'done' && needsReview" style="display: none;"
                           class="mt-3 rounded-xl bg-sand/60 px-4 py-2 text-xs font-semibold text-charcoal">
                            The AI is not completely sure about this photo, so an admin will double-check it before it moves on.                        </p>
                    </div>
                </div>

                {{-- Sent to the server; the path is decided from these values --}}
                <input type="hidden" name="ai_prediction" :value="prediction ?? ''">
                <input type="hidden" name="ai_confidence" :value="confidence ?? ''">
                <x-input-error :messages="$errors->get('ai_prediction')" class="mt-2" />
            </div>
        </fieldset>

        {{-- 03. Handover details (only when the AI says wearable) --}}
        <fieldset x-show="prediction === 'wearable'" style="display: none;">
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
                                  :value="old('city')" x-bind:required="prediction === 'wearable'" />
                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="method" value="Preferred method *" />
                    <select id="method" name="method" class="mt-2 {{ $field }}" x-bind:required="prediction === 'wearable'">
                        @foreach ($methods as $value => $label)
                            <option value="{{ $value }}" @selected(old('method', 'dropoff') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('method')" class="mt-2" />
                </div>
            </div>
        </fieldset>

        {{-- Notes (after the AI has a result) --}}
        <fieldset x-show="prediction" style="display: none;">
            <legend class="text-xs font-extrabold uppercase tracking-widest text-leaf"
                    x-text="prediction === 'wearable' ? '04 · Anything else?' : '03 · Notes for the craftsman'"></legend>
            <div class="mt-5">
                <x-input-label for="notes" value="Notes (optional)" />
                <textarea id="notes" name="notes" rows="4" class="mt-2 {{ $field }}"
                          x-bind:placeholder="prediction === 'wearable' ? 'Tell us about the item, preferred times, etc.' : 'Describe the damage or what you would like it to become'">{{ old('notes') }}</textarea>
                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
            </div>
        </fieldset>

        {{-- Submit --}}
        <div>
            <x-primary-button class="w-full py-4 disabled:cursor-not-allowed disabled:opacity-60"
                              x-bind:disabled="!photoChosen || aiStatus === 'loading'">
                <span x-text="submitLabel">Upload a photo first</span>
            </x-primary-button>
            <p class="mt-4 text-center text-sm text-charcoal/60" x-text="footnote">
                The AI result decides where your clothes go next.
            </p>
            <a href="{{ route('dashboard') }}" class="mt-3 block text-center text-sm font-semibold text-leaf transition hover:text-forest">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
{{-- Teachable Machine (same versions as the official TM export snippet). Runs in the browser, not on the server. --}}
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@1.3.1/dist/tf.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@teachablemachine/image@0.8/dist/teachablemachine-image.min.js"></script>
<script>
    // Alpine component for the upload form.
    // The model is kept outside Alpine's reactive state so TensorFlow objects are not wrapped in a proxy.
    let tmModelPromise = null;

    /**
     * Phone photos are often 3-10 MB, but the server only accepts small uploads
     * (PHP default upload_max_filesize = 2 MB, Vercel max request = 4.5 MB).
     * So big photos are resized in the browser first (longest side 1600 px, JPEG),
     * which usually makes them smaller than 1 MB. Small photos are kept as they are.
     */
    async function shrinkImage(file, maxSide = 1600, quality = 0.85) {
        const url = URL.createObjectURL(file);
        try {
            const img = new Image();
            img.src = url;
            await img.decode();   // throws if the browser cannot read the format (e.g. HEIC in Chrome)

            const scale = Math.min(1, maxSide / Math.max(img.naturalWidth, img.naturalHeight));
            if (scale === 1 && file.size <= 1.5 * 1024 * 1024) return file;

            const canvas = document.createElement('canvas');
            canvas.width = Math.round(img.naturalWidth * scale);
            canvas.height = Math.round(img.naturalHeight * scale);
            const ctx = canvas.getContext('2d');
            ctx.imageSmoothingQuality = 'high';
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

            const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));
            if (!blob) return file;

            const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
            return new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() });
        } finally {
            URL.revokeObjectURL(url);
        }
    }

    function loadTmModel(modelUrl) {
        if (!tmModelPromise) {
            const base = modelUrl.endsWith('/') ? modelUrl : modelUrl + '/';
            tmModelPromise = tmImage.load(base + 'model.json', base + 'metadata.json')
                .catch(error => { tmModelPromise = null; throw error; });
        }
        return tmModelPromise;
    }

    function donationForm(ai) {
        return {
            modelUrl: ai.modelUrl,
            threshold: ai.threshold,
            labels: ai.labels,
            preview: null,
            photoChosen: false,
            fileError: '',
            aiStatus: 'idle',      // idle | loading | done | unavailable | error
            prediction: null,      // 'wearable' | 'damaged' (decided by the AI)
            confidence: null,      // 0-100

            // Start downloading the model as soon as the page opens, so the first prediction is fast.
            init() {
                if (this.modelUrl && window.tmImage) {
                    loadTmModel(this.modelUrl).catch(error => console.warn('[EcoCycle AI] model not loaded yet', error));
                }
            },

            get needsReview() {
                return this.prediction === null || this.confidence < this.threshold;
            },
            get submitLabel() {
                if (!this.photoChosen) return 'Upload a photo first';
                if (this.aiStatus === 'loading') return 'Analysing…';
                if (this.needsReview) return 'Submit for admin review';
                return this.prediction === 'wearable' ? 'Register my donation' : 'Send to upcycling';
            },
            get footnote() {
                if (!this.photoChosen || this.aiStatus === 'loading') return 'The AI result decides where your clothes go next.';
                if (this.needsReview) return 'An admin will check the photo before your item moves to the next step.';
                if (this.prediction === 'damaged') return 'Damaged items go to the upcycling path with local craftsmen.';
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
                const input = event.target;
                const original = input.files[0];
                let file = original;
                if (this.preview) URL.revokeObjectURL(this.preview);
                this.preview = null;
                this.photoChosen = false;
                this.fileError = '';
                this.prediction = null;
                this.confidence = null;
                if (!file) { this.aiStatus = 'idle'; return; }

                // Make big photos small enough for the server, and put the small one in the form.
                // The AI still looks at the ORIGINAL photo (resizing changes its result).                this.aiStatus = 'loading';
                try {
                    file = await shrinkImage(file);
                    const transfer = new DataTransfer();
                    transfer.items.add(file);
                    input.files = transfer.files;
                } catch (error) {
                    console.warn('[EcoCycle] cannot read photo', error);
                    input.value = '';
                    this.aiStatus = 'idle';
                    this.fileError = 'This photo format cannot be read. Please choose a JPG, PNG or WEBP photo.';
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    input.value = '';
                    this.aiStatus = 'idle';
                    this.fileError = 'This photo is larger than 5 MB. Please choose a smaller photo.';
                    return;
                }

                this.preview = URL.createObjectURL(original);   // AI + preview use the original photo
                this.photoChosen = true;

                if (!this.modelUrl || !window.tmImage) { this.aiStatus = 'unavailable'; return; }

                this.aiStatus = 'loading';
                try {
                    const tmModel = await loadTmModel(this.modelUrl);

                    const img = new Image();
                    img.src = this.preview;
                    await img.decode();

                    const results = await tmModel.predict(img);
                    const best = results.reduce((a, b) => (b.probability > a.probability ? b : a));
                    const key = this.toKey(best.className);
                    if (!key) { this.aiStatus = 'error'; return; }

                    // The AI decides automatically: no manual choice by the user
                    this.prediction = key;
                    this.confidence = Math.round(best.probability * 10000) / 100;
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