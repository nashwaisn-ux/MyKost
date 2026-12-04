<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">
            Tagihan {{ $tagihan->periode->translatedFormat('F Y') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl text-sm space-y-1">
                <p>Kamar: <b>{{ $tagihan->sewa->kamar->nomor }}</b></p>
                <p>Jumlah: <b>Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</b></p>
                <p>Jatuh tempo: <b>{{ $tagihan->jatuh_tempo->format('d M Y') }}</b></p>
                <p>Status: <x-status-badge :status="$tagihan->status" /></p>
            </div>

            @can('upload', $tagihan)
                <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                    <h3 class="font-semibold mb-3">Upload Bukti Transfer</h3>

                    <form method="POST" action="{{ route('tagihan.bayar', $tagihan) }}" enctype="multipart/form-data">
                        @csrf

                        <div>
                            <x-input-label for="tanggal_bayar" value="Tanggal Transfer" />
                            <x-text-input id="tanggal_bayar" type="date" name="tanggal_bayar" class="mt-1 block w-full"
                                :value="old('tanggal_bayar', now()->toDateString())" required />
                            <x-input-error :messages="$errors->get('tanggal_bayar')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="bukti_transfer" value="Bukti transfer (JPG/PNG, maks 2 MB)" />
                            <input id="bukti_transfer" type="file" name="bukti_transfer"
                                   accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1 block w-full text-sm">
                            <x-input-error :messages="$errors->get('bukti_transfer')" class="mt-2" />
                        </div>

                        <div class="mt-6">
                            <x-primary-button>Kirim Bukti</x-primary-button>
                        </div>
                    </form>
                </div>
            @endcan

            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                <h3 class="font-semibold mb-3">Riwayat Pembayaran</h3>

                @forelse ($tagihan->pembayarans->sortByDesc('created_at') as $p)
                    <div class="border-t py-3 text-sm">
                        <div class="flex flex-wrap items-center gap-3">
                            <span>Dibayar: {{ $p->tanggal_bayar->format('d M Y') }}</span>
                            <x-status-badge :status="$p->status" />
                            <a href="{{ route('pembayaran.bukti', $p) }}" target="_blank"
                               class="text-brand-600">Lihat bukti</a>
                        </div>
                        @if ($p->catatan)
                            <p class="mt-1 text-red-600">Alasan ditolak: {{ $p->catatan }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-stone-500 text-sm">Belum ada pembayaran.</p>
                @endforelse
            </div>

            <a href="{{ route('tagihan.index') }}" class="text-sm text-stone-600 underline">&larr; Kembali</a>
        </div>
    </div>
</x-app-layout>