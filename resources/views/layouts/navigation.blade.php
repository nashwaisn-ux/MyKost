{{-- Navbar atas (penghuni) + tab bar bawah khusus HP --}}
<nav class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="shrink-0">
                    <x-application-logo />
                </a>

                <!-- Navigation Links (layar besar) -->
                <div class="hidden space-x-8 sm:ms-10 sm:flex sm:h-16">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('tagihan.index')" :active="request()->routeIs('tagihan.*')">
                        {{ __('Tagihan') }}
                    </x-nav-link>
                    <x-nav-link :href="route('keluhan.index')" :active="request()->routeIs('keluhan.*')">
                        {{ __('Keluhan') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Akun (semua ukuran layar) -->
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="inline-flex items-center gap-2 rounded-full p-1 pe-2 text-sm font-medium text-stone-700 hover:bg-stone-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 transition sm:pe-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-sm font-semibold text-white">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                        <svg class="h-4 w-4 fill-current text-stone-400" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="border-b border-stone-100 px-4 py-2">
                        <p class="truncate text-sm font-medium text-stone-900">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-stone-500">{{ Auth::user()->email }}</p>
                    </div>

                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>

{{-- Tab bar bawah (HP) --}}
@php
    $tabs = [
        ['label' => 'Beranda', 'icon' => 'home', 'route' => 'dashboard', 'active' => 'dashboard'],
        ['label' => 'Tagihan', 'icon' => 'banknotes', 'route' => 'tagihan.index', 'active' => 'tagihan.*'],
        ['label' => 'Keluhan', 'icon' => 'chat', 'route' => 'keluhan.index', 'active' => 'keluhan.*'],
        ['label' => 'Profil', 'icon' => 'user', 'route' => 'profile.edit', 'active' => 'profile.*'],
    ];
@endphp
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-stone-200 bg-white/95 backdrop-blur sm:hidden"
     style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Menu utama">
    <div class="grid grid-cols-4">
        @foreach ($tabs as $tab)
            @php $active = request()->routeIs($tab['active']); @endphp
            <a href="{{ route($tab['route']) }}"
               @class([
                   'flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold transition',
                   'text-brand-600' => $active,
                   'text-stone-500 active:text-stone-700' => ! $active,
               ])
               @if ($active) aria-current="page" @endif>
                <x-icon :name="$tab['icon']" class="h-6 w-6" />
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</nav>
