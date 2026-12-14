@extends('layouts.app')

@section('title', 'Progres & Sertifikat Prestasi')
@section('header', 'Pelacakan Progres & Verifikasi Prestasi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Progres Lomba & Sertifikat Prestasi</h2>
            <p class="text-sm text-slate-500">Rekam jejak tahapan kompetisi dan validasi bukti sertifikat kemenangan.</p>
        </div>
        @if (Auth::user()->role === 'mahasiswa')
            <a href="{{ route('prestasi.create') }}" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition">
                + Catat Progres / Unggah Sertifikat
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-12">No</th>
                        <th class="py-3.5 px-4">Tim & Lomba</th>
                        <th class="py-3.5 px-4">Tahapan & Peringkat</th>
                        <th class="py-3.5 px-4">Bukti Sertifikat</th>
                        <th class="py-3.5 px-4">Verifikasi Prodi</th>
                        <th class="py-3.5 px-4 text-center w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($prestasis as $item)
                        @php
                            $punyaSertifikat = !empty($item->file_sertifikat) || !empty(trim((string) $item->nomor_sertifikat));
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-800">{{ $item->pengajuan->nama_tim ?? '-' }}</p>
                                <p class="text-xs text-indigo-600 font-medium">{{ $item->pengajuan->lomba->nama_lomba ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500">Ketua: {{ $item->pengajuan->user->name ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="bg-slate-100 text-slate-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                    {{ $item->tahapan_lomba }}
                                </span>
                                @if ($item->peringkat_juara)
                                    <p class="text-xs font-bold text-amber-600 mt-1">🏆 {{ $item->peringkat_juara }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                @if ($item->file_sertifikat)
                                    <a href="{{ asset('storage/' . $item->file_sertifikat) }}" target="_blank" class="text-indigo-600 font-semibold hover:underline">
                                        📄 Lihat File Sertifikat ↗
                                    </a>
                                    @if ($item->nomor_sertifikat)
                                        <p class="text-slate-400 mt-0.5">No: {{ $item->nomor_sertifikat }}</p>
                                    @endif
                                @elseif (!empty($item->nomor_sertifikat))
                                    <p class="text-slate-700 font-medium">No: {{ $item->nomor_sertifikat }}</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">File belum diunggah</p>
                                @else
                                    <span class="text-slate-400">Hanya progres lomba</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if (!$punyaSertifikat)
                                    <span class="bg-slate-100 text-slate-600 text-xs font-semibold px-2.5 py-1 rounded-full">Progres Saja</span>
                                @elseif ($item->status_verifikasi === 'valid')
                                    <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">Valid</span>
                                @elseif ($item->status_verifikasi === 'ditolak')
                                    <span class="bg-rose-50 text-rose-700 text-xs font-semibold px-2.5 py-1 rounded-full">Ditolak</span>
                                @else
                                    <span class="bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">Menunggu Verifikasi</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-2">
                                    @if (Auth::user()->role === 'admin' && $punyaSertifikat)
                                        <a href="{{ route('prestasi.edit', $item->id) }}" class="text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition">
                                            Verifikasi
                                        </a>
                                    @elseif (Auth::user()->role === 'mahasiswa')
                                        <a href="{{ route('prestasi.edit', $item->id) }}" class="text-xs font-medium text-amber-600 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg transition">
                                            Update
                                        </a>
                                        <form action="{{ route('prestasi.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus data progres ini?')" class="text-xs font-medium text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-slate-400">
                                Belum ada data progres atau sertifikat prestasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection