<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Daily Pocket Tracker</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='1' x2='1' y2='0'%3E%3Cstop offset='0%25' stop-color='%23059669'/%3E%3Cstop offset='100%25' stop-color='%2314b8a6'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='48' height='48' rx='12' fill='url(%23g)'/%3E%3Cg fill='none' stroke='%23ffffff' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M15 17h18a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H15a3 3 0 0 1-3-3V20a3 3 0 0 1 3-3z'/%3E%3Cpath d='M12 20V17a2 2 0 0 1 2-2h15'/%3E%3Ccircle cx='30' cy='25' r='1.5' fill='%23ffffff'/%3E%3C/g%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-smooth {
            animation: fadeSlideUp 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>
<body class="min-h-screen bg-[#f4f7f5] text-slate-800 antialiased flex items-center justify-center p-4 sm:p-6 selection:bg-emerald-600 selection:text-white">

    <div class="w-full max-w-md animate-smooth">
        <!-- Header Brand -->
        <div class="text-center mb-7">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center shadow-lg shadow-emerald-600/25 transition-transform duration-200 group-hover:scale-105">
                    <i data-lucide="wallet" class="w-6 h-6 stroke-[2.2]"></i>
                </div>
                <div class="text-left">
                    <span class="block text-xl font-extrabold text-slate-900 tracking-tight leading-none">Daily Pocket</span>
                    <span class="text-xs font-medium text-emerald-700">Pocket Tracker</span>
                </div>
            </a>

            <h1 class="text-xl font-bold text-slate-900 mt-5">Buat Akun Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Mulai catat uang saku dan pengeluaran harianmu secara rapi</p>
        </div>

        <!-- Kartu Form Register -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-emerald-900/10 shadow-sm">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Nama -->
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                            placeholder="Nama lengkapmu"
                            class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all">
                    </div>
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                        Email
                    </label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            placeholder="nama@email.com"
                            class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all">
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <i data-lucide="shield-check" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            placeholder="Ulangi password"
                            class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all">
                    </div>
                    @error('password_confirmation')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Daftar -->
                <button type="submit"
                    class="w-full mt-2 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-semibold text-sm py-3 rounded-xl shadow-md shadow-emerald-600/20 flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Daftar</span>
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">
                    Masuk di sini
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>