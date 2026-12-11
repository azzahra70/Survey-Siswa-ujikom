@extends('layouts.admin')

@section('title', 'Data Survei')
@section('header_title', 'Kelola Survei')

@section('content')
<div class="space-y-8 pb-16 font-sans antialiased text-slate-600">
    
    <!-- Notifikasi Flash Message Sukses (Tanda Centang Hijau) -->
    @if(session('success'))
        <div class="relative overflow-hidden rounded-3xl border border-emerald-200/80 bg-emerald-50/90 backdrop-blur-md p-5 text-sm text-emerald-900 font-medium shadow-sm flex items-center gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-sm">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Berhasil</p>
                <p class="text-xs sm:text-sm font-semibold text-emerald-900 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Notifikasi Flash Message Error (Tanda Silang Merah) -->
    @if(session('error'))
        <div class="relative overflow-hidden rounded-3xl border border-rose-200/80 bg-rose-50/90 backdrop-blur-md p-5 text-sm text-rose-900 font-medium shadow-sm flex items-center gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-600 text-white shadow-sm">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-rose-700">Perhatian</p>
                <p class="text-xs sm:text-sm font-semibold text-rose-900 mt-0.5">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Header Bersih & Elegan -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-[11px] font-bold tracking-wider text-indigo-600 border border-indigo-100 uppercase">
                Manajemen Survei
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Daftar Survei Tersedia
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl">
                Kelola dan pantau status keaktifan survei di dalam sistem secara real-time.
            </p>
        </div>
        
        <!-- Tombol Refresh -->
        <div>
            <a href="{{ route('admin.survei.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs">
                <svg class="h-4 w-4 transition-transform duration-500 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Refresh Data
            </a>
        </div>
    </div>

    <!-- Tabel Data Survei -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 rounded-l-2xl w-16">No</th>
                        <th class="px-6 py-4">Judul Survei</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Pembuat</th>
                        <th class="px-6 py-4 text-center rounded-r-2xl w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($survei as $index => $item)
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="px-6 py-4 font-semibold text-slate-400">
                                {{ $survei->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800 text-sm">
                                {{ $item->judul }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-xs max-w-xs truncate font-normal">
                                {{ $item->deskripsi ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($item->status_aktif)
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200/60">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500 border border-slate-200/60">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 text-xs font-medium">
                                {{ $item->pembuat->name ?? 'Sistem' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('admin.survei.edit', $item->id) }}" class="rounded-xl p-2.5 text-indigo-600 bg-indigo-50 hover:bg-indigo-600 hover:text-white transition-all shadow-2xs" title="Edit Survei">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <!-- Tombol Hapus dengan SweetAlert2 -->
                                    <form action="{{ route('admin.survei.destroy', $item->id) }}" method="POST" onsubmit="return confirmDelete(event, '{{ addslashes($item->judul) }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl p-2.5 text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white transition-all shadow-2xs cursor-pointer" title="Hapus Survei">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center text-slate-400 text-xs font-normal">
                                Belum ada data survei yang tersedia di dalam sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $survei->links() }}
        </div>
    </div>
</div>

<!-- SweetAlert2 Konfirmasi Hapus -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(event, judul) {
        event.preventDefault();
        
        Swal.fire({
            title: 'Hapus Survei Ini?',
            text: `Survei "${judul}" akan dihapus permanen beserta seluruh data terkait di dalamnya.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3xl shadow-xl border border-slate-100 p-6 font-sans',
                title: 'text-lg font-bold text-slate-900',
                htmlContainer: 'text-xs text-slate-500 font-normal',
                confirmButton: 'rounded-xl px-5 py-2.5 text-xs font-bold shadow-md shadow-rose-500/20',
                cancelButton: 'rounded-xl px-5 py-2.5 text-xs font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit();
            }
        });
    }
</script>
@endsection