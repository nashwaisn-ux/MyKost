<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-stone-800">Tagihan Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-stone-200 shadow-sm rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="p-3">Periode</th>
                            <th class="p-3">Kamar</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Jatuh Tempo</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagihans as $tagihan)
                            <tr class="border-t border-stone-100">
                                <td class="p-3 font-medium">{{ $tagihan->periode->translatedFormat('F Y') }}</td>
                                <td class="p-3">{{ $tagihan->sewa->kamar->nomor }}</td>
                                <td class="p-3">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    {{ $tagihan->jatuh_tempo->format('d M Y') }}
                                    @if ($tagihan->terlambat())
                                        <span class="text-xs text-red-600">(terlambat)</span>
                                    @endif
                                </td>
                                <td class="p-3"><x-status-badge :status="$tagihan->status" /></td>
                                <td class="p-3">
                                    <a href="{{ route('tagihan.show', $tagihan) }}" class="font-medium text-brand-600 hover:text-brand-700">
                                        {{ $tagihan->status === 'belum' ? 'Bayar' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6 text-center text-stone-500">Belum ada tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $tagihans->links() }}</div>
        </div>
    </div>
</x-app-layout>