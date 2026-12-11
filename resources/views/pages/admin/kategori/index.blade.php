@extends('layouts.admin')

@section('title', 'Data Kategori')
@section('header_title', 'Kelola Kategori Survei')

@section('content')
<div class="space-y-8 pb-16 font-sans antialiased text-slate-600 animate-fade-in">

    <!-- Notifikasi Flash Message Sukses (Tanda Centang Hijau) -->
    @if(session('success'))
        <div class="relative overflow-hidden rounded-3xl border border-emerald-200/80 bg-emerald-50/90 backdrop-blur-md p-5 text-sm text-emerald-900 font-medium shadow-sm flex items-center gap-4 transition-all duration-300">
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
        <div class="relative overflow-hidden rounded-3xl border border-rose-200/80 bg-rose-50/90 backdrop-blur-md p-5 text-sm text-rose-900 font-medium shadow-sm flex items-center gap-4 transition-all duration-300">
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
                Manajemen Kategori
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Daftar Kategori Survei
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl">
                Atur kategori pertanyaan beserta bobot skala penilaian instrumen survei dengan mudah.
            </p>
        </div>
        
        <!-- Tombol Tambah Kategori -->
        <div>
            <a href="{{ route('admin.kategori.create') }}" class="group inline-flex items-center gap-2.5 rounded-2xl bg-indigo-600 px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-indigo-700 transition-all duration-300 shadow-md shadow-indigo-600/20 active:scale-[0.98]">
                <svg class="h-4 w-4 transition-transform duration-300 group-hover:rotate-90" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kategori Baru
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
                        <th class="px-6 py-4">Survei Induk</th>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4">Label Skala Penilaian (A - D)</th>
                        <th class="px-6 py-4 text-center rounded-r-2xl w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($kategoris as $index => $item)
                        <tr class="hover:bg-slate-50/60 transition-all duration-200">
                            <td class="px-6 py-4 font-semibold text-slate-400">
                                {{ $kategoris->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="font-bold text-slate-900 text-sm">{{ $item->survei->judul ?? 'Survei Tidak Ditemukan' }}</span>
                                    @if($item->survei && $item->survei->status_aktif)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 border border-emerald-200/60">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900 text-sm">
                                {{ $item->nama_kategori }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <div class="inline-flex items-center rounded-xl bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 border border-slate-200/60 shadow-2xs">
                                        <span class="text-indigo-600 mr-1.5 font-bold">A:</span> {{ $item->label_a ?? '-' }}
                                    </div>
                                    <div class="inline-flex items-center rounded-xl bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 border border-slate-200/60 shadow-2xs">
                                        <span class="text-indigo-600 mr-1.5 font-bold">B:</span> {{ $item->label_b ?? '-' }}
                                    </div>
                                    <div class="inline-flex items-center rounded-xl bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 border border-slate-200/60 shadow-2xs">
                                        <span class="text-indigo-600 mr-1.5 font-bold">C:</span> {{ $item->label_c ?? '-' }}
                                    </div>
                                    <div class="inline-flex items-center rounded-xl bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 border border-slate-200/60 shadow-2xs">
                                        <span class="text-indigo-600 mr-1.5 font-bold">D:</span> {{ $item->label_d ?? '-' }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($item->survei && $item->survei->status_aktif)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200/60">
                                        🔒 Terkunci
                                    </span>
                                @else
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('admin.kategori.edit', $item->id) }}" class="rounded-xl p-2.5 text-indigo-600 bg-indigo-50 hover:bg-indigo-600 hover:text-white transition-all shadow-2xs" title="Edit Kategori">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <!-- Tombol Hapus dengan SweetAlert2 -->
                                        <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirmDelete(event, '{{ addslashes($item->nama_kategori) }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl p-2.5 text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white transition-all shadow-2xs cursor-pointer" title="Hapus Kategori">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center text-slate-400 text-xs font-normal">
                                Belum ada data kategori yang tersedia di dalam sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination (Otomatis muncul opsi halaman selanjutnya di bawah jika data lebih dari batas per halaman) -->
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $kategoris->links() }}
        </div>
    </div>
</div>

<!-- SweetAlert2 Konfirmasi Hapus -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(event, nama) {
        event.preventDefault();
        
        Swal.fire({
            title: 'Hapus Kategori Ini?',
            text: `Kategori "${nama}" akan dihapus permanen beserta seluruh data terkait di dalamnya.`,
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