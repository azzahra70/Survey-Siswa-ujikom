@extends('layouts.admin')

@section('title', 'Detail Jawaban: ' . ($respons->siswa->user->name ?? ''))
@section('header_title', 'Detail Jawaban Siswa')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 pb-16 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Header Bersih & Elegan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-50 text-[11px] font-bold tracking-wider text-purple-600 border border-purple-100 uppercase">
                Rincian Jawaban
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Detail Jawaban: <span class="text-purple-600">{{ $respons->siswa->user->name ?? '-' }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl">
                Melihat daftar jawaban dan akumulasi poin dari siswa bersangkutan secara mendetail.
            </p>
        </div>
        
        <!-- Tombol Kembali -->
        <div>
            <a href="{{ route('admin.jawaban.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-purple-600 transition-all border border-slate-200/80 shadow-2xs">
                <span>&larr;</span> Kembali
            </a>
        </div>
    </div>

    <!-- Stat Cards Header (Nuansa Ungu Lembut & Proporsional) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Card 1: Total Pertanyaan -->
        <div class="rounded-3xl border border-purple-100/80 bg-white p-6 shadow-2xs flex items-center justify-between group hover:shadow-sm transition-all duration-300">
            <div class="space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-600">Total Pertanyaan Diisi</span>
                <h3 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $totalPertanyaan }}</h3>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-50 text-purple-600 border border-purple-100/60 group-hover:scale-105 transition duration-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </div>

        <!-- Card 2: Total Poin Akumulasi (Gradient Ungu Elegan) -->
        <div class="rounded-3xl border border-purple-200/80 bg-gradient-to-r from-purple-600 via-indigo-600 to-purple-700 p-6 text-white shadow-md shadow-purple-600/10 flex items-center justify-between group hover:shadow-lg transition-all duration-300">
            <div class="space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-200">Total Poin Akumulasi</span>
                <h3 class="text-2xl sm:text-3xl font-black tracking-tight">{{ $totalPoin }} Poin</h3>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 text-white backdrop-blur-md border border-white/20 group-hover:scale-105 transition duration-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Pertanyaan & Jawaban -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xs">
        
        <!-- Sub-Header Tabel -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/50 gap-3">
            <div class="flex items-center gap-2.5 text-xs sm:text-sm font-medium text-slate-600">
                <svg class="h-4 w-4 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Waktu Pengisian: <strong class="text-slate-900 font-semibold">{{ $respons->created_at ? $respons->created_at->translatedFormat('l, d F Y - H:i') . ' WIB' : '-' }}</strong></span>
            </div>
            <span class="inline-flex items-center px-3 py-1.5 bg-purple-50 border border-purple-200/60 text-purple-700 rounded-xl text-xs font-semibold">
                Skor Akumulasi: {{ $totalPoin }} Poin
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 rounded-l-2xl w-16">#</th>
                        <th class="px-6 py-4">Pertanyaan</th>
                        <th class="px-6 py-4 text-center w-24">Nilai</th>
                        <th class="px-6 py-4 rounded-r-2xl w-48">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @foreach($respons->jawabans as $index => $jawaban)
                        @php
                            $keterangan = match((int)$jawaban->nilai) {
                                1 => ['label' => 'Hampir Tidak Pernah', 'color' => 'bg-rose-50 text-rose-700 border-rose-200/60'],
                                2 => ['label' => 'Cukup Rutin', 'color' => 'bg-amber-50 text-amber-700 border-amber-200/60'],
                                3 => ['label' => 'Rutin', 'color' => 'bg-sky-50 text-sky-700 border-sky-200/60'],
                                4 => ['label' => 'Sangat Rutin', 'color' => 'bg-purple-50 text-purple-700 border-purple-200/60'],
                                default => ['label' => '-', 'color' => 'bg-slate-50 text-slate-600 border-slate-200/60']
                            };
                        @endphp
                        <tr class="hover:bg-purple-50/40 transition-all duration-200">
                            <td class="px-6 py-4 font-semibold text-slate-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-normal text-slate-800 text-xs sm:text-sm leading-relaxed">
                                {{ $jawaban->pertanyaan->teks_pertanyaan ?? $jawaban->pertanyaan->pertanyaan ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-purple-50 font-bold text-purple-700 border border-purple-100 shadow-2xs">
                                    {{ $jawaban->nilai }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-semibold {{ $keterangan['color'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span> {{ $keterangan['label'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection