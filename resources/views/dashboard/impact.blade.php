@extends('layouts.dashboard')
@section('title', 'Impact')

@section('content')
    <div class="mx-auto max-w-4xl">
        <x-back-link :href="route('dashboard')" label="Back to dashboard" class="mb-6" />
        <x-impact-summary
            :total-water-saved="$totalWaterSaved"
            :total-co2-reduced="$totalCo2Reduced"
            :total-items="$totalItems"
            :impact-logs="$impactLogs"
        />
    </div>
@endsection

@push('scripts')
    {{-- impact-summary uses data-lucide icons, so the Lucide script must be loaded --}}
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script>lucide.createIcons();</script>
@endpush
