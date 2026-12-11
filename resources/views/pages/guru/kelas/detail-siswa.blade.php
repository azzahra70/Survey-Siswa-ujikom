@extends('layouts.guru')

@section('title', 'Detail Siswa - ' . ($siswa->user->name ?? 'Siswa'))
@section('header_title', 'Detail Data Siswa')

@section('content')
<div class="max-w-4xl mx-auto space-y-5 pb-10 font-sans antialiased text-slate-600">
    
    <!-- Header Info Siswa -->
    <div class="rounded-2xl bg-white border border-slate-200/70 p-5 sm:p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200/70 text-[10px] font-bold text-emerald-700">
                        Kelas {{ $siswa->kelas->nama_kelas ?? '-' }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md {{ strtolower($siswa->status ?? 'aktif') == 'aktif' ? 'bg-blue-50 text-blue-700 border border-blue-200/70' : 'bg-slate-100 text-slate-600 border border-slate-200/70' }} text-[10px] font-bold">
                        {{ ucfirst($siswa->status ?? 'Aktif') }}
                    </span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-800">
                    {{ $siswa->user->name ?? '-' }}
                </h2>
                <p class="mt-0.5 text-xs text-slate-400 font-mono">NISN: {{ $siswa->nisn ?? '-' }}</p>
            </div>

            <div>
                <a href="{{ route('guru.kelas.siswa') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 font-semibold text-xs hover:bg-slate-50 transition shadow-2xs">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Informasi Biodata & Kelas -->
    <div class="rounded-2xl bg-white border border-slate-200/70 p-5 sm:p-6 shadow-2xs space-y-4">
        <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3">
            <div class="h-2.5 w-2.5 rounded-full bg-emerald-600"></div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                Informasi Profil & Akademik
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div class="p-3.5 rounded-xl bg-slate-50/60 border border-slate-100">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nama Lengkap</span>
                <p class="text-xs font-bold text-slate-800">{{ $siswa->user->name ?? '-' }}</p>
            </div>

            <div class="p-3.5 rounded-xl bg-slate-50/60 border border-slate-100">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nomor Induk Siswa Nasional (NISN)</span>
                <p class="text-xs font-mono font-bold text-slate-800">{{ $siswa->nisn ?? '-' }}</p>
            </div>

            <div class="p-3.5 rounded-xl bg-slate-50/60 border border-slate-100">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Kelas</span>
                <p class="text-xs font-bold text-emerald-700">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
            </div>

            <div class="p-3.5 rounded-xl bg-slate-50/60 border border-slate-100">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Status Keaktifan</span>
                <p class="text-xs font-bold text-slate-800">{{ ucfirst($siswa->status ?? 'Aktif') }}</p>
            </div>
        </div>
    </div>

    <!-- Kredensial Akun Login Siswa -->
    <div class="rounded-2xl bg-white border border-slate-200/70 p-5 sm:p-6 shadow-2xs space-y-4">
        <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3">
            <div class="h-2.5 w-2.5 rounded-full bg-indigo-600"></div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                Kredensial Akun Login Siswa
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <!-- Email Login -->
            <div class="p-3.5 rounded-xl bg-slate-50/60 border border-slate-100">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Alamat Email Login</span>
                <p class="text-xs font-bold text-slate-800">{{ $siswa->user->email ?? '-' }}</p>
            </div>

            <!-- Password Teks Asli -->
            <div class="p-3.5 rounded-xl bg-slate-50/60 border border-slate-100">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Kata Sandi Akun</span>
                <div>
                    <span class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200/70 inline-block mt-0.5">
                        {{ $siswa->user->password_teks ?? 'Password belum terekam' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection