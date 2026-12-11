<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Peminjaman::with('barang')->get()
        ]);
    }

    public function show($id)
    {
        $data = Peminjaman::with('barang')->find($id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function store(Request $request)
    {
        $data = Peminjaman::create($request->all());
        return response()->json(['success' => true, 'message' => 'Peminjaman berhasil ditambah', 'data' => $data], 201);
    }

    public function update(Request $request, $id)
    {
        $data = Peminjaman::find($id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $data->update($request->all());
        return response()->json(['success' => true, 'message' => 'Berhasil diupdate', 'data' => $data]);
    }

    public function destroy($id)
    {
        $data = Peminjaman::find($id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $data->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus']);
    }
}