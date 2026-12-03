<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (! $sewa)
                <div class="p-4 bg-yellow-50 text-yellow-800 rounded text-sm">
                    Kamu belum memiliki sewa aktif. Hubungi pemilik kos untuk check-in.
                </div>
            @else
                <div class="bg-white p-6 shadow sm:rounded-lg text-sm space-y-1">
                    <h3 class="font-semibold mb-2">Kamar Saya</h3>
                    <p>Kamar: <b>{{ $sewa->kamar->nomor }}</b> ({{ $sewa->kamar->tipe }})</p>
                    <p>Harga: <b>Rp {{ number_format($sewa->kamar->harga, 0, ',', '.') }} / bulan</b></p>
                    <p>Masuk sejak: <b>{{ $sewa->tanggal_masuk->translatedFormat('d F Y') }}</b></p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <x-stat-card label="Tagihan belum dibayar" :value="$tagihanBelum->count()" color="text-red-600" />
                    <x-stat-card label="Keluhan aktif" :value="$keluhanAktif" color="text-yellow-600" />
                </div>

                @if ($tagihanBelum->isNotEmpty())
                    <div class="bg-white p-6 shadow sm:rounded-lg">
                        <h3 class="font-semibold mb-3">Segera dibayar</h3>
                        @foreach ($tagihanBelum as $t)
                            <a href="{{ route('tagihan.show', $t) }}"
                               class="flex justify-between border-t py-2 text-sm hover:bg-gray-50">
                                <span>
                                    {{ $t->periode->translatedFormat('F Y') }} -
                                    Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                                </span>
                                <span class="{{ $t->terlambat() ? 'text-red-600' : 'text-gray-500' }}">
                                    Jatuh tempo {{ $t->jatuh_tempo->format('d M Y') }}
                                    {{ $t->terlambat() ? '(terlambat)' : '' }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="font-semibold mb-3">Pengumuman</h3>

                @forelse ($pengumumans as $p)
                    <div class="border-t py-3 text-sm">
                        <p class="font-medium">{{ $p->judul }}</p>
                        <p class="text-xs text-gray-400">{{ $p->created_at->translatedFormat('d F Y') }}</p>
                        <p class="mt-1 whitespace-pre-line">{{ $p->isi }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>