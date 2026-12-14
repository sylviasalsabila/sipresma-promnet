@extends('layouts.app')

@section('title', 'Informasi Lomba')
@section('header', 'Kelola Informasi Lomba')

@section('content')
    <!-- Bagian Atas: Judul & Tombol Tambah -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Daftar Lomba</h2>
            <p class="text-sm text-slate-500">Kelola informasi kompetisi yang tersedia untuk mahasiswa.</p>
        </div>
        <a href="{{ route('lomba.create') }}" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition whitespace-nowrap">
            + Tambah Lomba
        </a>
    </div>

    <!-- Alert Sukses -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Kotak Tabel -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-12">No</th>
                        <th class="py-3.5 px-4 min-w-[180px]">Nama Lomba</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Kategori</th>
                        <th class="py-3.5 px-4 min-w-[210px]">Penyelenggara</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Jadwal Pelaksanaan</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($lombas as $lomba)
                        <tr class="hover:bg-slate-50/80 transition align-middle">
                            <td class="py-3.5 px-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800 leading-snug">{{ $lomba->nama_lomba }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-block bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-medium px-2.5 py-1 rounded-md">
                                    {{ $lomba->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 text-xs sm:text-sm leading-relaxed">{{ $lomba->penyelenggara }}</td>
                            <td class="py-3.5 px-4 text-slate-600 text-xs whitespace-nowrap">
                                {{ $lomba->tanggal_mulai?->format('Y-m-d') ?? '-' }} s/d {{ $lomba->tanggal_selesai?->format('Y-m-d') ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if(in_array(strtolower((string) $lomba->status), ['buka', 'aktif']))
                                    <span class="inline-block bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        {{ ucfirst($lomba->status) }}
                                    </span>
                                @else
                                    <span class="inline-block bg-slate-100 text-slate-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        {{ ucfirst($lomba->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <a href="{{ route('lomba.edit', $lomba->id) }}" class="text-xs font-medium text-amber-700 hover:text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200/60 px-3 py-1.5 rounded-lg transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('lomba.destroy', $lomba->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus lomba ini?')" class="text-xs font-medium text-rose-700 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 border border-rose-200/60 px-3 py-1.5 rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-slate-400">
                                Belum ada data lomba yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection