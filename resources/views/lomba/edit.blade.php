@extends('layouts.app')

@section('title', 'Edit Lomba')
@section('header', 'Kelola Informasi Lomba')

@section('content')
    <div class="max-w-3xl">
        <!-- Tombol Kembali & Judul -->
        <div class="mb-6">
            <a href="{{ route('lomba.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                ← Kembali ke Daftar Lomba
            </a>
            <h2 class="text-xl font-bold text-slate-800 mt-2">Edit Informasi Lomba</h2>
            <p class="text-sm text-slate-500">Perbarui detail informasi lomba yang sudah tersimpan.</p>
        </div>

        <!-- Pesan Error Validasi -->
        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 text-sm">
                <strong class="font-semibold">Perubahan belum berhasil disimpan:</strong>
                <ul class="list-disc list-inside mt-1 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Kotak Form (Sudah ditambahkan enctype="multipart/form-data") -->
        <form action="{{ route('lomba.update', $lomba->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama Lomba -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lomba <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_lomba" value="{{ old('nama_lomba', $lomba->nama_lomba) }}" required
                       class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <!-- Baris 2 Kolom: Kategori & Penyelenggara -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori Lomba</label>
                    <select name="kategori_id" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $lomba->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Penyelenggara <span class="text-rose-500">*</span></label>
                    <input type="text" name="penyelenggara" value="{{ old('penyelenggara', $lomba->penyelenggara) }}" required
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Baris 2 Kolom: Bidang / Sub Lomba & Biaya Pendaftaran -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Bidang / Sub Lomba</label>
                    <input type="text" name="bidang" value="{{ old('bidang', $lomba->bidang) }}" placeholder="Contoh: UI/UX Design, Web Dev, CTF"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Biaya Pendaftaran</label>
                    <input type="text" name="biaya" value="{{ old('biaya', $lomba->biaya) }}" placeholder="Contoh: Gratis / Batch 1: 80k"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('deskripsi', $lomba->deskripsi) }}</textarea>
            </div>

            <!-- Ketentuan & Syarat Tim -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Ketentuan & Syarat Tim</label>
                <textarea name="ketentuan" rows="3" placeholder="Contoh: Mahasiswa aktif D3/D4/S1, tim 2-3 orang dari institusi yang sama..."
                          class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('ketentuan', $lomba->ketentuan) }}</textarea>
            </div>

            <!-- Baris 2 Kolom: Tanggal Mulai & Tanggal Selesai -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $lomba->tanggal_mulai?->format('Y-m-d')) }}"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $lomba->tanggal_selesai?->format('Y-m-d')) }}"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Baris 2 Kolom: Lokasi & Link Pendaftaran -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $lomba->lokasi) }}"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Link Pendaftaran</label>
                    <input type="text" name="link_pendaftaran" value="{{ old('link_pendaftaran', $lomba->link_pendaftaran) }}"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Baris 2 Kolom: Kontak CP & Poster Lomba -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kontak CP</label>
                    <input type="text" name="kontak_cp" value="{{ old('kontak_cp', $lomba->kontak_cp) }}" placeholder="Contoh: 081234567890 / @panitia"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Ganti Poster Lomba (Opsional)</label>
                    <input type="file" name="poster" accept="image/*"
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg bg-slate-50">
                    @if ($lomba->poster)
                        <p class="text-xs text-slate-500 mt-1.5">
                            Poster saat ini: <a href="{{ asset('storage/' . $lomba->poster) }}" target="_blank" class="text-indigo-600 font-medium hover:underline">Lihat Gambar ↗</a>
                        </p>
                    @endif
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                <select name="status" class="w-full sm:w-1/2 px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="aktif" {{ old('status', $lomba->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="selesai" {{ old('status', $lomba->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('lomba.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-800 px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection