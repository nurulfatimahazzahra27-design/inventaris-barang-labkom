<!DOCTYPE html>
<html>
<head>
    <title>Detail Barang</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table td { padding: 8px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>Detail Barang</h1>

    <table>
        <tr><td><b>Kode</b></td><td>{{ $barang->kode_barang }}</td></tr>
        <tr><td><b>Nama</b></td><td>{{ $barang->nama_barang }}</td></tr>
        <tr><td><b>Kategori</b></td><td>{{ $barang->kategori }}</td></tr>
        <tr><td><b>Jumlah</b></td><td>{{ $barang->jumlah }}</td></tr>
        <tr><td><b>Kondisi</b></td><td>{{ $barang->kondisi }}</td></tr>
    </table>

    <br>
    <a href="{{ route('barang.edit', $barang->id) }}">Edit</a> |
    <a href="{{ route('barang.index') }}">Kembali</a>
</body>
</html>