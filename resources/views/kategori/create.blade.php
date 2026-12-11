<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kategori</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    <label>Nama Kategori</label>
                    <input type="text" name="nama" class="w-full border rounded p-2 mt-1" required>
                    <button style="background:#93c5fd; color:#1e3a8a; padding:8px 16px; border-radius:6px; font-weight:bold; border:none; cursor:pointer; margin-top:16px;">Simpan</button>
                    <a href="{{ route('kategori.index') }}" style="background:#f9a8d4; color:#831843; padding:8px 16px; border-radius:6px; font-weight:bold; text-decoration:none; margin-left:8px;">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>