<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-sm text-gray-500">RM CLEAN / Overview</p>
                <h2 class="text-2xl font-bold text-gray-800">
                    Dashboard Owner
                </h2>
            </div>

            <div class="text-sm text-gray-500">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-100">
        <div class="max-w-[1600px] mx-auto p-4 sm:p-6 lg:p-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- SIDEBAR --}}
                <aside class="lg:col-span-3 xl:col-span-2">
                    <div class="bg-slate-900 text-white rounded-2xl p-5 shadow-lg lg:sticky lg:top-6">

                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-11 h-11 rounded-xl bg-orange-500 flex items-center justify-center font-black text-xl">
                                R
                            </div>
                            <div>
                                <h1 class="font-bold text-lg tracking-wide">RM CLEAN</h1>
                                <p class="text-xs text-slate-400">Management System</p>
                            </div>
                        </div>

                        <p class="text-xs uppercase tracking-widest text-slate-500 font-semibold mb-3">
                            Menu Utama
                        </p>

                        <nav class="space-y-2">

                            <a href="{{ route('owner.dashboard') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-orange-500 text-white font-semibold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                                </svg>
                                Dashboard
                            </a>

                            <div class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400">
                                <span class="text-lg">▣</span>
                                <span>Data Pesanan</span>
                                <span class="ml-auto text-[10px] bg-slate-800 px-2 py-1 rounded">Segera</span>
                            </div>

                            <div class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400">
                                <span class="text-lg">◇</span>
                                <span>Produk & Layanan</span>
                                <span class="ml-auto text-[10px] bg-slate-800 px-2 py-1 rounded">Segera</span>
                            </div>

                            <div class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400">
                                <span class="text-lg">♙</span>
                                <span>Data Pelanggan</span>
                                <span class="ml-auto text-[10px] bg-slate-800 px-2 py-1 rounded">Segera</span>
                            </div>

                            <div class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400">
                                <span class="text-lg">♧</span>
                                <span>Data Karyawan</span>
                                <span class="ml-auto text-[10px] bg-slate-800 px-2 py-1 rounded">Segera</span>
                            </div>

                            <div class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400">
                                <span class="text-lg">▤</span>
                                <span>Keuangan</span>
                                <span class="ml-auto text-[10px] bg-slate-800 px-2 py-1 rounded">Segera</span>
                            </div>

                            <div class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400">
                                <span class="text-lg">▧</span>
                                <span>Laporan</span>
                                <span class="ml-auto text-[10px] bg-slate-800 px-2 py-1 rounded">Segera</span>
                            </div>
                        </nav>

                        <div class="border-t border-slate-700 mt-8 pt-5">
                            <p class="text-xs text-slate-500 mb-3">AKUN</p>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 transition">
                                <span>⚙</span>
                                Pengaturan Profil
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-300 hover:bg-slate-800 transition">
                                    <span>↪</span>
                                    Keluar
                                </button>
                            </form>
                        </div>

                    </div>
                </aside>

                {{-- MAIN CONTENT --}}
                <main class="lg:col-span-9 xl:col-span-10 space-y-6">

                    {{-- WELCOME BANNER --}}
                    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-orange-500 to-orange-600 p-6 sm:p-8 text-white shadow-lg">
                        <div class="relative z-10">
                            <p class="text-orange-100 text-sm font-medium">
                                Selamat datang kembali,
                            </p>

                            <h2 class="text-2xl sm:text-3xl font-bold mt-1">
                                {{ auth()->user()->name }}!
                            </h2>

                            <p class="text-orange-50 mt-2 max-w-xl text-sm sm:text-base">
                                Pantau operasional dan perkembangan bisnis RM CLEAN
                                melalui dashboard pengelolaan.
                            </p>

                            <div class="mt-5 inline-flex items-center gap-2 rounded-lg bg-white/20 px-4 py-2 text-sm">
                                <span class="w-2 h-2 rounded-full bg-green-300"></span>
                                Sistem aktif
                            </div>
                        </div>

                        <div class="absolute -right-10 -top-16 w-64 h-64 rounded-full border-[35px] border-white/10"></div>
                        <div class="absolute right-24 -bottom-24 w-52 h-52 rounded-full bg-white/10"></div>
                    </section>

                    {{-- SUMMARY CARDS --}}
                    <section>
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">
                                    Ringkasan Bisnis
                                </h3>
                                <p class="text-sm text-slate-500">
                                    Informasi utama RM CLEAN
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                            {{-- CUSTOMERS --}}
                            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                                <div class="flex items-center justify-between">
                                    <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                                        ♙
                                    </div>
                                    <span class="text-xs text-green-600 font-semibold">AKTIF</span>
                                </div>
                                <p class="text-sm text-slate-500 mt-4">Total Pelanggan</p>
                                <h3 class="text-3xl font-bold text-slate-800 mt-1">
                                    {{ number_format($totalCustomers) }}
                                </h3>
                                <p class="text-xs text-slate-400 mt-2">Pelanggan terdaftar aktif</p>
                            </div>

                            {{-- EMPLOYEES --}}
                            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                                <div class="flex items-center justify-between">
                                    <div class="w-11 h-11 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl">
                                        ♧
                                    </div>
                                    <span class="text-xs text-green-600 font-semibold">AKTIF</span>
                                </div>
                                <p class="text-sm text-slate-500 mt-4">Total Karyawan</p>
                                <h3 class="text-3xl font-bold text-slate-800 mt-1">
                                    {{ number_format($totalEmployees) }}
                                </h3>
                                <p class="text-xs text-slate-400 mt-2">Karyawan aktif</p>
                            </div>

                            {{-- ORDERS --}}
                            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                                <div class="flex items-center justify-between">
                                    <div class="w-11 h-11 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl">
                                        ▣
                                    </div>
                                    <span class="text-xs text-slate-400 font-semibold">PESANAN</span>
                                </div>
                                <p class="text-sm text-slate-500 mt-4">Total Pesanan</p>
                                <h3 class="text-3xl font-bold text-slate-800 mt-1">
                                    {{ number_format($totalOrders) }}
                                </h3>
                                <p class="text-xs text-slate-400 mt-2">Menunggu modul pesanan</p>
                            </div>

                            {{-- REVENUE --}}
                            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                                <div class="flex items-center justify-between">
                                    <div class="w-11 h-11 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-xl">
                                        Rp
                                    </div>
                                    <span class="text-xs text-slate-400 font-semibold">PENDAPATAN</span>
                                </div>
                                <p class="text-sm text-slate-500 mt-4">Pendapatan</p>
                                <h3 class="text-2xl font-bold text-slate-800 mt-1">
                                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                                </h3>
                                <p class="text-xs text-slate-400 mt-2">Menunggu modul pembayaran</p>
                            </div>

                        </div>
                    </section>

                    {{-- CHART AND QUICK INFO --}}
                    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                        <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-bold text-slate-800 text-lg">
                                        Statistik Pendapatan
                                    </h3>
                                    <p class="text-sm text-slate-500 mt-1">
                                        Ringkasan pemasukan bisnis
                                    </p>
                                </div>
                                <span class="text-xs bg-slate-100 text-slate-500 px-3 py-2 rounded-lg">
                                    Tahun ini
                                </span>
                            </div>

                            <div class="mt-8 h-56 flex flex-col items-center justify-center text-center border-t border-dashed border-slate-200">
                                <div class="w-14 h-14 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center text-2xl mb-3">
                                    ↗
                                </div>
                                <p class="font-semibold text-slate-700">
                                    Grafik pendapatan belum tersedia
                                </p>
                                <p class="text-sm text-slate-400 mt-1 max-w-sm">
                                    Grafik akan muncul otomatis setelah transaksi
                                    dan pembayaran mulai tercatat.
                                </p>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                            <h3 class="font-bold text-slate-800 text-lg">
                                Informasi Sistem
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Status pengelolaan RM CLEAN
                            </p>

                            <div class="space-y-4 mt-6">

                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-700">
                                            Database
                                        </p>
                                        <p class="text-xs text-green-600">
                                            Terhubung
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-700">
                                            Autentikasi
                                        </p>
                                        <p class="text-xs text-green-600">
                                            Aktif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-700">
                                            Hak Akses Owner
                                        </p>
                                        <p class="text-xs text-green-600">
                                            Aktif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                                        !
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-700">
                                            Modul Transaksi
                                        </p>
                                        <p class="text-xs text-amber-600">
                                            Dalam pengembangan
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </section>

                    {{-- RECENT ACTIVITY --}}
                    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-slate-800 text-lg">
                                    Aktivitas Terbaru
                                </h3>
                                <p class="text-sm text-slate-500 mt-1">
                                    Aktivitas operasional RM CLEAN
                                </p>
                            </div>
                            <span class="text-xs bg-orange-50 text-orange-600 px-3 py-2 rounded-lg">
                                Aktivitas
                            </span>
                        </div>

                        <div class="py-10 text-center">
                            <div class="text-3xl mb-3">▤</div>
                            <p class="font-semibold text-slate-700">
                                Belum ada aktivitas
                            </p>
                            <p class="text-sm text-slate-400 mt-1">
                                Aktivitas pesanan dan transaksi akan ditampilkan di sini.
                            </p>
                        </div>
                    </section>

                    <footer class="text-center text-xs text-slate-400 py-3">
                        © {{ date('Y') }} RM CLEAN. All rights reserved.
                        <span class="mx-1">•</span>
                        Management System
                    </footer>

                </main>
            </div>
        </div>
    </div>

</x-app-layout>
