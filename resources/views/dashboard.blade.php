@php
    $nama = \Illuminate\Support\Str::before(auth()->user()->name, ' ');

    // Tagihan paling mendesak jadi sorotan utama
    $urut = $tagihanBelum->sortBy('jatuh_tempo')->values();
    $utama = $urut->first();
    $sisa = null;
    $tone = 'normal';

    if ($utama) {
        $sisa = (int) now()->startOfDay()->diffInDays($utama->jatuh_tempo->copy()->startOfDay(), false);
        $tone = $utama->terlambat() ? 'late' : ($sisa <= 5 ? 'soon' : 'normal');
    }

    // Kelas ditulis utuh supaya terbaca oleh Tailwind
    $tones = [
        'late' => ['card' => 'border-red-200 bg-red-50', 'icon' => 'bg-red-100 text-red-600', 'text' => 'text-red-700', 'btn' => 'bg-red-600 hover:bg-red-700 focus:ring-red-500'],
        'soon' => ['card' => 'border-amber-200 bg-amber-50', 'icon' => 'bg-amber-100 text-amber-600', 'text' => 'text-amber-700', 'btn' => 'bg-amber-600 hover:bg-amber-700 focus:ring-amber-500'],
        'normal' => ['card' => 'border-stone-200 bg-white', 'icon' => 'bg-brand-50 text-brand-600', 'text' => 'text-stone-500', 'btn' => 'bg-brand-600 hover:bg-brand-700 focus:ring-brand-500'],
    ];
    $c = $tones[$tone];
@endphp

<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-5">

        @if (! $sewa)
            <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                <x-icon name="warning" class="h-5 w-5 shrink-0 text-amber-600" />
                <p>Kamu belum memiliki sewa aktif. Hubungi pemilik kos untuk check-in.</p>
            </div>
        @else
            {{-- 1. Sapaan + kartu kamar --}}
            <section class="relative overflow-hidden rounded-2xl bg-brand-800 p-6 text-white sm:p-8">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-brand-700/60"></div>
                <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-brand-900/40"></div>

                <div class="relative">
                    <p class="text-sm text-brand-200">Selamat datang kembali</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Halo, {{ $nama }}</h1>

                    <div class="mt-6 grid grid-cols-3 gap-3 border-t border-white/15 pt-5">
                        <div>
                            <p class="text-xs text-brand-200">Kamar</p>
                            <p class="mt-1 whitespace-nowrap text-[15px] font-bold sm:text-xl">{{ $sewa->kamar->nomor }}</p>
                            <p class="text-xs text-brand-200/80">{{ $sewa->kamar->tipe }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-brand-200">Harga / bulan</p>
                            <p class="mt-1 whitespace-nowrap text-[15px] font-bold sm:text-xl">Rp {{ number_format($sewa->kamar->harga, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-brand-200">Tinggal sejak</p>
                            <p class="mt-1 whitespace-nowrap text-[15px] font-bold sm:text-xl">{{ $sewa->tanggal_masuk->translatedFormat('d M Y') }}</p>
                            <p class="text-xs text-brand-200/80">
                                {{ $sewa->tanggal_masuk->diffInDays(now()) < 1 ? 'Baru masuk' : $sewa->tanggal_masuk->diffForHumans(['syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE, 'parts' => 1]) }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. Tagihan sebagai sorotan --}}
            @if ($utama)
                <section class="rounded-2xl border p-5 shadow-sm sm:p-6 {{ $c['card'] }}">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $c['icon'] }}">
                                <x-icon :name="$tone === 'normal' ? 'banknotes' : 'clock'" class="h-6 w-6" />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-stone-600">
                                    Tagihan {{ $utama->periode->translatedFormat('F Y') }}
                                </p>
                                <p class="mt-1 text-3xl font-bold tracking-tight text-stone-900">
                                    Rp {{ number_format($utama->jumlah, 0, ',', '.') }}
                                </p>
                                <p class="mt-1 text-sm font-medium {{ $c['text'] }}">
                                    @if ($tone === 'late')
                                        Terlambat {{ abs($sisa) }} hari
                                    @elseif ($sisa === 0)
                                        Jatuh tempo hari ini
                                    @else
                                        Jatuh tempo {{ $sisa }} hari lagi
                                    @endif
                                    <span class="font-normal text-stone-500">&middot; {{ $utama->jatuh_tempo->translatedFormat('d M Y') }}</span>
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('tagihan.show', $utama) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-lg px-5 py-3 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 transition {{ $c['btn'] }}">
                            Bayar sekarang
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>

                    @if ($urut->count() > 1)
                        <a href="{{ route('tagihan.index') }}"
                           class="mt-4 inline-block border-t border-stone-200/70 pt-3 text-sm font-medium text-stone-600 hover:text-stone-900">
                            +{{ $urut->count() - 1 }} tagihan lain belum dibayar
                        </a>
                    @endif
                </section>
            @else
                <section class="flex items-center gap-4 rounded-2xl border border-green-200 bg-green-50 p-5 shadow-sm sm:p-6">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-600">
                        <x-icon name="check" class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="font-semibold text-green-800">Semua tagihan sudah lunas</p>
                        <p class="text-sm text-green-700/80">Tidak ada pembayaran yang perlu kamu lakukan sekarang.</p>
                    </div>
                </section>
            @endif

            {{-- 3. Aksi cepat --}}
            <section class="grid grid-cols-3 gap-3">
                @php
                    $aksi = [
                        ['label' => 'Bayar', 'icon' => 'banknotes', 'href' => $utama ? route('tagihan.show', $utama) : route('tagihan.index')],
                        ['label' => 'Kirim keluhan', 'icon' => 'plus', 'href' => route('keluhan.create')],
                        ['label' => 'Riwayat tagihan', 'icon' => 'clock', 'href' => route('tagihan.index')],
                    ];
                @endphp
                @foreach ($aksi as $a)
                    <a href="{{ $a['href'] }}"
                       class="flex flex-col items-center gap-2 rounded-2xl border border-stone-200 bg-white px-2 py-4 text-center shadow-sm transition hover:border-brand-300 hover:bg-brand-50/50">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon :name="$a['icon']" class="h-5 w-5" />
                        </span>
                        <span class="text-xs font-semibold text-stone-700 sm:text-sm">{{ $a['label'] }}</span>
                    </a>
                @endforeach
            </section>

            {{-- 4. Statistik berikon --}}
            <section class="grid grid-cols-2 gap-3 sm:gap-4">
                <a href="{{ route('tagihan.index') }}" class="flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition hover:border-stone-300 sm:p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <x-icon name="banknotes" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none text-stone-900">{{ $tagihanBelum->count() }}</p>
                        <p class="mt-1 text-xs text-stone-500 sm:text-sm">Tagihan belum dibayar</p>
                    </div>
                </a>
                <a href="{{ route('keluhan.index') }}" class="flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition hover:border-stone-300 sm:p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <x-icon name="chat" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-2xl font-bold leading-none text-stone-900">{{ $keluhanAktif }}</p>
                        <p class="mt-1 text-xs text-stone-500 sm:text-sm">Keluhan aktif</p>
                    </div>
                </a>
            </section>
        @endif

        {{-- 5. Pengumuman sebagai feed --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="font-semibold text-stone-900">Pengumuman</h3>

            <div class="mt-4 space-y-5">
                @forelse ($pengumumans as $p)
                    <div class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon name="megaphone" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                <p class="font-semibold text-stone-900">{{ $p->judul }}</p>
                                @if ($p->created_at->gt(now()->subDays(7)))
                                    <span class="rounded-full bg-brand-600 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-white">Baru</span>
                                @endif
                            </div>
                            <p class="text-xs text-stone-400">{{ $p->created_at->translatedFormat('d F Y') }}</p>
                            <p class="mt-1.5 whitespace-pre-line text-sm text-stone-600">{{ $p->isi }}</p>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-stone-500">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
