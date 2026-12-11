@extends('layouts.admin')

@section('title', 'Log Aktivitas Sistem')
@section('header_title', 'Log Aktivitas')

@section('content')
<div class="space-y-4 pb-12 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Notifikasi Flash Sukses -->
    @if(session('success'))
        <div class="relative overflow-hidden rounded-3xl border border-emerald-200/80 bg-emerald-50/90 backdrop-blur-md p-3.5 text-xs sm:text-sm text-emerald-900 font-medium shadow-2xs flex items-center gap-3">
            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Berhasil</p>
                <p class="text-xs font-semibold text-emerald-900">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Header & Tombol Bersihkan Log -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
        <div class="space-y-0.5">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-indigo-50 text-[10px] font-bold tracking-wider text-indigo-600 border border-indigo-100 uppercase">
                Keamanan & Sistem
            </span>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                Riwayat Log Aktivitas
            </h1>
            <p class="text-xs text-slate-400 font-normal">
                Rekam jejak seluruh aksi dan aktivitas pengguna di dalam sistem.
            </p>
        </div>
        
        <div>
            <form action="{{ route('admin.log-aktivitas.reset') }}" method="POST" onsubmit="return confirmReset(event)">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-2xl bg-rose-50 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-rose-600 border border-rose-200/80 hover:bg-rose-600 hover:text-white transition-all shadow-2xs cursor-pointer active:scale-[0.98]">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Bersihkan Log
                </button>
            </form>
        </div>
    </div>

    <!-- Table Container Modern (5 Data per Halaman) -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 text-[11px]">
                    <tr>
                        <th class="px-4 py-3 rounded-l-2xl w-12">No</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Aksi</th>
                        <th class="px-4 py-3">Deskripsi Aktivitas</th>
                        <th class="px-4 py-3 text-right rounded-r-2xl">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($logs as $index => $log)
                        <tr class="hover:bg-slate-50/60 transition-all duration-200">
                            <td class="px-4 py-3 font-semibold text-slate-400">
                                {{ method_exists($logs, 'firstItem') && $logs->firstItem() ? $logs->firstItem() + $index : $index + 1 }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-bold text-slate-800 block text-xs sm:text-sm">{{ $log->user->name ?? 'Sistem / Tamu' }}</span>
                                <span class="text-[11px] text-slate-400 capitalize">{{ $log->user->role ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $aksiLower = strtolower($log->aksi ?? '');
                                    $badgeColor = 'bg-indigo-50 text-indigo-700 border-indigo-200/80';
                                    if (str_contains($aksiLower, 'hapus') || str_contains($aksiLower, 'delete') || str_contains($aksiLower, 'reset')) {
                                        $badgeColor = 'bg-rose-50 text-rose-700 border-rose-200/80';
                                    } elseif (str_contains($aksiLower, 'tambah') || str_contains($aksiLower, 'create') || str_contains($aksiLower, 'login')) {
                                        $badgeColor = 'bg-emerald-50 text-emerald-700 border-emerald-200/80';
                                    } elseif (str_contains($aksiLower, 'ubah') || str_contains($aksiLower, 'edit') || str_contains($aksiLower, 'update')) {
                                        $badgeColor = 'bg-amber-50 text-amber-700 border-amber-200/80';
                                    }
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-xl border text-[11px] font-bold uppercase tracking-wide {{ $badgeColor }}">
                                    {{ $log->aksi ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-700 text-xs sm:text-sm">
                                {{ $log->deskripsi_aktivitas ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono text-xs text-slate-400 whitespace-nowrap">
                                {{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-400 text-xs">
                                Belum ada catatan log aktivitas yang terekam di dalam sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($logs, 'hasPages') && $logs->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>

<!-- SweetAlert2 CDN & Konfirmasi Reset -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmReset(event) {
        event.preventDefault();
        
        Swal.fire({
            title: 'Bersihkan Seluruh Log?',
            text: 'Semua riwayat log aktivitas akan dihapus permanen dari database.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Bersihkan',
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