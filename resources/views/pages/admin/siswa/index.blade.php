@extends('layouts.admin')

@section('title', 'Data Siswa')
@section('header_title', 'Kelola Data Siswa')

@section('content')
<div class="space-y-6 pb-16 font-sans antialiased text-slate-600 animate-fade-in">

    <!-- Notifikasi Flash Sukses -->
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

    <!-- Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-[11px] font-bold tracking-wider text-indigo-600 border border-indigo-100 uppercase">
                Manajemen Akademik
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Daftar Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed">
                Kelola seluruh data siswa dan pembagian kelasnya di dalam sistem secara berkala.
            </p>
        </div>

        <!-- Tombol Aksi (Hapus Semua, Import CSV & Tambah Siswa) -->
        <div class="flex flex-wrap items-center gap-3">
            @if($siswas->total() > 0)
            <form action="{{ route('admin.siswa.destroyAll') }}" method="POST" id="form-destroy-all" onsubmit="return confirmDestroyAll(event)">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-rose-600 px-4 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-rose-600/20 hover:bg-rose-700 transition-all active:scale-[0.98] cursor-pointer">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Hapus Semua</span>
                </button>
            </form>
            @endif

            <a href="{{ route('admin.siswa.import') }}" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-4 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-emerald-600/20 hover:bg-emerald-700 transition-all active:scale-[0.98]">
                <span>📥</span> Import CSV
            </a>

            <!-- Tombol Ekspor CSV -->
            <a href="{{ route('admin.siswa.export') }}" class="inline-flex items-center gap-2 rounded-2xl bg-amber-600 px-4 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-amber-600/20 hover:bg-amber-700 transition-all active:scale-[0.98]">
                <span>📤</span> Export CSV
            </a>

            <a href="{{ route('admin.siswa.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-5 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-[0.98]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Siswa
            </a>
        </div>
    </div>

    <!-- Filter Kelas Kompak -->
    <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-2xs">
        <form method="GET" action="{{ route('admin.siswa.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="w-full sm:w-72">
                <select name="kelas_id" onchange="this.form.submit()" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-800 outline-none transition-all duration-200 focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-600/10">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($kelases as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                    </option>
                    @endforeach
                </select>
            </div>
            @if(request('kelas_id'))
            <a href="{{ route('admin.siswa.index') }}" class="inline-flex items-center text-xs font-bold text-rose-600 hover:text-rose-700 transition">
                &times; Reset Filter
            </a>
            @endif
        </form>
    </div>

    <!-- Table Container Modern -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 rounded-l-2xl w-16">No</th>
                        <th class="px-6 py-4">Nama Siswa</th>
                        <th class="px-6 py-4">NISN</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4 text-center rounded-r-2xl w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($siswas as $index => $item)
                    <tr class="hover:bg-slate-50/60 transition-all duration-200">
                        <td class="px-6 py-4 font-semibold text-slate-400">
                            {{ $siswas->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-800 text-sm">
                            {{ $item->user->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-600">
                            {{ $item->nisn }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 border border-indigo-100/80">
                                {{ $item->kelas->nama_kelas ?? 'Tanpa Kelas' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-600 text-xs sm:text-sm">
                            {{ $item->user->email ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <!-- Tombol Detail -->
                                <a href="{{ route('admin.siswa.show', $item->id) }}" class="rounded-xl p-2.5 text-purple-600 bg-purple-50 hover:bg-purple-600 hover:text-white transition-all shadow-2xs" title="Lihat Detail & Password">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                <!-- Tombol Edit -->
                                <a href="{{ route('admin.siswa.edit', $item->id) }}" class="rounded-xl p-2.5 text-indigo-600 bg-indigo-50 hover:bg-indigo-600 hover:text-white transition-all shadow-2xs" title="Edit Siswa">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <!-- Tombol Hapus Satuan -->
                                <form action="{{ route('admin.siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirmDelete(event, '{{ addslashes($item->user->name ?? 'Siswa') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl p-2.5 text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white transition-all shadow-2xs cursor-pointer" title="Hapus Siswa">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-14 text-center text-slate-400 text-xs font-normal">
                            Belum ada data siswa yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($siswas->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $siswas->links() }}
        </div>
        @endif
    </div>
</div>

<!-- SweetAlert2 Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(event, nama) {
        event.preventDefault();

        Swal.fire({
            title: 'Hapus Data Siswa Ini?',
            text: `Data siswa "${nama}" akan dihapus permanen dari sistem.`,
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

    function confirmDestroyAll(event) {
        event.preventDefault();

        Swal.fire({
            title: 'Hapus SELURUH Data Siswa?',
            text: 'Semua data siswa beserta akun login-nya akan dihapus permanen. Tindakan ini tidak dapat dibatalkan!',
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus Semuanya',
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
                document.getElementById('form-destroy-all').submit();
            }
        });
    }
</script>
@endsection