<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Mutasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MutasiController extends Controller
{
    public function index()
    {
        $mutasis = Mutasi::with(['barang', 'lokasiAsal', 'lokasiTujuan', 'user'])
            ->latest()
            ->get();

        return view('mutasi.index', compact('mutasis'));
    }

    public function create()
    {
        $barangs = Barang::with('lokasi')->get();
        $lokasis = Lokasi::all();

        return view('mutasi.create', compact('barangs', 'lokasis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'lokasi_asal_id' => 'required|exists:lokasis,id',
            'lokasi_tujuan_id' => 'required|exists:lokasis,id|different:lokasi_asal_id',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);

        if ($validated['jumlah'] > $barang->jumlah) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => 'Jumlah mutasi melebihi stok barang yang tersedia (' . $barang->jumlah . ').']);
        }
        
        $kondisi = strtolower(str_replace('_', ' ', trim($barang->kondisi ?? '')));
        if ($kondisi === 'rusak berat') {
            return back()
                ->withInput()
                ->with('error', 'Barang berkondisi rusak berat tidak dapat dimutasi.');
        }


        DB::transaction(function () use ($validated, $barang) {
            $validated['user_id'] = Auth::id();

            Mutasi::create($validated);

            // Jika seluruh jumlah barang dipindahkan, lokasi_id barang diperbarui ke lokasi tujuan.
            // Jika hanya sebagian yang dipindahkan, sesuaikan logika stok/lokasi sesuai aturan aplikasi.
            $updateData = [
                'lokasi_id' => $validated['lokasi_tujuan_id'],
            ];

            $barang->update($updateData);
        });

        return redirect()
            ->route('mutasi.index')
            ->with('success', 'Data mutasi barang berhasil disimpan.');
    }
}