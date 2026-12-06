
<!DOCTYPE html>
<html>
<head>
    <title>Informasi Lomba SIPRESMA</title>
</head>
<body>

    <h1>Informasi Lomba</h1>

    <p>Daftar informasi lomba yang tersedia.</p>

    <a href="{{ route('lomba.create') }}">Tambah Lomba</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lomba</th>
                <th>Kategori</th>
                <th>Penyelenggara</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($lombas as $lomba)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $lomba->nama_lomba }}</td>
                    <td>{{ $lomba->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $lomba->penyelenggara }}</td>
                    <td>{{ $lomba->tanggal_mulai ?? '-' }}</td>
                    <td>{{ $lomba->tanggal_selesai ?? '-' }}</td>
                    <td>{{ $lomba->status }}</td>
                    <td>
                        <a href="{{ route('lomba.edit', $lomba->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('lomba.destroy', $lomba->id) }}"
                            method="POST" style="display: inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus lomba ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data lomba.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>