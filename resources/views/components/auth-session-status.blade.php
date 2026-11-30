@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'text-sm font-medium text-leaf']) }}>
        {{ $status }}
    </div>
@endif