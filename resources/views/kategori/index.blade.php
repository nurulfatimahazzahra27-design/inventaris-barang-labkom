<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">Daftar Kategori</h2>
                        <a href="{{ route('kategori.create') }}" style="background:#93c5fd; color:#1e3a8a; padding:8px 16px; border-radius:6px; font-weight:bold; text-decoration:none;">Tambah Kategori</a>
                    </div>
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 text-left">Nama</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoris as $kategori)
                            <tr class="border-t">
                                <td class="p-3">{{ $kategori->nama }}</td>
                                <td class="p-3 flex gap-2 justify-center">
                                    <a href="{{ route('kategori.edit', $kategori->id) }}" style="background:#f9a8d4; color:#831843; padding:6px 12px; border-radius:6px; font-weight:bold; text-decoration:none;">Edit</a>
                                    <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:#93c5fd; color:#1e3a8a; padding:6px 12px; border-radius:6px; font-weight:bold; border:none; cursor:pointer;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>