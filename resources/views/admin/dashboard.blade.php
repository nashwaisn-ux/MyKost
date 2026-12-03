<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">Dashboard Admin</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <x-stat-card label="Kamar terisi" :value="$stats['kamar_terisi'] . ' / ' . $stats['kamar_total']"
                    :hint="$stats['kamar_perbaikan'] . ' kamar dalam perbaikan'" color="text-blue-600" />
                <x-stat-card label="Kamar kosong" :value="$stats['kamar_kosong']" color="text-green-600" />
                <x-stat-card label="Tagihan belum lunas" :value="$stats['tagihan_belum_lunas']"
                    :hint="$stats['tagihan_terlambat'] . ' terlambat'" color="text-red-600" />
                <x-stat-card label="Keluhan baru" :value="$stats['keluhan_baru']" color="text-yellow-600" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <x-stat-card label="Pendapatan bulan ini (tagihan lunas)"
                    :value="'Rp ' . number_format($stats['pendapatan_bulan_ini'], 0, ',', '.')"
                    :hint="now()->translatedFormat('F Y')" />
                <x-stat-card label="Menunggu verifikasi pembayaran" :value="$stats['tagihan_menunggu']" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold">Perlu diverifikasi</h3>
                        <a href="{{ route('admin.tagihan.index', ['status' => 'menunggu']) }}"
                           class="text-sm text-brand-600">Lihat semua</a>
                    </div>

                    @forelse ($menunggu as $t)
                        <a href="{{ route('admin.tagihan.show', $t) }}"
                           class="block border-t py-2 text-sm hover:bg-stone-50">
                            <b>{{ $t->sewa->user->name }}</b> - Kamar {{ $t->sewa->kamar->nomor }}
                            <span class="text-stone-500">({{ $t->periode->translatedFormat('F Y') }})</span>
                        </a>
                    @empty
                        <p class="text-sm text-stone-500">Tidak ada pembayaran yang menunggu.</p>
                    @endforelse
                </div>

                <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold">Keluhan baru</h3>
                        <a href="{{ route('admin.keluhan.index', ['status' => 'baru']) }}"
                           class="text-sm text-brand-600">Lihat semua</a>
                    </div>

                    @forelse ($keluhanBaru as $k)
                        <a href="{{ route('admin.keluhan.show', $k) }}"
                           class="block border-t py-2 text-sm hover:bg-stone-50">
                            <b>{{ $k->judul }}</b>
                            <span class="text-stone-500">- {{ $k->user->name }} (Kamar {{ $k->kamar->nomor }})</span>
                        </a>
                    @empty
                        <p class="text-sm text-stone-500">Tidak ada keluhan baru.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>