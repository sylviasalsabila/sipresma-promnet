<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem — SIPRESMA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo & Kembali -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 justify-center mb-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm">
                    S
                </div>
                <span class="font-bold text-2xl text-slate-900">SIPRESMA</span>
            </a>
            <p class="text-sm text-slate-500">Sistem Informasi Prestasi dan Lomba Mahasiswa</p>
        </div>

        <!-- Kotak Login -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
            <h1 class="text-lg font-bold text-slate-900 mb-1">Masuk ke Akun</h1>
            <p class="text-xs text-slate-500 mb-6">Silakan masuk menggunakan akun prodi yang terdaftar.</p>

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-5 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="emailInput" name="email" value="{{ old('email') }}" required placeholder="nama@sipresma.test"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" id="passwordInput" name="password" required placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 rounded-lg shadow-sm transition">
                    Masuk
                </button>
            </form>

            <!-- Shortcut Akun Demo (Memudahkan Testing & Presentasi) -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider text-center mb-2.5">
                    Isi Cepat Akun Demo (Password: password)
                </p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillDemo('admin@sipresma.test')" class="text-xs bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-700 font-medium py-1.5 rounded-lg transition">
                        Admin
                    </button>
                    <button type="button" onclick="fillDemo('dosen@sipresma.test')" class="text-xs bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-700 font-medium py-1.5 rounded-lg transition">
                        Dosen
                    </button>
                    <button type="button" onclick="fillDemo('mahasiswa@sipresma.test')" class="text-xs bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-700 font-medium py-1.5 rounded-lg transition">
                        Mahasiswa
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