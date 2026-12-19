<x-app-layout>
    <x-slot name="header">
        <div class="mb-6"><x-back-link :href="route('dashboard')" label="Back to dashboard" /></div>
        {{-- <span class="inline-flex items-center gap-2 rounded-full bg-mint px-4 py-2 text-xs font-bold uppercase tracking-wider text-leaf">
            <span class="h-2 w-2 rounded-full bg-leaf"></span>
            Account
        </span> --}}
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-forest sm:text-4xl md:text-5xl">Profile</h1>
    </x-slot>

    @php
        $roleLabel = ['donor' => 'Donor', 'craftsman' => 'Craftsman', 'admin' => 'Admin'][$user->role] ?? ucfirst($user->role);
    @endphp

    <script>
        // Profile photo: crop to a centered square, resize to max 512 px and upload right away.
        // Small files avoid the server upload limit (PHP default 2 MB).
        async function cropSquare(file, maxSize = 512) {
            const url = URL.createObjectURL(file);
            try {
                const img = new Image();
                img.src = url;
                await img.decode();   // throws if the browser cannot read the format

                const side = Math.min(img.naturalWidth, img.naturalHeight);
                const size = Math.min(maxSize, side);
                const canvas = document.createElement('canvas');
                canvas.width = canvas.height = size;
                const ctx = canvas.getContext('2d');
                ctx.imageSmoothingQuality = 'high';
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, size, size);
                ctx.drawImage(img, (img.naturalWidth - side) / 2, (img.naturalHeight - side) / 2, side, side, 0, 0, size, size);

                const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.9));
                if (!blob) throw new Error('Could not create the image');
                return new File([blob], 'avatar.jpg', { type: 'image/jpeg', lastModified: Date.now() });
            } finally {
                URL.revokeObjectURL(url);
            }
        }

        function avatarUploader() {
            return {
                busy: false,
                preview: null,
                error: '',

                async pick(event) {
                    const input = event.target;
                    const file = input.files[0];
                    if (!file) return;

                    this.error = '';
                    this.busy = true;
                    try {
                        const square = await cropSquare(file);
                        const transfer = new DataTransfer();
                        transfer.items.add(square);
                        input.files = transfer.files;
                        this.preview = URL.createObjectURL(square);
                        this.$refs.form.submit();
                    } catch (error) {
                        console.warn('[EcoCycle] cannot read photo', error);
                        input.value = '';
                        this.busy = false;
                        this.error = 'This photo cannot be read. Please choose a JPG, PNG or WEBP photo.';
                    }
                },
            };
        }
    </script>

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- Who you are --}}
        <section class="rounded-3xl bg-forest p-6 text-white shadow-lg shadow-forest/10 sm:p-7">
            {{-- Profile photo: choosing a file uploads it right away (cropped to a square in the browser) --}}
            <div x-data="avatarUploader()">
                <div class="flex items-center gap-4">
                    <div class="relative h-20 w-20 shrink-0">
                        <x-avatar :user="$user" light class="h-20 w-20 text-3xl" />
                        <img x-show="preview" :src="preview" alt="" style="display: none;" class="absolute inset-0 h-20 w-20 rounded-full object-cover">
                        <span x-show="busy" style="display: none;" class="absolute inset-0 flex items-center justify-center rounded-full bg-forest/60">
                            <svg class="h-6 w-6 animate-spin text-white" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>
                                <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="flex flex-col items-start gap-2">
                        <form x-ref="form" method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data">
                            @csrf
                            <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pick($event)">
                            <label for="avatar" class="inline-flex cursor-pointer rounded-full bg-white px-4 py-2 text-xs font-bold text-forest transition hover:bg-mint">
                                <span x-text="busy ? 'Uploading…' : @js($user->avatar_path ? 'Change photo' : 'Upload photo')">
                                    {{ $user->avatar_path ? 'Change photo' : 'Upload photo' }}
                                </span>
                            </label>
                        </form>
                        @if ($user->avatar_path)
                            <form method="POST" action="{{ route('profile.avatar.destroy') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-white/70 underline-offset-4 transition hover:text-white hover:underline">Remove photo</button>
                            </form>
                        @endif
                    </div>
                </div>

                <p x-show="error" x-text="error" style="display: none;" class="mt-3 text-xs font-semibold text-sand"></p>
                @error('avatar')
                    <p class="mt-3 text-xs font-semibold text-sand">{{ $message }}</p>
                @enderror
                @if (session('status') === 'avatar-updated')
                    <p class="mt-3 text-xs font-semibold text-sage">Photo updated.</p>
                @elseif (session('status') === 'avatar-removed')
                    <p class="mt-3 text-xs font-semibold text-sage">Photo removed.</p>
                @endif
            </div>

            <p class="mt-5 text-2xl font-extrabold">{{ $user->name }}</p>
            <p class="mt-1 break-all text-sm text-white/70">{{ $user->email }}</p>
            <span class="mt-4 inline-flex rounded-full bg-mint px-3 py-1 text-xs font-bold text-leaf">{{ $roleLabel }}</span>
            <p class="mt-6 text-xs text-white/60">Member since {{ $user->created_at->translatedFormat('d F Y') }}</p>

            @if ($user->role === 'donor')
                <div class="mt-6 grid grid-cols-2 gap-3 border-t border-white/15 pt-6">
                    <div>
                        <p class="text-3xl font-extrabold">{{ $counts['all'] }}</p>
                        <p class="text-xs text-white/70">items given</p>
                    </div>
                    <div>
                        <p class="text-3xl font-extrabold text-sage">{{ $counts['completed'] }}</p>
                        <p class="text-xs text-white/70">completed</p>
                    </div>
                </div>
            @elseif ($user->role === 'craftsman')
                <a href="{{ route('craftsman.profile.edit') }}"
                   class="mt-6 inline-flex rounded-full bg-white px-5 py-2.5 text-sm font-bold text-forest transition hover:bg-mint">My workshop →</a>
            @endif
        </section>

        {{-- Personal data --}}
        <section class="rounded-3xl border border-mint bg-white p-5 shadow-sm sm:p-7 lg:col-span-2">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
            <p class="mt-6 text-sm text-charcoal/60">
                Want to change your password or delete your account?
                <a href="{{ route('profile.settings') }}" class="font-semibold text-leaf hover:text-forest">Go to settings</a>
            </p>
        </section>
    </div>

    {{-- Tracking (donors) --}}
    @if ($user->role === 'donor')
        @include('profile.partials.my-items')
    @endif
</x-app-layout>