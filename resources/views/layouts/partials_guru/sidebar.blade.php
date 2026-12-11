<aside id="guru-sidebar" class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full border-r border-slate-800/80 bg-slate-950 text-slate-300 transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shadow-2xl lg:shadow-none flex flex-col justify-between">

    <!-- Bagian Atas: Brand / Logo & Navigasi -->
    <div class="overflow-y-auto max-h-[calc(100vh-5rem)] custom-scrollbar">
        <!-- Brand / Logo -->
        <div class="flex h-20 items-center justify-between border-b border-slate-800/60 px-6">
            <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3.5 group">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-amber-600 to-orange-600 text-white font-black text-lg shadow-lg shadow-amber-600/30 group-hover:scale-105 transition duration-300">
                    S
                </div>
                <div>
                    <span class="text-base font-black tracking-tight text-white block leading-snug">Survei Siswa</span>
                    <span class="text-[11px] font-bold text-amber-500 tracking-wider uppercase block">Wali Kelas Panel</span>
                </div>
            </a>
            <button id="guru-sidebar-close" class="rounded-xl p-2 text-slate-400 hover:bg-slate-900 hover:text-white lg:hidden transition">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Menu & Panel Wali Kelas -->
        <nav class="space-y-6 px-4 py-6">

            <!-- Info Kelas Badge -->
            <div class="px-3 py-2.5 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400">
                <span class="block text-[10px] font-black uppercase tracking-widest text-amber-500/80">Wali Kelas</span>
                <span class="text-xs font-black tracking-wide truncate block mt-0.5">
                    {{ optional(optional(Auth::user()->guru)->kelas)->nama_kelas ?? 'Belum Ditentukan' }}
                </span>
            </div>

            <div class="space-y-1.5">
                <p class="px-3 text-[11px] font-extrabold uppercase tracking-widest text-slate-500 mb-2">Menu Utama</p>

                <!-- Dashboard -->
                <a href="{{ route('guru.dashboard') }}" class="group flex items-center justify-between rounded-2xl px-3.5 py-3 text-xs font-bold transition-all duration-200 {{ request()->routeIs('guru.dashboard') ? 'bg-amber-600 text-white shadow-lg shadow-amber-600/25' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </div>
                    @if(request()->routeIs('guru.dashboard'))
                    <span class="h-1.5 w-1.5 rounded-full bg-white animate-ping"></span>
                    @endif
                </a>

                <!-- Data Murid Kelas -->
                <a href="{{ route('guru.kelas.siswa') }}" class="group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-xs font-bold transition-all duration-200 {{ request()->routeIs('guru.kelas.siswa') ? 'bg-amber-600 text-white shadow-lg shadow-amber-600/25' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                    <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Data Murid Kelas</span>
                </a>

                <!-- Filter Cepat Belum Mengisi -->
                <a href="{{ route('guru.kelas.belum-mengisi') }}" class="group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-xs font-bold transition-all duration-200 {{ request()->routeIs('guru.kelas.belum-mengisi') ? 'bg-amber-600 text-white shadow-lg shadow-amber-600/25' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                    <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>Filter Belum Mengisi</span>
                </a>

                <!-- Rekapitulasi Matriks Bulanan -->
                <a href="{{ route('guru.kelas.rekap') }}" class="group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-xs font-bold transition-all duration-200 {{ request()->routeIs('guru.kelas.rekap') ? 'bg-amber-600 text-white shadow-lg shadow-amber-600/25' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                    <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Rekapitulasi Kelas</span>
                </a>

                <!-- Grafik & Hasil Laporan Kelas -->
                <a href="{{ route('guru.kelas.grafik') }}" class="group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-xs font-bold transition-all duration-200 {{ request()->routeIs('guru.kelas.grafik') ? 'bg-amber-600 text-white shadow-lg shadow-amber-600/25' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                    <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Grafik & Laporan</span>
                </a>


            </div>
        </nav>
    </div>

    <!-- Bagian Bawah: Tombol Keluar / Logout -->
    <div class="border-t border-slate-800/80 p-4 bg-slate-950">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                onclick="event.preventDefault(); this.closest('form').submit();"
                class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-xs font-bold text-rose-500 transition-all hover:bg-rose-500/10 hover:text-rose-400 group">
                <svg class="h-5 w-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar / Logout</span>
            </button>
        </form>
    </div>
</aside>