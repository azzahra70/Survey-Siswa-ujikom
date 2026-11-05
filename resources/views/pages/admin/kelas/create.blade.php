@extends('layouts.admin')

@section('title', 'Tambah Kelas')
@section('header_title', 'Tambah Kelas Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-slate-800">Form Tambah Kelas</h2>
        <a href="{{ route('admin.kelas.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('admin.kelas.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Nama Kelas -->
            <div>
                <label for="nama_kelas" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Kelas</label>
                <input type="text" 
                       name="nama_kelas" 
                       id="nama_kelas" 
                       value="{{ old('nama_kelas') }}"
                       placeholder="Contoh: XII RPL 1"
                       required 
                       class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                @error('nama_kelas')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tahun Ajaran -->
            <div>
                <label for="tahun_ajaran" class="block text-sm font-semibold text-slate-700 mb-1.5">Tahun Ajaran</label>
                <input type="text" 
                       name="tahun_ajaran" 
                       id="tahun_ajaran" 
                       value="{{ old('tahun_ajaran') }}"
                       placeholder="Contoh: 2026/2027"
                       required 
                       class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                @error('tahun_ajaran')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.kelas.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-500/20 hover:bg-indigo-700 transition">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection