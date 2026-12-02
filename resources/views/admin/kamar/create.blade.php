<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kamar</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('admin.kamar.store') }}" enctype="multipart/form-data">
                    @include('admin.kamar._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>