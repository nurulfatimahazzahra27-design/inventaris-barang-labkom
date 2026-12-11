<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Mutasi Barang') }}
            </h2>
            <a href="{{ route('mutasi.index') }}" class="px-4 py-2 rounded bg-gray-200 text-gray-800 text-sm font-medium hover:bg-gray-300">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            @if (session('error'))
                    <div class="mb-4 p-4 rounded bg-red-100 text-red-700 text-sm">
                      {{ session('error') }}
                    </div>
                @endif
            @if ($errors->any())
                    <div class="mb-4 p-4 rounded bg-red-100 text-red-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('mutasi.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="barang_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Barang
                        </label>
                        <select id="barang_id" name="barang_id" required
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($barangs as $barang)
                           <option value="{{ $barang->id }}" data-lokasi="{{ $barang->lokasi_id }}"
                                {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                {{ $barang->kode_barang }} - {{ $barang->nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="lokasi_asal_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Lokasi Asal
                        </label>
                        <select id="lokasi_asal_id" name="lokasi_asal_id" required
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">-- Pilih Lokasi Asal --</option>
                            @foreach ($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}" {{ old('lokasi_asal_id') == $lokasi->id ? 'selected' : '' }}>
                                    {{ $lokasi->kode }} - {{ $lokasi->nama_ruang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="lokasi_tujuan_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Lokasi Tujuan
                        </label>
                        <select id="lokasi_tujuan_id" name="lokasi_tujuan_id" required
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">-- Pilih Lokasi Tujuan --</option>
                            @foreach ($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}" {{ old('lokasi_tujuan_id') == $lokasi->id ? 'selected' : '' }}>
                                    {{ $lokasi->kode }} - {{ $lokasi->nama_ruang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">
                            Jumlah
                        </label>
                        <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <div>
                        <label for="alasan" class="block text-sm font-medium text-gray-700 mb-1">
                            Alasan (Opsional)
                        </label>
                        <textarea id="alasan" name="alasan" rows="3" placeholder="Contoh: Pemindahan perangkat ke lab praktikum"
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">{{ old('alasan') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('mutasi.index') }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 text-sm hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-grey -sm font-medium hover:bg-blue-700">
                            Simpan Mutasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const barangSelect = document.getElementById('barang_id');
        const lokasiAsalSelect = document.getElementById('lokasi_asal_id');

        barangSelect?.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const lokasiId = selectedOption?.getAttribute('data-lokasi');
            if (lokasiId) {
                lokasiAsalSelect.value = lokasiId;
            }
        });
    </script>
</x-app-layout>