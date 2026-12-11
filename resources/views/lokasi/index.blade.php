<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Lokasi</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <a href="..." style="background:#93c5fd; color:#1e3a8a; padding:8px 14px; border-radius:8px; font-weight:bold;">Tambah Lokasi</a>
        <div class="bg-white shadow-sm sm:rounded-lg mt-4 p-4">
                <table class="w-full">
                    <tr class="bg-gray-100"><th class="p-3 text-left">Nama</th><th class="p-3 text-left">Aksi</th></tr>
                    @foreach($lokasis as $l)
                    <tr class="border-t">
                        <td class="p-3">{{ $l->nama }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('lokasi.edit', $l->id) }}" style="background:pink; color:white; padding:6px 12px; border-radius:6px; font-weight:bold;">Edit</a>
                            <form action="{{ route('lokasi.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                            <button style="background:#93c5fd; color:white; padding:6px 12px; border-radius:6px; font-weight:bold; border:none; cursor:pointer;">Hapus</button></form>
                        </td>

                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</x-app-layout>