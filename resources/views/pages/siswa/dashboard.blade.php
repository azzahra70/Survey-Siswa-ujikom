@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')
@section('header_title', 'Selamat Datang, Siswa!')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 p-6 text-white shadow-lg shadow-emerald-500/20">
        <h2 class="text-xl font-bold sm:text-2xl">Halo, {{ Auth::user()->name ?? 'Siswa' }}! 👋</h2>
        <p class="mt-1 text-sm text-emerald-100">
            Selamat datang di Portal Survei Siswa. Silakan cek dan isi survei yang tersedia untuk sekolahmu.
        </p>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <!-- Card 1 -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Survei Tersedia</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800">2</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-amber-600 font-medium">Perlu diisi</p>
        </div>

        <!-- Card 2 -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Survei Selesai</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800">5</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-emerald-600 font-medium">Telah diisi</p>
        </div>

        <!-- Card 3 -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Keikutsertaan</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800">7</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500 font-medium">Partisipasi aktif</p>
        </div>
    </div>

    <!-- Active Surveys List -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h4 class="text-base font-semibold text-slate-800 mb-4">Survei Yang Harus Diisi</h4>
        <div class="space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 rounded-xl border border-slate-100 bg-slate-50 gap-4">
                <div>
                    <h5 class="font-medium text-slate-800">Survei Evaluasi Sarana Prasarana Sekolah</h5>
                    <p class="text-xs text-slate-500 mt-1">Batas waktu: 15 November 2026</p>
                </div>
                <a href="#" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition">
                    Mulai Isi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection