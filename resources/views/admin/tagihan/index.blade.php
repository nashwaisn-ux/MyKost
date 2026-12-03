<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tagihan</h2>
            <a href="{{ route('admin.tagihan.create') }}"
               class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">+ Buat Tagihan</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-4 flex gap-2">
                <select name="status" class="border-gray-300 rounded-md text-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Tagihan::STATUS as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="px-3 py-2 bg-gray-200 rounded-md text-sm">Filter</button>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Penghuni</th>
                            <th class="p-3">Kamar</th>
                            <th class="p-3">Periode</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Jatuh Tempo</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagihans as $tagihan)
                            <tr class="border-t">
                                <td class="p-3 font-medium">{{ $tagihan->sewa->user->name }}</td>
                                <td class="p-3">{{ $tagihan->sewa->kamar->nomor }}</td>
                                <td class="p-3">{{ $tagihan->periode->translatedFormat('F Y') }}</td>
                                <td class="p-3">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    {{ $tagihan->jatuh_tempo->format('d M Y') }}
                                    @if ($tagihan->terlambat())
                                        <span class="text-red-600 text-xs">(terlambat)</span>
                                    @endif
                                </td>
                                <td class="p-3"><x-status-badge :status="$tagihan->status" /></td>
                                <td class="p-3">
                                    <a href="{{ route('admin.tagihan.show', $tagihan) }}" class="text-indigo-600">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-6 text-center text-gray-500">Belum ada tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $tagihans->links() }}</div>
        </div>
    </div>
</x-app-layout>