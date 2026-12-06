@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('header', 'Dashboard Dosen Pembimbing')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Halo, {{ Auth::user()->name }}</h2>
        <p class="text-sm text-slate-500">Pantau pengajuan bimbingan lomba masuk dan perkembangan tim mahasiswa bimbingan Anda.</p>
    </div>

    <!-- Kartu Statistik Dosen -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Pengajuan Bimbingan Masuk</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">0</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Tim Bimbingan Aktif</p>
            <p class="text-3xl font-bold text-indigo-600 mt-2">0</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Kuota Bimbingan Tersedia</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">5 Tim</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <h3 class="font-bold text-slate-800 mb-2">Daftar Pengajuan Bimbingan Terbaru</h3>
        <p class="text-sm text-slate-500">Belum ada pengajuan bimbingan lomba yang masuk dari mahasiswa.</p>
    </div>
@endsection