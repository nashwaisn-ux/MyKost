<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-stone-800 leading-tight">Data Kamar</h2>
            <a href="{{ route('admin.kamar.create') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg transition">+
                Tambah Kamar</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-lg">{{ session('error') }}</div>
            @endif

            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor kamar..."
                    class="border-stone-300 rounded-lg text-sm">
                <select name="status" class="border-stone-300 rounded-lg text-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Kamar::STATUS as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="px-3 py-2 bg-white border border-stone-300 hover:bg-stone-50 font-medium rounded-lg text-sm shadow-sm">Filter</button>
            </form>

            <div class="bg-white border border-stone-200 shadow-sm rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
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
                                        <span class="text-stone-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3 font-medium">{{ $kamar->nomor }}</td>
                                <td class="p-3">{{ $kamar->tipe }}</td>
                                <td class="p-3">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    <x-status-badge :status="$kamar->status" />
                                </td>
                                <td class="p-3 flex gap-3">
                                    <a href="{{ route('admin.kamar.edit', $kamar) }}" class="text-brand-600">Edit</a>
                                    <form method="POST" action="{{ route('admin.kamar.destroy', $kamar) }}"
                                        onsubmit="return confirm('Hapus kamar ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-stone-500">Belum ada kamar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $kamars->links() }}</div>
        </div>
    </div>
</x-app-layout>