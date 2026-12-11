<x-app-layout>
<x-slot name="header"><h2>Dashboard Inventaris</h2></x-slot>
<div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<div style="display:flex;gap:12px">
<div style="background:white;padding:20px;flex:1;text-align:center;border-radius:8px">
<b style="font-size:28px">{{ \App\Models\Barang::count() }}</b><br>Total Barang<br>
<a href="{{ route('barang.index') }}">Lihat Barang</a></div>
<div style="background:white;padding:20px;flex:1;text-align:center;border-radius:8px">
<b style="font-size:28px">{{ \App\Models\Kategori::count() }}</b><br>Total Kategori<br>
<a href="{{ route('kategori.index') }}">Lihat Kategori</a></div>
<div style="background:white;padding:20px;flex:1;text-align:center;border-radius:8px">
<b style="font-size:28px">{{ \App\Models\Peminjaman::count() }}</b><br>Total Peminjaman<br>
<a href="{{ route('peminjaman.index') }}">Lihat Peminjaman</a></div>
</div>
<div style="background:white;padding:20px;margin-top:12px;border-radius:8px">
Selamat datang di Sistem Inventaris Barang!
</div>
</div></div>
</x-app-layout>