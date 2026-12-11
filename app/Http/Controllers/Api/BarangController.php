<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // GET /api/barang - Liat semua barang
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Barang::with(['kategori', 'lokasi'])->get()
        ]);
    }

    // GET /api/barang/{id} - Liat 1 barang
    public function show($id)
    {
        $barang = Barang::with(['kategori', 'lokasi'])->find($id);
        if (!$barang) {
            return response()->json(['success' => false, 'message' => 'Barang tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'data' => $barang]);
    }

    // POST /api/barang - Tambah barang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:barangs',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'jumlah' => 'required|integer',
        ]);

        $barang = Barang::create($validated);
        return response()->json(['success' => true, 'message' => 'Barang berhasil ditambah', 'data' => $barang], 201);
    }

    // PUT /api/barang/{id} - Update barang
    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return response()->json(['success' => false, 'message' => 'Barang tidak ditemukan'], 404);
        }
        $barang->update($request->all());
        return response()->json(['success' => true, 'message' => 'Barang berhasil diupdate', 'data' => $barang]);
    }

    // DELETE /api/barang/{id} - Hapus barang
    public function destroy($id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return response()->json(['success' => false, 'message' => 'Barang tidak ditemukan'], 404);
        }
        $barang->delete();
        return response()->json(['success' => true, 'message' => 'Barang berhasil dihapus']);
    }
}