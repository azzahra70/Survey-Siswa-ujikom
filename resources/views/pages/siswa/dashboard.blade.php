@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')
@section('header_title', 'Dashboard Siswa')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 pb-12 font-sans antialiased text-slate-600">

    @php
        $siswaLogin = auth()->user()->siswa ?? null;
        $pengingatBaru = $siswaLogin ? $siswaLogin->pengingatSurveis()->where('sudah_dibaca', false)->get() : collect();
    @endphp


    <!-- Welcome Banner Personal -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 p-6 sm:p-7 text-white shadow-md">
        <div class="relative z-10 space-y-1.5">
            <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-white/25 text-[10px] font-bold tracking-wider text-white border border-white/20 uppercase backdrop-blur-md">
                ✨ Panel Siswa Aktif
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                Halo, {{ Auth::user()->name ?? 'Siswa' }}! 👋
            </h1>
            <p class="text-xs sm:text-sm text-emerald-100 font-normal leading-relaxed max-w-xl">
                Silakan pantau dan isi survei di bawah ini untuk membantu evaluasi sekolah dengan tata ruang yang nyaman dibaca.
            </p>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Card 1 -->
        <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-2xs flex flex-col justify-between hover:shadow-sm transition duration-200">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Survei Tersedia</p>
                <h3 class="mt-1 text-2xl font-bold text-slate-800 tracking-tight">{{ $surveiTersedia ?? 0 }}</h3>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 text-xs font-semibold text-amber-600 flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span> Perlu diisi 
            </div>
        </div>

        <!-- Card 2 -->
        <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-2xs flex flex-col justify-between hover:shadow-sm transition duration-200">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Survei Selesai</p>
                <h3 class="mt-1 text-2xl font-bold text-slate-800 tracking-tight">{{ $surveiSelesai ?? 0 }}</h3>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 text-xs font-semibold text-emerald-600 flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Telah tuntas
            </div>
        </div>

        <!-- Card 3 -->
        <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-2xs flex flex-col justify-between hover:shadow-sm transition duration-200">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Keikutsertaan</p>
                <h3 class="mt-1 text-2xl font-bold text-slate-800 tracking-tight">{{ $totalKeikutsertaan ?? 0 }}</h3>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 text-xs font-semibold text-slate-500 flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Partisipasi aktif sistem
            </div>
        </div>
    </div>

    <!-- Active Surveys List -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white p-6 sm:p-7 shadow-2xs space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700">Daftar Survei Aktif</h2>
            <p class="text-xs text-slate-400 mt-0.5">Pilih survei untuk melihat atau melengkapi pertanyaan terbaru.</p>
        </div>

        <div class="space-y-3">
            @forelse($listSurvei ?? [] as $survei)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4.5 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 hover:border-slate-200 transition-all duration-200 gap-4">
                    <div class="space-y-1">
                        <h3 class="font-bold text-slate-800 text-sm">{{ $survei->judul }}</h3>
                        
                        <!-- Informasi Waktu Aktif -->
                        <p class="text-[11px] text-slate-400 font-medium">
                            Aktif Sejak: <span class="text-slate-600 font-semibold">{{ $survei->updated_at->format('d M Y, H:i') }} WIB</span>
                        </p>

                        <div class="flex items-center gap-2 pt-0.5">
                            <span class="text-[11px] text-slate-400 font-medium">Status:</span>
                            @if($survei->bisa_dikerjakan)
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-600 border border-amber-200/60 shadow-2xs">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    {{ $survei->status_pengerjaan }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-600 border border-emerald-200/60 shadow-2xs">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Sudah Selesai
                                </span>
                            @endif
                        </div>
                    </div>
                    <div>
                        @if($survei->bisa_dikerjakan)
                            <a href="{{ route('siswa.survei.show', $survei->id) }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-emerald-500 active:scale-[0.98] transition duration-200">
                                {{ $survei->status_pengerjaan == 'Belum Mengerjakan' ? 'Mulai Isi Survei →' : 'Lengkapi Soal Baru →' }}
                            </a>
                        @else
                            <span class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-slate-400 cursor-not-allowed">
                                ✓ Tuntas Selesai
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 text-xs">
                    Belum ada survei aktif saat ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection