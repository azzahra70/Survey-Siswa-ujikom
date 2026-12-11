@extends('layouts.admin')

@section('title', 'Hasil Survey Siswa')
@section('header_title', 'Hasil Survey Siswa')

@section('content')
<div class="space-y-6 pb-16 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Notifikasi Flash Sukses (Tanda Centang Hijau) -->
    @if(session('success'))
        <div class="relative overflow-hidden rounded-3xl border border-emerald-200/80 bg-emerald-50/90 backdrop-blur-md p-4 text-xs sm:text-sm text-emerald-900 font-medium shadow-2xs flex items-center gap-3">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Berhasil</p>
                <p class="text-xs sm:text-sm font-semibold text-emerald-900 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Notifikasi Flash Error (Tanda Silang Merah) -->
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
                Rekapitulasi Hasil
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Daftar Hasil Survey Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl">
                Pantau rekapitulasi poin, tanggal pengiriman, dan tinjau detail jawaban siswa secara berkala.
            </p>
        </div>
        
        <div>
            <a href="{{ route('admin.jawaban.index') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-all border border-slate-200/80 shadow-2xs" title="Perbarui Data">
                <svg class="h-4 w-4 transition-transform duration-500 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Refresh Data
            </a>
        </div>
    </div>

    <!-- Table Container Modern -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 rounded-l-2xl w-16">No</th>
                        <th class="px-6 py-4">Nama Siswa</th>
                        <th class="px-6 py-4">Tanggal Pengiriman</th>
                        <th class="px-6 py-4">Total Poin</th>
                        <th class="px-6 py-4 text-center rounded-r-2xl w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($responsList as $index => $resp)
                        @php
                            $totalPoin = $resp->jawabans->sum('nilai');
                            $tanggalKirim = $resp->updated_at ?? $resp->created_at ?? $resp->tanggal_isi;
                            $namaSiswa = $resp->siswa->user->name ?? 'Siswa';
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-all duration-200">
                            <td class="px-6 py-4 font-semibold text-slate-400">
                                {{ $responsList->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800 text-sm">
                                {{ $namaSiswa }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-xl bg-sky-50 px-3 py-1.5 text-xs font-medium text-sky-700 border border-sky-200/60">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                    {{ $tanggalKirim ? \Carbon\Carbon::parse($tanggalKirim)->translatedFormat('l, d M Y - H:i') : '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-800 text-sm font-bold">
                                {{ $totalPoin }} Poin
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.jawaban.show', $resp->id) }}" class="rounded-xl p-2.5 text-sky-600 bg-sky-50 hover:bg-sky-600 hover:text-white transition-all shadow-2xs" title="Detail Hasil">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.jawaban.destroy', $resp->id) }}" method="POST" onsubmit="return confirmDelete(event, '{{ addslashes($namaSiswa) }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl p-2.5 text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white transition-all shadow-2xs cursor-pointer" title="Hapus Hasil">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center text-slate-400 text-xs font-normal">
                                Belum ada data jawaban atau hasil survei siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($responsList, 'hasPages') && $responsList->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $responsList->links() }}
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(event, nama) {
        event.preventDefault();
        Swal.fire({
            title: 'Hapus Hasil Survey Ini?',
            text: `Data hasil survey dari siswa "${nama}" akan dihapus permanen dari sistem.`,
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