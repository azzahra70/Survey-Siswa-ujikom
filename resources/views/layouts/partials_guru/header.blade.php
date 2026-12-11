<header class="sticky top-0 z-35 flex h-20 w-full items-center justify-between border-b border-slate-200/60 bg-white/80 px-6 backdrop-blur-md sm:px-8 shadow-xs">
    
    <!-- Left Section: Toggle & Title -->
    <div class="flex items-center gap-4">
        <button id="sidebar-toggle" class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 lg:hidden transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div>
            <h1 class="text-base sm:text-lg font-bold tracking-tight text-slate-800">
                @yield('header_title', 'Dashboard')
            </h1>
            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider hidden sm:block">Sistem Manajemen Survei Siswa</p>
        </div>
    </div>

    <!-- Right Section: Static User Profile (Dropdown & Logout Removed) -->
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-3 rounded-2xl py-1.5 px-3 bg-slate-50 border border-slate-100">
            <!-- Inisial Avatar Minimalis -->
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-tr from-amber-500 to-orange-500 text-xs font-bold text-white shadow-sm">
                {{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 1)) }}
            </div>
            
            <div class="text-left">
                <p class="text-xs font-bold text-slate-800 leading-tight">{{ Auth::user()->name ?? 'Guru / Wali Kelas' }}</p>
                <p class="text-[10px] font-semibold text-amber-600 tracking-wider uppercase">Wali Kelas Panel</p>
            </div>
        </div>
    </div>
</header>