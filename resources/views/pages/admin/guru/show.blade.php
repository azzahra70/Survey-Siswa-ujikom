@extends('layouts.admin')

@section('title', 'Detail Guru - ' . ($guru->user->name ?? 'Guru'))
@section('header_title', 'Detail Tenaga Pendidik')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-16 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Header Info Guru -->
    <div class="rounded-3xl bg-white border border-slate-100 p-6 sm:p-8 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-[11px] font-bold tracking-wider text-indigo-600 uppercase">
                        Wali Kelas {{ $guru->kelas->nama_kelas ?? 'Belum Ditentukan' }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    {{ $guru->user->name ?? '-' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 font-mono">
                    NIP: {{ $guru->nip }}
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.guru.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs">
                    <span>&larr;</span> Kembali
                </a>
                <a href="{{ route('admin.guru.edit', $guru->id) }}" class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-[0.98]">
                    Edit Data
                </a>
            </div>
        </div>
    </div>

    <!-- Informasi Biodata & Kelas Binaan -->
    <div class="rounded-3xl bg-white border border-slate-100 p-6 sm:p-8 shadow-2xs space-y-4">
        <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3">
            <div class="h-2.5 w-2.5 rounded-full bg-indigo-600"></div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                Informasi Profil & Kelas Binaan
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-2xl bg-slate-50/60 border border-slate-100 space-y-1">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</span>
                <p class="text-sm font-bold text-slate-800">{{ $guru->user->name ?? '-' }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50/60 border border-slate-100 space-y-1">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor Induk Pegawai (NIP)</span>
                <p class="text-sm font-mono font-bold text-slate-800">{{ $guru->nip }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50/60 border border-slate-100 space-y-1">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelas Binaan</span>
                <p class="text-sm font-bold text-indigo-600">{{ $guru->kelas->nama_kelas ?? 'Belum ditentukan' }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50/60 border border-slate-100 space-y-1">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Tahun Ajaran</span>
                <p class="text-sm font-bold text-slate-800">{{ $guru->kelas->tahun_ajaran ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Kredensial Akun -->
    <div class="rounded-3xl bg-white border border-slate-100 p-6 sm:p-8 shadow-2xs space-y-4">
        <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3">
            <div class="h-2.5 w-2.5 rounded-full bg-emerald-600"></div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                Kredensial Akun Login
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Email -->
            <div class="p-4 rounded-2xl bg-slate-50/60 border border-slate-100 space-y-1">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Alamat Email Login</span>
                <p class="text-sm font-bold text-slate-800">{{ $guru->user->email ?? '-' }}</p>
            </div>

            <!-- Password -->
            <div class="p-4 rounded-2xl bg-slate-50/60 border border-slate-100 space-y-1">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Kata Sandi Akun</span>
                <div>
                    <span class="inline-block mt-1 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200/80 text-xs font-mono font-bold text-emerald-700">
                        {{ $guru->user->password_teks ?? '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection