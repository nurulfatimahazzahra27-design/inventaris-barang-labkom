<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lokasi;
use App\Models\Kategori;
use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // Hapus user lama 
    User::query()->delete();

    User::create([
        'name' => 'Admin Lab',
        'email' => 'admin@lab.com',
        'password' => bcrypt('admin123'),
        'role' => 'admin',
    ]);

    User::create([
        'name' => 'Petugas Lab',
        'email' => 'petugas@lab.com',
        'password' => bcrypt('petugas123'),
        'role' => 'petugas',
    ]);

    Lokasi::create([
            'kode' => 'LAB-01',
            'nama_ruang' => 'Laboratorium Komputer 1',
            'gedung' => 'Gedung Utama',
            'lantai' => '2',
            'keterangan' => 'Ruang praktikum utama',
    ]);

     Lokasi::create([
            'kode' => 'LAB-02',
            'nama_ruang' => 'Laboratorium Komputer 2',
            'gedung' => 'Gedung Utama',
            'lantai' => '2',
            'keterangan' => 'Ruang praktikum jaringan',
    ]);

    Kategori::create([
            'nama' => 'Komputer & PC',
            'deskripsi' => 'Perangkat komputer desktop, monitor, dan aksesoris utama',
    ]);

    Kategori::create([
            'nama' => 'Jaringan & Kabel',
            'deskripsi' => 'Switch, router, access point, dan kabel LAN',
    ]);

    $kategoriKomputer = Kategori::where('nama', 'Komputer & PC')->first();
    $lokasiLab1 = Lokasi::where('kode', 'LAB-01')->first();

    if ($kategoriKomputer && $lokasiLab1) {

    Barang::create([
            'kode_barang' => 'BRG-001',
            'nama' => 'PC Desktop Praktikum',
            'kategori_id' => $kategoriKomputer->id,
            'lokasi_id' => $lokasiLab1->id,
            'jumlah' => 20,
            'kondisi' => 'baik',
            'foto' => null,
            'deskripsi' => 'Unit komputer untuk praktikum mahasiswa',
    ]);
}
}
}