<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Kamar</h2>
            <a href="{{ route('admin.kamar.create') }}" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">+
                Tambah Kamar</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor kamar..."
                    class="border-gray-300 rounded-md text-sm">
                <select name="status" class="border-gray-300 rounded-md text-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Kamar::STATUS as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="px-3 py-2 bg-gray-200 rounded-md text-sm">Filter</button>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Foto</th>
                            <th class="p-3">Nomor</th>
                            <th class="p-3">Tipe</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kamars as $kamar)
                            <tr class="border-t">
                                <td class="p-3">
                                    @if ($kamar->foto)
                                        <img src="{{ $kamar->foto_url }}" class="w-16 h-12 object-cover rounded"
                                            alt="">
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3 font-medium">{{ $kamar->nomor }}</td>
                                <td class="p-3">{{ $kamar->tipe }}</td>
                                <td class="p-3">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    <span @class([
                                        'px-2 py-1 rounded text-xs',
                                        'bg-green-100 text-green-800' => $kamar->status === 'kosong',
                                        'bg-blue-100 text-blue-800' => $kamar->status === 'terisi',
                                        'bg-yellow-100 text-yellow-800' => $kamar->status === 'perbaikan',
                                    ])>{{ ucfirst($kamar->status) }}</span>
                                </td>
                                <td class="p-3 flex gap-3">
                                    <a href="{{ route('admin.kamar.edit', $kamar) }}" class="text-indigo-600">Edit</a>
                                    <form method="POST" action="{{ route('admin.kamar.destroy', $kamar) }}"
                                        onsubmit="return confirm('Hapus kamar ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">Belum ada kamar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $kamars->links() }}</div>
        </div>
    </div>
</x-app-layout>