@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('header', 'Dashboard Mahasiswa')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Halo, {{ Auth::user()->name }}</h2>
        <p class="text-sm text-slate-500">Kelola pengajuan dosen pembimbing, progres tahapan lomba, dan unggah sertifikat prestasimu.</p>
    </div>

    <!-- Kartu Statistik Mahasiswa -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Status Pengajuan Pembimbing</p>
            <p class="text-lg font-bold text-slate-700 mt-3">Belum Mengajukan</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Lomba Aktif Tersedia</p>
            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ \App\Models\Lomba::where('status', 'aktif')->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Sertifikat Terverifikasi</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">0</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <h3 class="font-bold text-slate-800 mb-3">Langkah Memulai Kompetisi</h3>
        <p class="text-sm text-slate-600 mb-4">Lihat daftar lomba yang sedang dibuka untuk memilih kompetisi yang ingin diikuti bersama timmu.</p>
        <a href="{{ route('katalog.index') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            Lihat Katalog Lomba →
        </a>
    </div>
@endsection