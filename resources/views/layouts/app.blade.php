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
    <body class="font-sans antialiased">
        @if (auth()->user()->isAdmin())
            {{-- Admin: sidebar kiri --}}
            <div x-data="{ sidebarOpen: false }" class="min-h-screen" @keydown.escape.window="sidebarOpen = false">
                @include('layouts.sidebar')

                <div class="lg:pl-64 min-h-screen flex flex-col">
                    <!-- Top bar (mobile) -->
                    <div class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-stone-200 bg-white px-4 lg:hidden">
                        <button type="button" @click="sidebarOpen = true"
                            class="-ml-1 rounded-lg p-2 text-stone-500 hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-brand-500"
                            aria-label="Buka menu">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <a href="{{ route('admin.dashboard') }}"><x-application-logo /></a>
                    </div>

                    @isset($header)
                        <header class="border-b border-stone-200 bg-white">
                            <div class="px-4 py-5 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <main class="flex-1">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @else
            {{-- Penghuni: navbar atas --}}
            <div class="min-h-screen pb-20 sm:pb-0">
                @include('layouts.navigation')

                @isset($header)
                    <header class="border-b border-stone-200 bg-white">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>
            </div>
        @endif
    </body>
</html>
