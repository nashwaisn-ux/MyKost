<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'mykost') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon-mykost.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
        <body class="font-sans text-stone-900 antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-brand-800 px-6 py-10">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-700/60"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-brand-900/60"></div>

            <a href="/" class="relative mb-6">
                <x-application-logo light />
            </a>

            <div class="relative w-full max-w-md rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                {{ $slot }}
            </div>

            <p class="relative mt-6 text-sm text-brand-100/80">Kelola kos jadi lebih mudah.</p>
            <p class="relative mt-1 text-xs text-brand-200/60">&copy; {{ date('Y') }} MyKost</p>
        </div>
    </body>
</html>
