<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Keluhan Saya</h2>
            <a href="{{ route('keluhan.create') }}"
               class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">+ Kirim Keluhan</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Judul</th>
                            <th class="p-3">Kamar</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($keluhans as $keluhan)
                            <tr class="border-t">
                                <td class="p-3">{{ $keluhan->created_at->format('d M Y') }}</td>
                                <td class="p-3 font-medium">{{ $keluhan->judul }}</td>
                                <td class="p-3">{{ $keluhan->kamar->nomor }}</td>
                                <td class="p-3"><x-status-badge :status="$keluhan->status" /></td>
                                <td class="p-3">
                                    <a href="{{ route('keluhan.show', $keluhan) }}" class="text-indigo-600">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6 text-center text-gray-500">Belum ada keluhan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $keluhans->links() }}</div>
        </div>
    </div>
</x-app-layout>