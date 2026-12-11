@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('header_title', 'Kelola Kategori Survei')

@section('content')
<div class="max-w-3xl mx-auto space-y-8 pb-16 font-sans antialiased text-slate-600 animate-fade-in">

    <!-- Notifikasi Flash Message Error -->
    @if(session('error'))
        <div class="relative overflow-hidden rounded-3xl border border-rose-200/80 bg-rose-50/90 backdrop-blur-md p-5 text-sm text-rose-900 font-medium shadow-sm flex items-center gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-600 text-white shadow-sm">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-rose-700">Perhatian</p>
                <p class="text-xs sm:text-sm font-semibold text-rose-900 mt-0.5">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Header Bersih & Elegan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-[11px] font-bold tracking-wider text-indigo-600 border border-indigo-100 uppercase">
                Manajemen Kategori
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Tambah Kategori Survei
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-lg">
                Buat kategori baru dan tentukan label skala penilaian instrumen survei di dalam sistem.
            </p>
        </div>
        
        <!-- Tombol Kembali -->
        <div>
            <a href="{{ route('admin.kategori.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs">
                <span>&larr;</span> Kembali
            </a>
        </div>
    </div>

    <!-- Card Utama Form -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white p-8 sm:p-10 shadow-2xs">
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Pilih Survei Induk -->
            <div class="space-y-2">
                <label for="survei_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                    Pilih Survei Induk <span class="text-rose-500">*</span>
                </label>
                <div class="relative rounded-2xl shadow-2xs">
                    <select name="survei_id" id="survei_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 @error('survei_id') border-rose-500 @enderror" required>
                        <option value="">-- Pilih Survei --</option>
                        @foreach($surveis as $survei)
                            <option value="{{ $survei->id }}" {{ old('survei_id') == $survei->id ? 'selected' : '' }}>
                                {{ $survei->judul }} {{ $survei->status_aktif ? '(Sedang Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('survei_id')
                    <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Kategori -->
            <div class="space-y-2">
                <label for="nama_kategori" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                    Nama Kategori <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_kategori" id="nama_kategori" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold placeholder-slate-400 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 @error('nama_kategori') border-rose-500 @enderror" value="{{ old('nama_kategori') }}" required placeholder="Contoh: Kedisiplinan Siswa">
                @error('nama_kategori')
                    <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 border-t border-slate-100"></div>

            <!-- Label Skala Penilaian (A s.d. D) -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Label Skala Penilaian (A s.d. D)</h3>
                    <p class="text-[11px] text-slate-400 font-normal mt-0.5 leading-relaxed">Keterangan skala penilaian sudah terisi otomatis, atau dapat disesuaikan jika diperlukan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div class="space-y-1.5">
                        <label for="label_a" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Label Skala A (Poin 1)</label>
                        <input type="text" name="label_a" id="label_a" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm text-slate-800 font-medium outline-none transition-all duration-200 focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10" value="{{ old('label_a', 'Hampir Tidak Pernah') }}">
                    </div>
                    <div class="space-y-1.5">
                        <label for="label_b" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Label Skala B (Poin 2)</label>
                        <input type="text" name="label_b" id="label_b" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm text-slate-800 font-medium outline-none transition-all duration-200 focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10" value="{{ old('label_b', 'Cukup Rutin') }}">
                    </div>
                    <div class="space-y-1.5">
                        <label for="label_c" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Label Skala C (Poin 3)</label>
                        <input type="text" name="label_c" id="label_c" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm text-slate-800 font-medium outline-none transition-all duration-200 focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10" value="{{ old('label_c', 'Rutin') }}">
                    </div>
                    <div class="space-y-1.5">
                        <label for="label_d" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Label Skala D (Poin 4)</label>
                        <input type="text" name="label_d" id="label_d" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm text-slate-800 font-medium outline-none transition-all duration-200 focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10" value="{{ old('label_d', 'Sangat Rutin') }}">
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="flex-1 sm:flex-none rounded-2xl bg-indigo-600 px-6 py-3.5 text-xs font-bold text-white shadow-md shadow-indigo-600/20 hover:bg-indigo-700 active:scale-[0.98] transition-all duration-200 cursor-pointer">
                    Simpan Kategori
                </button>
                <a href="{{ route('admin.kategori.index') }}" class="flex-1 sm:flex-none text-center rounded-2xl bg-slate-100 px-6 py-3.5 text-xs font-bold text-slate-600 hover:bg-slate-200 active:scale-[0.98] transition-all duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection