<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tagihan {{ $tagihan->periode->translatedFormat('F Y') }} - {{ $tagihan->sewa->user->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg text-sm space-y-1">
                <p>Penghuni: <b>{{ $tagihan->sewa->user->name }}</b></p>
                <p>Kamar: <b>{{ $tagihan->sewa->kamar->nomor }}</b></p>
                <p>Jumlah: <b>Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</b></p>
                <p>Jatuh tempo: <b>{{ $tagihan->jatuh_tempo->format('d M Y') }}</b></p>
                <p>Status: <x-status-badge :status="$tagihan->status" /></p>
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="font-semibold mb-3">Riwayat Pembayaran</h3>

                @forelse ($tagihan->pembayarans->sortByDesc('created_at') as $p)
                    <div class="border-t py-3 text-sm">
                        <div class="flex flex-wrap items-center gap-3">
                            <span>Dibayar: {{ $p->tanggal_bayar->format('d M Y') }}</span>
                            <x-status-badge :status="$p->status" />
                            <a href="{{ route('pembayaran.bukti', $p) }}" target="_blank"
                               class="text-indigo-600">Lihat bukti</a>
                        </div>

                        @if ($p->catatan)
                            <p class="mt-1 text-red-600">Alasan ditolak: {{ $p->catatan }}</p>
                        @endif

                        @if ($p->status === 'pending')
                            <div class="mt-3 flex flex-wrap items-start gap-4">
                                <form method="POST" action="{{ route('admin.pembayaran.terima', $p) }}"
                                      onsubmit="return confirm('Terima pembayaran ini?')">
                                    @csrf @method('PATCH')
                                    <button class="px-3 py-1 bg-green-600 text-white rounded">Terima</button>
                                </form>

                                <form method="POST" action="{{ route('admin.pembayaran.tolak', $p) }}" class="flex gap-2">
                                    @csrf @method('PATCH')
                                    <div>
                                        <input type="text" name="catatan" placeholder="Alasan penolakan"
                                               class="border-gray-300 rounded-md text-sm" required>
                                        <x-input-error :messages="$errors->get('catatan')" class="mt-1" />
                                    </div>
                                    <button class="px-3 py-1 bg-red-600 text-white rounded">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Belum ada pembayaran.</p>
                @endforelse
            </div>

            <a href="{{ route('admin.tagihan.index') }}" class="text-sm text-gray-600 underline">&larr; Kembali</a>
        </div>
    </div>
</x-app-layout>