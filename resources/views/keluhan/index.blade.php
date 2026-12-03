<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-stone-800 leading-tight">Keluhan Saya</h2>
            <a href="{{ route('keluhan.create') }}"
               class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                <x-icon name="plus" class="h-4 w-4" /> Kirim Keluhan
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-lg">{{ session('error') }}</div>
            @endif

            {{-- HP: kartu --}}
            <div class="space-y-3 sm:hidden">
                @forelse ($keluhans as $keluhan)
                    <a href="{{ route('keluhan.show', $keluhan) }}"
                       class="block rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition active:bg-stone-50">
                        <div class="flex items-start justify-between gap-3">
                            <p class="font-semibold text-stone-900">{{ $keluhan->judul }}</p>
                            <x-status-badge :status="$keluhan->status" />
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-stone-100 pt-3 text-xs text-stone-500">
                            <span>{{ $keluhan->created_at->format('d M Y') }} &middot; Kamar {{ $keluhan->kamar->nomor }}</span>
                            <span class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600">
                                Detail <x-icon name="arrow-right" class="h-4 w-4" />
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed border-stone-300 bg-white p-8 text-center text-sm text-stone-500">
                        Belum ada keluhan.
                    </div>
                @endforelse
            </div>

            {{-- Layar besar: tabel --}}
            <div class="hidden sm:block bg-white border border-stone-200 shadow-sm rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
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
                                    <a href="{{ route('keluhan.show', $keluhan) }}" class="font-medium text-brand-600 hover:text-brand-700">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6 text-center text-stone-500">Belum ada keluhan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $keluhans->links() }}</div>
        </div>
    </div>
</x-app-layout>
