<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $keluhan->judul }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg text-sm space-y-2">
                <p>Penghuni: <b>{{ $keluhan->user->name }}</b></p>
                <p>Kamar: <b>{{ $keluhan->kamar->nomor }}</b></p>
                <p>Dikirim: <b>{{ $keluhan->created_at->format('d M Y H:i') }}</b></p>
                <p>Status: <x-status-badge :status="$keluhan->status" /></p>
                <p class="pt-2 whitespace-pre-line">{{ $keluhan->deskripsi }}</p>

                @if ($keluhan->foto)
                    <img src="{{ $keluhan->foto_url }}" class="mt-3 max-w-sm rounded" alt="Foto keluhan">
                @endif
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="font-semibold mb-3">Tanggapan</h3>

                <form method="POST" action="{{ route('admin.keluhan.tanggapi', $keluhan) }}">
                    @csrf @method('PATCH')

                    <textarea name="tanggapan" rows="4" required
                        class="block w-full border-gray-300 rounded-md shadow-sm text-sm">{{ old('tanggapan', $keluhan->tanggapan) }}</textarea>
                    <x-input-error :messages="$errors->get('tanggapan')" class="mt-2" />

                    <div class="mt-4">
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" class="mt-1 border-gray-300 rounded-md text-sm">
                            @foreach (\App\Models\Keluhan::STATUS as $s)
                                <option value="{{ $s }}" @selected(old('status', $keluhan->status) === $s)>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4">
                        <x-primary-button>Simpan Tanggapan</x-primary-button>
                    </div>
                </form>
            </div>

            <a href="{{ route('admin.keluhan.index') }}" class="text-sm text-gray-600 underline">&larr; Kembali</a>
        </div>
    </div>
</x-app-layout>