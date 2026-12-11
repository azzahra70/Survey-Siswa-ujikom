@extends('layouts.admin')

@section('title', 'Detail Siswa - ' . ($siswa->user->name ?? 'Siswa'))
@section('header_title', 'Detail Data Siswa')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-12">
    
    <!-- Header Info Siswa -->
    <div class="rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-700">
                        Kelas {{ $siswa->kelas->nama_kelas ?? '-' }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full {{ $siswa->status == 'aktif' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }} text-xs font-bold">
                        {{ ucfirst($siswa->status ?? 'Aktif') }}
                    </span>
                </div>
                <h2 class="text-2xl font-black tracking-tight text-slate-800 sm:text-3xl">
                    {{ $siswa->user->name ?? '-' }}
                </h2>
                <p class="mt-1 text-sm text-slate-500 font-mono">NISN: {{ $siswa->nisn ?? '-' }}</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- Tombol Kembali menggunakan Route spesifik -->
                <a href="{{ route('admin.siswa.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 font-semibold text-sm hover:bg-slate-50 transition">
                    &larr; Kembali
                </a>
                <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-700 shadow-md shadow-indigo-500/20 transition">
                    Edit Data
                </a>
            </div>
        </div>
    </div>

    <!-- Informasi Biodata & Kelas -->
    <div class="rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <div class="h-3 w-3 rounded-full bg-emerald-600"></div>
            <h3 class="text-base font-extrabold tracking-tight text-slate-800">
                Informasi Profil & Akademik
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100">
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nama Lengkap</span>
                <p class="text-sm font-bold text-slate-800">{{ $siswa->user->name ?? '-' }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100">
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nomor Induk Siswa Nasional (NISN)</span>
                <p class="text-sm font-mono font-bold text-slate-800">{{ $siswa->nisn ?? '-' }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100">
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Kelas</span>
                <p class="text-sm font-bold text-emerald-700">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100">
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Status Keaktifan</span>
                <p class="text-sm font-bold text-slate-800">{{ ucfirst($siswa->status ?? 'Aktif') }}</p>
            </div>
        </div>
    </div>

    <!-- Kredensial Akun Login Siswa (Email & Password Teks Terbuka) -->
    <div class="rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <div class="h-3 w-3 rounded-full bg-indigo-600"></div>
            <h3 class="text-base font-extrabold tracking-tight text-slate-800">
                Kredensial Akun Login Siswa
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Email Login -->
            <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100">
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Alamat Email Login</span>
                <p class="text-sm font-bold text-slate-800">{{ $siswa->user->email ?? '-' }}</p>
            </div>

            <!-- Password Teks Asli (Terbuka Langsung) -->
            <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100">
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Kata Sandi Akun</span>
                <p class="text-sm font-mono font-bold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200 inline-block mt-1">
                    {{ $siswa->user->password_teks ?? 'Password belum terekam' }}
                </p>
            </div>
        </div>
    </div>

</div>
@endsection