@extends('layouts.app')

@section('title', 'Data Dosen & Keahlian')
@section('header', 'Direktori Dosen Pembimbing')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Daftar Dosen & Bidang Keahlian</h2>
            <p class="text-sm text-slate-500">Daftar dosen pembimbing lomba beserta bidang keahlian, kontak, dan kuota bimbingan.</p>
        </div>
        @if (Auth::user()->role === 'admin')
            <a href="{{ route('dosen-data.create') }}" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition">
                + Tambah Dosen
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
                        <th class="py-3.5 px-4 w-14">No</th>
                        <th class="py-3.5 px-4">NIP / NIDN</th>
                        <th class="py-3.5 px-4">Nama Dosen</th>
                        <th class="py-3.5 px-4">Bidang Keahlian</th>
                        <th class="py-3.5 px-4">Kontak</th>
                        <th class="py-3.5 px-4">Kuota</th>
                        @if (Auth::user()->role === 'admin')
                            <th class="py-3.5 px-4 text-center w-40">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($dosens as $dosen)
                        @php
                            $kuotaTersisa = $dosen->sisa_kuota ?? ($dosen->kuota_bimbingan ?? 0);
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-4 text-slate-600 font-mono text-xs">{{ $dosen->nip }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $dosen->nama_dosen }}</td>
                            <td class="py-3.5 px-4">
                                <span class="bg-indigo-50 text-indigo-700 text-xs font-medium px-2.5 py-1 rounded-md">
                                    {{ $dosen->bidang_keahlian }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                @if ($dosen->no_wa || $dosen->email)
                                    <div class="space-y-1">
                                        @if ($dosen->no_wa)
                                            <div>WA: <span class="font-medium text-slate-700">{{ $dosen->no_wa }}</span></div>
                                        @endif
                                        @if ($dosen->email)
                                            <div>Email: <span class="font-medium text-slate-700">{{ $dosen->email }}</span></div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 {{ $kuotaTersisa > 0 ? 'text-slate-600' : 'text-rose-600 font-semibold' }}">
                                {{ $kuotaTersisa }} Tim
                            </td>
                            @if (Auth::user()->role === 'admin')
                                <td class="py-3.5 px-4 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('dosen-data.edit', $dosen->id) }}" class="text-xs font-medium text-amber-600 hover:text-amber-700 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('dosen-data.destroy', $dosen->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus data dosen ini?')" class="text-xs font-medium text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role === 'admin' ? 7 : 6 }}" class="py-8 px-4 text-center text-slate-400">
                                Belum ada data dosen yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection