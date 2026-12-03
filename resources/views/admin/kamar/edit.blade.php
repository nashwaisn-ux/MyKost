<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">Edit Kamar {{ $kamar->nomor }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                <form method="POST" action="{{ route('admin.kamar.update', $kamar) }}" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.kamar._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>