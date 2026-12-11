<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Peminjaman
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-green-900">
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf

                        <label>Barang</label><br>
                        <select name="barang_id" class="w-full border rounded p-2 mb-3" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($barangs as $b)
                                <option value="{{ $b->id }}">{{ $b->nama }} - Stok: {{ $b->jumlah }}</option>
                            @endforeach
                        </select><br>

                        <label>Nama Peminjam</label><br>
                        <input type="text" name="nama_peminjam" class="w-full border rounded p-2 mb-3" required><br>

                        <label>Tanggal Pinjam</label><br>
                        <input type="date" name="tanggal_pinjam" class="w-full border rounded p-2 mb-3" required><br>

                        <label>Tanggal Kembali</label><br>
                        <input type="date" name="tanggal_kembali" class="w-full border rounded p-2 mb-3"><br>

                        <label>Jumlah</label><br>
                        <input type="number" name="jumlah" min="1" class="w-full border rounded p-2 mb-3" required><br>

                        <label>Status</label><br>
                        <select name="status" class="w-full border rounded p-2 mb-3">
                            <option value="dipinjam">Dipinjam</option>
                            <option value="dikembalikan">Dikembalikan</option>
                        </select><br>

                        <button class="bg-blue-500 text-green px-4 py-2 rounded">Simpan</button>
                        <a href="{{ route('peminjaman.index') }}" class="ml-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>