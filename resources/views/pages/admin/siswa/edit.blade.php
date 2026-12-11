@extends('layouts.admin')

@section('title', 'Edit Siswa')
@section('header_title', 'Edit Data Siswa')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 pb-16 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Notifikasi Flash Error -->
    @if(session('error'))
        <div class="relative overflow-hidden rounded-3xl border border-rose-200/80 bg-rose-50/90 backdrop-blur-md p-4 text-xs sm:text-sm text-rose-900 font-medium shadow-2xs flex items-center gap-3">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-600 text-white shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Perhatian</p>
                <p class="text-xs sm:text-sm font-semibold text-rose-900 mt-0.5">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Header Bersih & Elegan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-[11px] font-bold tracking-wider text-indigo-600 border border-indigo-100 uppercase">
                Manajemen Akademik
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Form Edit Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed">
                Perbarui informasi biodata, kredensial akun, kelas, dan status keaktifan siswa.
            </p>
        </div>
        
        <div>
            <a href="{{ route('admin.siswa.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs">
                <span>&larr;</span> Kembali
            </a>
        </div>
    </div>

    <!-- Card Utama Form -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white p-8 sm:p-10 shadow-2xs">
        <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <!-- Nama Siswa -->
                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $siswa->user->name) }}" required
                           placeholder="Contoh: Ahmad Fauzan"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 @error('name') border-rose-500 @enderror" />
                    @error('name')
                        <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NISN -->
                <div class="space-y-1.5">
                    <label for="nisn" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                        NISN <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nisn" id="nisn" value="{{ old('nisn', $siswa->nisn) }}" required
                           placeholder="Contoh: 0081234567"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 @error('nisn') border-rose-500 @enderror" />
                    @error('nisn')
                        <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email', $siswa->user->email) }}" required
                           placeholder="Contoh: siswa@sekolah.sch.id"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 @error('email') border-rose-500 @enderror" />
                    @error('email')
                        <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Kata Sandi Baru <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <input type="password" name="password" id="password" placeholder="Kosongkan jika tidak diganti"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 @error('password') border-rose-500 @enderror" />
                    @error('password')
                        <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Pilih Kelas & Status Siswa -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 pt-2 border-t border-slate-100">
                <!-- Pilih Kelas -->
                <div class="space-y-1.5">
                    <label for="kelas_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Kelas <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative rounded-2xl shadow-2xs">
                        <select name="kelas_id" id="kelas_id" required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 @error('kelas_id') border-rose-500 @enderror">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelases as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @error('kelas_id')
                        <p class="text-xs font-semibold text-rose-500 mt-1 pl-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Siswa -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Status Siswa <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative rounded-2xl shadow-2xs">
                        <select name="status" required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs sm:text-sm text-slate-800 font-semibold outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10">
                            <option value="aktif" {{ old('status', $siswa->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="non-aktif" {{ old('status', $siswa->status) == 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="flex-1 sm:flex-none rounded-2xl bg-indigo-600 px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-indigo-600/20 hover:bg-indigo-700 active:scale-[0.98] transition-all duration-200 cursor-pointer">
                    Perbarui Data Siswa
                </button>
                <a href="{{ route('admin.siswa.index') }}" class="flex-1 sm:flex-none text-center rounded-2xl bg-slate-100 px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-600 hover:bg-slate-200 active:scale-[0.98] transition-all duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection