@extends('layouts.admin')

@section('title', 'Edit Survei')
@section('header_title', 'Kelola Survei')

@section('content')
<div class="max-w-3xl mx-auto space-y-8 pb-16 font-sans antialiased text-slate-600">
    
    <!-- Header Bersih & Elegan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-[11px] font-bold tracking-wider text-indigo-600 border border-indigo-100 uppercase">
                Konfigurasi Data
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Form Edit Survei
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-lg">
                Sesuaikan judul, perjelas deskripsi, atau atur status keaktifan survei di dalam sistem.
            </p>
        </div>
        
        <!-- Tombol Kembali -->
        <div>
            <a href="{{ route('admin.survei.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs">
                <span>&larr;</span> Kembali
            </a>
        </div>
    </div>

    <!-- Card Utama Form -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white p-8 sm:p-10 shadow-2xs">
        
        <!-- Form Input -->
        <form action="{{ route('admin.survei.update', $survei->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Judul Survei -->
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                    Judul Survei <span class="text-rose-500">*</span>
                </label>
                <div class="relative rounded-2xl shadow-2xs group">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <input type="text" name="judul" value="{{ old('judul', $survei->judul) }}" required 
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 pl-11 pr-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold placeholder-slate-400 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10"
                           placeholder="Masukkan judul survei...">
                </div>
                @error('judul')
                    <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                    Deskripsi Survei
                </label>
                <textarea name="deskripsi" rows="4" 
                          class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-xs sm:text-sm text-slate-800 font-normal leading-relaxed placeholder-slate-400 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 resize-none"
                          placeholder="Tuliskan deskripsi atau petunjuk pengerjaan survei...">{{ old('deskripsi', $survei->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Aktif (Toggle Card Interaktif) -->
            <div class="pt-1">
                <label class="relative flex items-center justify-between p-5 rounded-2xl border border-slate-200 bg-slate-50/40 hover:border-indigo-300 hover:bg-indigo-50/20 cursor-pointer transition-all duration-200 group shadow-2xs">
                    <div class="flex items-center gap-3.5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 group-hover:scale-105 transition duration-200 border border-indigo-100">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <span class="block text-xs sm:text-sm font-bold text-slate-800 group-hover:text-indigo-900 transition">Status Keaktifan Survei</span>
                            <span class="block text-[11px] text-slate-400 font-normal leading-relaxed mt-0.5">Aktifkan agar survei ini bisa diakses dan dikerjakan oleh siswa.</span>
                        </div>
                    </div>
                    <input type="checkbox" name="status_aktif" id="status_aktif" value="1" {{ old('status_aktif', $survei->status_aktif) ? 'checked' : '' }} 
                           class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer transition">
                </label>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="flex-1 sm:flex-none rounded-2xl bg-indigo-600 px-6 py-3.5 text-xs font-bold text-white shadow-md shadow-indigo-600/20 hover:bg-indigo-700 active:scale-[0.98] transition-all duration-200 cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.survei.index') }}" class="flex-1 sm:flex-none text-center rounded-2xl bg-slate-100 px-6 py-3.5 text-xs font-bold text-slate-600 hover:bg-slate-200 active:scale-[0.98] transition-all duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection