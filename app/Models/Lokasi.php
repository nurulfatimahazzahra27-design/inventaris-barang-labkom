<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama_ruang',
        'gedung',
        'lantai',
        'keterangan',
    
    
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}