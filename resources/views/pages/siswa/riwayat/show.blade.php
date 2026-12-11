@extends('layouts.siswa')

@section('title', 'Detail Riwayat Survei')
@section('header_title', 'Detail Jawaban Survei')

@section('content')
<div class="max-w-4xl mx-auto space-y-5 pb-12 font-sans antialiased text-slate-600">
    
    <!-- Header Informasi & Total Soal -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 sm:p-6 bg-white rounded-2xl border border-slate-200/70 shadow-2xs">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-md bg-emerald-50 text-[10px] font-bold tracking-wider text-emerald-700 border border-emerald-200/60 uppercase">
                🔍 Tinjauan Jawaban
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-800">
                {{ $respons->survei->judul ?? 'Detail Survei' }}
            </h1>
            <p class="text-xs text-slate-400 font-normal">
                Dikirim pada: <strong class="text-slate-600 font-semibold">{{ $respons->updated_at ? $respons->updated_at->translatedFormat('l, d F Y - H:i') : '-' }} WIB</strong>
            </p>
        </div>
        
        <div class="flex items-center gap-2.5">
            <!-- Badge Total Soal -->
            <div class="rounded-xl bg-slate-50 border border-slate-200/60 px-4 py-2 text-center shadow-2xs">
                <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Total Soal</span>
                <span class="text-base font-bold text-slate-800">{{ $respons->jawabans->count() }}</span>
            </div>

            <a href="{{ route('siswa.riwayat') }}" class="group inline-flex items-center gap-1.5 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition border border-slate-200 shadow-2xs">
                &larr; Kembali
            </a>
        </div>
    </div>

    <!-- Daftar Pertanyaan & Jawaban Siswa -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/70 shadow-2xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Daftar Pertanyaan dan Jawaban Anda</h3>
            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200/60 shadow-2xs">
                {{ $respons->jawabans->count() }} Pertanyaan Terjawab
            </span>
        </div>

        <div class="space-y-3.5">
            @forelse($respons->jawabans as $index => $jawaban)
                @php
                    $nilaiJawaban = (int) ($jawaban->nilai ?? $jawaban->jawaban ?? 0);
                    $keterangan = match($nilaiJawaban) {
                        1 => ['label' => 'Hampir Tidak Pernah', 'color' => 'bg-rose-50 text-rose-700 border-rose-200/60'],
                        2 => ['label' => 'Cukup Rutin', 'color' => 'bg-amber-50 text-amber-700 border-amber-200/60'],
                        3 => ['label' => 'Rutin', 'color' => 'bg-sky-50 text-sky-700 border-sky-200/60'],
                        4 => ['label' => 'Sangat Rutin', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60'],
                        default => ['label' => $jawaban->nilai ?? $jawaban->jawaban ?? '-', 'color' => 'bg-slate-50 text-slate-600 border-slate-200/60']
                    };
                @endphp

                <div class="p-4 rounded-xl bg-slate-50/60 border border-slate-100 space-y-2.5">
                    <p class="text-xs sm:text-sm font-bold text-slate-800 leading-relaxed">
                        <span class="text-emerald-700 mr-1">{{ $index + 1 }}.</span> {{ $jawaban->pertanyaan->pertanyaan ?? 'Pertanyaan telah dihapus' }}
                    </p>
                    
                    <div class="flex items-center gap-2 pt-0.5">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jawaban Anda:</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg border text-[11px] font-bold {{ $keterangan['color'] }} shadow-2xs">
                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span> 
                            {{ $keterangan['label'] }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-slate-400 text-xs">
                    Tidak ada rincian jawaban ditemukan untuk riwayat ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection