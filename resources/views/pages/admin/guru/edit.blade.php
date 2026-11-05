@extends('layouts.admin')

@section('title', 'Edit Guru')
@section('header_title', 'Edit Data Guru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{ isWali: '{{ old('status_wali_kelas', $guru->status_wali_kelas ? '1' : '0') }}' }">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-slate-800">Form Edit Guru</h2>
        <a href="{{ route('admin.guru.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <!-- Nama Guru -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $guru->user->name) }}" required 
                           class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                    @error('name')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <!-- NIP -->
                <div>
                    <label for="nip" class="block text-sm font-semibold text-slate-700 mb-1.5">NIP</label>
                    <input type="text" name="nip" id="nip" value="{{ old('nip', $guru->nip) }}" required 
                           class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                    @error('nip')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $guru->user->email) }}" required 
                           class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                    @error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password" id="password" placeholder="Kosongkan jika tidak diganti" 
                           class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                    @error('password')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <!-- Status Wali Kelas -->
                    <div>
                        <label for="status_wali_kelas" class="block text-sm font-semibold text-slate-700 mb-1.5">Status Wali Kelas</label>
                        <select name="status_wali_kelas" id="status_wali_kelas" x-model="isWali" 
                                class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                            <option value="0">Bukan Wali Kelas</option>
                            <option value="1">Ya, Wali Kelas</option>
                        </select>
                        @error('status_wali_kelas')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>

                    <!-- Pilih Kelas -->
                    <div x-show="isWali == '1'" x-cloak>
                        <label for="kelas_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Kelas</label>
                        <select name="kelas_id" id="kelas_id" 
                                class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelases as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id', $guru->kelas_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.guru.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-500/20 hover:bg-indigo-700 transition">
                    Perbarui Data Guru
                </button>
            </div>
        </form>
    </div>
</div>
@endsection