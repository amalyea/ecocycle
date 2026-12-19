{{-- Tracking: every item this donor gave, with its progress. Needs $items, $tab, $counts. --}}
@php
    // Badge per path (items.status). Solid backgrounds so they stay readable on top of photos.
    $pathBadge = [
        'donation'       => ['Donation', 'bg-mint text-leaf'],
        'upcycle'        => ['Upcycle', 'bg-white text-forest'],
        'pending_review' => ['Needs review', 'bg-sand text-charcoal'],
    ];
    $kg = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
    $tabs = ['all' => 'All', 'progress' => 'In progress', 'completed' => 'Completed'];
@endphp

<section id="my-items" class="mt-12 scroll-mt-28">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-forest">My items</h2>
            <p class="mt-1 text-sm text-charcoal">Follow every piece of clothing you gave, from upload to its new life.</p>
        </div>
        <a href="{{ route('donations.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-6 py-3 text-sm font-bold text-white transition hover:bg-leaf">
            Donate clothes <span>→</span>
        </a>
    </div>

    {{-- Tabs --}}
    <div class="mt-6 inline-flex max-w-full overflow-x-auto rounded-full border border-forest/15 bg-white p-1 text-sm font-semibold">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('profile.edit', ['tab' => $key]) }}#my-items"
               class="whitespace-nowrap rounded-full px-4 py-2 transition sm:px-5 {{ $tab === $key ? 'bg-forest text-white' : 'text-forest hover:bg-mint' }}">
                {{ $label }} ({{ $counts[$key] }})
            </a>
        @endforeach
    </div>

    {{-- Item cards: the whole card opens the item page --}}
    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($items as $item)
            @php
                [$badgeText, $badgeClass] = $pathBadge[$item->status] ?? [$item->status, 'bg-mint text-charcoal'];
                $progress = $item->progress();
            @endphp
            <a href="{{ route('donations.show', $item) }}"
               class="group flex flex-col overflow-hidden rounded-3xl border border-mint bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-sage hover:shadow-md">
                <div class="relative h-48 bg-cream">
                    @if ($item->photo_url)
                        <img src="{{ $item->photo_url }}" alt="{{ $item->category_label }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-sm text-charcoal/50">No photo</div>
                    @endif
                    <span class="absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-bold {{ $badgeClass }}">{{ $badgeText }}</span>
                    @if ($progress['completed'])
                        <span class="absolute right-3 top-3 rounded-full bg-forest px-3 py-1 text-xs font-bold text-white">Completed</span>
                    @endif
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <h3 class="font-bold text-forest">{{ $item->name ?: $item->category_label }}</h3>
                    <p class="mt-1 text-sm text-charcoal/70">
                        {{ $item->category_label }} · {{ $item->material_label ?? '–' }}@if ($item->weight_kg) · {{ $kg($item->weight_kg) }} kg @endif
                    </p>
                    <p class="mt-1 text-xs text-charcoal/50">Uploaded {{ $item->created_at->diffForHumans() }}</p>

                    {{-- Progress: one segment per step --}}
                    <div class="mt-auto pt-5">
                        <div class="flex gap-1.5">
                            @foreach ($progress['steps'] as [$stepLabel, $stepDone])
                                <span title="{{ $stepLabel }}" class="h-1.5 flex-1 rounded-full {{ $stepDone ? 'bg-leaf' : 'bg-mint' }}"></span>
                            @endforeach
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-3 text-sm">
                            <span class="font-semibold {{ $progress['completed'] ? 'text-leaf' : 'text-forest' }}">{{ $progress['label'] }}</span>
                            <span class="shrink-0 text-xs text-charcoal/50">{{ $progress['done'] }}/{{ $progress['total'] }}</span>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-leaf transition group-hover:text-forest">View details →</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full rounded-3xl bg-mint p-8 text-center">
                <p class="font-bold text-forest">
                    {{ $tab === 'completed' ? 'No completed items yet' : ($tab === 'progress' ? 'Nothing in progress' : 'No items yet') }}
                </p>
                <p class="mt-1 text-sm text-charcoal">Donate your first piece of clothing and follow its journey here.</p>
                <a href="{{ route('donations.create') }}"
                   class="mt-5 inline-flex rounded-full bg-forest px-7 py-3 text-sm font-bold text-white transition hover:bg-leaf">Donate clothes</a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $items->links() }}</div>
</section>