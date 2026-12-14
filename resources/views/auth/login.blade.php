<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem — SIPRESMA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="relative overflow-x-hidden bg-gradient-to-br from-indigo-50 via-sky-50/80 to-amber-50/70 text-slate-800 min-h-screen flex items-center justify-center p-4">

    <!-- Glow Soft Gradient -->
    <div class="fixed -top-28 -left-24 w-96 h-96 bg-indigo-200/45 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed top-1/4 -right-24 w-80 h-80 bg-sky-200/45 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed -bottom-28 left-1/3 w-96 h-96 bg-amber-200/35 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Bintang-Bintang Kecil Dekoratif -->
    <svg class="fixed top-12 left-[14%] w-4 h-4 text-indigo-400/55 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
    </svg>
    <svg class="fixed top-20 right-[18%] w-3.5 h-3.5 text-amber-400/65 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
    </svg>
    <svg class="fixed bottom-16 left-[20%] w-3 h-3 text-sky-400/60 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
    </svg>
    <svg class="fixed bottom-20 right-[16%] w-4 h-4 text-indigo-300/60 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
    </svg>
    <svg class="hidden sm:block fixed top-1/2 left-[9%] w-2.5 h-2.5 text-amber-400/50 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
    </svg>
    <svg class="hidden sm:block fixed top-1/3 right-[10%] w-3 h-3 text-sky-400/55 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2l2.35 6.85L21.5 10l-5.75 4.15L17.9 21 12 16.8 6.1 21l2.15-6.85L2.5 10l7.15-1.15L12 2z"/>
    </svg>

    <div class="relative w-full max-w-md">
        <!-- Logo & Kembali -->
        <div class="text-center mb-7">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 justify-center mb-2.5">
                <img src="{{ asset('images/logo-sipresma.png') }}" alt="Logo SIPRESMA"
                     class="h-10 w-auto object-contain">
                <span class="font-extrabold text-2xl text-slate-900 tracking-tight">SIPRESMA</span>
            </a>
            <p class="text-xs sm:text-sm text-slate-600">Sistem Informasi Prestasi dan Lomba Mahasiswa</p>
        </div>

        <!-- Kotak Login -->
        <div class="bg-white/95 backdrop-blur-xs rounded-2xl border border-slate-200/90 shadow-md shadow-indigo-950/5 p-7">
            <h1 class="text-lg font-bold text-slate-900 mb-1">Masuk ke Akun Anda</h1>
            <p class="text-xs text-slate-500 mb-6">Gunakan email dan password terdaftar untuk mengakses sistem SIPRESMA.</p>

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-5 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="emailInput" name="email" value="{{ old('email') }}" required placeholder="nama@upi.edu"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" id="passwordInput" name="password" required placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 rounded-xl shadow-xs transition">
                    Masuk Sistem
                </button>
            </form>

            <!-- Shortcut Akun Demo (Memudahkan Testing & Presentasi) -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillDemo('sylvia@upi.edu')" class="text-xs bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-700 font-medium py-1.5 rounded-lg transition">
                        Mahasiswa
                    </button>
                    <button type="button" onclick="fillDemo('yogi.prasetyo@upi.edu')" class="text-xs bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-700 font-medium py-1.5 rounded-lg transition">
                        Dosen
                    </button>
                    <button type="button" onclick="fillDemo('admin@upi.edu')" class="text-xs bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-700 font-medium py-1.5 rounded-lg transition">
                        Admin
                    </button>
                </div>
            </div>
        </div>

        <p class="text-center mt-6 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="text-indigo-600 hover:underline font-medium">← Kembali ke Beranda Publik</a>
        </p>
    </div>

    <script>
        function fillDemo(email) {
            document.getElementById('emailInput').value = email;
            document.getElementById('passwordInput').value = 'password';
        }
    </script>

</body>
</html>