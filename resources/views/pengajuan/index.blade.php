@extends('layouts.app')

@section('title', 'Pengajuan Bimbingan')
@section('header', 'Manajemen Pengajuan Pembimbing Lomba')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Daftar Pengajuan Bimbingan</h2>
            <p class="text-sm text-slate-500">
                {{ Auth::user()->role === 'mahasiswa' ? 'Pantau status persetujuan (ACC) dosen pembimbing untuk timmu.' : 'Tinjau dan berikan validasi (ACC) pada pengajuan bimbingan mahasiswa.' }}
            </p>
        </div>
        @if (Auth::user()->role === 'mahasiswa')
            <a href="{{ route('pengajuan.create') }}" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition">
                + Ajukan Pembimbing
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-12">No</th>
                        <th class="py-3.5 px-4">Tim & Ketua</th>
                        <th class="py-3.5 px-4">Lomba & Judul Karya</th>
                        <th class="py-3.5 px-4">Dosen Pembimbing</th>
                        <th class="py-3.5 px-4">Status ACC</th>
                        <th class="py-3.5 px-4 text-center w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($pengajuans as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-800">{{ $item->nama_tim }}</p>
                                <p class="text-xs text-slate-500">Ketua: {{ $item->user->name ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-medium text-indigo-600 text-xs">{{ $item->lomba->nama_lomba ?? '-' }}</p>
                                <p class="text-slate-700 text-xs mt-0.5">{{ $item->judul_karya }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 text-xs font-medium">
                                <p>{{ $item->dosen->nama_dosen ?? '-' }}</p>

                                @if ($item->status_acc === 'disetujui' && $item->dosen)
                                    @php
                                        $pesanWa = urlencode(
                                            "Halo Bapak/Ibu {$item->dosen->nama_dosen}, perkenalkan saya " .
                                            ($item->user->name ?? Auth::user()->name) .
                                            " dari tim \"{$item->nama_tim}\" untuk lomba " .
                                            ($item->lomba->nama_lomba ?? '-') .
                                            " (Judul: \"{$item->judul_karya}\"). Terima kasih telah menyetujui pengajuan bimbingan kami di SIPRESMA. Mohon arahan untuk jadwal bimbingan selanjutnya."
                                        );
                                        $subjekEmail = rawurlencode(
                                            "Bimbingan Lomba " . ($item->lomba->nama_lomba ?? '') . " - Tim {$item->nama_tim}"
                                        );
                                    @endphp

                                    @if ($item->dosen->wa_number || $item->dosen->email)
                                        <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                            @if ($item->dosen->wa_number)
                                                <a href="https://wa.me/{{ $item->dosen->wa_number }}?text={{ $pesanWa }}"
                                                   target="_blank" rel="noopener"
                                                   class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                                                    WhatsApp
                                                </a>
                                            @endif
                                            @if ($item->dosen->email)
                                                <a href="mailto:{{ $item->dosen->email }}?subject={{ $subjekEmail }}&body={{ $pesanWa }}"
                                                   class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition">
                                                    Email
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($item->status_acc === 'disetujui')
                                    <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">Disetujui (ACC)</span>
                                @elseif ($item->status_acc === 'ditolak')
                                    <span class="bg-rose-50 text-rose-700 text-xs font-semibold px-2.5 py-1 rounded-full">Ditolak</span>
                                @else
                                    <span class="bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">Menunggu ACC</span>
                                @endif
                                @if ($item->catatan_dosen)
                                    <p class="text-[11px] text-slate-500 mt-1 italic">"{{ $item->catatan_dosen }}"</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('pengajuan.edit', $item->id) }}" class="text-xs font-medium {{ Auth::user()->role === 'mahasiswa' ? 'text-amber-600 bg-amber-50 hover:bg-amber-100' : 'text-indigo-600 bg-indigo-50 hover:bg-indigo-100' }} px-3 py-1.5 rounded-lg transition">
                                        {{ Auth::user()->role === 'mahasiswa' ? 'Edit' : 'Validasi ACC' }}
                                    </a>
                                    <form action="{{ route('pengajuan.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus data pengajuan ini?')" class="text-xs font-medium text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-slate-400">
                                Belum ada data pengajuan bimbingan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection