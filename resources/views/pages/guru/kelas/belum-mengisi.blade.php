@extends('layouts.guru')


@section('title', 'Monitoring Status Survei Siswa')
@section('header_title', 'Wali Kelas - Monitoring Status Survei')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-12 font-sans antialiased text-slate-600">
    
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Monitoring Status Pengerjaan Survei</h1>
            <p class="text-xs sm:text-sm text-slate-500">Daftar seluruh siswa aktif beserta status pengerjaan survei bulan ini.</p>
        </div>
        <div>
            <a href="{{ route('guru.kelas.ekspor') }}" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-5 py-3 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-emerald-600/20 hover:bg-emerald-500 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Ekspor Data Kelas
            </a>
        </div>
    </div>

    <!-- Kotak Utama Tabel Siswa -->
    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-black text-slate-900">Tabel Status Siswa Aktif</h3>
                <p class="text-xs text-slate-500">Menampilkan status Selesai, Ada Pertanyaan Baru, dan Belum Mengisi.</p>
            </div>
            <a href="{{ route('guru.dashboard') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition self-start sm:self-auto">
                &larr; Kembali
            </a>
        </div>

        <!-- Tabel Data Siswa -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 text-[11px] font-black uppercase tracking-wider text-slate-400 bg-slate-50/70">
                        <th class="py-3.5 px-4 rounded-l-xl">No</th>
                        <th class="py-3.5 px-4">Nama Siswa</th>
                        <th class="py-3.5 px-4">NISN</th>
                        <th class="py-3.5 px-4">Status Survei</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm text-slate-700 font-medium">
                    @forelse($siswas as $index => $siswa)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-4 text-slate-400 font-bold">{{ $index + 1 }}</td>
                        <td class="py-4 px-4 font-bold text-slate-900">{{ $siswa->user->name ?? '-' }}</td>
                        <td class="py-4 px-4 text-slate-500 font-mono text-xs">{{ $siswa->nisn ?? '-' }}</td>

                        <!-- Status Survei -->
                        <td class="py-4 px-4">
                            @if($siswa->status_survei == 'Sudah Selesai')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700 border border-emerald-200/80 shadow-2xs">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Sudah Selesai
                                </span>
                            @elseif($siswa->status_survei == 'Ada Pertanyaan Baru')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-extrabold text-amber-700 border border-amber-200/80 shadow-2xs animate-pulse">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Ada Pertanyaan Baru
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-extrabold text-rose-700 border border-rose-200/80 shadow-2xs">
                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Belum Mengisi
                                </span>
                            @endif
                        </td>

                        <!-- Tombol Aksi / Ingatkan -->
                        <td class="py-4 px-4 text-center">
                            @if($siswa->status_survei !== 'Sudah Selesai')
                                <form action="{{ route('guru.belum-mengisi.ingatkan', $siswa->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold text-sky-700 hover:text-sky-800 bg-sky-50 hover:bg-sky-100 px-3.5 py-1.5 rounded-xl transition border border-sky-200 shadow-2xs cursor-pointer">
                                        🔔 Ingatkan
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 bg-emerald-50/50 px-3 py-1 rounded-xl">
                                    ✓ Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 font-medium text-sm">
                            Belum ada siswa aktif di kelas ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection