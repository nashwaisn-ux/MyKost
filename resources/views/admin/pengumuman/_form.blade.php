@csrf

<div>
    <x-input-label for="judul" value="Judul" />
    <x-text-input id="judul" name="judul" class="mt-1 block w-full"
        :value="old('judul', $pengumuman->judul ?? '')" required />
    <x-input-error :messages="$errors->get('judul')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="isi" value="Isi Pengumuman" />
    <textarea id="isi" name="isi" rows="5" required
        class="mt-1 block w-full border-stone-300 rounded-lg shadow-sm">{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('isi')" class="mt-2" />
</div>

<div class="mt-6 flex items-center gap-3">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('admin.pengumuman.index') }}" class="text-sm text-stone-600 underline">Batal</a>
</div>