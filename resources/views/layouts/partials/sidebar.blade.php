<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-80 -translate-x-full border-r border-slate-800/80 bg-slate-950 text-slate-300 transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shadow-2xl lg:shadow-none flex flex-col justify-between">

    <!-- Bagian Atas: Brand & Navigasi (Bisa di-scroll) -->
    <div class="overflow-y-auto max-h-[calc(100vh-5rem)] custom-scrollbar">

        <!-- Brand / Logo dengan Efek Glow Estetik -->
        <div class="flex h-20 items-center justify-between border-b border-slate-800/60 px-6 bg-slate-950/80 backdrop-blur-md sticky top-0 z-20">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 group">
                <div class="relative flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-violet-600 text-white font-black text-lg shadow-lg shadow-indigo-600/30 group-hover:scale-105 group-hover:shadow-indigo-500/50 transition-all duration-300">
                    <span class="absolute inset-0 rounded-2xl bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                    S
                </div>
                <div>
                    <span class="text-base font-black tracking-tight text-white block leading-snug group-hover:text-indigo-400 transition-colors">Survei Siswa</span>
                    <span class="text-[10px] font-extrabold text-indigo-400 tracking-wider uppercase block">Admin Control Center</span>
                </div>
            </a>
            <button id="sidebar-close" class="rounded-xl p-2 text-slate-400 hover:bg-slate-900 hover:text-white lg:hidden transition">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="space-y-6 px-5 py-6">

            <!-- SECTION: Main Menu -->
            <div class="space-y-2">
                <p class="px-3 text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Main Menu</p>

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="group relative flex items-center justify-between rounded-2xl px-4 py-3 text-xs font-bold transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/30 scale-[1.02]' : 'text-slate-400 hover:bg-slate-900/80 hover:text-white hover:translate-x-1' }}">
                    <div class="flex items-center gap-3.5">
                        <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </div>
                    @if(request()->routeIs('admin.dashboard'))
                    <span class="h-2 w-2 rounded-full bg-white animate-ping"></span>
                    @endif
                </a>
            </div>

            <!-- SECTION: Survey & Evaluasi -->
            <div class="space-y-2">
                <p class="px-3 text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Survey & Evaluasi</p>

                <!-- Manajemen Survey Dropdown -->
                <div x-data="{ openManajemen: {{ request()->routeIs('admin.survei*', 'admin.kategori*', 'admin.pertanyaan*', 'admin.jawaban*', 'admin.hasil*') ? 'true' : 'false' }} }" class="space-y-1">
                    <button @click="openManajemen = !openManajemen" class="flex w-full items-center justify-between rounded-2xl px-4 py-3 text-xs font-bold transition-all duration-300 {{ request()->routeIs('admin.survei*', 'admin.kategori*', 'admin.pertanyaan*', 'admin.jawaban*', 'admin.hasil*') ? 'bg-indigo-600/15 text-indigo-400 border border-indigo-500/30 shadow-sm' : 'bg-slate-900/40 text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                        <div class="flex items-center gap-3.5">
                            <svg class="h-5 w-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>Manajemen Survey</span>
                        </div>
                        <svg class="h-4 w-4 transition-transform duration-300 text-slate-400" :class="openManajemen ? 'rotate-180 text-indigo-400' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Submenu List dengan Animasi Alpine -->
                    <div x-show="openManajemen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        class="space-y-1 pl-4 pt-1.5 pb-1 border-l-2 border-indigo-500/30 ml-4 my-1.5">
                        <a href="{{ route('admin.survei.index') }}" class="block rounded-xl px-3 py-2 text-xs font-bold transition-all {{ request()->routeIs('admin.survei.*') ? 'text-indigo-400 bg-indigo-500/10 translate-x-1' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/60 hover:translate-x-1' }}">
                            • Survey
                        </a>
                        <a href="{{ route('admin.kategori.index') }}" class="block rounded-xl px-3 py-2 text-xs font-bold transition-all {{ request()->routeIs('admin.kategori.*') ? 'text-indigo-400 bg-indigo-500/10 translate-x-1' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/60 hover:translate-x-1' }}">
                            • Kategori
                        </a>
                        <a href="{{ route('admin.pertanyaan.index') }}" class="block rounded-xl px-3 py-2 text-xs font-bold transition-all {{ request()->routeIs('admin.pertanyaan.*') ? 'text-indigo-400 bg-indigo-500/10 translate-x-1' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/60 hover:translate-x-1' }}">
                            • Pertanyaan
                        </a>
                        <a href="{{ route('admin.jawaban.index') }}" class="block rounded-xl px-3 py-2 text-xs font-bold transition-all {{ request()->routeIs('admin.jawaban.*') ? 'text-indigo-400 bg-indigo-500/10 translate-x-1' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/60 hover:translate-x-1' }}">
                            • Jawaban
                        </a>
                        <a href="{{ route('admin.hasil.index') }}" class="block rounded-xl px-3 py-2 text-xs font-bold transition-all {{ request()->routeIs('admin.hasil.*') ? 'text-indigo-400 bg-indigo-500/10 translate-x-1' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/60 hover:translate-x-1' }}">
                            • Hasil
                        </a>
                    </div>
                </div>
            </div>

            <!-- SECTION: Data Akademik -->
            <div class="space-y-2">
                <p class="px-3 text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Data Akademik</p>

                <!-- Kelola Kelas -->
                <a href="{{ route('admin.kelas.index') }}" class="group flex items-center gap-3.5 rounded-2xl px-4 py-3 text-xs font-bold transition-all duration-300 {{ request()->routeIs('admin.kelas.*') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/30 scale-[1.02]' : 'text-slate-400 hover:bg-slate-900/80 hover:text-white hover:translate-x-1' }}">
                    <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Data Kelas</span>
                </a>

                <!-- Data Guru -->
                <a href="{{ route('admin.guru.index') }}" class="group flex items-center gap-3.5 rounded-2xl px-4 py-3 text-xs font-bold transition-all duration-300 {{ request()->routeIs('admin.guru.*') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/30 scale-[1.02]' : 'text-slate-400 hover:bg-slate-900/80 hover:text-white hover:translate-x-1' }}">
                    <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Data Guru</span>
                </a>

                <!-- Data Siswa -->
                <a href="{{ route('admin.siswa.index') }}" class="group flex items-center justify-between rounded-2xl px-4 py-3 text-xs font-bold transition-all duration-300 {{ request()->routeIs('admin.siswa.*') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/30 scale-[1.02]' : 'text-slate-400 hover:bg-slate-900/80 hover:text-white hover:translate-x-1' }}">
                    <div class="flex items-center gap-3.5">
                        <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                        <span>Data Siswa</span>
                    </div>
                </a>
            </div>

            <!-- SECTION: Analisis & Keamanan -->
            <div class="space-y-2 pb-4">
                <p class="px-3 text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Analisis & Keamanan</p>

                <!-- Laporan Global -->
                <a href="{{ route('admin.laporan.index') }}" class="group flex items-center gap-3.5 rounded-2xl px-4 py-3 text-xs font-bold transition-all duration-300 {{ request()->routeIs('admin.laporan.*') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/30 scale-[1.02]' : 'text-slate-400 hover:bg-slate-900/80 hover:text-white hover:translate-x-1' }}">
                    <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Laporan Global</span>
                </a>

                <!-- Log Aktivitas -->
                <a href="{{ route('admin.log-aktivitas.index') }}" class="group flex items-center gap-3.5 rounded-2xl px-4 py-3 text-xs font-bold transition-all duration-300 {{ request()->routeIs('admin.log-aktivitas.*') ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-600/30 scale-[1.02]' : 'text-slate-400 hover:bg-slate-900/80 hover:text-white hover:translate-x-1' }}">
                    <svg class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Log Aktivitas</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Bagian Bawah: Tombol Keluar / Logout Estetik -->
    <div class="sm:mx-auto sm:w-full sm:max-w-lg font-sans antialiased text-slate-600 px-4 sm:px-0 py-8">
        <!-- Bagian Bawah: Tombol Keluar / Logout Estetik -->
        <div class="border-t border-slate-800/80 p-5 bg-slate-950/90 backdrop-blur-md">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    onclick="event.preventDefault(); this.closest('form').submit();"
                    class="group flex w-full items-center gap-3.5 rounded-2xl px-4 py-3 text-left text-xs font-bold text-rose-400 bg-rose-500/10 border border-rose-500/20 transition-all duration-300 hover:bg-rose-600 hover:text-white hover:shadow-lg hover:shadow-rose-600/30">
                    <svg class="h-5 w-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar / Logout</span>
                </button>
            </form>
        </div>

        <!-- Script SweetAlert2 Logout Notification -->
        @if (session('status'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Keluar!',
                text: "{{ session('status') }}",
                timer: 3500,
                showConfirmButton: false,
                timerProgressBar: true,
                toast: true,
                position: 'top-end',
                background: '#ffffff',
                color: '#1e293b'
            });
        </script>
        @endif

        <!-- Logo Brand & Title -->
        <div class="text-center transition-all duration-500 transform hover:scale-[1.01]">
            <!-- Sisa kode form login Anda di sini -->
        </div>
    </div>
</aside>