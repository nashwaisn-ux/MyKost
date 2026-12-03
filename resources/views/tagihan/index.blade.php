<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tagihan Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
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
                            <tr class="border-t">
                                <td class="p-3 font-medium">{{ $tagihan->periode->translatedFormat('F Y') }}</td>
                                <td class="p-3">{{ $tagihan->sewa->kamar->nomor }}</td>
                                <td class="p-3">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    {{ $tagihan->jatuh_tempo->format('d M Y') }}
                                    @if ($tagihan->terlambat())
                                        <span class="text-red-600 text-xs">(terlambat)</span>
                                    @endif
                                </td>
                                <td class="p-3"><x-status-badge :status="$tagihan->status" /></td>
                                <td class="p-3">
                                    <a href="{{ route('tagihan.show', $tagihan) }}" class="text-indigo-600">
                                        {{ $tagihan->status === 'belum' ? 'Bayar' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $tagihans->links() }}</div>
        </div>
    </div>
</x-app-layout>