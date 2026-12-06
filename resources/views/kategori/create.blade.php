<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori - SIPRESMA</title>
</head>
<body>

    <h1>Tambah Kategori Lomba</h1>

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

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <label>Nama Kategori</label><br>
        <input type="text" name="nama_kategori"
               value="{{ old('nama_kategori') }}" required>

        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>

        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('kategori.index') }}">Kembali</a>
    </form>

</body>
</html>