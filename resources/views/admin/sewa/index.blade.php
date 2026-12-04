<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-stone-800 leading-tight">Kontrak Sewa</h2>
            <a href="{{ route('admin.sewa.create') }}"
               class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg transition">+ Check-in</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-4 flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama penghuni / no. kamar"
                       class="border-stone-300 rounded-lg text-sm w-full sm:w-64">
                <select name="status" class="border-stone-300 rounded-lg text-sm">
                    <option value="">Semua status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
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
                            <th class="p-3">Masuk</th>
                            <th class="p-3">Keluar</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sewas as $sewa)
                            <tr class="border-t">
                                <td class="p-3 font-medium">{{ $sewa->user->name }}</td>
                                <td class="p-3">{{ $sewa->kamar->nomor }} ({{ $sewa->kamar->tipe }})</td>
                                <td class="p-3">{{ $sewa->tanggal_masuk->format('d M Y') }}</td>
                                <td class="p-3">{{ $sewa->tanggal_keluar?->format('d M Y') ?? '-' }}</td>
                                <td class="p-3">
                                    <x-status-badge :status="$sewa->status" />
                                </td>
                                <td class="p-3">
                                    @if ($sewa->status === 'aktif')
                                        <form method="POST" action="{{ route('admin.sewa.checkout', $sewa) }}"
                                              onsubmit="return confirm('Check-out penghuni ini?')">
                                            @csrf @method('PATCH')
                                            <button class="text-red-600">Check-out</button>
                                        </form>
                                    @else
                                        <span class="text-stone-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6 text-center text-stone-500">Belum ada kontrak sewa.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $sewas->links() }}</div>
        </div>
    </div>
</x-app-layout>