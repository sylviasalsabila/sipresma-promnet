@extends('layouts.app')

@section('title', 'Update / Verifikasi Prestasi')
@section('header', 'Pelacakan Progres & Verifikasi Prestasi')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('prestasi.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                ← Kembali ke Daftar Prestasi
            </a>
            <h2 class="text-xl font-bold text-slate-800 mt-2">
                {{ Auth::user()->role === 'admin' ? 'Verifikasi Sertifikat Prestasi' : 'Perbarui Progres Lomba' }}
            </h2>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-5 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('prestasi.update', $prestasi->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf
            @method('PUT')

            @if (Auth::user()->role === 'admin')
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm space-y-1.5">
                    <p><span class="text-slate-500">Tim:</span> <strong>{{ $prestasi->pengajuan->nama_tim ?? '-' }}</strong></p>
                    <p><span class="text-slate-500">Lomba:</span> <strong>{{ $prestasi->pengajuan->lomba->nama_lomba ?? '-' }}</strong></p>
                    <p><span class="text-slate-500">Capaian:</span> {{ $prestasi->peringkat_juara ?? $prestasi->tahapan_lomba }}</p>
                    <p><span class="text-slate-500">Nomor Sertifikat:</span> {{ $prestasi->nomor_sertifikat ?? '-' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Status Keabsahan Sertifikat <span class="text-rose-500">*</span></label>
                    <select name="status_verifikasi" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="pending" {{ $prestasi->status_verifikasi === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="valid" {{ $prestasi->status_verifikasi === 'valid' ? 'selected' : '' }}>Valid / Sah</option>
                        <option value="ditolak" {{ $prestasi->status_verifikasi === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
            @else
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tahapan Lomba Saat Ini</label>
                    <select name="tahapan_lomba" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="Pendaftaran" {{ $prestasi->tahapan_lomba === 'Pendaftaran' ? 'selected' : '' }}>Pendaftaran</option>
                        <option value="Babak Penyisihan" {{ $prestasi->tahapan_lomba === 'Babak Penyisihan' ? 'selected' : '' }}>Babak Penyisihan</option>
                        <option value="Babak Final" {{ $prestasi->tahapan_lomba === 'Babak Final' ? 'selected' : '' }}>Babak Final</option>
                        <option value="Selesai / Juara" {{ $prestasi->tahapan_lomba === 'Selesai / Juara' ? 'selected' : '' }}>Selesai / Meraih Juara</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Peringkat / Capaian</label>
                        <input type="text" name="peringkat_juara" value="{{ old('peringkat_juara', $prestasi->peringkat_juara) }}"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Sertifikat</label>
                        <input type="text" name="nomor_sertifikat" value="{{ old('nomor_sertifikat', $prestasi->nomor_sertifikat) }}"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Ganti / Unggah File Sertifikat (Opsional)</label>
                    <input type="file" name="file_sertifikat" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg bg-slate-50">
                </div>
            @endif

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('prestasi.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-800 px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection