@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('header_title', 'Dashboard Guru & Tenaga Pendidik')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <!-- Header Info Kelas -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-semibold text-orange-600 border border-orange-100">
                        Wali Kelas
                    </span>
                    <h2 class="mt-2 text-xl font-bold text-slate-800">Daftar Siswa Bimbingan</h2>
                    <p class="text-sm text-slate-500 mt-1">Kelola dan pantau data murid yang berada di bawah pengawasan Anda.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('guru.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Table Siswa -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 w-16">No</th>
                            <th class="px-6 py-4">Nama Siswa</th>
                            <th class="px-6 py-4">NISN</th>
                            <th class="px-6 py-4">Kelas</th>
                            <th class="px-6 py-4 text-center w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($siswas as $index => $item)
                        <tr class="hover:bg-orange-50/30 transition">
                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $index + 1 }}
                            </td>
                            <!-- Mengambil nama dari relasi tabel user -->
                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $item->user->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->nisn ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full bg-orange-50 px-2.5 py-1 text-xs font-medium text-orange-600 border border-orange-100">
                                    <!-- Mengambil nama kelas dari relasi tabel kelas -->
                                    {{ $item->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('guru.kelas.siswa.detail', $item->id) }}" class="rounded-lg p-2 text-orange-600 hover:bg-orange-50 transition" title="Detail">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                Belum ada data siswa yang terdaftar di kelas bimbingan Anda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection