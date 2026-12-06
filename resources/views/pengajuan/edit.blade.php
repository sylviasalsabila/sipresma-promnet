@extends('layouts.app')

@section('title', 'Proses Pengajuan')
@section('header', 'Pengajuan Dosen Pembimbing')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('pengajuan.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                ← Kembali ke Daftar Pengajuan
            </a>
            <h2 class="text-xl font-bold text-slate-800 mt-2">
                {{ Auth::user()->role === 'mahasiswa' ? 'Edit Pengajuan Bimbingan' : 'Validasi (ACC) Pengajuan Bimbingan' }}
            </h2>
        </div>

        <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf
            @method('PUT')

            @if (in_array(Auth::user()->role, ['dosen', 'admin']))
                <!-- Tampilan Validasi ACC untuk Dosen / Admin -->
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm space-y-1.5">
                    <p><span class="text-slate-500">Tim / Ketua:</span> <strong>{{ $pengajuan->nama_tim }}</strong> ({{ $pengajuan->user->name ?? '-' }})</p>
                    <p><span class="text-slate-500">Lomba:</span> <strong>{{ $pengajuan->lomba->nama_lomba ?? '-' }}</strong></p>
                    <p><span class="text-slate-500">Judul Karya:</span> {{ $pengajuan->judul_karya }}</p>
                    <p><span class="text-slate-500">Anggota:</span> {{ $pengajuan->anggota_tim ?? '-' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Keputusan Validasi (ACC) <span class="text-rose-500">*</span></label>
                    <select name="status_acc" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="menunggu" {{ $pengajuan->status_acc === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ $pengajuan->status_acc === 'disetujui' ? 'selected' : '' }}>Disetujui (ACC)</option>
                        <option value="ditolak" {{ $pengajuan->status_acc === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Catatan Dosen Pembimbing</label>
                    <textarea name="catatan_dosen" rows="3" placeholder="Tuliskan arahan atau alasan persetujuan/penolakan..."
                              class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('catatan_dosen', $pengajuan->catatan_dosen) }}</textarea>
                </div>
            @else
                <!-- Tampilan Edit untuk Mahasiswa -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Lomba</label>
                    <select name="lomba_id" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white">
                        @foreach ($lombas as $lomba)
                            <option value="{{ $lomba->id }}" {{ $pengajuan->lomba_id == $lomba->id ? 'selected' : '' }}>
                                {{ $lomba->nama_lomba }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Dosen Pembimbing Tujuan</label>
                    <select name="dosen_id" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white">
                        @foreach ($dosens as $dosen)
                            <option value="{{ $dosen->id }}" {{ $pengajuan->dosen_id == $dosen->id ? 'selected' : '' }}>
                                {{ $dosen->nama_dosen }} — {{ $dosen->bidang_keahlian }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Tim</label>
                        <input type="text" name="nama_tim" value="{{ old('nama_tim', $pengajuan->nama_tim) }}" required
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Anggota Tim</label>
                        <input type="text" name="anggota_tim" value="{{ old('anggota_tim', $pengajuan->anggota_tim) }}"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Karya</label>
                    <input type="text" name="judul_karya" value="{{ old('judul_karya', $pengajuan->judul_karya) }}" required
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg">
                </div>
            @endif

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('pengajuan.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-800 px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection