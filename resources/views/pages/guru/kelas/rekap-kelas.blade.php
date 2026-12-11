@extends('layouts.guru')

@section('title', 'Rekapitulasi Matriks Kelas')
@section('header_title', 'Wali Kelas - Rekapitulasi Kelas')

@section('content')
<div class="space-y-6 pb-20 font-sans antialiased text-slate-600">

    <!-- Header Card -->
    <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 text-[11px] font-bold tracking-wider text-orange-600 border border-orange-100 uppercase">
                Monitoring Binaan
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-800">
                Rekapitulasi Matriks Bulanan
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal">
                Pantau riwayat pengisian bulanan siswa di kelas perwalian Anda sepanjang tahun.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('guru.dashboard') }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-4 py-3 text-xs font-bold uppercase tracking-wider text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                &larr; Kembali
            </a>
        </div>
    </div>

    <!-- Filter Tahun Minimalis -->
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('guru.kelas.rekap') }}" class="flex flex-col sm:flex-row sm:items-end gap-4">
            
            <!-- Kelas (Terkunci untuk Guru karena otomatis dari wali kelas) -->
            <div class="w-full sm:w-72 space-y-1.5">
                <label class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelas Binaan Anda</label>
                <div class="relative">
                    <select disabled class="w-full rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-500 cursor-not-allowed appearance-none">
                        @foreach($kelases as $k)
                            <option value="{{ $k->id }}" selected>
                                {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Pilih Tahun -->
            <div class="w-full sm:w-44 space-y-1.5">
                <label class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pilih Tahun</label>
                <div class="relative">
                    <select name="tahun" class="w-full rounded-2xl border border-slate-200 bg-slate-50/40 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-700 outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 appearance-none">
                        @foreach($daftarTahun as $th)
                            <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>
                                Tahun {{ $th }}
                            </option>
                        @endforeach
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </div>
            </div>

            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-orange-600 px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-orange-700 transition-all active:scale-[0.98] cursor-pointer">
                Tampilkan
            </button>
        </form>
    </div>

    <!-- Tabel Matriks Bulanan Per Siswa -->
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="p-5 sm:p-6 border-b border-slate-100 bg-slate-50/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-700">
                    Matriks Keaktifan Siswa - Tahun {{ $tahun }}
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Survei Aktif: <span class="font-semibold text-orange-600">{{ $surveiAktif->judul ?? 'Tidak ada survei aktif' }}</span>
                </p>
            </div>
            <div class="flex items-center gap-4 text-xs font-medium bg-white px-3.5 py-2 rounded-2xl border border-slate-100 shadow-2xs">
                <span class="inline-flex items-center gap-1.5 text-emerald-600 font-semibold">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Selesai
                </span>
                <span class="inline-flex items-center gap-1.5 text-slate-400">
                    <span class="h-2 w-2 rounded-full bg-slate-200"></span> Belum
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3.5 w-12 text-center">No</th>
                        <th class="px-4 py-3.5 min-w-[200px]">Nama Siswa</th>
                        @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] as $bln)
                            <th class="px-2 py-3.5 text-center">{{ $bln }}</th>
                        @endforeach
                        <th class="px-4 py-3.5 text-center bg-orange-50/65 text-orange-700 font-bold">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($siswas as $index => $siswa)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-3 text-center font-semibold text-slate-400">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-800 text-xs sm:text-sm">
                                {{ $siswa->user->name ?? '-' }}
                                <span class="block text-[10px] font-mono font-normal text-slate-400">NISN: {{ $siswa->nisn ?? '-' }}</span>
                            </td>

                            <!-- Loop 12 Bulan -->
                            @for($m = 1; $m <= 12; $m++)
                                <td class="px-2 py-3 text-center">
                                    @if(in_array($m, $siswa->bulan_selesai))
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 font-bold border border-emerald-100" title="Sudah Mengisi">
                                            ✓
                                        </span>
                                    @else
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-slate-50 text-slate-300 font-normal">
                                            &middot;
                                        </span>
                                    @endif
                                </td>
                            @endfor

                            <!-- Kolom Total -->
                            <td class="px-4 py-3 text-center bg-orange-50/30">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-bold {{ $siswa->total_pengerjaan > 0 ? 'bg-orange-600 text-white' : 'bg-slate-100 text-slate-400' }}">
                                    {{ $siswa->total_pengerjaan }}x
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="15" class="px-6 py-14 text-center text-slate-400 text-xs font-normal">
                                Tidak ada data siswa aktif pada kelas perwalian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection