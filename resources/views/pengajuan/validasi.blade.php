
@extends('layouts.app')

@section('title', 'Validasi Pengajuan')
@section('header', 'Validasi Pengajuan Bimbingan')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-800">
                Validasi Pengajuan Bimbingan
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Periksa data pengajuan sebelum memberikan persetujuan.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg mb-5 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-slate-50 rounded-lg p-5 mb-6 space-y-4">

            <div>
                <p class="text-xs text-slate-500">Nama Tim</p>
                <p class="font-semibold text-slate-800">
                    {{ $pengajuan->nama_tim }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Ketua Tim</p>
                <p class="font-medium text-slate-800">
                    {{ $pengajuan->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Anggota Tim</p>
                <p class="font-medium text-slate-800">
                    {{ $pengajuan->anggota_tim ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Nama Lomba</p>
                <p class="font-medium text-slate-800">
                    {{ $pengajuan->lomba->nama_lomba ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Judul Karya</p>
                <p class="font-medium text-slate-800">
                    {{ $pengajuan->judul_karya }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Dosen Pembimbing</p>
                <p class="font-medium text-slate-800">
                    {{ $pengajuan->dosen->nama_dosen ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Status Saat Ini</p>
                <p class="font-semibold text-indigo-600">
                    {{ ucfirst(str_replace('_', ' ', $pengajuan->status_acc)) }}
                </p>
            </div>

        </div>

        <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label for="status_acc" class="block text-sm font-semibold text-slate-700 mb-2">
                    Keputusan Validasi
                </label>

                <select name="status_acc" id="status_acc"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        required>

                    <option value="menunggu" @selected(old('status_acc', $pengajuan->status_acc) === 'menunggu')>
                        Menunggu
                    </option>

                    <option value="disetujui" @selected(old('status_acc', $pengajuan->status_acc) === 'disetujui')>
                        Disetujui (ACC)
                    </option>

                    <option value="ditolak" @selected(old('status_acc', $pengajuan->status_acc) === 'ditolak')>
                        Ditolak
                    </option>

                    <option value="menunggu_selesai" @selected(old('status_acc', $pengajuan->status_acc) === 'menunggu_selesai')>
                        Menunggu ACC Selesai
                    </option>

                    <option value="selesai" @selected(old('status_acc', $pengajuan->status_acc) === 'selesai')>
                        Selesai Bimbingan
                    </option>

                </select>
            </div>

            <div class="mb-6">
                <label for="catatan_dosen" class="block text-sm font-semibold text-slate-700 mb-2">
                    Catatan Validasi
                </label>

                <textarea name="catatan_dosen" id="catatan_dosen"
                          rows="4"
                          class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                          placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan_dosen', $pengajuan->catatan_dosen) }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3">

                <a href="{{ route('pengajuan.index') }}"
                   class="text-center px-5 py-2.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-medium">
                    Kembali
                </a>

                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-sm font-semibold">
                    Simpan Validasi
                </button>

            </div>
        </form>

    </div>
</div>
@endsection
