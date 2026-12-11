@extends('layouts.siswa')

@section('title', 'Riwayat Pengisian Survei')
@section('header_title', 'Riwayat & Rekapitulasi')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 pb-24 font-sans antialiased text-slate-600">
    
    <!-- Header Informasi -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pb-6 border-b border-slate-200/60">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-50 text-[11px] font-bold tracking-widest text-emerald-600 border border-emerald-100 uppercase">
                📜 Arsip Riwayat Bulanan
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Riwayat Pengisian Survei Anda
            </h1>
            <p class="text-sm text-slate-400 font-normal leading-relaxed">
                Setiap pengisian survei per bulan tercatat terpisah di sini. Anda dapat meninjau kembali jawaban yang telah dikirimkan sebelumnya.
            </p>
        </div>
    </div>

    <!-- Tabel Daftar Riwayat -->
    <div class="overflow-hidden rounded-[2.5rem] border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 text-xs font-bold uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-6 rounded-l-3xl w-20">No</th>
                        <th class="px-8 py-6">Judul Survei</th>
                        <th class="px-8 py-6">Periode Bulan</th>
                        <th class="px-8 py-6">Tanggal Pengiriman</th>
                        <th class="px-8 py-6 text-center rounded-r-3xl w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/70">
                    @forelse($riwayatList as $index => $riwayat)
                        @php
                            $tanggalKirim = $riwayat->created_at;
                            $periodeBulan = $tanggalKirim ? $tanggalKirim->translatedFormat('F Y') : '-';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-all duration-300 group">
                            <td class="px-8 py-6 font-medium text-slate-400 group-hover:text-emerald-600">
                                {{ $riwayatList->firstItem() + $index }}
                            </td>
                            <td class="px-8 py-6 font-semibold text-slate-900 text-base">
                                {{ $riwayat->survei->judul ?? 'Survei Evaluasi' }}
                            </td>
                            <td class="px-8 py-6">
                                <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3.5 py-1.5 text-xs font-bold text-emerald-700 border border-emerald-200/60 shadow-xs">
                                    📅 {{ $periodeBulan }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-slate-500 font-medium text-xs">
                                {{ $tanggalKirim ? $tanggalKirim->translatedFormat('d M Y - H:i') : '-' }} WIB
                            </td>
                            <td class="px-8 py-6 text-center">
                                <a href="{{ route('siswa.riwayat.show', $riwayat->id) }}" class="inline-flex items-center justify-center rounded-xl p-3 text-emerald-600 bg-emerald-50 hover:bg-emerald-600 hover:text-white transition shadow-xs" title="Lihat Detail">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center text-slate-400 text-sm font-medium">
                                Belum ada riwayat pengisian survei yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($riwayatList, 'hasPages') && $riwayatList->hasPages())
            <div class="p-8 border-t border-slate-100 bg-slate-50/50">
                {{ $riwayatList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection