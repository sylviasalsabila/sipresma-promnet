@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('header', 'Dashboard Mahasiswa')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Halo, {{ Auth::user()->name }}</h2>
        <p class="text-sm text-slate-500">Pantau pengajuan dosen pembimbing, ikuti progres tahapan lomba, dan arsipkan sertifikat prestasimu dalam satu tempat.</p>
    </div>

    @php
        $labelStatus = $statusPengajuanLabel ?? 'Belum Mengajukan';
        $statusColor = match (strtolower($labelStatus)) {
            'disetujui' => 'text-emerald-600',
            'menunggu acc selesai' => 'text-purple-600',
            'selesai bimbingan' => 'text-sky-600',
            'ditolak' => 'text-rose-600',
            'menunggu acc' => 'text-amber-600',
            default => 'text-slate-700',
        };
    @endphp

    <!-- Kartu Statistik Mahasiswa -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Status Pengajuan Pembimbing</p>
            <p class="text-lg font-bold {{ $statusColor }} mt-3">{{ $labelStatus }}</p>
            @if (!empty($pengajuanTerakhir))
                <p class="text-xs text-slate-500 mt-1.5">
                    {{ $pengajuanTerakhir->lomba->nama_lomba ?? 'Lomba' }}
                    @if (!empty($pengajuanTerakhir->dosen->nama_dosen))
                        · {{ $pengajuanTerakhir->dosen->nama_dosen }}
                    @endif
                </p>

                @if (($pengajuanTerakhir->status_acc ?? '') === 'disetujui' && $pengajuanTerakhir->dosen)
                    @php
                        $rawWaDash = (string) ($pengajuanTerakhir->dosen->wa_number ?? $pengajuanTerakhir->dosen->no_wa ?? '');
                        $cleanWaDash = preg_replace('/[^0-9]/', '', $rawWaDash);
                        if (str_starts_with($cleanWaDash, '0')) {
                            $cleanWaDash = '62' . substr($cleanWaDash, 1);
                        }

                        $pesanWaDash = urlencode(
                            "Halo Bapak/Ibu {$pengajuanTerakhir->dosen->nama_dosen}, perkenalkan saya " .
                            Auth::user()->name .
                            " dari tim \"{$pengajuanTerakhir->nama_tim}\" untuk lomba " .
                            ($pengajuanTerakhir->lomba->nama_lomba ?? '-') .
                            ". Mohon arahan untuk bimbingan selanjutnya."
                        );
                    @endphp
                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                        @if ($cleanWaDash)
                            <a href="https://wa.me/{{ $cleanWaDash }}?text={{ $pesanWaDash }}"
                               target="_blank" rel="noopener"
                               class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                                WhatsApp
                            </a>
                        @endif
                        @if ($pengajuanTerakhir->dosen->email)
                            <a href="mailto:{{ $pengajuanTerakhir->dosen->email }}"
                               class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition">
                                Email
                            </a>
                        @endif
                    </div>
                @endif
            @endif
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Lomba Aktif Tersedia</p>
            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $lombaAktifCount ?? \App\Models\Lomba::where('status', 'aktif')->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Sertifikat Terverifikasi</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $sertifikatTerverifikasiCount ?? 0 }}</p>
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