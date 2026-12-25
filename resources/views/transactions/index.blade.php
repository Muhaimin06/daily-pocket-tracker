<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Pocket Tracker — Dashboard Uang Jajan</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='1' x2='1' y2='0'%3E%3Cstop offset='0%25' stop-color='%23059669'/%3E%3Cstop offset='100%25' stop-color='%2314b8a6'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='48' height='48' rx='12' fill='url(%23g)'/%3E%3Cg fill='none' stroke='%23ffffff' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M15 17h18a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H15a3 3 0 0 1-3-3V20a3 3 0 0 1 3-3z'/%3E%3Cpath d='M12 20V17a2 2 0 0 1 2-2h15'/%3E%3Ccircle cx='30' cy='25' r='1.5' fill='%23ffffff'/%3E%3C/g%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(0.96) translateY(8px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        .animate-smooth {
            animation: fadeSlideUp 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .animate-modal {
            animation: modalPop 0.22s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(100, 116, 139, 0.25);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(16, 185, 129, 0.45);
        }
    </style>
</head>
<body class="bg-[#f4f7f5] text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    <!-- Overlay Sidebar Mobile -->
    <div id="sidebarOverlay" onclick="toggleSidebar()"
        class="fixed inset-0 z-30 bg-slate-950/50 backdrop-blur-xs hidden lg:hidden transition-opacity duration-300"></div>

    <div class="min-h-screen flex">
        <!-- SIDEBAR KIRI -->
        <aside id="sidebar"
            class="fixed lg:sticky top-0 left-0 z-40 h-screen w-72 bg-gradient-to-b from-[#06281e] via-[#07221a] to-[#041712] text-emerald-50/90 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out border-r border-emerald-900/60 shadow-2xl lg:shadow-none shrink-0">

            <div class="overflow-y-auto">
                <!-- Brand Header -->
                <div class="px-6 py-5 flex items-center justify-between border-b border-emerald-800/40">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-slate-950 flex items-center justify-center shadow-lg shadow-emerald-500/25">
                            <i data-lucide="wallet" class="w-5 h-5 stroke-[2.2]"></i>
                        </div>
                        <div>
                            <span class="font-bold text-white tracking-tight block text-base leading-tight">Daily Pocket</span>
                            <span class="text-[11px] text-emerald-300/75 font-medium">Pocket Tracker</span>
                        </div>
                    </div>

                    <button type="button" onclick="toggleSidebar()"
                        class="lg:hidden text-emerald-300/70 hover:text-white p-1.5 rounded-lg hover:bg-emerald-800/40 transition-colors cursor-pointer">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigasi Sidebar -->
                <nav class="px-4 py-6 space-y-1.5" aria-label="Navigasi Utama">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-emerald-400/60 mb-2.5">
                        Navigasi Utama
                    </p>

                    <a href="#ringkasan" data-nav-link onclick="setActiveNav(this); closeSidebarOnMobile();"
                        class="nav-link is-active group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium bg-emerald-500/15 text-emerald-300 border border-emerald-400/25 shadow-xs transition-all duration-200">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-emerald-400 transition-transform duration-200 group-hover:scale-110"></i>
                        <span>Ringkasan & Saldo</span>
                    </a>

                    <a href="#form-catat" data-nav-link onclick="setActiveNav(this); closeSidebarOnMobile();"
                        class="nav-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white border border-transparent transition-all duration-200">
                        <i data-lucide="circle-plus" class="w-4 h-4 text-emerald-400/80 group-hover:text-emerald-300 transition-transform duration-200 group-hover:scale-110"></i>
                        <span>Catat Uang Jajan</span>
                    </a>

                    <a href="#riwayat-transaksi" data-nav-link onclick="setActiveNav(this); closeSidebarOnMobile();"
                        class="nav-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white border border-transparent transition-all duration-200">
                        <i data-lucide="receipt-text" class="w-4 h-4 text-emerald-400/80 group-hover:text-emerald-300 transition-transform duration-200 group-hover:scale-110"></i>
                        <span>Riwayat Transaksi</span>
                    </a>

                    <a href="#grafik-kategori" data-nav-link onclick="setActiveNav(this); closeSidebarOnMobile();"
                        class="nav-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white border border-transparent transition-all duration-200">
                        <i data-lucide="pie-chart" class="w-4 h-4 text-emerald-400/80 group-hover:text-emerald-300 transition-transform duration-200 group-hover:scale-110"></i>
                        <span>Analisis Kategori</span>
                    </a>
                </nav>
            </div>

            <!-- Profil Pengguna & Tombol Keluar -->
            <div class="p-4 border-t border-emerald-800/40 bg-emerald-950/60">
                <div class="flex items-center gap-3 mb-3 px-1">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-400/25 to-teal-400/20 border border-emerald-400/35 text-emerald-300 flex items-center justify-center font-bold text-sm uppercase shrink-0">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-emerald-300/60 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold text-rose-200 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-400/20 flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Keluar dari Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Topbar -->
            <header class="sticky top-0 z-20 bg-white/90 backdrop-blur-md border-b border-emerald-900/10 px-4 sm:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()"
                        class="lg:hidden p-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 transition-colors cursor-pointer">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight leading-tight flex items-center gap-2">
                            <span>Halo, {{ explode(' ', auth()->user()->name)[0] }}</span>
                            <i data-lucide="sparkles" class="w-4 h-4 text-emerald-500"></i>
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">Kelola uang jajan harianmu dengan lebih teratur</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800 bg-emerald-500/10 border border-emerald-600/15 px-3.5 py-1.5 rounded-full">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</span>
                </div>
            </header>

            <main class="p-4 sm:p-8 max-w-6xl w-full mx-auto space-y-6">

                <!-- Alert Notifikasi -->
                @if(session('success'))
                    <div class="animate-smooth bg-emerald-50 border border-emerald-200/90 text-emerald-900 px-4 py-3.5 rounded-2xl text-sm font-medium flex items-center gap-2.5 shadow-xs">
                        <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5 stroke-[2.5]"></i>
                        </span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="animate-smooth bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3.5 rounded-2xl text-sm flex items-start gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 mt-0.5 shrink-0 text-rose-600"></i>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Kartu Ringkasan Saldo -->
                <section id="ringkasan" class="grid grid-cols-1 md:grid-cols-3 gap-5 animate-smooth">
                    <!-- Sisa Uang Jajan -->
                    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 via-emerald-600 to-teal-700 text-white p-6 shadow-lg shadow-emerald-700/15 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-700/20 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-100/95">Sisa Uang Jajan</span>
                                <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/15 flex items-center justify-center">
                                    <i data-lucide="wallet-cards" class="w-4 h-4 text-white"></i>
                                </div>
                            </div>
                            <p class="text-3xl font-extrabold mt-3 tracking-tight">
                                Rp {{ number_format($balance, 0, ',', '.') }}
                            </p>
                        </div>

                        @php
                            $usedPercent = $totalIncome > 0 ? min(100, round(($totalExpense / $totalIncome) * 100)) : 0;
                        @endphp
                        <div class="mt-5 pt-1">
                            <div class="flex justify-between text-[11px] text-emerald-100/95 mb-1.5">
                                <span>Terpakai dari pemasukan</span>
                                <span class="font-semibold">{{ $usedPercent }}%</span>
                            </div>
                            <div class="w-full h-2 bg-emerald-950/35 border border-white/15 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-200 rounded-full transition-all duration-700 ease-out" style="width: {{ $usedPercent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Pemasukan -->
                    <div class="bg-white rounded-2xl p-6 border border-emerald-900/10 shadow-xs transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md hover:border-emerald-500/30 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pemasukan</span>
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                    <i data-lucide="arrow-down-left" class="w-4 h-4 stroke-[2.3]"></i>
                                </div>
                            </div>
                            <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-3 tracking-tight">
                                + Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </p>
                        </div>
                        <p class="text-xs text-slate-400 mt-5 flex items-center gap-1.5">
                            <i data-lucide="coins" class="w-3.5 h-3.5 text-emerald-500 shrink-0"></i>
                            <span>Uang saku & pemasukan masuk</span>
                        </p>
                    </div>

                    <!-- Total Pengeluaran -->
                    <div class="bg-white rounded-2xl p-6 border border-emerald-900/10 shadow-xs transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md hover:border-rose-500/25 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pengeluaran</span>
                                <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                                    <i data-lucide="arrow-up-right" class="w-4 h-4 stroke-[2.3]"></i>
                                </div>
                            </div>
                            <p class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-3 tracking-tight">
                                - Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </p>
                        </div>
                        <p class="text-xs text-slate-400 mt-5 flex items-center gap-1.5">
                            <i data-lucide="shopping-bag" class="w-3.5 h-3.5 text-rose-400 shrink-0"></i>
                            <span>Akumulasi jajan & kebutuhan</span>
                        </p>
                    </div>
                </section>

                <!-- Grid Utama: Kiri Form + Kanan Riwayat & Grafik -->
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

                    <!-- Kolom Kiri: Form Tambah Catatan -->
                    <div id="form-catat" class="xl:col-span-5 xl:sticky xl:top-24 bg-white rounded-2xl p-6 border border-emerald-900/10 shadow-xs animate-smooth">
                        <div class="flex items-center gap-2.5 mb-5">
                            <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            </div>
                            <h2 class="text-base font-bold text-slate-900">Tambah Catatan Baru</h2>
                        </div>

                        <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Keterangan</label>
                                <input id="create_title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Es Kopi Susu"
                                    class="w-full px-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all duration-200">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Jenis</label>
                                    <select id="create_type" name="type" required
                                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all duration-200">
                                        <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Pengeluaran (-)</option>
                                        <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Pemasukan (+)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Kategori</label>
                                    <select id="create_category" name="category" required
                                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all duration-200">
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Nominal (Rp)</label>
                                    <input type="number" name="amount" value="{{ old('amount') }}" required min="1" placeholder="15000"
                                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all duration-200">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Tanggal</label>
                                    <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required
                                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition-all duration-200">
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full mt-1 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-semibold text-sm py-3 rounded-xl shadow-md shadow-emerald-600/20 flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                <span>Simpan Catatan</span>
                            </button>
                        </form>
                    </div>

                    <!-- Kolom Kanan: Riwayat Transaksi + Grafik Analisis -->
                    <div class="xl:col-span-7 space-y-6">
                        <!-- Riwayat Transaksi -->
                        <div id="riwayat-transaksi" class="bg-white rounded-2xl p-6 border border-emerald-900/10 shadow-xs animate-smooth">
                            <div class="flex items-center justify-between gap-2 mb-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                        <i data-lucide="history" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-base font-bold text-slate-900 leading-tight">Riwayat Uang Jajan</h2>
                                        <p class="text-xs text-slate-400">{{ $transactions->count() }} catatan ditampilkan</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Filter & Pencarian -->
                            <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 mb-5 p-3 rounded-xl bg-[#f4f7f5] border border-emerald-900/10">
                                <div class="relative flex-1 min-w-0">
                                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari keterangan..."
                                        class="w-full pl-8 pr-3 py-2 text-xs bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition">
                                </div>

                                <select name="type" class="sm:w-36 px-2.5 py-2 text-xs bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition">
                                    <option value="">Semua Jenis</option>
                                    <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                                    <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                                </select>

                                <select name="category" class="sm:w-44 px-2.5 py-2 text-xs bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition">
                                    <option value="all">Semua Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="submit"
                                        class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold py-2 px-3 rounded-lg flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                                        <span>Filter</span>
                                    </button>
                                    @if(request()->hasAny(['search', 'type', 'category']))
                                        <a href="{{ route('transactions.index') }}" title="Reset Filter"
                                            class="bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-xs font-semibold p-2 rounded-lg flex items-center justify-center transition-colors">
                                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                        </a>
                                    @endif
                                </div>
                            </form>

                            @if($transactions->isEmpty())
                                <div class="text-center py-12 px-4 rounded-xl border border-dashed border-emerald-900/15 bg-emerald-50/20 text-slate-400 text-sm flex flex-col items-center gap-2">
                                    <i data-lucide="inbox" class="w-6 h-6 text-emerald-500/60"></i>
                                    <span>Belum ada catatan transaksi yang cocok. Yuk catat uang jajanmu!</span>
                                </div>
                            @else
                                <div class="space-y-3">
                                    @foreach($transactions as $item)
                                        <div class="group flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl border border-slate-100 hover:border-emerald-500/30 hover:bg-emerald-50/35 transition-all duration-200">
                                            <div class="flex items-start sm:items-center gap-3 min-w-0">
                                                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105 {{ $item->type === 'income' ? 'bg-emerald-100/80 text-emerald-700' : 'bg-rose-100/70 text-rose-600' }}">
                                                    <i data-lucide="{{ $item->type === 'income' ? 'trending-up' : 'trending-down' }}" class="w-4 h-4"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="font-semibold text-slate-800 truncate">{{ $item->title }}</span>
                                                        <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-600/10">
                                                            {{ $item->category }}
                                                        </span>
                                                    </div>
                                                    <p class="text-xs text-slate-400 mt-1 flex items-center gap-1">
                                                        <i data-lucide="calendar-days" class="w-3 h-3"></i>
                                                        <span>{{ \Carbon\Carbon::parse($item->transaction_date)->translatedFormat('d M Y') }}</span>
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0 pl-12 sm:pl-0">
                                                <span class="font-bold text-sm sm:text-base mr-1 {{ $item->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                                    {{ $item->type === 'income' ? '+' : '-' }} Rp {{ number_format($item->amount, 0, ',', '.') }}
                                                </span>

                                                <button type="button" title="Edit Catatan"
                                                    onclick="openEditModal({{ $item->id }}, @js($item->title), '{{ $item->type }}', @js($item->category), {{ $item->amount }}, '{{ $item->transaction_date }}')"
                                                    class="text-xs font-medium text-emerald-700 hover:text-emerald-900 p-2 rounded-lg hover:bg-emerald-100/70 transition-colors cursor-pointer">
                                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                </button>

                                                <form action="{{ route('transactions.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus catatan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus Catatan"
                                                        class="text-xs font-medium text-slate-400 hover:text-rose-600 p-2 rounded-lg hover:bg-rose-50 transition-colors cursor-pointer">
                                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Grafik Analisis Pengeluaran -->
                        <div id="grafik-kategori" class="bg-white rounded-2xl p-6 border border-emerald-900/10 shadow-xs animate-smooth">
                            <div class="flex items-center gap-2.5 mb-1">
                                <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                                    <i data-lucide="pie-chart" class="w-4 h-4"></i>
                                </div>
                                <h2 class="text-base font-bold text-slate-900">Pengeluaran per Kategori</h2>
                            </div>
                            <p class="text-xs text-slate-400 mb-4 ml-10.5">Proporsi pengeluaran berdasarkan kategori</p>

                            @if($expenseByCategory->isEmpty())
                                <div class="text-center py-8 px-4 text-xs text-slate-400 border border-dashed border-emerald-900/15 rounded-xl bg-emerald-50/20 flex flex-col items-center gap-2">
                                    <i data-lucide="bar-chart-3" class="w-5 h-5 text-emerald-500/60"></i>
                                    <span>Belum ada data pengeluaran untuk ditampilkan pada grafik.</span>
                                </div>
                            @else
                                <div class="relative h-60 flex items-center justify-center">
                                    <canvas id="categoryChart"></canvas>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- MODAL EDIT TRANSAKSI -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 backdrop-blur-xs p-4 transition-opacity">
        <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl border border-emerald-900/10 animate-modal">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="pencil" class="w-4 h-4"></i>
                    </span>
                    <h3 class="text-base font-bold text-slate-900">Edit Catatan Transaksi</h3>
                </div>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Keterangan</label>
                    <input type="text" id="edit_title" name="title" required
                        class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Jenis</label>
                        <select id="edit_type" name="type" required
                            class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition">
                            <option value="expense">Pengeluaran (-)</option>
                            <option value="income">Pemasukan (+)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Kategori</label>
                        <select id="edit_category" name="category" required
                            class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Nominal (Rp)</label>
                        <input type="number" id="edit_amount" name="amount" required min="1"
                            class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Tanggal</label>
                        <input type="date" id="edit_date" name="transaction_date" required
                            class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-500 transition">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm shadow-emerald-600/20 transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const typeSelect = document.getElementById('create_type');
        const titleInput = document.getElementById('create_title');
        const categorySelect = document.getElementById('create_category');

        function syncCreateFormByType(autoSelectCategory = false) {
            if (!typeSelect || !titleInput || !categorySelect) return;

            if (typeSelect.value === 'income') {
                titleInput.placeholder = 'Contoh: Uang Saku Mingguan';
                if (autoSelectCategory) {
                    categorySelect.value = 'Uang Saku';
                }
            } else {
                titleInput.placeholder = 'Contoh: Es Kopi Susu';
                if (autoSelectCategory && categorySelect.value === 'Uang Saku') {
                    categorySelect.value = 'Makanan & Minuman';
                }
            }
        }

        if (typeSelect) {
            typeSelect.addEventListener('change', () => syncCreateFormByType(true));
            syncCreateFormByType(false);
        }

        function setActiveNav(clickedEl) {
            const links = document.querySelectorAll('[data-nav-link]');
            links.forEach((link) => {
                link.className = 'nav-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white border border-transparent transition-all duration-200';
                const icon = link.querySelector('svg');
                if (icon) {
                    icon.classList.remove('text-emerald-400');
                    icon.classList.add('text-emerald-400/80', 'group-hover:text-emerald-300');
                }
            });

            if (clickedEl) {
                clickedEl.className = 'nav-link is-active group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium bg-emerald-500/15 text-emerald-300 border border-emerald-400/25 shadow-xs transition-all duration-200';
                const activeIcon = clickedEl.querySelector('svg');
                if (activeIcon) {
                    activeIcon.classList.remove('text-emerald-400/80', 'group-hover:text-emerald-300');
                    activeIcon.classList.add('text-emerald-400');
                }
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function closeSidebarOnMobile() {
            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        function openEditModal(id, title, type, category, amount, date) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');
            form.action = `/transactions/${id}`;

            document.getElementById('edit_title').value = title;
            document.getElementById('edit_type').value = type;
            document.getElementById('edit_category').value = category;
            document.getElementById('edit_amount').value = amount;
            document.getElementById('edit_date').value = date;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        @if(!$expenseByCategory->isEmpty())
            const ctx = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: @json($expenseByCategory->keys()),
                    datasets: [{
                        data: @json($expenseByCategory->values()),
                        backgroundColor: ['#059669', '#0d9488', '#10b981', '#0284c7', '#84cc16', '#f59e0b'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 14,
                                font: { size: 11 }
                            }
                        }
                    },
                    cutout: '64%'
                }
            });
        @endif
    </script>
</body>
</html>