@extends('layouts.admin')

@section('title', 'Manajemen Kelas')
@section('header_title', 'Data Kelas')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-12 font-sans antialiased text-slate-600">
    
    <!-- Header Halaman & Tombol Tambah -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Manajemen Kelas</h1>
            <p class="text-xs sm:text-sm text-slate-500">Kelola data kelas, tahun ajaran, serta relasi siswa dan wali kelas.</p>
        </div>
        <div>
            <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-5 py-3 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-500 active:scale-95 transition">
                <span>+</span> Tambah Kelas Baru
            </a>
        </div>
    </div>

    <!-- Notifikasi Flash Message (Sukses & Error) dengan Desain Dipercantik -->
    @if(session('success'))
        <div class="flex items-center justify-between p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-900 shadow-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white font-black text-xs shadow-md shadow-emerald-500/30">✓</span>
                <p class="text-xs sm:text-sm font-bold">{{ session('success') }}</p>
            </div>
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Berhasil</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center justify-between p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-900 shadow-sm animate-shake">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-500 text-white font-black text-xs shadow-md shadow-rose-500/30">⚠️</span>
                <p class="text-xs sm:text-sm font-bold">{{ session('error') }}</p>
            </div>
            <span class="text-xs font-bold text-rose-600 uppercase tracking-wider">Gagal Dihapus</span>
        </div>
    @endif

    <!-- Tabel Data Kelas -->
    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-sm space-y-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 text-[11px] font-black uppercase tracking-wider text-slate-400 bg-slate-50/70">
                        <th class="py-3.5 px-4 rounded-l-2xl">No</th>
                        <th class="py-3.5 px-4">Nama Kelas</th>
                        <th class="py-3.5 px-4">Tahun Ajaran</th>
                        <th class="py-3.5 px-4 text-center rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm text-slate-700 font-medium">
                    @forelse($kelases as $index => $kelas)
                    <tr class="hover:bg-slate-50/80 transition group">
                        <td class="py-4 px-4 text-slate-400 font-bold">{{ $kelases->firstItem() + $index }}</td>
                        <td class="py-4 px-4 font-extrabold text-slate-900">{{ $kelas->nama_kelas }}</td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 font-bold text-xs border border-indigo-100">
                                 {{ $kelas->tahun_ajaran }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center space-x-2">
                            <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-amber-50 text-amber-700 font-bold text-xs border border-amber-200/80 hover:bg-amber-100 active:scale-95 transition">
                                Edit
                            </a>
                            <!-- Menggunakan fungsi global confirmDelete(event, judul) yang sudah ada di layouts/admin.blade.php -->
                            <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" method="POST" class="inline" onsubmit="confirmDelete(event, '{{ $kelas->nama_kelas }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-rose-50 text-rose-700 font-bold text-xs border border-rose-200/80 hover:bg-rose-100 active:scale-95 transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-14 text-center text-slate-400 font-semibold text-sm">
                            Belum ada data kelas yang tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pt-2">
            {{ $kelases->links() }}
        </div>
    </div>
</div>
@endsection