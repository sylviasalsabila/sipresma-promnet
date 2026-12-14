@extends('layouts.app')

@section('title', 'Katalog Lomba')
@section('header', 'Katalog Informasi Lomba')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Informasi Lomba Tersedia</h2>
            <p class="text-sm text-slate-500">
                @if (Auth::user()->role === 'dosen')
                    Pantau informasi lomba aktif di program studi untuk mendampingi dan membimbing mahasiswa.
                @else
                    Pilih kompetisi yang sesuai dengan minatmu dan ajukan dosen pembimbing.
                @endif
            </p>
        </div>

        <!-- Kotak Pencarian Cepat -->
        <div class="w-full sm:w-72">
            <input type="text" id="searchKatalog" placeholder="Cari lomba atau penyelenggara..."
                   class="w-full px-3.5 py-2 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch" id="katalogGrid">
        @forelse ($lombas as $lomba)
            @php
                $tglMulai = $lomba->tanggal_mulai ? \Carbon\Carbon::parse($lomba->tanggal_mulai)->locale('id')->translatedFormat('d M Y') : '-';
                $tglSelesai = $lomba->tanggal_selesai ? \Carbon\Carbon::parse($lomba->tanggal_selesai)->locale('id')->translatedFormat('d M Y') : '-';
                $isAktif = strtolower($lomba->status) === 'aktif';
                $biayaItems = $lomba->biaya ? array_values(array_filter(array_map('trim', explode('|', $lomba->biaya)))) : [];
            @endphp

            <article class="katalog-card bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-md hover:border-indigo-200 transition-all duration-200 flex flex-col justify-between"
                     data-search="{{ strtolower($lomba->nama_lomba . ' ' . $lomba->penyelenggara . ' ' . ($lomba->bidang ?? '') . ' ' . ($lomba->lokasi ?? '')) }}">
                <div>
                    <!-- Bagian Poster / Header Visual -->
                    <div class="relative h-40 bg-gradient-to-br from-indigo-600 via-indigo-600 to-blue-600 overflow-hidden">
                        @if ($lomba->poster)
                            <img src="{{ asset('storage/' . $lomba->poster) }}" alt="Poster {{ $lomba->nama_lomba }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 via-transparent to-slate-900/20"></div>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-white/90 px-4 text-center">
                                <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-xl mb-2">
                                    🏆
                                </div>
                                <span class="text-[11px] uppercase tracking-wider font-medium text-indigo-100">Kompetisi Mahasiswa</span>
                            </div>
                        @endif

                        <!-- Badge Status di Pojok Kanan Atas -->
                        <div class="absolute top-3 right-3">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold px-2.5 py-1 rounded-full shadow-xs {{ $isAktif ? 'bg-emerald-500 text-white' : 'bg-slate-800/85 text-slate-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $isAktif ? 'bg-white' : 'bg-slate-400' }}"></span>
                                {{ ucfirst($lomba->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Isi Ringkas Kartu -->
                    <div class="p-5 space-y-3">
                        <!-- Badge Kategori 1 Baris -->
                        <div>
                            <span class="inline-block whitespace-nowrap bg-indigo-50 text-indigo-700 border border-indigo-100 text-[11px] font-semibold px-2.5 py-0.5 rounded-md">
                                {{ $lomba->kategori->nama_kategori ?? 'Umum' }}
                            </span>
                        </div>

                        <h3 class="font-bold text-base sm:text-lg text-slate-900 leading-snug line-clamp-2">
                            {{ $lomba->nama_lomba }}
                        </h3>

                        @if ($lomba->bidang)
                            <p class="text-xs text-slate-600 line-clamp-1">
                                <span class="font-semibold text-slate-700">Bidang:</span> {{ $lomba->bidang }}
                            </p>
                        @endif

                        <div class="pt-3 border-t border-slate-100 space-y-1.5 text-xs">
                            <div class="flex items-start justify-between gap-3 text-slate-600">
                                <span class="text-slate-400 shrink-0">Penyelenggara</span>
                                <span class="font-medium text-slate-700 text-right line-clamp-1">{{ $lomba->penyelenggara }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-3 text-slate-600">
                                <span class="text-slate-400 shrink-0">Jadwal</span>
                                <span class="font-medium text-slate-700 text-right">{{ $tglMulai }} – {{ $tglSelesai }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-3 text-slate-600">
                                <span class="text-slate-400 shrink-0">Lokasi</span>
                                <span class="font-medium text-slate-700 text-right">{{ $lomba->lokasi ?? 'Online / Daring' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Kartu -->
                <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-2">
                    <button type="button"
                            onclick="openKatalogModal(this)"
                            data-nama="{{ $lomba->nama_lomba }}"
                            data-kategori="{{ $lomba->kategori->nama_kategori ?? 'Umum' }}"
                            data-penyelenggara="{{ $lomba->penyelenggara }}"
                            data-bidang="{{ $lomba->bidang ?? '-' }}"
                            data-jadwal="{{ $tglMulai . ' – ' . $tglSelesai }}"
                            data-lokasi="{{ $lomba->lokasi ?? 'Online / Daring' }}"
                            data-status="{{ ucfirst($lomba->status) }}"
                            data-aktif="{{ $isAktif ? '1' : '0' }}"
                            data-deskripsi="{{ $lomba->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}"
                            data-biaya='@json($biayaItems)'
                            data-ketentuan="{{ $lomba->ketentuan ?? '' }}"
                            data-link="{{ $lomba->link_pendaftaran ?? '' }}"
                            class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                        Detail Lomba
                    </button>

                    @if (Auth::user()->role === 'mahasiswa')
                        <a href="{{ route('pengajuan.create') }}"
                           class="text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg transition">
                            + Ajukan Pembimbing
                        </a>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white p-10 rounded-2xl border border-slate-200 text-center text-slate-400 text-sm">
                Belum ada data lomba yang tersedia.
            </div>
        @endforelse
    </div>

    <!-- MODAL DETAIL LOMBA -->
    <div id="katalogModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[1px] p-4" onclick="if (event.target === this) closeKatalogModal()">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-2xl w-full max-h-[88vh] overflow-y-auto shadow-xl">
            <div class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2 min-w-0">
                    <span id="kmKategori" class="bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-semibold px-2.5 py-0.5 rounded-md shrink-0"></span>
                    <span id="kmStatus" class="text-xs font-semibold px-2.5 py-0.5 rounded-full shrink-0"></span>
                </div>
                <button type="button" onclick="closeKatalogModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold leading-none px-1.5 py-1" aria-label="Tutup">
                    ✕
                </button>
            </div>

            <div class="p-6 space-y-5">
                <div>
                    <p id="kmPenyelenggara" class="text-xs font-semibold text-indigo-600 mb-1"></p>
                    <h3 id="kmNama" class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug"></h3>
                    <p id="kmBidangWrap" class="text-xs sm:text-sm text-slate-600 mt-1.5">
                        <span class="font-semibold text-slate-700">Bidang:</span> <span id="kmBidang"></span>
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 border border-slate-200/80 rounded-xl p-4 text-xs">
                    <div>
                        <p class="text-slate-400 mb-0.5">Jadwal Pelaksanaan</p>
                        <p id="kmJadwal" class="font-semibold text-slate-800"></p>
                    </div>
                    <div>
                        <p class="text-slate-400 mb-0.5">Lokasi</p>
                        <p id="kmLokasi" class="font-semibold text-slate-800"></p>
                    </div>
                </div>

                <div class="space-y-1">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Deskripsi / Tema</h4>
                    <p id="kmDeskripsi" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
                </div>

                <div id="kmBiayaWrap" class="space-y-1.5 hidden">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Biaya Pendaftaran</h4>
                    <ul id="kmBiayaList" class="space-y-1 bg-emerald-50/70 border border-emerald-100 rounded-xl px-4 py-3 text-xs sm:text-sm text-emerald-900 font-medium"></ul>
                </div>

                <div id="kmKetentuanWrap" class="space-y-1.5 hidden">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Ketentuan Peserta</h4>
                    <div id="kmKetentuan" class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 text-xs sm:text-sm text-slate-600 whitespace-pre-line leading-relaxed"></div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <a id="kmLink" href="#" target="_blank" rel="noopener noreferrer"
                       class="hidden text-xs sm:text-sm font-semibold text-indigo-600 hover:underline inline-flex items-center gap-1">
                        <span>Daftar Lomba Resmi</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                    <span id="kmNoLink" class="text-xs text-slate-400">Link pendaftaran belum tersedia</span>

                    @if (Auth::user()->role === 'mahasiswa')
                        <a href="{{ route('pengajuan.create') }}"
                           class="text-xs sm:text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition">
                            + Ajukan Pembimbing →
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchKatalog').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.katalog-card').forEach(card => {
                const text = card.getAttribute('data-search');
                card.style.display = text.includes(keyword) ? 'flex' : 'none';
            });
        });

        function openKatalogModal(btn) {
            const modal = document.getElementById('katalogModal');
            document.getElementById('kmKategori').textContent = btn.dataset.kategori;
            document.getElementById('kmPenyelenggara').textContent = btn.dataset.penyelenggara;
            document.getElementById('kmNama').textContent = btn.dataset.nama;
            document.getElementById('kmJadwal').textContent = btn.dataset.jadwal;
            document.getElementById('kmLokasi').textContent = btn.dataset.lokasi;
            document.getElementById('kmDeskripsi').textContent = btn.dataset.deskripsi;

            const statusEl = document.getElementById('kmStatus');
            statusEl.textContent = btn.dataset.status;
            statusEl.className = 'text-xs font-semibold px-2.5 py-0.5 rounded-full shrink-0 ' + (
                btn.dataset.aktif === '1'
                    ? 'bg-emerald-100 text-emerald-700'
                    : 'bg-slate-200 text-slate-700'
            );

            const bidangWrap = document.getElementById('kmBidangWrap');
            if (btn.dataset.bidang && btn.dataset.bidang !== '-') {
                document.getElementById('kmBidang').textContent = btn.dataset.bidang;
                bidangWrap.classList.remove('hidden');
            } else {
                bidangWrap.classList.add('hidden');
            }

            const biayaWrap = document.getElementById('kmBiayaWrap');
            const biayaList = document.getElementById('kmBiayaList');
            biayaList.innerHTML = '';
            let biayaItems = [];
            try {
                biayaItems = JSON.parse(btn.dataset.biaya || '[]');
            } catch (e) {
                biayaItems = [];
            }
            if (biayaItems.length > 0) {
                biayaItems.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'flex items-start gap-2';

                    const bullet = document.createElement('span');
                    bullet.className = 'text-emerald-600 font-bold';
                    bullet.textContent = '•';

                    const text = document.createElement('span');
                    text.textContent = item;

                    li.appendChild(bullet);
                    li.appendChild(text);
                    biayaList.appendChild(li);
                });
                biayaWrap.classList.remove('hidden');
            } else {
                biayaWrap.classList.add('hidden');
            }

            const ketentuanWrap = document.getElementById('kmKetentuanWrap');
            if (btn.dataset.ketentuan) {
                document.getElementById('kmKetentuan').textContent = btn.dataset.ketentuan;
                ketentuanWrap.classList.remove('hidden');
            } else {
                ketentuanWrap.classList.add('hidden');
            }

            const linkEl = document.getElementById('kmLink');
            const noLinkEl = document.getElementById('kmNoLink');
            if (btn.dataset.link) {
                linkEl.href = btn.dataset.link;
                linkEl.classList.remove('hidden');
                noLinkEl.classList.add('hidden');
            } else {
                linkEl.classList.add('hidden');
                noLinkEl.classList.remove('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeKatalogModal() {
            const modal = document.getElementById('katalogModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeKatalogModal();
        });
    </script>
@endsection