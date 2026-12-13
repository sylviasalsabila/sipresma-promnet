@extends('layouts.app')

@section('title', 'Katalog Lomba')
@section('header', 'Katalog Informasi Lomba')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Informasi Lomba Tersedia</h2>
        <p class="text-sm text-slate-500">Pilih kompetisi yang sesuai dengan minatmu dan ajukan dosen pembimbing.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($lombas as $lomba)
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <!-- Bagian Poster Lomba -->
                    <div class="relative h-48 bg-gradient-to-br from-indigo-600 to-blue-600 overflow-hidden">
                        @if ($lomba->poster)
                            <img src="{{ asset('storage/' . $lomba->poster) }}" alt="Poster {{ $lomba->nama_lomba }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-white/80 p-4 text-center">
                                <span class="text-3xl mb-1">🏆</span>
                                <span class="text-xs font-medium">{{ $lomba->penyelenggara }}</span>
                            </div>
                        @endif

                        <!-- Badge Kategori & Status di Atas Poster -->
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                            <span class="bg-slate-900/70 backdrop-blur-sm text-white text-xs font-medium px-2.5 py-1 rounded-md">
                                {{ $lomba->kategori->nama_kategori ?? 'Umum' }}
                            </span>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ strtolower($lomba->status) == 'aktif' ? 'bg-emerald-500 text-white' : 'bg-slate-700 text-slate-200' }}">
                                {{ ucfirst($lomba->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Isi Kartu -->
                    <div class="p-5 space-y-2.5">
                        <div>
                            <p class="text-xs font-medium text-indigo-600 mb-0.5">{{ $lomba->penyelenggara }}</p>
                            <h3 class="font-bold text-base text-slate-900 leading-snug line-clamp-2">{{ $lomba->nama_lomba }}</h3>
                            @if ($lomba->bidang)
                                <p class="text-xs text-slate-500 mt-1">📌 Bidang: <span class="font-medium text-slate-700">{{ $lomba->bidang }}</span></p>
                            @endif
                        </div>

                        <p class="text-xs text-slate-600 line-clamp-2">{{ $lomba->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}</p>

                        <div class="text-xs text-slate-500 pt-2.5 border-t border-slate-100 space-y-1">
                            @if ($lomba->biaya)
                                <div class="text-xs text-slate-500">
                                    <p class="font-medium text-slate-600 mb-0.5">💰 Biaya Pendaftaran:</p>
                                    <ul class="list-disc list-inside space-y-0.5 text-emerald-700 font-semibold">
                                        @foreach (explode('|', $lomba->biaya) as $itemBiaya)
                                            <li>{{ trim($itemBiaya) }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <p>📅 {{ $lomba->tanggal_mulai ?? '-' }} s/d {{ $lomba->tanggal_selesai ?? '-' }}</p>
                            <p>📍 {{ $lomba->lokasi ?? 'Online / Daring' }}</p>
                        </div>

                        @if ($lomba->ketentuan)
                            <div class="bg-slate-50 border border-slate-200/80 rounded-lg p-3 text-xs text-slate-600">
                                <p class="font-semibold text-slate-700 mb-1">📋 Ketentuan:</p>
                                <p class="whitespace-pre-line leading-relaxed">{{ $lomba->ketentuan }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Footer Kartu -->
                <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                    @if ($lomba->link_pendaftaran)
                        <a href="{{ $lomba->link_pendaftaran }}" target="_blank" class="text-xs font-semibold text-indigo-600 hover:underline">
                            Daftar Lomba ↗
                        </a>
                    @else
                        <span></span>
                    @endif

                    @if (Auth::user()->role === 'mahasiswa')
                        <a href="{{ route('pengajuan.create') }}" class="text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg transition">
                            + Ajukan Pembimbing
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-400 text-sm">
                Belum ada data lomba yang tersedia.
            </div>
        @endforelse
    </div>
@endsection