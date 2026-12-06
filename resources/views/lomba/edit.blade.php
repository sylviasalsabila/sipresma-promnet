<!DOCTYPE html>
<html>
<head>
    <title>Edit Lomba - SIPRESMA</title>
</head>
<body>

    <h1>Edit Informasi Lomba</h1>

    <form action="{{ route('lomba.update', $lomba->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Lomba</label><br>
        <input type="text" name="nama_lomba"
            value="{{ $lomba->nama_lomba }}" required>
        <br><br>

        <label>Kategori Lomba</label><br>
        <select name="kategori_id">
            <option value="">-- Pilih Kategori --</option>

            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}"
                    {{ $lomba->kategori_id == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Penyelenggara</label><br>
        <input type="text" name="penyelenggara"
            value="{{ $lomba->penyelenggara }}" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi">{{ $lomba->deskripsi }}</textarea>
        <br><br>

        <label>Tanggal Mulai</label><br>
        <input type="date" name="tanggal_mulai"
            value="{{ $lomba->tanggal_mulai }}">
        <br><br>

        <label>Tanggal Selesai</label><br>
        <input type="date" name="tanggal_selesai"
            value="{{ $lomba->tanggal_selesai }}">
        <br><br>

        <label>Lokasi</label><br>
        <input type="text" name="lokasi"
            value="{{ $lomba->lokasi }}">
        <br><br>

        <label>Link Pendaftaran</label><br>
        <input type="text" name="link_pendaftaran"
            value="{{ $lomba->link_pendaftaran }}">
        <br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="aktif" {{ $lomba->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="selesai" {{ $lomba->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <br>

    <a href="{{ route('lomba.index') }}">Kembali</a>

</body>
</html>
