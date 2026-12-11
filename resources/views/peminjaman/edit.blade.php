<h1>Edit Peminjaman</h1>

<form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Barang</label><br>
    <select name="barang_id">
        @foreach($barangs as $b)
            <option value="{{ $b->id }}" {{ $peminjaman->barang_id == $b->id ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
        @endforeach
    </select><br><br>

    <label>Nama Peminjam</label><br>
    <input type="text" name="nama_peminjam" value="{{ $peminjaman->nama_peminjam }}"><br><br>

    <label>Tanggal Pinjam</label><br>
    <input type="date" name="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}"><br><br>

    <label>Tanggal Kembali</label><br>
    <input type="date" name="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}"><br><br>

    <label>Jumlah</label><br>
    <input type="number" name="jumlah" value="{{ $peminjaman->jumlah }}"><br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="dipinjam" {{ $peminjaman->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
        <option value="dikembalikan" {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
    </select><br><br>

    <button type="submit" style="background:green; color:white; padding:8px 15px; border:none; border-radius:6px;">Update</button>
    <a href="{{ route('peminjaman.index') }}">Batal</a>
</form>