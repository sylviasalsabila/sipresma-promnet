<!DOCTYPE html>
<html>
<head>
    <title>Tambah Lomba - SIPRESMA</title>
</head>
<body>

    <h1>Tambah Informasi Lomba</h1>

    @if ($errors->any())
        <div style="color: red;">
            <strong>Data belum berhasil disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lomba.store') }}" method="POST">
        @csrf

        <label>Nama Lomba</label><br>
        <input type="text" name="nama_lomba" required>
        <br><br>
        
        <label>Kategori Lomba</label><br>
        <select name="kategori_id">
            <option value="">-- Pilih Kategori --</option>

            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}">
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Penyelenggara</label><br>
        <input type="text" name="penyelenggara" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi"></textarea>
        <br><br>

        <label>Tanggal Mulai</label><br>
        <input type="date" name="tanggal_mulai">
        <br><br>

        <label>Tanggal Selesai</label><br>
        <input type="date" name="tanggal_selesai">
        <br><br>

        <label>Lokasi</label><br>
        <input type="text" name="lokasi">
        <br><br>

        <label>Link Pendaftaran</label><br>
        <input type="text" name="link_pendaftaran">
        <br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="aktif">Aktif</option>
            <option value="selesai">Selesai</option>
        </select>
        <br><br>

        <button type="submit">Simpan Lomba</button>

    </form>

    <br>

    <a href="{{ route('lomba.index') }}">Kembali</a>

</body>
</html>
