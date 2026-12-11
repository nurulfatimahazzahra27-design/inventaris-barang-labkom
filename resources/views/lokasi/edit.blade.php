<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Lokasi</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
                    @csrf @method('PUT')
                    <label>Nama Lokasi</label>
                    <input type="text" name="nama" value="{{ $lokasi->nama }}" class="w-full border rounded p-2 mt-1" required>
                    <button type="submit" style="background-color: blue; color: white; padding: 8px 16px; border-radius: 6px font weight: bold;">Update</button>
                    <a href="{{ route('lokasi.index') }}" class="ml-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>