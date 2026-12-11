<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
protected $table = 'peminjaman';

protected $fillable = [
    'barang_id',
    'user_id',
    'jumlah_pinjam',
    'tanggal_pinjam',
    'tanggal_kembali',
    'tanggal_kembali_aktual',
    'status',
    'keterangan',
];

public function barang()
{
    return $this->belongsTo(Barang::class);
} 
}
