<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-stone-800 leading-tight">Pengumuman</h2>
            <a href="{{ route('admin.pengumuman.create') }}"
               class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg transition">+ Buat Pengumuman</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="bg-white border border-stone-200 shadow-sm rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Judul</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengumumans as $p)
                            <tr class="border-t">
                                <td class="p-3">{{ $p->created_at->format('d M Y') }}</td>
                                <td class="p-3 font-medium">{{ $p->judul }}</td>
                                <td class="p-3 flex gap-3">
                                    <a href="{{ route('admin.pengumuman.edit', $p) }}" class="text-brand-600">Edit</a>
                                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}"
                                          onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-6 text-center text-stone-500">Belum ada pengumuman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $pengumumans->links() }}</div>
        </div>
    </div>
</x-app-layout>