<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">{{ $keluhan->judul }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl text-sm space-y-2">
                <p>Kamar: <b>{{ $keluhan->kamar->nomor }}</b></p>
                <p>Dikirim: <b>{{ $keluhan->created_at->format('d M Y H:i') }}</b></p>
                <p>Status: <x-status-badge :status="$keluhan->status" /></p>
                <p class="pt-2 whitespace-pre-line">{{ $keluhan->deskripsi }}</p>

                @if ($keluhan->foto)
                    <img src="{{ $keluhan->foto_url }}" class="mt-3 max-w-sm rounded" alt="Foto keluhan">
                @endif
            </div>

            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl text-sm">
                <h3 class="font-semibold mb-2">Tanggapan Admin</h3>
                @if ($keluhan->tanggapan)
                    <p class="whitespace-pre-line">{{ $keluhan->tanggapan }}</p>
                @else
                    <p class="text-stone-500">Belum ada tanggapan.</p>
                @endif
            </div>

            <a href="{{ route('keluhan.index') }}" class="text-sm text-stone-600 underline">&larr; Kembali</a>
        </div>
    </div>
</x-app-layout>