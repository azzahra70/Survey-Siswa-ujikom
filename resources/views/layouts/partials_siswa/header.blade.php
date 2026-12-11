<header class="sticky top-0 z-30 flex h-20 w-full items-center justify-between border-b border-slate-100 bg-white/95 px-5 backdrop-blur-md transition-all sm:px-8 shadow-xs">
    <!-- Left Section: Toggle & Title -->
    <div class="flex items-center gap-4">
        <button id="siswa-sidebar-toggle" class="rounded-2xl p-2.5 text-slate-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-200 lg:hidden transition">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <h1 class="text-lg sm:text-xl font-black tracking-tight text-slate-900">
            @yield('header_title', 'Portal Siswa')
        </h1>
    </div>

    <!-- Right Section: Notifikasi & User Profile Dropdown -->
    <div class="flex items-center gap-3">

        <!-- ================= BAGIAN LONCENG NOTIFIKASI ================= -->
        <div class="relative" x-data="{ open: false }">
            <!-- Tombol Lonceng & Badge Counter -->
            <button @click="open = !open" type="button" class="relative rounded-2xl p-3 text-slate-600 hover:bg-slate-100 transition focus:outline-none">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>

                <!-- Hitung Jumlah Belum Dibaca -->
                @php
                $unreadCount = \App\Models\PengingatSurvei::where('siswa_id', optional(Auth::user()->siswa)->id)
                ->where('sudah_dibaca', false)
                ->count();
                @endphp

                <!-- Badge Angka -->
                @if($unreadCount > 0)
                <span class="absolute top-1.5 right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-rose-500 text-[10px] font-black text-white animate-pulse shadow-sm">
                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                </span>
                @endif
            </button>

            <!-- Dropdown Panel Notifikasi -->
            <div x-show="open" @click.away="open = false"
                class="absolute right-0 mt-3 w-80 sm:w-96 rounded-3xl border border-slate-100 bg-white shadow-xl py-3 z-50 transition-all origin-top-right"
                style="display: none;">

                <div class="flex items-center justify-between px-5 pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Notifikasi Pengingat</h3>
                    <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                        {{ $unreadCount }} Belum Dibaca
                    </span>
                </div>

                <div class="max-h-80 overflow-y-auto divide-y divide-slate-50">
                    @php
                    $notifikasis = \App\Models\PengingatSurvei::where('siswa_id', optional(Auth::user()->siswa)->id)
                    ->latest()
                    ->take(10)
                    ->get();
                    @endphp

                    @forelse($notifikasis as $notif)
                    <div id="notif-item-{{ $notif->id }}" class="p-4 transition hover:bg-slate-50/80 flex items-start gap-3 {{ $notif->sudah_dibaca ? 'opacity-65' : 'bg-emerald-50/20' }}">
                        <!-- Titik Penanda Belum Dibaca -->
                        <span id="dot-{{ $notif->id }}" class="h-2.5 w-2.5 rounded-full mt-1.5 shrink-0 {{ $notif->sudah_dibaca ? 'bg-transparent' : 'bg-emerald-600' }}"></span>

                        <div class="flex-1 space-y-1">
                            <p class="text-xs font-bold text-slate-800">Pengingat Survei</p>
                            <p class="text-[11px] text-slate-500 leading-relaxed">{{ $notif->pesan }}</p>
                            <span class="text-[10px] text-slate-400 block">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Tombol Tandai Dibaca (Diberi z-50 dan type button agar bisa diklik) -->
                        @if(!$notif->sudah_dibaca)
                        <button type="button" onclick="markAsRead('{{ $notif->id }}')" class="text-[10px] font-bold text-emerald-600 hover:underline shrink-0 cursor-pointer relative z-50">
                            Tandai Dibaca
                        </button>
                        @endif
                    </div>
                    @empty
                    <div class="py-10 text-center text-slate-400 text-xs">
                        Tidak ada notifikasi pengingat saat ini.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        <!-- ================= SELESAI BAGIAN LONCENG ================= -->


        <!-- User Profile Card -->
        <div class="flex items-center gap-3.5 rounded-2xl py-2 px-3 bg-slate-50 border border-slate-200/80 shadow-2xs">
            <!-- Avatar Diperbesar -->
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-sm font-black text-white shadow-sm shadow-emerald-600/20">
                {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 1)) }}
            </div>
            <!-- Nama & Status Diperbesar -->
            <div class="hidden text-left md:block pr-1">
                <p class="text-sm font-black text-slate-900 leading-tight">{{ Auth::user()->name ?? 'Siswa' }}</p>
                <p class="text-[11px] font-extrabold text-emerald-600 uppercase tracking-wider">Siswa Aktif</p>
            </div>
        </div>

    </div>
</header>
<script>
    function markAsRead(id) {
        fetch(`/siswa/notifikasi/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Memuat ulang halaman agar badge angka merah hilang dan status berubah
                }
            })
            .catch(error => console.error('Error:', error));
    }
</script>