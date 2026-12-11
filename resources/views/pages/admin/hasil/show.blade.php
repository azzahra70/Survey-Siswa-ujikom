@extends('layouts.admin')

@section('title', 'Detail Hasil Survey Siswa')
@section('header_title', 'Detail Jawaban Siswa')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-16 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Header Informasi & Total Soal -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-[11px] font-bold tracking-wider text-emerald-600 border border-emerald-100 uppercase">
                Tinjauan Rekapitulasi Bulanan
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                {{ $respons->survei->judul ?? 'Detail Survei' }} — <span class="text-indigo-600">{{ $respons->siswa->user->name ?? 'Siswa' }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed">
                Kelas: <strong class="text-slate-700 font-semibold">{{ $respons->siswa->kelas->nama_kelas ?? '-' }}</strong> | 
                NIS: <strong class="text-slate-700 font-semibold">{{ $respons->siswa->nis ?? $respons->siswa->nisn ?? '-' }}</strong> | 
                Dikirim: <strong class="text-slate-700 font-semibold">{{ $respons->updated_at ? $respons->updated_at->translatedFormat('l, d F Y - H:i') : '-' }} WIB</strong>
            </p>
        </div>
        
        <div class="flex items-center gap-2">
            <!-- Badge Total Soal -->
            <div class="rounded-2xl bg-emerald-50/80 border border-emerald-200/60 px-4 py-2.5 text-center shadow-2xs">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-600">Total Soal</span>
                <span class="text-base sm:text-lg font-black text-emerald-800">{{ $respons->jawabans->count() }}</span>
            </div>

            <!-- Badge Total Poin -->
            <div class="rounded-2xl bg-indigo-50/80 border border-indigo-200/60 px-4 py-2.5 text-center shadow-2xs">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-indigo-600">Total Poin</span>
                <span class="text-base sm:text-lg font-black text-indigo-800">{{ $respons->jawabans->sum('nilai') }}</span>
            </div>

            <!-- Tombol Kembali -->
            <a href="{{ route('admin.hasil.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs">
                &larr; Kembali
            </a>
        </div>
    </div>

    <!-- Daftar Pertanyaan, Jawaban & Nilai -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-2xs space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Rincian Pertanyaan, Pilihan & Nilai Siswa</h3>
            <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200/80">
                {{ $respons->jawabans->count() }} Pertanyaan Terjawab
            </span>
        </div>

        <div class="space-y-4">
            @forelse($respons->jawabans as $index => $jawaban)
                @php
                    $nilaiAngka = (int) ($jawaban->nilai ?? 0);
                    $keterangan = match($nilaiAngka) {
                        1 => ['label' => 'Hampir Tidak Pernah', 'color' => 'bg-rose-50 text-rose-700 border-rose-200/60'],
                        2 => ['label' => 'Cukup Rutin', 'color' => 'bg-amber-50 text-amber-700 border-amber-200/60'],
                        3 => ['label' => 'Rutin', 'color' => 'bg-sky-50 text-sky-700 border-sky-200/60'],
                        4 => ['label' => 'Sangat Rutin', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60'],
                        default => ['label' => 'Pilihan Lain', 'color' => 'bg-slate-50 text-slate-600 border-slate-200/60']
                    };
                @endphp

                <div class="p-5 rounded-2xl bg-slate-50/60 border border-slate-100 space-y-2.5 hover:bg-slate-50 transition-all duration-200">
                    <p class="text-xs sm:text-sm font-semibold text-slate-800 leading-relaxed">
                        <span class="text-emerald-600 font-bold mr-1.5">{{ $index + 1 }}.</span> {{ $jawaban->pertanyaan->pertanyaan ?? 'Pertanyaan telah dihapus' }}
                    </p>
                    
                    <div class="flex flex-wrap items-center gap-2 pt-0.5">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jawaban Siswa:</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl border text-xs font-semibold {{ $keterangan['color'] }}">
                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span> 
                            {{ $keterangan['label'] }} (Nilai: {{ $nilaiAngka }})
                        </span>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-slate-400 text-xs font-normal">
                    Tidak ada rincian jawaban ditemukan untuk riwayat rekapitulasi ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection