<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        input, select { width: 100%; padding: 8px; margin: 5px 0 15px; }
        button { background: orange; color: white; padding: 10px 20px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Barang</h1>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode Barang</label>
        <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required readonly>
        

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" required>

        <label>Kategori</label>
        <select name="kategori_id" required>
        @foreach($kategoris as $kategori)
        <option value="{{ $kategori->id }}" {{ $barang->kategori_id == $kategori->id ? 'selected' : '' }}>
        {{ $kategori->nama}}
    </option>
  @endforeach
</select>

<label>Lokasi</label>
<select name="lokasi_id" required>
  @foreach($lokasis as $lokasi)
    <option value="{{ $lokasi->id }}" {{ $barang->lokasi_id == $lokasi->id ? 'selected' : '' }}>
      {{ $lokasi->nama}}
    </option>
  @endforeach
</select>

        <label>Jumlah</label>
        <input type="number" name="jumlah" value="{{ $barang->jumlah }}" required>

        <label>Kondisi</label>
        <select name="kondisi" required>
            <option {{ $barang->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
            <option {{ $barang->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
            <option {{ $barang->kondisi == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
        </select>
        <label>Tahun Pengadaan</label>
        <input type="number" name="tahun_pengadaan" value="{{ old('tahun_pengadaan', $barang->tahun_pengadaan) }}" required>
        <button type="submit">Update</button>
    </form>
    <br>
    <a href="{{ route('barang.index') }}">Kembali</a>
</body>
</html>