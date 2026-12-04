<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-stone-800 leading-tight">Tagihan</h2>
            <a href="{{ route('admin.tagihan.create') }}"
               class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg transition">+ Buat Tagihan</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-4 flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama penghuni"
                       class="border-stone-300 rounded-lg text-sm w-full sm:w-64">
                <select name="status" class="border-stone-300 rounded-lg text-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Tagihan::STATUS as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="px-3 py-2 bg-white border border-stone-300 hover:bg-stone-50 font-medium rounded-lg text-sm shadow-sm">Cari</button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ url()->current() }}" class="px-3 py-2 text-sm text-stone-500 underline">Reset</a>
                @endif
            </form>

            <div class="bg-white border border-stone-200 shadow-sm rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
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
                                    <a href="{{ route('admin.tagihan.show', $tagihan) }}" class="text-brand-600">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-6 text-center text-stone-500">Belum ada tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $tagihans->links() }}</div>
        </div>
    </div>
</x-app-layout>