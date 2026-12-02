<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kontrak Sewa</h2>
            <a href="{{ route('admin.sewa.create') }}"
               class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">+ Check-in Penghuni</a>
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
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                </select>
                <button class="px-3 py-2 bg-gray-200 rounded-md text-sm">Filter</button>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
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
                                    <span @class([
                                        'px-2 py-1 rounded text-xs',
                                        'bg-green-100 text-green-800' => $sewa->status === 'aktif',
                                        'bg-gray-100 text-gray-700' => $sewa->status === 'selesai',
                                    ])>{{ ucfirst($sewa->status) }}</span>
                                </td>
                                <td class="p-3">
                                    @if ($sewa->status === 'aktif')
                                        <form method="POST" action="{{ route('admin.sewa.checkout', $sewa) }}"
                                              onsubmit="return confirm('Check-out penghuni ini?')">
                                            @csrf @method('PATCH')
                                            <button class="text-red-600">Check-out</button>
                                        </form>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada kontrak sewa.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $sewas->links() }}</div>
        </div>
    </div>
</x-app-layout>