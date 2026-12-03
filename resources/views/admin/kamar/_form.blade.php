@csrf

<div>
    <x-input-label for="nomor" value="Nomor Kamar" />
    <x-text-input id="nomor" name="nomor" class="mt-1 block w-full"
        :value="old('nomor', $kamar->nomor ?? '')" required />
    <x-input-error :messages="$errors->get('nomor')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="tipe" value="Tipe (contoh: Putra / Putri / AC)" />
    <x-text-input id="tipe" name="tipe" class="mt-1 block w-full"
        :value="old('tipe', $kamar->tipe ?? '')" required />
    <x-input-error :messages="$errors->get('tipe')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="harga" value="Harga per Bulan (Rp)" />
    <x-text-input id="harga" type="number" name="harga" class="mt-1 block w-full"
        :value="old('harga', $kamar->harga ?? '')" required />
    <x-input-error :messages="$errors->get('harga')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="fasilitas" value="Fasilitas" />
    <textarea id="fasilitas" name="fasilitas" rows="3"
        class="mt-1 block w-full border-stone-300 rounded-lg shadow-sm">{{ old('fasilitas', $kamar->fasilitas ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('fasilitas')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="status" value="Status" />
    <select id="status" name="status" class="mt-1 block w-full border-stone-300 rounded-lg shadow-sm">
        @foreach (\App\Models\Kamar::STATUS as $s)
            <option value="{{ $s }}" @selected(old('status', $kamar->status ?? 'kosong') === $s)>
                {{ ucfirst($s) }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="foto" value="Foto Kamar (maks 2 MB)" />
    @if (!empty($kamar?->foto))
        <img src="{{ $kamar->foto_url }}" class="w-40 rounded my-2" alt="Foto kamar">
    @endif
    <input id="foto" type="file" name="foto" accept="image/*" class="mt-1 block w-full text-sm">
    <x-input-error :messages="$errors->get('foto')" class="mt-2" />
</div>

<div class="mt-6 flex items-center gap-3">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('admin.kamar.index') }}" class="text-sm text-stone-600 underline">Batal</a>
</div>