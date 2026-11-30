<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EcoCycle') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream font-sans text-charcoal antialiased">

    @include('layouts.partials.app-header')

    <main class="mx-auto max-w-7xl px-6 py-10 lg:px-12 lg:py-14">
        @isset($header)
            <div class="mb-10">{{ $header }}</div>
        @endisset

        {{ $slot }}
    </main>

</body>
</html>