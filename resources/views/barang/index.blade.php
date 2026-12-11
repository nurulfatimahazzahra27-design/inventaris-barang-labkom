<!DOCTYPE html>
<html>
<head>
    <title>Inventaris Labkom</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .btn { background: #93c5fd; color: #1e3a8a; padding: 8px 14px; text-decoration: none; border-radius: 4px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th { background: #222; color: white; padding: 8px; text-align: left; }
        td { border: 1px solid #ccc; padding: 8px; }
    </style>
</head>
<body>
    <h1>Inventaris Labkom</h1>
    <a href="{{ route('barang.create') }}" class="btn">+ Tambah Barang</a>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Tahun</th>
                <th>Kondisi</th>
                <th style="text-align:center;">aksi</th>
            </tr>
        </thead>
        <tbody>
           @foreach($barangs as $b)
            <tr>
                <td>{{ $b->kode_barang }}</td>
                <td>{{ $b->nama }}</td>
                <td>{{ $b->jumlah }}</td>
                <td>{{ $b->kategori->nama ?? '-' }}</td>
                <td>{{ $b->lokasi->nama_ruang ?? '-' }}</td>
                <td>{{ $b->created_at->format('Y') }}</td>
                <td>{{ $b->kondisi }}</td>
    <td>
                    <td style="white-space:nowrap;">
    <a href="{{ route('barang.edit', $b->id) }}" style="background:#f9a8d4; color:#831843; padding:6px 12px; border-radius:6px; font-weight:bold; text-decoration:none;">Edit</a>
  <form action="{{ route('barang.destroy', $b->id) }}" method="POST" style="display:inline">
    @csrf
    @method('DELETE')
    <button type="submit" style="background:#93c5fd; color:#1e3a8a; padding:6px 12px; border-radius:6px; font-weight:bold; border:none; cursor:pointer;">Hapus</button>
  </form>
</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>