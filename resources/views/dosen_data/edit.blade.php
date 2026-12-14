@extends('layouts.app')

@section('title', 'Edit Dosen')
@section('header', 'Direktori Dosen Pembimbing')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('dosen-data.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                ← Kembali ke Daftar Dosen
            </a>
            <h2 class="text-xl font-bold text-slate-800 mt-2">Edit Data Dosen</h2>
            <p class="text-sm text-slate-500">Perbarui informasi bidang keahlian, kuota bimbingan, atau kontak dosen.</p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dosen-data.update', $dosen->id) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">NIP / NIDN <span class="text-rose-500">*</span></label>
                <input type="text" name="nip" value="{{ old('nip', $dosen->nip) }}" required
                       class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap & Gelar <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_dosen" value="{{ old('nama_dosen', $dosen->nama_dosen) }}" required
                       class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Bidang Keahlian <span class="text-rose-500">*</span></label>
                    <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian', $dosen->bidang_keahlian) }}" required
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kuota Bimbingan <span class="text-rose-500">*</span></label>
                    <input type="number" name="kuota_bimbingan" value="{{ old('kuota_bimbingan', $dosen->kuota_bimbingan) }}" min="1" required
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nomor WhatsApp</label>
                    <input type="text" name="no_wa" value="{{ old('no_wa', $dosen->no_wa) }}" placeholder="Contoh: 081234567890"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email Dosen</label>
                    <input type="email" name="email" value="{{ old('email', $dosen->email) }}" placeholder="Contoh: nama.dosen@upi.edu"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('dosen-data.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-800 px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection