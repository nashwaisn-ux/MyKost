<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">Edit Pengumuman</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 border border-stone-200 shadow-sm rounded-xl">
                <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}">
                    @method('PUT')
                    @include('admin.pengumuman._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>