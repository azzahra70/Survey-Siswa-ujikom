<header class="sticky top-0 z-30 flex h-20 w-full items-center justify-between border-b border-slate-200/80 bg-white/90 px-6 backdrop-blur-md sm:px-8 shadow-xs font-sans">
    
    <!-- Left Section: Toggle & Title -->
    <div class="flex items-center gap-4">
        <button id="sidebar-toggle" class="rounded-2xl p-2.5 text-slate-500 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 lg:hidden transition">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div>
            <h1 class="text-lg sm:text-xl font-bold tracking-tight text-slate-800">
                @yield('header_title', 'Dashboard')
            </h1>
            <p class="text-xs font-medium text-slate-400 tracking-wide hidden sm:block">Sistem Manajemen Survei Siswa</p>
        </div>
    </div>

    <!-- Right Section: User Profile Minimalis (Tanpa Dropdown) -->
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-3 rounded-2xl bg-slate-50 border border-slate-200/60 px-3.5 py-2 shadow-2xs">
            <!-- Avatar Modern dengan Gradient -->
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-xs font-bold text-white shadow-sm shadow-indigo-600/30">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>
            
            <div class="text-left">
                <p class="text-xs font-bold text-slate-700 leading-tight">{{ Auth::user()->name ?? 'Administrator' }}</p>
                <p class="text-[10px] font-semibold text-indigo-600 tracking-wider uppercase mt-0.5">Admin Survei</p>
            </div>
        </div>
    </div>
</header>