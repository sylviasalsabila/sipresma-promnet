<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori - SIPRESMA</title>
</head>
<body>

    <h1>Edit Kategori Lomba</h1>

    @if ($errors->any())
        <div style="color: red;">
            <strong>Data belum berhasil diperbarui:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Kategori</label><br>
        <input type="text" name="nama_kategori"
               value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>

        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

        <br><br>

        <button type="submit">Perbarui</button>
        <a href="{{ route('kategori.index') }}">Kembali</a>
    </form>

</body>
</html>