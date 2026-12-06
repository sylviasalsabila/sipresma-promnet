
<!DOCTYPE html>
<html>
<head>
    <title>Kategori Lomba SIPRESMA</title>
</head>
<body>
    <h1>Kategori Lomba</h1>

    <a href="{{ route('kategori.create') }}">+ Tambah Kategori</a>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($kategoris as $kategori)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td>{{ $kategori->deskripsi ?? '-' }}</td>
                    <td>
                        <a href="{{ route('kategori.edit', $kategori->id) }}">Edit</a>

                        <form action="{{ route('kategori.destroy', $kategori->id) }}"
                              method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
