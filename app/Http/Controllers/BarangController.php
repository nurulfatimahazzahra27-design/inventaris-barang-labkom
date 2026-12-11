<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with(['kategori', 'lokasi'])->get();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $lokasis = Lokasi::all();
        return view('barang.create', compact('kategoris', 'lokasis'));
    }

    public function store(Request $request)
    {
        Barang::create([
            'kode_barang' => $request->kode_barang ?? $request->kode_aset,
            'nama' => $request->nama ?? $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'lokasi_id' => $request->lokasi_id,
            'jumlah' => $request->jumlah,
            'kondisi' => $request->kondisi,
            'deskripsi' => $request->deskripsi ?? $request->keterangan,
        ]);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategoris = Kategori::all();
        $lokasis = Lokasi::all();
        return view('barang.edit', compact('barang', 'kategoris', 'lokasis'));
    }

    public function update(Request $request, $id)
    {
        Barang::findOrFail($id)->update([
            'kode_barang' => $request->kode_barang ?? $request->kode_aset,
            'nama' => $request->nama ?? $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'lokasi_id' => $request->lokasi_id,
            'jumlah' => $request->jumlah,
            'kondisi' => $request->kondisi,
            'deskripsi' => $request->deskripsi ?? $request->keterangan,
        ]);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diubah');
    }

    public function destroy($id)
    {
        Barang::findOrFail($id)->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}