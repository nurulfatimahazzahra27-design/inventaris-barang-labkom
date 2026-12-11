<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kategori</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                    @csrf @method('PUT')
                    <label>Nama Kategori</label>
                    <input type="text" name="nama" value="{{ $kategori->nama }}" class="w-full border rounded p-2 mt-1" required>
                    <button class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Update</button>
                    <a href="{{ route('kategori.index') }}" class="ml-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>