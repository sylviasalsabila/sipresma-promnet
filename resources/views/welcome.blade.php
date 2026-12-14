<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA — Sistem Informasi Prestasi dan Lomba Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <!-- NAVBAR PUBLIK -->
    <nav class="bg-white/95 backdrop-blur-xs border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-sipresma.png') }}" alt="Logo SIPRESMA"
                    class="h-9 w-auto object-contain">
                <span class="font-bold text-lg text-slate-900">SIPRESMA</span>
            </div>

            <div class="flex items-center gap-4">
                <a href="#katalog-lomba" class="text-sm font-medium text-slate-600 hover:text-indigo-600">Info Lomba</a>
                
                @auth
                    @php
                        $dashboardRoute = match(Auth::user()->role) {
                            'admin' => route('admin.dashboard'),
                            'dosen' => route('dosen.dashboard'),
                            default => route('mahasiswa.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashboardRoute }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm transition">
                        Ke Dashboard Saya →
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm transition">
                        Masuk Sistem
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="relative overflow-hidden py-14 px-4 border-b border-slate-200 bg-gradient-to-br from-indigo-50 via-sky-50/80 to-amber-50/70">
        <!-- Foto Background -->
        <img src="{{ asset('images/background.jpeg') }}" alt="Latar Belakang Prestasi SIPRESMA"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-45">

        <!-- Lapisan Soft Gradient Agar Teks Tetap Terbaca Jelas -->
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/85 via-white/80 to-sky-50/85 backdrop-blur-[1px]"></div>

        <!-- Bintang-Bintang Kecil Dekoratif -->
        <svg class="absolute top-8 left-[12%] w-4 h-4 text-indigo-400/55 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
        </svg>
        <svg class="absolute top-14 right-[15%] w-3.5 h-3.5 text-amber-400/65 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
        </svg>
        <svg class="absolute bottom-10 left-[22%] w-3 h-3 text-sky-400/60 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
        </svg>
        <svg class="absolute bottom-12 right-[20%] w-4 h-4 text-indigo-300/60 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
        </svg>

        <!-- Konten Hero -->
        <div class="relative max-w-4xl mx-auto text-center">
            <span class="inline-block bg-indigo-50 text-indigo-700 text-xs font-semibold px-3.5 py-1 rounded-full mb-3 border border-indigo-100">
                Portal Kompetisi & Pembimbingan Mahasiswa
            </span>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-600 mb-3 tracking-tight">
                SIPRESMA
            </h1>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-4 leading-tight">
                Temukan Lomba, Ajukan Pembimbing, Catat Prestasimu
            </h2>
            <p class="text-slate-600 text-sm sm:text-base max-w-2xl mx-auto mb-8">
                Pusat informasi lomba resmi di tingkat program studi. Cari kompetisi yang sesuai minatmu dan ajukan dosen pembimbing secara terstruktur.
            </p>

            <!-- Kotak Pencarian Cepat -->
            <div class="max-w-lg mx-auto">
                <input type="text" id="searchInput" placeholder="Cari nama lomba, bidang, atau penyelenggara..."
                       class="w-full px-4 py-3 text-sm border border-slate-300 rounded-xl shadow-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>
    </header>

    <!-- KATALOG LOMBA -->
    <main id="katalog-lomba" class="relative overflow-hidden flex-1 w-full bg-gradient-to-br from-indigo-50/75 via-sky-50/55 to-amber-50/60">
        <!-- Pendar Soft Gradient Halus -->
        <div class="absolute top-12 -left-24 w-80 h-80 bg-indigo-200/35 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/3 -right-24 w-80 h-80 bg-sky-200/35 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-16 left-1/3 w-72 h-72 bg-amber-200/30 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Bintang Kecil Halus di Bagian Katalog -->
        <svg class="hidden sm:block absolute top-16 right-[10%] w-3.5 h-3.5 text-indigo-300/60 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
        </svg>
        <svg class="hidden sm:block absolute bottom-20 left-[8%] w-3 h-3 text-amber-300/65 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
        </svg>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Header & Filter Kategori -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Informasi Lomba Tersedia</h2>
                    <p class="text-sm text-slate-500">Menampilkan daftar kompetisi aktif untuk mahasiswa.</p>
                </div>

                <!-- Tombol Filter Kategori -->
                <div class="flex flex-wrap gap-2" id="filterButtons">
                    <button onclick="filterLomba('all', this)" class="filter-btn bg-indigo-600 text-white text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                        Semua
                    </button>
                    @foreach ($kategoris as $kategori)
                        <button onclick="filterLomba('{{ strtolower($kategori->nama_kategori) }}', this)" class="filter-btn bg-white/90 border border-slate-200 text-slate-600 hover:bg-white text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                            {{ $kategori->nama_kategori }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Grid Kartu Lomba (Ringkas untuk Halaman Depan) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch" id="lombaGrid">
                @forelse ($lombas as $lomba)
                    @php
                        $tglMulai = $lomba->tanggal_mulai ? \Carbon\Carbon::parse($lomba->tanggal_mulai)->locale('id')->translatedFormat('d M Y') : '-';
                        $tglSelesai = $lomba->tanggal_selesai ? \Carbon\Carbon::parse($lomba->tanggal_selesai)->locale('id')->translatedFormat('d M Y') : '-';
                        $isAktif = strtolower($lomba->status) === 'aktif';
                        $biayaItems = $lomba->biaya ? array_values(array_filter(array_map('trim', explode('|', $lomba->biaya)))) : [];
                    @endphp

                    <article class="lomba-card bg-white/95 rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-md hover:border-indigo-200 transition-all duration-200 flex flex-col justify-between"
                             data-category="{{ strtolower($lomba->kategori->nama_kategori ?? 'umum') }}"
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

                        <!-- Footer Kartu: Detail Lomba -->
                        <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-3">
                            <span class="text-[11px] text-slate-400">Biaya, syarat & info lengkap</span>

                            <button type="button"
                                    onclick="openDetailModal(this)"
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
                                    class="text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-1.5 rounded-lg transition inline-flex items-center gap-1">
                                <span>Detail Lomba</span>
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400 text-sm">
                        Belum ada informasi lomba yang dipublikasikan.
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- MODAL DETAIL LOMBA -->
    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[1px] p-4" onclick="if (event.target === this) closeDetailModal()">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-2xl w-full max-h-[88vh] overflow-y-auto shadow-xl">
            <div class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2 min-w-0">
                    <span id="modalKategori" class="bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-semibold px-2.5 py-0.5 rounded-md shrink-0"></span>
                    <span id="modalStatus" class="text-xs font-semibold px-2.5 py-0.5 rounded-full shrink-0"></span>
                </div>
                <button type="button" onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold leading-none px-1.5 py-1" aria-label="Tutup">
                    ✕
                </button>
            </div>

            <div class="p-6 space-y-5">
                <div>
                    <p id="modalPenyelenggara" class="text-xs font-semibold text-indigo-600 mb-1"></p>
                    <h3 id="modalNama" class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug"></h3>
                    <p id="modalBidangWrap" class="text-xs sm:text-sm text-slate-600 mt-1.5">
                        <span class="font-semibold text-slate-700">Bidang:</span> <span id="modalBidang"></span>
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 border border-slate-200/80 rounded-xl p-4 text-xs">
                    <div>
                        <p class="text-slate-400 mb-0.5">Jadwal Pelaksanaan</p>
                        <p id="modalJadwal" class="font-semibold text-slate-800"></p>
                    </div>
                    <div>
                        <p class="text-slate-400 mb-0.5">Lokasi</p>
                        <p id="modalLokasi" class="font-semibold text-slate-800"></p>
                    </div>
                </div>

                <div class="space-y-1">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Deskripsi / Tema</h4>
                    <p id="modalDeskripsi" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
                </div>

                <div id="modalBiayaWrap" class="space-y-1.5 hidden">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Biaya Pendaftaran</h4>
                    <ul id="modalBiayaList" class="space-y-1 bg-emerald-50/70 border border-emerald-100 rounded-xl px-4 py-3 text-xs sm:text-sm text-emerald-900 font-medium"></ul>
                </div>

                <div id="modalKetentuanWrap" class="space-y-1.5 hidden">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Ketentuan Peserta</h4>
                    <div id="modalKetentuan" class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 text-xs sm:text-sm text-slate-600 whitespace-pre-line leading-relaxed"></div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <a id="modalLink" href="#" target="_blank" rel="noopener noreferrer"
                       class="hidden bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-xl transition inline-flex items-center gap-1.5">
                        <span>Daftar Lomba</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                    <span id="modalNoLink" class="text-xs text-slate-400">Link pendaftaran belum tersedia</span>

                    @auth
                        <a href="{{ route('pengajuan.create') }}"
                           class="text-xs sm:text-sm font-semibold bg-slate-900 hover:bg-indigo-600 text-white px-4 py-2 rounded-xl transition">
                            Ajukan Pembimbing →
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-xs sm:text-sm font-semibold text-slate-700 hover:text-indigo-600">
                            Login untuk Ajukan Pembimbing →
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        SIPRESMA — Sistem Informasi Prestasi dan Lomba Mahasiswa &copy; 2026
    </footer>

    <!-- JAVASCRIPT UNTUK FILTER, LIVE SEARCH & MODAL DETAIL -->
    <script>
        document.getElementById('searchInput').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.lomba-card').forEach(card => {
                const text = card.getAttribute('data-search');
                card.style.display = text.includes(keyword) ? 'flex' : 'none';
            });
        });

        function filterLomba(category, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-indigo-600', 'text-white');
                b.classList.add('bg-white/90', 'border', 'border-slate-200', 'text-slate-600');
            });
            btn.classList.remove('bg-white/90', 'border', 'border-slate-200', 'text-slate-600');
            btn.classList.add('bg-indigo-600', 'text-white');

            document.querySelectorAll('.lomba-card').forEach(card => {
                const cardCat = card.getAttribute('data-category');
                card.style.display = (category === 'all' || cardCat === category) ? 'flex' : 'none';
            });
        }

        function openDetailModal(btn) {
            const modal = document.getElementById('detailModal');
            document.getElementById('modalKategori').textContent = btn.dataset.kategori;
            document.getElementById('modalPenyelenggara').textContent = btn.dataset.penyelenggara;
            document.getElementById('modalNama').textContent = btn.dataset.nama;
            document.getElementById('modalJadwal').textContent = btn.dataset.jadwal;
            document.getElementById('modalLokasi').textContent = btn.dataset.lokasi;
            document.getElementById('modalDeskripsi').textContent = btn.dataset.deskripsi;

            const statusEl = document.getElementById('modalStatus');
            statusEl.textContent = btn.dataset.status;
            statusEl.className = 'text-xs font-semibold px-2.5 py-0.5 rounded-full shrink-0 ' + (
                btn.dataset.aktif === '1'
                    ? 'bg-emerald-100 text-emerald-700'
                    : 'bg-slate-200 text-slate-700'
            );

            const bidangWrap = document.getElementById('modalBidangWrap');
            if (btn.dataset.bidang && btn.dataset.bidang !== '-') {
                document.getElementById('modalBidang').textContent = btn.dataset.bidang;
                bidangWrap.classList.remove('hidden');
            } else {
                bidangWrap.classList.add('hidden');
            }

            const biayaWrap = document.getElementById('modalBiayaWrap');
            const biayaList = document.getElementById('modalBiayaList');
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

            const ketentuanWrap = document.getElementById('modalKetentuanWrap');
            if (btn.dataset.ketentuan) {
                document.getElementById('modalKetentuan').textContent = btn.dataset.ketentuan;
                ketentuanWrap.classList.remove('hidden');
            } else {
                ketentuanWrap.classList.add('hidden');
            }

            const linkEl = document.getElementById('modalLink');
            const noLinkEl = document.getElementById('modalNoLink');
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

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDetailModal();
        });
    </script>

</body>
</html>