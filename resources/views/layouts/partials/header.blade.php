<header class="sticky top-0 z-30 flex h-16 w-full items-center justify-between border-b border-slate-200 bg-white/80 px-4 backdrop-blur-md sm:px-6">
    <!-- Left Section: Toggle & Title -->
    <div class="flex items-center gap-3">
        <button id="sidebar-toggle" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-200 lg:hidden">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <h1 class="text-lg font-semibold text-slate-800 sm:text-xl">
            @yield('header_title', 'Dashboard')
        </h1>
    </div>

    <!-- Right Section: User Profile Dropdown -->
    <div class="flex items-center gap-4" x-data="{ open: false }">
        <div class="relative">
            <button @click="open = !open" class="flex items-center gap-3 rounded-full p-1 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="hidden text-left md:block">
                    <p class="text-sm font-medium text-slate-700">{{ Auth::user()->name ?? 'Administrator' }}</p>
                    <p class="text-xs text-slate-500">Admin Survei</p>
                </div>
                <svg class="hidden h-4 w-4 text-slate-400 md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" 
                 @click.outside="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-100 bg-white py-1 shadow-lg ring-1 ring-black/5 focus:outline-none" 
                 style="display: none;">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Pengaturan Profil</a>
                <!-- Dropdown Menu Item -->
<div class="pt-1">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" 
                onclick="event.preventDefault(); this.closest('form').submit();"
                class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm font-medium text-rose-600 transition hover:bg-rose-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span>Keluar / Logout</span>
        </button>
    </form>
</div>
        </div>
    </div>
</header>