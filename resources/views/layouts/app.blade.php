<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPRESMA') — Sistem Informasi Prestasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex min-h-screen">

    @php
        $role = Auth::check() ? Auth::user()->role : 'guest';
    @endphp

    <!-- SIDEBAR KIRI -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0">
        <div class="flex-1 flex flex-col justify-between">
            <div>
                <!-- Logo -->
                <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-200 bg-white">
                    <img src="{{ asset('images/logo-sipresma.png') }}" alt="Logo SIPRESMA"
                         class="h-9 w-auto object-contain shrink-0"
                         onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                    <div class="hidden w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-blue-600 items-center justify-center text-white shadow-xs shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                            <path d="M4 22h16"/>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-slate-900">SIPRESMA</span>
                </div>

                <!-- Menu Navigasi Sesuai Peran -->
                <nav class="p-4 space-y-1">
                    <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Menu {{ ucfirst($role) }}</p>

                    @if ($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="9" rx="1.5"/>
                                <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                                <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                                <rect x="3" y="16" width="7" height="5" rx="1.5"/>
                            </svg>
                            <span>Dashboard Admin</span>
                        </a>
                        <a href="{{ route('lomba.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('lomba.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                                <path d="M4 22h16"/>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                            </svg>
                            <span>Kelola Data Lomba</span>
                        </a>
                        <a href="{{ route('kategori.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('kategori.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/>
                                <circle cx="7.5" cy="7.5" r="1.25" fill="currentColor" stroke="none"/>
                            </svg>
                            <span>Kategori Lomba</span>
                        </a>
                        <a href="{{ route('dosen-data.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('dosen-data.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            <span>Data Dosen & Keahlian</span>
                        </a>
                        <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('pengajuan.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                                <path d="M8 13h8"/>
                                <path d="M8 17h5"/>
                            </svg>
                            <span>Pengajuan Bimbingan</span>
                        </a>
                        <a href="{{ route('prestasi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('prestasi.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="6"/>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                            </svg>
                            <span>Progres & Sertifikat</span>
                        </a>
                    @elseif ($role === 'dosen')
                        <a href="{{ route('dosen.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('dosen.dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="9" rx="1.5"/>
                                <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                                <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                                <rect x="3" y="16" width="7" height="5" rx="1.5"/>
                            </svg>
                            <span>Dashboard Dosen</span>
                        </a>
                        <a href="{{ route('katalog.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('katalog.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                                <path d="M4 22h16"/>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                            </svg>
                            <span>Info Lomba Prodi</span>
                        </a>
                        <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('pengajuan.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                                <path d="M8 13h8"/>
                                <path d="M8 17h5"/>
                            </svg>
                            <span>Pengajuan Bimbingan</span>
                        </a>
                        <a href="{{ route('prestasi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('prestasi.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="6"/>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                            </svg>
                            <span>Progres & Sertifikat</span>
                        </a>
                    @elseif ($role === 'mahasiswa')
                        <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="9" rx="1.5"/>
                                <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                                <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                                <rect x="3" y="16" width="7" height="5" rx="1.5"/>
                            </svg>
                            <span>Dashboard Mahasiswa</span>
                        </a>
                        <a href="{{ route('katalog.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('katalog.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                                <path d="M4 22h16"/>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                            </svg>
                            <span>Cari Info Lomba</span>
                        </a>
                        <a href="{{ route('dosen-data.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('dosen-data.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            <span>Data Dosen & Keahlian</span>
                        </a>
                        <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('pengajuan.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                                <path d="M8 13h8"/>
                                <path d="M8 17h5"/>
                            </svg>
                            <span>Pengajuan Bimbingan</span>
                        </a>
                        <a href="{{ route('prestasi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('prestasi.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-indigo-600' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="6"/>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                            </svg>
                            <span>Progres & Sertifikat</span>
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Area Kosong di Bawah Menu: Soft Gradient + Bintang-Bintang Kecil -->
            <div class="relative min-h-36 flex-1 bg-gradient-to-b from-white via-indigo-50/35 to-sky-50/65 overflow-hidden pointer-events-none">
                <div class="absolute bottom-2 -left-10 w-36 h-36 bg-indigo-200/35 rounded-full blur-2xl"></div>
                <div class="absolute bottom-8 -right-10 w-32 h-32 bg-amber-100/55 rounded-full blur-2xl"></div>

                <svg class="w-3.5 h-3.5 text-indigo-400/65 absolute top-5 left-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
                </svg>
                <svg class="w-3 h-3 text-amber-400/75 absolute top-10 right-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
                </svg>
                <svg class="w-2.5 h-2.5 text-sky-400/75 absolute top-16 left-1/2" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
                </svg>
                <svg class="w-3 h-3 text-indigo-300/75 absolute bottom-10 left-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
                </svg>
                <svg class="w-3.5 h-3.5 text-amber-400/65 bottom-5 right-6 absolute" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
                </svg>
            </div>
        </div>

        <!-- Tombol Logout (Bersih seperti semula) -->
        <div class="p-4 border-t border-slate-200 bg-white space-y-2 relative z-10">
            <a href="{{ route('home') }}" class="block text-center text-xs text-slate-500 hover:text-indigo-600 py-1">
                ← Ke Beranda Publik
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 py-2 rounded-lg transition">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- AREA KANAN -->
    <div class="flex-1 flex flex-col min-w-0 relative overflow-hidden bg-gradient-to-br from-indigo-50/55 via-slate-50 to-sky-50/55">
        <div class="fixed top-20 right-10 w-80 h-80 bg-indigo-200/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="fixed bottom-12 right-1/4 w-72 h-72 bg-amber-100/35 rounded-full blur-3xl pointer-events-none"></div>

        <header class="relative z-10 h-16 bg-white/90 backdrop-blur-xs border-b border-slate-200 px-8 flex items-center justify-between">
            <h1 class="font-semibold text-base text-slate-800">
                @yield('header', 'Dashboard')
            </h1>
            <div class="flex items-center gap-3">
                <span class="text-xs text-slate-500">{{ Auth::user()->name ?? 'Tamu' }}</span>
                <span class="text-xs font-semibold bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full uppercase">
                    {{ $role }}
                </span>
            </div>
        </header>

        <main class="relative z-10 p-8 flex-1">
            @yield('content')
        </main>
    </div>

</body>
</html>