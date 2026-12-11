@extends('layouts.admin')

@section('title', 'Edit Data Kelas')
@section('header_title', 'Manajemen Kelas')

@section('content')
<div class="max-w-xl mx-auto space-y-6 pb-12 font-sans antialiased text-slate-600">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Edit Data Kelas</h1>
            <p class="text-xs sm:text-sm text-slate-500">Perbarui informasi nama kelas Anda.</p>
        </div>
        <a href="{{ route('admin.kelas.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label class="block text-xs font-black uppercase tracking-wider text-slate-700">Nama Kelas</label>
                <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required 
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3.5 text-xs sm:text-sm font-bold text-slate-800 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition">
                @error('nama_kelas')
                    <p class="text-xs font-bold text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100 flex items-start gap-3">
                <span class="text-indigo-600 text-base">💡</span>
                <p class="text-xs text-indigo-900 font-medium leading-relaxed">
                    Tahun ajaran saat ini (<strong class="font-bold">{{ $kelas->tahun_ajaran }}</strong>) akan otomatis disesuaikan dengan kalender aktif saat diperbarui.
                </p>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.kelas.index') }}" class="px-6 py-3 rounded-2xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-7 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black uppercase tracking-wider shadow-lg shadow-indigo-600/25 active:scale-95 transition">
                    Perbarui Kelas ✓
                </button>
            </div>
        </form>
    </div>
</div>
@endsection