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
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between">
        <div>
            <!-- Logo -->
            <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-200">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold">
                    S
                </div>
                <span class="font-bold text-lg text-slate-900">SIPRESMA</span>
            </div>

            <!-- Menu Navigasi Sesuai Peran -->
            <nav class="p-4 space-y-1.5">
                <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Menu {{ ucfirst($role) }}</p>

                @if ($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        📊 Dashboard Admin
                    </a>
                    <a href="{{ route('lomba.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('lomba.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        🏆 Kelola Data Lomba
                    </a>
                    <a href="{{ route('kategori.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('kategori.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        🏷️ Kategori Lomba
                    </a>
                    <a href="{{ route('dosen-data.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dosen-data.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        👨‍🏫 Data Dosen & Keahlian
                    </a>
                    <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('pengajuan.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        📝 Pengajuan Bimbingan
                    </a>
                    <a href="{{ route('prestasi.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('prestasi.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        🎖️ Progres & Sertifikat
                    </a>
                @elseif ($role === 'dosen')
                    <a href="{{ route('dosen.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dosen.dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        📊 Dashboard Dosen
                    </a>
                    <a href="{{ route('katalog.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-indigo-50 hover:text-indigo-600">
                        🏆 Info Lomba Prodi
                    </a>
                    <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('pengajuan.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        📝 Pengajuan Bimbingan
                    </a>
                    <a href="{{ route('prestasi.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('prestasi.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        🎖️ Progres & Sertifikat
                    </a>
                @elseif ($role === 'mahasiswa')
                    <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        📊 Dashboard Mahasiswa
                    </a>
                    <a href="{{ route('katalog.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-indigo-50 hover:text-indigo-600">
                        🏆 Cari Info Lomba
                    </a>
                    <a href="{{ route('dosen-data.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dosen-data.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        👨‍🏫 Data Dosen & Keahlian
                    </a>
                    <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('pengajuan.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        📝 Pengajuan Bimbingan
                    </a>
                    <a href="{{ route('prestasi.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('prestasi.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        🎖️ Progres & Sertifikat
                    </a>
                @endif
            </nav>
        </div>

        <!-- Tombol Logout -->
        <div class="p-4 border-t border-slate-200 space-y-2">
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
    <div class="flex-1 flex flex-col">
        <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between">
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

        <main class="p-8 flex-1">
            @yield('content')
        </main>
    </div>

</body>
</html>