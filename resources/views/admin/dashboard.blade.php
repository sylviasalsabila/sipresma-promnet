@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin (Staf / TU Prodi)')

@section('content')
    @php
        $sertifikatPerluVerifikasiTampil = $sertifikatPerluVerifikasiCount
            ?? \App\Models\Prestasi::where(function ($q) {
                $q->where(function ($q2) {
                    $q2->whereNotNull('file_sertifikat')
                       ->where('file_sertifikat', '!=', '');
                })->orWhere(function ($q2) {
                    $q2->whereNotNull('nomor_sertifikat')
                       ->where('nomor_sertifikat', '!=', '');
                });
            })
            ->whereNotIn(\Illuminate\Support\Facades\DB::raw('LOWER(TRIM(COALESCE(status_verifikasi, "")))'), [
                'valid',
                'terverifikasi',
                'diverifikasi',
                'verified',
                'ditolak',
                'rejected',
                'tanpa_sertifikat',
                'tidak_perlu',
            ])
            ->count();
    @endphp

    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Selamat Datang, {{ Auth::user()->name }}</h2>
        <p class="text-sm text-slate-500">Ringkasan data kompetisi, kategori, dan administrasi prestasi program studi.</p>
    </div>

    <!-- Kartu Statistik Admin -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Lomba Terdaftar</p>
            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $totalLombaCount ?? \App\Models\Lomba::count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Kategori Lomba</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $totalKategoriCount ?? \App\Models\Kategori::count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Sertifikat Perlu Verifikasi</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $sertifikatPerluVerifikasiTampil }}</p>
        </div>
    </div>

    <!-- Akses Cepat -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <h3 class="font-bold text-slate-800 mb-3">Aksi Cepat Administrasi</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('lomba.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                + Publikasikan Lomba Baru
            </a>
            <a href="{{ route('kategori.create') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg transition">
                + Tambah Kategori Lomba
            </a>
        </div>
    </div>
@endsection