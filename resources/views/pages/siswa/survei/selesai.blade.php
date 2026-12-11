@extends('layouts.siswa')

@section('title', 'Survei Selesai - ' . ($survei->judul ?? 'Survei'))
@section('header_title', 'Status Survei')

@section('content')
<style>
    /* Menyembunyikan sidebar dan navigasi utama layout */
    .survey-focus-mode .sidebar, 
    .survey-focus-mode nav:not(#siswaHeaderNav),
    .survey-focus-mode aside {
        display: none !important;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>

@php
    $jumlahSoal = 0;
    if(isset($responsTerakhir) && $responsTerakhir->jawabans->count() > 0) {
        $jumlahSoal = $responsTerakhir->jawabans->count();
    }
@endphp

<!-- HEADER IDENTITAS SISWA (Tetap tampil di atas agar bersih) -->
<div id="siswaHeaderNav" class="max-w-2xl mx-auto mb-4 rounded-2xl bg-white border border-slate-200 p-4 shadow-2xs flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-xl bg-emerald-600 text-white font-black text-sm flex items-center justify-center shadow-sm">
            {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 1)) }}
        </div>
        <div>
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Siswa Aktif</h4>
            <p class="text-sm font-black text-slate-800">{{ Auth::user()->name ?? 'Siswa' }}</p>
        </div>
    </div>
    <div class="text-right">
        <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-black border border-emerald-100">
            ✨ Selesai
        </span>
    </div>
</div>

<div class="max-w-2xl mx-auto space-y-4 pb-12 font-sans antialiased text-slate-600 animate-fade-in-up">
    
    <!-- Card Utama: Pesan Sukses & Ringkasan -->
    <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200/80 p-6 sm:p-7 text-center shadow-xs space-y-4">
        
        <!-- Ikon Sukses -->
        <div class="relative mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-md shadow-emerald-600/20">
            <svg class="h-7 w-7 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <!-- Judul & Keterangan -->
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-extrabold text-[10px] uppercase tracking-wider border border-emerald-200/80">
                ✨ Berhasil Disimpan
            </span>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight text-slate-900">
                Terima Kasih, Survei Selesai!
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-md mx-auto">
                Halo <span class="font-bold text-slate-800">{{ Auth::user()->name ?? 'Siswa' }}</span>, tanggapan Anda untuk survei <span class="font-bold text-emerald-700">"{{ $survei->judul ?? 'Evaluasi Sekolah' }}"</span> telah berhasil direkam.
            </p>
        </div>

        <!-- Informasi Waktu & Total Soal -->
        <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
            @if(isset($responsTerakhir))
                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] font-bold text-slate-600">
                    <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ $responsTerakhir->created_at ? $responsTerakhir->created_at->translatedFormat('d M Y - H:i') : '-' }} WIB
                </div>
            @endif

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200/80 text-[11px] font-bold text-emerald-800">
                📊 Total Soal: {{ $jumlahSoal }} Pertanyaan
            </div>
        </div>

        <!-- Garis Pemisah -->
        <div class="h-px w-full bg-slate-100 my-2"></div>

        <!-- Tombol Kembali -->
        <div>
            <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-xs font-black uppercase tracking-wider text-white shadow-sm hover:bg-emerald-500 active:scale-[0.98] transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h-6 0h6" />
                </svg>
                Kembali ke Dashboard Utama
            </a>
        </div>
    </div>

    <!-- Rincian / Riwayat Tanggapan -->
    @if(isset($responsTerakhir) && $responsTerakhir->jawabans->count() > 0)
        <div class="space-y-3">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    Rincian Tanggapan Anda
                </h3>
                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-lg border border-emerald-200/80">
                    {{ $responsTerakhir->jawabans->count() }} Terjawab
                </span>
            </div>

            <div class="space-y-2">
                @foreach($responsTerakhir->jawabans as $index => $jawaban)
                    @php
                        $nilaiAngka = (int)$jawaban->nilai;
                        $teksOpsi = match($nilaiAngka) {
                            1 => ['label' => 'Hampir Tidak Pernah', 'color' => 'bg-rose-50 text-rose-700 border-rose-200/80'],
                            2 => ['label' => 'Cukup Rutin', 'color' => 'bg-amber-50 text-amber-700 border-amber-200/80'],
                            3 => ['label' => 'Rutin', 'color' => 'bg-sky-50 text-sky-700 border-sky-200/80'],
                            4 => ['label' => 'Sangat Rutin', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80'],
                            default => ['label' => 'Terisi', 'color' => 'bg-slate-50 text-slate-700 border-slate-200/80']
                        };
                    @endphp

                    <div class="p-3.5 rounded-xl border border-slate-200/80 bg-white shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 hover:border-slate-300 transition">
                        <div class="flex items-start gap-2.5">
                            <span class="flex-shrink-0 flex items-center justify-center h-6 w-6 rounded-lg bg-slate-100 text-slate-700 font-bold text-[11px]">
                                {{ $index + 1 }}
                            </span>
                            <p class="text-xs sm:text-sm font-bold text-slate-800 leading-snug pt-0.5">
                                {{ $jawaban->pertanyaan->teks_pertanyaan ?? $jawaban->pertanyaan->pertanyaan ?? '-' }}
                            </p>
                        </div>
                        <div class="flex-shrink-0 self-start sm:self-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg border text-[11px] font-bold shadow-2xs {{ $teksOpsi['color'] }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $teksOpsi['label'] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

<!-- Script untuk Menyembunyikan Sidebar Layout -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.body.classList.add('survey-focus-mode');
    });
</script>
@endsection