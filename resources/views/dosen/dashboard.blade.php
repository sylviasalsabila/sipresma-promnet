@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('header', 'Dashboard Dosen Pembimbing')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Halo, {{ Auth::user()->name }}</h2>
        <p class="text-sm text-slate-500">Pantau informasi lomba aktif di program studi untuk mendampingi dan membimbing mahasiswa.</p>
    </div>

    <!-- Kartu Statistik Dosen -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Pengajuan Bimbingan Masuk</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $jumlahPengajuanMasuk ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Tim Bimbingan Aktif</p>
            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $timBimbinganAktif ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Kuota Bimbingan Tersedia</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $kuotaTersedia ?? 5 }} Tim</p>
        </div>
    </div>

    <!-- Daftar Pengajuan Bimbingan Terbaru -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-slate-800">Daftar Pengajuan Bimbingan Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pengajuan bimbingan lomba yang ditujukan kepada Anda.</p>
            </div>
            <a href="{{ route('pengajuan.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                Lihat Semua →
            </a>
        </div>

        @if (!empty($pengajuanTerbaru) && $pengajuanTerbaru->count() > 0)
            <div class="divide-y divide-slate-100">
                @foreach ($pengajuanTerbaru as $item)
                    @php
                        $statusAcc = strtolower((string) ($item->status_acc ?? $item->status ?? 'menunggu'));
                        $badgeClass = match ($statusAcc) {
                            'disetujui', 'diterima', 'aktif', 'approved' => 'bg-emerald-50 text-emerald-700',
                            'ditolak', 'rejected' => 'bg-rose-50 text-rose-700',
                            default => 'bg-amber-50 text-amber-700',
                        };
                        $statusLabel = match ($statusAcc) {
                            'disetujui', 'diterima', 'aktif', 'approved' => 'Disetujui',
                            'ditolak', 'rejected' => 'Ditolak',
                            default => 'Menunggu',
                        };
                    @endphp
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $item->judul_karya ?? $item->judul_proposal ?? $item->topik ?? 'Pengajuan Bimbingan Lomba' }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Mahasiswa: {{ $item->user->name ?? $item->nama_mahasiswa ?? 'Mahasiswa' }}
                                @if (!empty($item->nama_tim))
                                    · Tim: {{ $item->nama_tim }}
                                @endif
                                @if (!empty($item->lomba->nama_lomba ?? $item->nama_lomba))
                                    · Lomba: {{ $item->lomba->nama_lomba ?? $item->nama_lomba }}
                                @endif
                            </p>
                        </div>
                        <span class="inline-flex items-center self-start sm:self-center text-xs font-semibold px-3 py-1 rounded-full {{ $badgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">Belum ada pengajuan bimbingan lomba yang masuk dari mahasiswa.</p>
        @endif
    </div>
@endsection