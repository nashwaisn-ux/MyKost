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
        <div class="min-h-screen lg:grid lg:grid-cols-2">

            {{-- Panel kiri (hanya layar besar).
                 Ganti latar dengan foto kos: tambahkan <img class="absolute inset-0 h-full w-full object-cover opacity-30"> di dalam div ini. --}}
            <div class="relative hidden overflow-hidden bg-brand-800 p-12 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-700/60"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-brand-900/60"></div>

                <a href="/" class="relative"><x-application-logo light /></a>

                <div class="relative max-w-md">
                    <h1 class="text-4xl font-bold leading-tight tracking-tight">Kelola kos jadi lebih mudah.</h1>
                    <p class="mt-4 text-lg text-brand-100/80">
                        Kamar, tagihan, pembayaran, dan keluhan penghuni dalam satu tempat.
                    </p>
                </div>

                <p class="relative text-sm text-brand-200/60">&copy; {{ date('Y') }} mykost</p>
            </div>

            {{-- Form --}}
            <div class="flex min-h-screen flex-col items-center justify-center bg-stone-50 px-6 py-10 lg:min-h-0">
                <a href="/" class="mb-8 lg:hidden"><x-application-logo /></a>

                <div class="w-full max-w-md rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
