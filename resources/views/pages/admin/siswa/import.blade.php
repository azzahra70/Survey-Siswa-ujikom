@extends('layouts.admin')

@section('title', 'Import Data Siswa')
@section('header_title', 'Manajemen Siswa')

@section('content')
<div class="max-w-xl mx-auto space-y-6 pb-12 font-sans antialiased text-slate-600">
    
    <!-- Header Halaman & Tombol Kembali -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Import Data Siswa Massal</h1>
            <p class="text-xs sm:text-sm text-slate-500">Unggah file CSV berisi daftar siswa beserta kelasnya secara otomatis.</p>
        </div>
        <a href="{{ route('admin.siswa.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
            &larr; Kembali
        </a>
    </div>

    <!-- Alert Notifikasi Error (jika gagal import) -->
    @if(session('error'))
        <div class="flex items-center gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-900 shadow-sm">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-rose-500 text-white font-bold text-xs">⚠️</span>
            <p class="text-xs sm:text-sm font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Card Utama Form Import -->
    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-sm space-y-6">
        
        <!-- Petunjuk / Panduan Format CSV -->
        <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100 space-y-2">
            <h4 class="text-xs font-black uppercase tracking-wider text-indigo-900">💡 Petunjuk Format File CSV:</h4>
            <p class="text-xs text-indigo-800 leading-relaxed">
                Pastikan file berformat <strong>.csv</strong> dengan urutan kolom baris pertama (header) sebagai berikut:<br>
                <code class="bg-white px-2 py-1 rounded border border-indigo-200 font-bold text-indigo-900 inline-block mt-1">Nama, Email, NISN, Nama Kelas, Password</code><br><br>
                Contoh isi baris data di dalam file CSV:<br>
                <code class="bg-white px-2.5 py-1.5 block mt-1 rounded border border-indigo-200 text-slate-700 font-mono text-[11px]">Budi Santoso, budi@gmail.com, 12345, XII PPLG 1, password123</code>
            </p>
        </div>

        <!-- Form Upload -->
        <form action="{{ route('admin.siswa.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <div class="space-y-1.5">
                <label class="block text-xs font-black uppercase tracking-wider text-slate-700">Pilih File CSV</label>
                <input type="file" name="file" accept=".csv,.txt" required 
                    class="w-full rounded-2xl border border-slate-200 p-3 text-xs font-bold text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition cursor-pointer">
                @error('file')
                    <p class="text-xs font-bold text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <button type="submit" class="w-full py-3.5 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black uppercase tracking-wider shadow-lg shadow-indigo-600/25 active:scale-95 transition">
                    Upload & Import Data Siswa 🚀
                </button>
            </div>
        </form>
    </div>
</div>
@endsection