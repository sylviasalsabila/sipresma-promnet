@extends('layouts.app')

@section('title', 'Ajukan Pembimbing')
@section('header', 'Pengajuan Dosen Pembimbing')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('pengajuan.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                ← Kembali ke Daftar Pengajuan
            </a>
            <h2 class="text-xl font-bold text-slate-800 mt-2">Formulir Pengajuan Pembimbing</h2>
            <p class="text-sm text-slate-500">Pilih lomba yang diikuti dan dosen pembimbing sesuai bidang keahlian.</p>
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

        <form action="{{ route('pengajuan.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Lomba <span class="text-rose-500">*</span></label>
                <select id="lombaSelect" name="lomba_id" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="" data-kategori="">-- Pilih Lomba Aktif --</option>
                    @foreach ($lombas as $lomba)
                        @php
                            $namaKategori = strtolower(trim((string) ($lomba->kategori->nama_kategori ?? $lomba->kategori->nama ?? '')));
                            $labelKategori = $lomba->kategori->nama_kategori ?? $lomba->kategori->nama ?? null;
                        @endphp
                        <option value="{{ $lomba->id }}"
                                data-kategori="{{ $namaKategori }}"
                                {{ old('lomba_id') == $lomba->id ? 'selected' : '' }}>
                            {{ $lomba->nama_lomba }} ({{ $lomba->penyelenggara }}){{ $labelKategori ? ' — ' . $labelKategori : '' }}
                        </option>
                    @endforeach
                </select>
                <p id="rekomendasiHint" class="text-xs text-slate-500 mt-1.5 hidden">
                    Rekomendasi dosen berdasarkan kategori lomba: <span id="kategoriAktifText" class="font-semibold text-indigo-600"></span>
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Dosen Pembimbing Tujuan <span class="text-rose-500">*</span></label>
                <select id="dosenSelect" name="dosen_id" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Dosen Pembimbing --</option>
                    @foreach ($dosens as $dosen)
                        @php
                            $keahlianLower = strtolower(trim((string) ($dosen->bidang_keahlian ?? '')));
                            $teksDasar = $dosen->nama_dosen . ' — Keahlian: ' . ($dosen->bidang_keahlian ?? '-');
                        @endphp
                        <option value="{{ $dosen->id }}"
                                data-keahlian="{{ $keahlianLower }}"
                                data-teks-dasar="{{ $teksDasar }}"
                                {{ old('dosen_id') == $dosen->id ? 'selected' : '' }}>
                            {{ $teksDasar }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Tim <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_tim" value="{{ old('nama_tim') }}" required placeholder="Contoh: Tim Kemakom"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Anggota Tim</label>
                    <input type="text" name="anggota_tim" value="{{ old('anggota_tim') }}" placeholder="Contoh: Khansa, Salsa, Dhea"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Karya / Ide Proposal <span class="text-rose-500">*</span></label>
                <input type="text" name="judul_karya" value="{{ old('judul_karya') }}" required placeholder="Contoh: Aplikasi Edukasi Interaktif Berbasis Gamifikasi"
                       class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition">
                    Kirim Pengajuan
                </button>
                <a href="{{ route('pengajuan.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-800 px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lombaSelect = document.getElementById('lombaSelect');
            const dosenSelect = document.getElementById('dosenSelect');
            const rekomendasiHint = document.getElementById('rekomendasiHint');
            const kategoriAktifText = document.getElementById('kategoriAktifText');

            const sinonimTopik = {
                teknologi: ['teknologi', 'komputer', 'pemrograman', 'programming', 'coding', 'software', 'web', 'mobile', 'android', 'ios', 'ai', 'artificial intelligence', 'data', 'machine learning', 'jaringan', 'keamanan', 'ui', 'ux', 'tik', 'inovasi digital'],
                komputer: ['komputer', 'teknologi', 'pemrograman', 'software', 'web', 'mobile', 'ai', 'data', 'jaringan', 'sistem informasi', 'tik'],
                pemrograman: ['pemrograman', 'programming', 'coding', 'web', 'mobile', 'software', 'aplikasi', 'algoritma', 'database'],
                karya: ['karya tulis', 'ilmiah', 'esai', 'essay', 'penelitian', 'riset', 'jurnal', 'artikel', 'proposal'],
                tulis: ['karya tulis', 'ilmiah', 'esai', 'essay', 'penelitian', 'riset', 'artikel'],
                ilmiah: ['ilmiah', 'karya tulis', 'penelitian', 'riset', 'jurnal', 'akademik'],
                bisnis: ['bisnis', 'business', 'business plan', 'startup', 'kewirausahaan', 'manajemen', 'inovasi', 'pemasaran'],
                desain: ['desain', 'design', 'ui', 'ux', 'grafis', 'multimedia', 'animasi', 'kreatif']
            };

            function normalisasiTeks(teks) {
                return teks
                    .toLowerCase()
                    .replace(/[^a-z0-9\s]/g, ' ')
                    .replace(/\s+/g, ' ')
                    .trim();
            }

            function hitungSkorCocok(kategoriRaw, keahlianRaw) {
                const kategori = normalisasiTeks(kategoriRaw);
                const keahlian = normalisasiTeks(keahlianRaw);

                if (!kategori || !keahlian) return 0;

                let skor = 0;
                if (keahlian.includes(kategori) || kategori.includes(keahlian)) {
                    skor += 10;
                }

                const kataKategori = kategori.split(' ').filter(k => k.length > 1);
                const kataKeahlian = keahlian.split(' ').filter(k => k.length > 1);

                kataKategori.forEach(kata => {
                    if (kataKeahlian.includes(kata)) {
                        skor += 3;
                    }
                    const daftarSinonim = sinonimTopik[kata] || [];
                    daftarSinonim.forEach(sin => {
                        if (keahlian.includes(sin)) {
                            skor += 2;
                        }
                    });
                });

                return skor;
            }

            function perbaruiRekomendasiDosen() {
                const selectedLomba = lombaSelect.options[lombaSelect.selectedIndex];
                const kategori = (selectedLomba?.dataset?.kategori || '').trim().toLowerCase();
                const labelKategori = selectedLomba ? selectedLomba.textContent.split('—').pop()?.trim() : '';

                if (kategori) {
                    rekomendasiHint.classList.remove('hidden');
                    kategoriAktifText.textContent = labelKategori || kategori;
                } else {
                    rekomendasiHint.classList.add('hidden');
                    kategoriAktifText.textContent = '';
                }

                const options = Array.from(dosenSelect.options).filter(opt => opt.value !== '');
                const placeholder = dosenSelect.querySelector('option[value=""]');

                options.forEach(opt => {
                    const keahlian = (opt.dataset.keahlian || '').toLowerCase();
                    const teksDasar = opt.dataset.teksDasar || opt.textContent;
                    const skor = hitungSkorCocok(kategori, keahlian);
                    const cocok = skor > 0;

                    opt.dataset.skor = String(skor);
                    opt.textContent = cocok ? `★ [Direkomendasikan] ${teksDasar}` : teksDasar;
                });

                options.sort((a, b) => Number(b.dataset.skor) - Number(a.dataset.skor));

                if (placeholder) {
                    dosenSelect.insertBefore(placeholder, dosenSelect.firstChild);
                }
                options.forEach(opt => dosenSelect.appendChild(opt));
            }

            lombaSelect.addEventListener('change', perbaruiRekomendasiDosen);
            perbaruiRekomendasiDosen();
        });
    </script>
@endsection