@extends('layouts.admin')

@section('title', 'Edit Pertanyaan Survei')
@section('header_title', 'Edit Pertanyaan Survei')

@section('content')
<div class="max-w-3xl mx-auto space-y-8 pb-16 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Notifikasi Flash Message Error -->
    @if(session('error'))
        <div class="relative overflow-hidden rounded-3xl border border-rose-200/80 bg-rose-50/90 backdrop-blur-md p-5 text-xs sm:text-sm text-rose-900 font-medium shadow-2xs flex items-center gap-4">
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
                Konfigurasi Pertanyaan
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Form Edit Pertanyaan Survei
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-lg">
                Ubah kategori atau teks pertanyaan survei di bawah ini sesuai kebutuhan sistem.
            </p>
        </div>
        
        <!-- Tombol Kembali -->
        <div>
            <a href="{{ route('admin.pertanyaan.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs">
                <span>&larr;</span> Kembali
            </a>
        </div>
    </div>

    <!-- Card Utama Form -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white p-8 sm:p-10 shadow-2xs">
        <form action="{{ route('admin.pertanyaan.update', $pertanyaan->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Pilih Kategori Evaluasi -->
            <div class="space-y-2">
                <label for="kategori_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                    Kategori Survei <span class="text-rose-500">*</span>
                </label>
                <div class="relative rounded-2xl shadow-2xs">
                    <select name="kategori_id" id="kategori_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 @error('kategori_id') border-rose-500 @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $pertanyaan->kategori_id) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }} (Survei: {{ $kat->survei->judul ?? 'Tanpa Survei' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <p class="text-[11px] text-slate-400 font-normal mt-1 pl-1">Survei induk akan otomatis disesuaikan berdasarkan kategori yang Anda pilih.</p>
                @error('kategori_id')
                    <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Teks Pertanyaan -->
            <div class="space-y-2">
                <label for="pertanyaan" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                    Teks Pertanyaan <span class="text-rose-500">*</span>
                </label>
                <textarea name="pertanyaan" id="pertanyaan" rows="4" placeholder="Masukkan teks pertanyaan survei..." class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-xs sm:text-sm text-slate-800 font-normal leading-relaxed placeholder-slate-400 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 resize-none @error('pertanyaan') border-rose-500 @enderror" required>{{ old('pertanyaan', $pertanyaan->pertanyaan) }}</textarea>
                @error('pertanyaan')
                    <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="flex-1 sm:flex-none rounded-2xl bg-indigo-600 px-6 py-3.5 text-xs font-bold text-white shadow-md shadow-indigo-600/20 hover:bg-indigo-700 active:scale-[0.98] transition-all duration-200 cursor-pointer">
                    Perbarui Pertanyaan
                </button>
                <a href="{{ route('admin.pertanyaan.index') }}" class="flex-1 sm:flex-none text-center rounded-2xl bg-slate-100 px-6 py-3.5 text-xs font-bold text-slate-600 hover:bg-slate-200 active:scale-[0.98] transition-all duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection