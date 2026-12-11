@extends('layouts.admin')

@section('title', 'Hasil Survey Siswa')
@section('header_title', 'Hasil Survey Siswa')

@section('content')
<div class="space-y-6 pb-16 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Notifikasi Flash Sukses -->
    @if(session('success'))
        <div class="relative overflow-hidden rounded-3xl border border-emerald-200/80 bg-emerald-50/90 backdrop-blur-md p-4 text-xs sm:text-sm text-emerald-900 font-medium shadow-2xs flex items-center gap-3">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Berhasil</p>
                <p class="text-xs sm:text-sm font-semibold text-emerald-900 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Header & Tombol Refresh -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-[11px] font-bold tracking-wider text-indigo-600 border border-indigo-100 uppercase">
                Rekapitulasi Hasil Survei
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Daftar Hasil Survey Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl">
                Pantau rekapitulasi poin, tanggal pengiriman terbaru, dan tinjau jawaban siswa secara berkala.
            </p>
        </div>
        
        <div>
            <a href="{{ route('admin.hasil.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs">
                <span>&#8634;</span> Refresh
            </a>
        </div>
    </div>

    <!-- Form Filter, Pencarian & Tanggal (Kompak & Rapi) -->
    <form action="{{ route('admin.hasil.index') }}" method="GET" class="bg-white rounded-3xl p-6 border border-slate-100 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Cari Nama Siswa</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama siswa..." class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-800 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10">
        </div>
        
        <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Filter Kelas</label>
            <select name="kelas_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-800 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10">
                <option value="">Semua Kelas</option>
                @foreach($kelasList ?? [] as $kls)
                    <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>{{ $kls->nama_kelas }}</option>
                @endforeach
            </select>
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-800 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10">
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-800 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10">
        </div>

        <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
            <button type="submit" class="flex-1 rounded-2xl bg-indigo-600 px-4 py-3 text-xs font-bold uppercase tracking-wider text-white hover:bg-indigo-700 transition shadow-md shadow-indigo-600/20 active:scale-[0.98]">Filter</button>
            <a href="{{ route('admin.hasil.index') }}" class="flex-1 rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 text-xs font-bold uppercase tracking-wider text-slate-600 hover:bg-slate-200 transition text-center active:scale-[0.98]">Reset</a>
        </div>
    </form>

    <!-- Table Container Modern -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 rounded-l-2xl w-16">No</th>
                        <th class="px-6 py-4">Nama Siswa</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">Tanggal Pengiriman</th>
                        <th class="px-6 py-4">Total Poin</th>
                        <th class="px-6 py-4 text-center rounded-r-2xl w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($responsList as $index => $resp)
                        @php
                            $totalPoin = $resp->jawabans->sum('nilai');
                            $tanggalKirim = $resp->updated_at ?? $resp->created_at;
                            $namaSiswa = $resp->siswa->user->name ?? 'Siswa';
                            $namaKelas = $resp->siswa->kelas->nama_kelas ?? '-';
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-all duration-200">
                            <td class="px-6 py-4 font-semibold text-slate-400">
                                {{ $responsList->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800 text-sm">
                                {{ $namaSiswa }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700 text-xs sm:text-sm">
                                {{ $namaKelas }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-xl bg-sky-50 px-3 py-1.5 text-xs font-medium text-sky-700 border border-sky-200/60">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                    {{ $tanggalKirim ? \Carbon\Carbon::parse($tanggalKirim)->format('d M Y - H:i') : '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-800 text-sm font-bold">
                                {{ $totalPoin }} Poin
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Detail -->
                                    <a href="{{ route('admin.hasil.show', $resp->id) }}" class="rounded-xl p-2.5 text-sky-600 bg-sky-50 hover:bg-sky-600 hover:text-white transition-all shadow-2xs" title="Detail">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center text-slate-400 text-xs font-normal">
                                Belum ada data hasil survei yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($responsList, 'hasPages') && $responsList->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $responsList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection