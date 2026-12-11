<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Mutasi Barang') }}
            </h2>
            <a href="{{ route('mutasi.create') }}" class="px-4 py-2 rounded bg-blue-600 text-gray text-sm">
                + Tambah Mutasi
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="mb-4 p-4 rounded bg-green-100 text-green-700 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-left">
                                <th class="px-4 py-2 font-medium text-gray-700">No</th>
                                <th class="px-4 py-2 font-medium text-gray-700">Barang</th>
                                <th class="px-4 py-2 font-medium text-gray-700">Lokasi Asal</th>
                                <th class="px-4 py-2 font-medium text-gray-700">Lokasi Tujuan</th>
                                <th class="px-4 py-2 font-medium text-gray-700">Jumlah</th>
                                <th class="px-4 py-2 font-medium text-gray-700">Petugas</th>
                                <th class="px-4 py-2 font-medium text-gray-700">Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($mutasis as $index => $mutasi)
                                <tr>
                                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                                    <td class="px-4 py-2">
                                        {{ $mutasi->barang->kode_barang ?? '-' }} - {{ $mutasi->barang->nama ?? '-' }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ $mutasi->lokasiAsal->kode ?? '-' }} - {{ $mutasi->lokasiAsal->nama_ruang ?? '-' }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ $mutasi->lokasiTujuan->kode ?? '-' }} - {{ $mutasi->lokasiTujuan->nama_ruang ?? '-' }}
                                    </td>
                                    <td class="px-4 py-2">{{ $mutasi->jumlah ?? 1 }}</td>
                                    <td class="px-4 py-2">{{ $mutasi->user->name ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $mutasi->alasan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data mutasi barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>