@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('header_title', 'Dashboard Guru & Tenaga Pendidik')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-12 font-sans antialiased text-slate-600">
    
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-orange-600 to-amber-700 p-6 sm:p-8 text-white shadow-md">
        <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-xs font-semibold text-amber-100 border border-white/20">
                    <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span> Panel Pengajar Aktif
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Selamat Datang, {{ Auth::user()->name ?? 'Guru' }}! 👋</h2>
                <p class="text-sm text-amber-100 font-normal max-w-xl leading-relaxed">
                    Kelola survei mata pelajaran dan pantau respon dari para siswa dengan mudah dari panel kontrol ini.
                </p>
            </div>
            <div class="hidden md:flex flex-col items-center justify-center bg-white/15 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/20 text-center">
                <span class="text-[10px] font-bold text-amber-200 uppercase tracking-wider">Waktu Sistem</span>
                <span class="text-sm font-semibold text-white mt-0.5">{{ now()->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 gap-4 @if(isset($guru) && $guru->kelas_id) sm:grid-cols-3 @else sm:grid-cols-2 @endif">
        
        <!-- Card 1: Survei Dibuat -->
        <div class="rounded-3xl border border-slate-200/70 bg-white p-5 shadow-2xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="rounded-2xl bg-amber-50 p-3 text-amber-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-xl border border-emerald-100">{{ $jumlahSurveiAktif ?? 0 }} Aktif</span>
            </div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Survei Dibuat</p>
            <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">{{ $totalSurvei ?? 0 }}</h3>
        </div>

        <!-- Card Khusus Wali Kelas -->
        @if(isset($guru) && $guru->kelas_id)
        <div class="rounded-3xl border border-amber-200/80 bg-amber-50/20 p-5 shadow-2xs hover:shadow-md transition-all space-y-3">
            <div class="flex items-center justify-between">
                <div class="rounded-2xl bg-amber-100 p-3 text-amber-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-amber-700 bg-amber-100/70 px-2.5 py-1 rounded-xl border border-amber-200/60 truncate max-w-[150px]">
                    {{ $guru->kelas->nama_kelas ?? '-' }}
                </span>
            </div>
            
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Total Siswa Kelas</p>
                <h3 class="text-2xl font-bold tracking-tight text-slate-800">{{ $totalSiswaKelas ?? 0 }} <span class="text-sm font-normal text-slate-500">Siswa</span></h3>
            </div>

            <!-- Rincian Status Siswa Aktif & Non-Aktif -->
            <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-amber-200/50">
                <div class="bg-white rounded-2xl p-2.5 border border-amber-100 text-center shadow-2xs">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 block">Aktif</span>
                    <span class="text-base font-bold text-slate-800">{{ $siswaAktif ?? 0 }}</span>
                </div>
                <div class="bg-white rounded-2xl p-2.5 border border-amber-100 text-center shadow-2xs">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-rose-600 block">Non-Aktif</span>
                    <span class="text-base font-bold text-slate-800">{{ $siswaNonAktif ?? 0 }}</span>
                </div>
            </div>
        </div>
        @endif

        <!-- Card 2: Total Masukan Siswa -->
        <div class="rounded-3xl border border-slate-200/70 bg-white p-5 shadow-2xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="rounded-2xl bg-indigo-50 p-3 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-xl border border-indigo-100">Respons</span>
            </div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Masukan Siswa</p>
            <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">{{ $totalMasukan ?? 0 }}</h3>
        </div>

    </div>

    <!-- Tabel Survei Terbaru Anda -->
    <div class="rounded-3xl border border-slate-200/70 bg-white p-6 sm:p-7 shadow-2xs space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Survei Terbaru Anda</h3>
            <p class="text-xs text-slate-400">Daftar survei mata pelajaran yang telah dibuat beserta status dan waktu pembaruannya.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 text-xs">
                    <tr>
                        <th class="py-3 px-4 rounded-l-2xl">Judul Survei</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 rounded-r-2xl">Aktif / Diperbarui Sejak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600 font-medium">
                    @isset($surveiTerbaru)
                        @forelse($surveiTerbaru as $survei)
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $survei->judul }}</td>
                            
                            <td class="py-3.5 px-4 text-center">
                                @if($survei->status_aktif)
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3 py-1 font-bold text-emerald-600 border border-emerald-200/60 text-xs">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 px-3 py-1 font-bold text-amber-600 border border-amber-200/60 text-xs">
                                        <span class="h-2 w-2 rounded-full bg-amber-500"></span> Non-Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-slate-400 font-normal text-xs">
                                {{ $survei->updated_at->format('d M Y, H:i') }} WIB
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-slate-400 text-sm font-normal">Belum ada survei yang Anda buat.</td>
                        </tr>
                        @endforelse
                    @endisset
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection