<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">Buat Tagihan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                <form method="POST" action="{{ route('admin.tagihan.store') }}">
                    @csrf

                    <div>
                        <x-input-label for="sewa_id" value="Sewa Aktif (Penghuni - Kamar)" />
                        <select id="sewa_id" name="sewa_id" required
                                class="mt-1 block w-full border-stone-300 rounded-lg shadow-sm"
                                onchange="document.getElementById('jumlah').value = this.selectedOptions[0].dataset.harga || ''">
                            <option value="">-- Pilih sewa --</option>
                            @foreach ($sewas as $s)
                                <option value="{{ $s->id }}" data-harga="{{ $s->kamar->harga }}"
                                        @selected(old('sewa_id') == $s->id)>
                                    {{ $s->user->name }} - Kamar {{ $s->kamar->nomor }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('sewa_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="periode" value="Periode (Bulan)" />
                        <x-text-input id="periode" type="month" name="periode" class="mt-1 block w-full"
                            :value="substr(old('periode', now()->format('Y-m')), 0, 7)" required />
                        <x-input-error :messages="$errors->get('periode')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="jumlah" value="Jumlah (Rp)" />
                        <x-text-input id="jumlah" type="number" name="jumlah" class="mt-1 block w-full"
                            :value="old('jumlah')" required />
                        <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="jatuh_tempo" value="Jatuh Tempo" />
                        <x-text-input id="jatuh_tempo" type="date" name="jatuh_tempo" class="mt-1 block w-full"
                            :value="old('jatuh_tempo')" required />
                        <x-input-error :messages="$errors->get('jatuh_tempo')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.tagihan.index') }}" class="text-sm text-stone-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>