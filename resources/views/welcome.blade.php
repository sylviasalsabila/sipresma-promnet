<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA — Sistem Informasi Prestasi dan Lomba Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <!-- NAVBAR PUBLIK -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold">
                    S
                </div>
                <div>
                    <span class="font-bold text-lg text-slate-900">SIPRESMA</span>
                    <span class="hidden sm:inline-block text-xs text-slate-500 ml-2">Pendidikan Ilmu Komputer</span>
                </div>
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
    <header class="bg-white border-b border-slate-200 py-14 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <span class="inline-block bg-indigo-50 text-indigo-700 text-xs font-semibold px-3.5 py-1 rounded-full mb-3">
                Portal Kompetisi & Pembimbingan Mahasiswa
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4 leading-tight">
                Temukan Lomba, Ajukan Pembimbing, Catat Prestasimu
            </h1>
            <p class="text-slate-600 text-sm sm:text-base max-w-2xl mx-auto mb-8">
                Pusat informasi lomba resmi di tingkat program studi. Cari kompetisi yang sesuai minatmu dan ajukan dosen pembimbing secara terstruktur.
            </p>

            <!-- Kotak Pencarian Cepat -->
            <div class="max-w-lg mx-auto">
                <input type="text" id="searchInput" placeholder="Cari nama lomba, bidang, atau penyelenggara..."
                       class="w-full px-4 py-3 text-sm border border-slate-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>
    </header>

    <!-- KATALOG LOMBA -->
    <main id="katalog-lomba" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex-1 w-full">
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
                    <button onclick="filterLomba('{{ strtolower($kategori->nama_kategori) }}', this)" class="filter-btn bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-medium px-3.5 py-1.5 rounded-full transition">
                        {{ $kategori->nama_kategori }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grid Kartu Lomba -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="lombaGrid">
            @forelse ($lombas as $lomba)
                <article class="lomba-card bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between"
                         data-category="{{ strtolower($lomba->kategori->nama_kategori ?? 'umum') }}"
                         data-search="{{ strtolower($lomba->nama_lomba . ' ' . $lomba->penyelenggara . ' ' . ($lomba->bidang ?? '') . ' ' . ($lomba->biaya ?? '')) }}">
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
                        <div class="p-5 space-y-3">
                            <div>
                                <p class="text-xs font-medium text-indigo-600 mb-1">{{ $lomba->penyelenggara }}</p>
                                <h3 class="font-bold text-lg text-slate-900 leading-snug line-clamp-2">
                                    {{ $lomba->nama_lomba }}
                                </h3>
                                @if ($lomba->bidang)
                                    <p class="text-xs text-slate-500 mt-1">📌 Bidang: <span class="font-medium text-slate-700">{{ $lomba->bidang }}</span></p>
                                @endif
                            </div>

                            <p class="text-sm text-slate-600 line-clamp-2">
                                {{ $lomba->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}
                            </p>

                            <div class="text-xs text-slate-500 space-y-1.5 pt-3 border-t border-slate-100">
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
                                <p>📅 Jadwal: {{ $lomba->tanggal_mulai ?? '-' }} s/d {{ $lomba->tanggal_selesai ?? '-' }}</p>
                                <p>📍 Lokasi: {{ $lomba->lokasi ?? 'Online / Daring' }}</p>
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
                    <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                        @if ($lomba->link_pendaftaran)
                            <a href="{{ $lomba->link_pendaftaran }}" target="_blank" class="text-xs font-semibold text-indigo-600 hover:underline">
                                Daftar Lomba ↗
                            </a>
                        @else
                            <span class="text-xs text-slate-400">Info via Prodi</span>
                        @endif

                        @auth
                            <a href="{{ route('pengajuan.create') }}" class="text-xs font-semibold text-slate-700 hover:text-indigo-600">
                                Ajukan Pembimbing →
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-700 hover:text-indigo-600">
                                Ajukan Pembimbing →
                            </a>
                        @endauth
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-400">
                    Belum ada informasi lomba yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        SIPRESMA — Sistem Informasi Prestasi dan Lomba Mahasiswa &copy; 2026
    </footer>

    <!-- JAVASCRIPT UNTUK FILTER & LIVE SEARCH -->
    <script>
        // Fitur Live Search
        document.getElementById('searchInput').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.lomba-card').forEach(card => {
                const text = card.getAttribute('data-search');
                card.style.display = text.includes(keyword) ? 'flex' : 'none';
            });
        });

        // Fitur Filter Kategori
        function filterLomba(category, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-indigo-600', 'text-white');
                b.classList.add('bg-white', 'border', 'border-slate-200', 'text-slate-600');
            });
            btn.classList.remove('bg-white', 'border', 'border-slate-200', 'text-slate-600');
            btn.classList.add('bg-indigo-600', 'text-white');

            document.querySelectorAll('.lomba-card').forEach(card => {
                const cardCat = card.getAttribute('data-category');
                card.style.display = (category === 'all' || cardCat === category) ? 'flex' : 'none';
            });
        }
    </script>

</body>
</html>