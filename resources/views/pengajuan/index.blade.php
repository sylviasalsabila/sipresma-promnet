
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
            <a href="{{ route('pengajuan.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition shadow-sm whitespace-nowrap">
                <span class="text-lg leading-none">+</span>
                Ajukan Bimbingan Baru
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-12">No</th>
                        <th class="py-3.5 px-4 min-w-[150px]">Tim & Ketua</th>
                        <th class="py-3.5 px-4 min-w-[220px]">Lomba & Judul Karya</th>
                        <th class="py-3.5 px-4 min-w-[180px]">Dosen Pembimbing</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status ACC</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($pengajuans as $item)
                        <tr class="hover:bg-slate-50 transition align-middle">

                            <td class="py-4 px-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="py-4 px-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->nama_tim }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Ketua: {{ $item->user->name ?? '-' }}
                                </p>
                            </td>

                            <td class="py-4 px-4">
                                <p class="font-medium text-indigo-600 text-xs">
                                    {{ $item->lomba->nama_lomba ?? '-' }}
                                </p>
                                <p class="text-slate-700 text-xs mt-1 leading-relaxed">
                                    {{ $item->judul_karya }}
                                </p>
                            </td>

                            <td class="py-4 px-4 text-slate-700 text-xs font-medium">
                                <p class="leading-snug">
                                    {{ $item->dosen->nama_dosen ?? '-' }}
                                </p>

                                @if (Auth::user()->role !== 'dosen' && in_array($item->status_acc, ['disetujui', 'menunggu_selesai']) && $item->dosen)
                                    @php
                                        $rawWa = (string) ($item->dosen->wa_number ?? '');
                                        $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);

                                        if (str_starts_with($cleanWa, '0')) {
                                            $cleanWa = '62' . substr($cleanWa, 1);
                                        }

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

                                    @if ($cleanWa || $item->dosen->email)
                                        <div class="mt-2 flex flex-wrap items-center gap-1.5">

                                            @if ($cleanWa)
                                                <a href="https://wa.me/{{ $cleanWa }}?text={{ $pesanWa }}"
                                                   target="_blank"
                                                   rel="noopener"
                                                   class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition whitespace-nowrap">
                                                    WhatsApp
                                                </a>
                                            @endif

                                            @if ($item->dosen->email)
                                                <a href="mailto:{{ $item->dosen->email }}?subject={{ $subjekEmail }}&body={{ $pesanWa }}"
                                                   class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition whitespace-nowrap">
                                                    Email
                                                </a>
                                            @endif

                                        </div>
                                    @endif
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                @if ($item->status_acc === 'disetujui')
                                    <span class="inline-block bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        Disetujui (ACC)
                                    </span>
                                @elseif ($item->status_acc === 'menunggu_selesai')
                                    <span class="inline-block bg-purple-50 text-purple-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        Menunggu ACC Selesai
                                    </span>
                                @elseif ($item->status_acc === 'selesai')
                                    <span class="inline-block bg-sky-50 text-sky-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        Selesai Bimbingan
                                    </span>
                                @elseif ($item->status_acc === 'ditolak')
                                    <span class="inline-block bg-rose-50 text-rose-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-block bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        Menunggu ACC
                                    </span>
                                @endif

                                @if ($item->catatan_dosen)
                                    <p class="text-[11px] text-slate-500 mt-1 italic whitespace-normal max-w-[180px]">
                                        "{{ $item->catatan_dosen }}"
                                    </p>
                                @endif
                            </td>

                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">

                                    @if (Auth::user()->role === 'mahasiswa' && $item->status_acc === 'disetujui')
                                        <form action="{{ route('pengajuan.update', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')

                                            <input type="hidden" name="aksi_mahasiswa" value="ajukan_selesai">

                                            <button type="submit"
                                                    onclick="return confirm('Ajukan penyelesaian bimbingan ini ke dosen pembimbing?')"
                                                    class="text-xs font-medium text-sky-700 hover:text-sky-800 bg-sky-50 hover:bg-sky-100 px-2.5 py-1.5 rounded-lg transition whitespace-nowrap">
                                                Ajukan Selesai
                                            </button>
                                        </form>
                                    @endif

                                    @if (Auth::user()->role === 'mahasiswa')
                                        <a href="{{ route('pengajuan.edit', $item->id) }}"
                                           class="text-xs font-medium text-amber-600 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                                            Edit
                                        </a>
                                    @else
                                        <a href="{{ route('pengajuan.validasi', $item->id) }}"
                                           class="text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                                            Validasi ACC
                                        </a>
                                    @endif

                                    @if (in_array(Auth::user()->role, ['admin', 'mahasiswa']))
                                        <form action="{{ route('pengajuan.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Hapus data pengajuan ini?')"
                                                    class="text-xs font-medium text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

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
