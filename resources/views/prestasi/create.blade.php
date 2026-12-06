@extends('layouts.app')

@section('title', 'Catat Progres & Prestasi')
@section('header', 'Pelacakan Progres & Prestasi')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('prestasi.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                ← Kembali ke Daftar Prestasi
            </a>
            <h2 class="text-xl font-bold text-slate-800 mt-2">Catat Progres / Unggah Sertifikat</h2>
            <p class="text-sm text-slate-500">Pilih tim bimbingan yang sudah di-ACC dosen untuk melaporkan perkembangan lomba.</p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('prestasi.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tim & Lomba (Sudah ACC Dosen) <span class="text-rose-500">*</span></label>
                <select name="pengajuan_id" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Tim Bimbingan --</option>
                    @foreach ($pengajuans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_tim }} — {{ $p->lomba->nama_lomba ?? '-' }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tahapan Lomba Saat Ini <span class="text-rose-500">*</span></label>
                <select name="tahapan_lomba" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Pendaftaran">Pendaftaran</option>
                    <option value="Babak Penyisihan">Babak Penyisihan</option>
                    <option value="Babak Final">Babak Final</option>
                    <option value="Selesai / Juara">Selesai / Meraih Juara</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Peringkat / Capaian (Opsional)</label>
                    <input type="text" name="peringkat_juara" value="{{ old('peringkat_juara') }}" placeholder="Contoh: Juara 1 Nasional / Finalis"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Sertifikat (Opsional)</label>
                    <input type="text" name="nomor_sertifikat" value="{{ old('nomor_sertifikat') }}" placeholder="Contoh: 123/BPTI/2026"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Unggah File Sertifikat (PDF / JPG / PNG, Maks 2MB)</label>
                <input type="file" name="file_sertifikat" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg bg-slate-50">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition">
                    Simpan Data
                </button>
                <a href="{{ route('prestasi.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-800 px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection