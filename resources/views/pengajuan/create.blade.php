@extends('layouts.app')

@section('title', 'Ajukan Pembimbing')
@section('header', 'Pengajuan Dosen Pembimbing')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('pengajuan.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                ← Kembali ke Daftar Pengajuan
            </a>
            <h2 class="text-xl font-bold text-slate-800 mt-2">Formulir Pengajuan Pembimbing</h2>
            <p class="text-sm text-slate-500">Pilih lomba yang diikuti dan dosen pembimbing sesuai bidang keahlian.</p>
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

        <form action="{{ route('pengajuan.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Lomba <span class="text-rose-500">*</span></label>
                <select name="lomba_id" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Lomba Aktif --</option>
                    @foreach ($lombas as $lomba)
                        <option value="{{ $lomba->id }}" {{ old('lomba_id') == $lomba->id ? 'selected' : '' }}>
                            {{ $lomba->nama_lomba }} ({{ $lomba->penyelenggara }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Dosen Pembimbing Tujuan <span class="text-rose-500">*</span></label>
                <select name="dosen_id" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Dosen Pembimbing --</option>
                    @foreach ($dosens as $dosen)
                        <option value="{{ $dosen->id }}" {{ old('dosen_id') == $dosen->id ? 'selected' : '' }}>
                            {{ $dosen->nama_dosen }} — Keahlian: {{ $dosen->bidang_keahlian }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Tim <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_tim" value="{{ old('nama_tim') }}" required placeholder="Contoh: Tim Nautika Tech"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Anggota Tim</label>
                    <input type="text" name="anggota_tim" value="{{ old('anggota_tim') }}" placeholder="Contoh: Sylvia, Azmi, Fajar"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Karya / Ide Proposal <span class="text-rose-500">*</span></label>
                <input type="text" name="judul_karya" value="{{ old('judul_karya') }}" required placeholder="Contoh: Aplikasi Edukasi Interaktif Berbasis Gamifikasi"
                       class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition">
                    Kirim Pengajuan
                </button>
                <a href="{{ route('pengajuan.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-800 px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection