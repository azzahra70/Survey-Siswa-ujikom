@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Administrator')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-12 font-sans antialiased text-slate-600">
    
    <!-- Welcome Banner Admin -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-6 sm:p-8 text-white shadow-lg border border-slate-800">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-indigo-500/10 blur-2xl pointer-events-none"></div>
        <div class="absolute right-20 -bottom-10 h-32 w-32 rounded-full bg-emerald-500/10 blur-2xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-[11px] font-semibold text-indigo-200 border border-white/10">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span> Sistem Aktif & Normal
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Selamat Datang, Admin! 👋</h2>
                <p class="text-xs sm:text-sm text-slate-300 font-normal max-w-lg leading-relaxed">
                    Kelola keseluruhan data sistem survei, rekapitulasi, dan manajemen pengguna dengan mudah dari panel kontrol ini.
                </p>
            </div>
            <div class="hidden md:flex flex-col items-center justify-center bg-white/5 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/10 text-center">
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Waktu Sistem</span>
                <span class="text-sm font-semibold text-slate-200 mt-0.5">{{ now()->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Stat Cards Grid Admin (5 Kolom Sebaris yang Rapi) -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">

        <!-- Card 1: Total Survei -->
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-2xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-100">{{ $surveiPending ?? 0 }} Pending</span>
            </div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Survei</p>
            <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">{{ $totalSurvei ?? 0 }}</h3>
        </div>

        <!-- Card 2: Total Semua Siswa -->
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-2xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-full border border-blue-100">Semua</span>
            </div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Siswa</p>
            <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">{{ $totalSiswa ?? 0 }}</h3>
        </div>

        <!-- Card 3: Siswa Aktif -->
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-2xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100">Aktif</span>
            </div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Siswa Aktif</p>
            <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">{{ $totalSiswaAktif ?? 0 }}</h3>
        </div>

        <!-- Card 4: Siswa Non-Aktif -->
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-2xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="rounded-xl bg-rose-50 p-3 text-rose-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-100">Non-Aktif</span>
            </div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Siswa Non-Aktif</p>
            <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">{{ $totalSiswaNonAktif ?? 0 }}</h3>
        </div>

        <!-- Card 5: Total Responden -->
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-2xs hover:shadow-md transition-all sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between mb-3">
                <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012-2m-6 9l2 2 4-4"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-100">Respons</span>
            </div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Responden</p>
            <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">{{ $totalRespons ?? 0 }}</h3>
        </div>

    </div>

    <!-- Tabel Survei Masuk Terbaru -->
    <div class="rounded-3xl border border-slate-100 bg-white p-6 sm:p-8 shadow-2xs space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold tracking-tight text-slate-800">Survei Masuk Terbaru</h3>
            <p class="text-[11px] text-slate-400">Daftar survei beserta waktu aktif dan status terkini dalam sistem.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-semibold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4 rounded-l-2xl">Judul Survei</th>
                        <th class="py-3 px-4">Pembuat</th>
                        <th class="py-3 px-4">Aktif</th>
                        <th class="py-3 px-4 rounded-r-2xl text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($survei ?? [] as $item)
                    <tr class="hover:bg-slate-50/60 transition-all">
                        <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $item->judul }}</td>
                        <td class="py-3.5 px-4 font-normal text-slate-500">{{ $item->pembuat->name ?? 'Admin' }}</td>
                        
                        <td class="py-3.5 px-4 text-slate-400 font-normal text-xs">
                            {{ $item->updated_at->format('d M Y, H:i') }} WIB
                        </td>

                        <td class="py-3.5 px-4 text-center">
                            @if($item->status_aktif)
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-2.5 py-0.5 font-semibold text-emerald-700 border border-emerald-200/60 text-[11px]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-2.5 py-0.5 font-semibold text-amber-700 border border-amber-200/60 text-[11px]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Non-Aktif
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-slate-400 text-xs font-normal">Belum ada data survei yang tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection