<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        input, select { width: 100%; padding: 8px; margin: 5px 0 15px; }
        button { background: green; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        a { color: blue; }
    </style>
</head>
<body>
    <h1>Tambah Barang</h1>

    @if ($errors->any())
        <div style="color:red">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf
        <label>Kode Barang</label>
        <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" required>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required>

        <label>Kategori</label>
        <select name="kategori_id">
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}">{{ $k->nama }}</option>
            @endforeach
        </select>

        <label>Lokasi</label>
        <select name="lokasi_id">
            @foreach ($lokasis as $l)
                <option value="{{ $l->id }}">{{ $l->nama }}</option>
            @endforeach
        </select>

        <label>Kondisi</label>
        <select name="kondisi">
            <option>Baik</option>
            <option>Rusak</option>
        </select>

        <label>Tahun Pengadaan</label>
        <input type="number" name="tahun_pengadaan" value="{{ old('tahun_pengadaan', 2024) }}" required>

        <button type="submit">Simpan</button>
        <br><br>
        <a href="{{ route('barang.index') }}">Kembali</a>
    </form>
</body>
</html>