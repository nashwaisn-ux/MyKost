<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">Check-in Penghuni</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                <form method="POST" action="{{ route('admin.sewa.store') }}">
                    @csrf

                    <div>
                        <x-input-label for="user_id" value="Penghuni" />
                        <select id="user_id" name="user_id" class="mt-1 block w-full border-stone-300 rounded-lg shadow-sm" required>
                            <option value="">-- Pilih penghuni --</option>
                            @foreach ($penghuni as $p)
                                <option value="{{ $p->id }}" @selected(old('user_id') == $p->id)>
                                    {{ $p->name }} ({{ $p->email }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="kamar_id" value="Kamar (yang kosong)" />
                        <select id="kamar_id" name="kamar_id" class="mt-1 block w-full border-stone-300 rounded-lg shadow-sm" required>
                            <option value="">-- Pilih kamar --</option>
                            @foreach ($kamars as $k)
                                <option value="{{ $k->id }}" @selected(old('kamar_id') == $k->id)>
                                    {{ $k->nomor }} - {{ $k->tipe }} (Rp {{ number_format($k->harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('kamar_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="tanggal_masuk" value="Tanggal Masuk" />
                        <x-text-input id="tanggal_masuk" type="date" name="tanggal_masuk" class="mt-1 block w-full"
                            :value="old('tanggal_masuk', now()->toDateString())" required />
                        <x-input-error :messages="$errors->get('tanggal_masuk')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <x-primary-button>Check-in</x-primary-button>
                        <a href="{{ route('admin.sewa.index') }}" class="text-sm text-stone-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>