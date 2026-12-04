<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">Kirim Keluhan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                <form method="POST" action="{{ route('keluhan.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div>
                        <x-input-label for="judul" value="Judul (contoh: AC tidak dingin)" />
                        <x-text-input id="judul" name="judul" class="mt-1 block w-full"
                            :value="old('judul')" required />
                        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="deskripsi" value="Deskripsi" />
                        <textarea id="deskripsi" name="deskripsi" rows="4" required
                            class="mt-1 block w-full border-stone-300 rounded-lg shadow-sm">{{ old('deskripsi') }}</textarea>
                        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="foto" value="Foto (JPG/PNG, wajib, maks 2 MB)" />
                        <input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required class="mt-1 block w-full text-sm">
                        <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <x-primary-button>Kirim</x-primary-button>
                        <a href="{{ route('keluhan.index') }}" class="text-sm text-stone-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>