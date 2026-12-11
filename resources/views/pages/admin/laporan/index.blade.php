@extends('layouts.admin')

@section('title', 'Hasil & Laporan Global')
@section('header_title', 'Hasil & Laporan Global')

@section('content')
<div class="space-y-8 pb-20 font-sans antialiased text-slate-600 animate-fade-in">
    
    <!-- Flash Message Notifikasi -->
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
    
    <!-- Header Laporan Bersih & Elegan -->
    <div class="rounded-3xl border border-slate-100 bg-white p-6 sm:p-8 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-[11px] font-bold tracking-wider text-slate-600 uppercase">
                Pusat Analisis & Statistik
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-800">
                Laporan & Pemantauan Global
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-2xl">
                Dokumentasi real-time tingkat keaktifan siswa dan rekapitulasi pengisian survei secara berkala.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <!-- Tombol Pintasan ke Rekap Per Kelas -->
            <a href="{{ route('admin.laporan.rekapKelas') }}" class="inline-flex items-center gap-2 rounded-2xl bg-indigo-50 px-4 py-3 text-xs font-bold uppercase tracking-wider text-indigo-600 border border-indigo-100 hover:bg-indigo-100 transition-all shadow-2xs">
                📊 Buka Rekap Per Kelas
            </a>
            <!-- Tombol Pintasan ke Statistik Komparasi Kelas -->
            <a href="{{ route('admin.laporan.statistikKelas') }}" class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-4 py-3 text-xs font-bold uppercase tracking-wider text-white hover:bg-indigo-700 transition-all shadow-sm">
                📈 Grafik Antar Kelas
            </a>
        </div>
    </div>

    <!-- Ringkasan Statistik Laporan (Grid Bersih) -->
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-xs space-y-2">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Siswa Aktif</p>
            <h3 class="text-2xl font-black text-slate-800 tracking-tight">{{ $siswaAktif ?? 0 }}</h3>
        </div>
        <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-xs space-y-2">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Siswa Non-Aktif</p>
            <h3 class="text-2xl font-black text-slate-800 tracking-tight">{{ $siswaNonAktif ?? 0 }}</h3>
        </div>
        <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-xs space-y-2">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Survei</p>
            <h3 class="text-2xl font-black text-slate-800 tracking-tight">{{ $totalSurvei ?? 0 }}</h3>
        </div>
        <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-xs space-y-2">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Respons</p>
            <h3 class="text-2xl font-black text-slate-800 tracking-tight">{{ $totalRespons ?? 0 }}</h3>
        </div>
    </div>

    <!-- Bagian Grafik Analitik -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Grafik Batang -->
        <div class="rounded-3xl border border-slate-100 bg-white p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-700">Status Pengerjaan Survei Aktif</h3>
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <!-- Grafik Area (Bulanan) -->
        <div class="rounded-3xl border border-slate-100 bg-white p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-700">Rekapitulasi Mengisi Survei (Bulanan)</h3>
                <span class="h-2.5 w-2.5 rounded-full bg-indigo-500"></span>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="areaChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Siswa Aktif & Search Bar -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-xs">
        <div class="p-6 sm:p-8 border-b border-slate-100 bg-slate-50/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-700">Daftar Status Pengerjaan Siswa Aktif</h3>
                <p class="text-xs text-slate-400 font-normal">Cari berdasarkan nama kelas, nama siswa, atau NISN secara real-time.</p>
            </div>
            
            <!-- Form Search Bar Modern -->
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex items-center gap-2.5 w-full sm:w-auto">
                <div class="relative w-full sm:w-72">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kelas, nama, NISN..." class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 pl-10 text-xs sm:text-sm font-semibold text-slate-800 outline-none transition-all duration-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 shadow-2xs">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                </div>

                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-slate-800 px-5 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-slate-900 transition-all active:scale-[0.98] shrink-0 cursor-pointer">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.laporan.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-rose-50 px-4 py-3 text-xs font-bold text-rose-600 border border-rose-100 hover:bg-rose-100 transition-all shrink-0 shadow-2xs" title="Reset Pencarian">
                        &times; Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 w-16">No</th>
                        <th class="px-6 py-4">Nama Siswa</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">Status Pengerjaan</th>
                        <th class="px-6 py-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($semuaSiswa ?? [] as $index => $siswa)
                        <tr class="hover:bg-slate-50/50 transition-all duration-200">
                            <td class="px-6 py-4 font-semibold text-slate-400">
                                {{ method_exists($semuaSiswa, 'firstItem') && $semuaSiswa->firstItem() ? $semuaSiswa->firstItem() + $index : $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800 text-sm">
                                {{ $siswa->user->name ?? '-' }}
                                <span class="block text-[11px] font-mono font-normal text-slate-400 mt-0.5">NISN: {{ $siswa->nisn ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700 text-xs sm:text-sm">
                                {{ $siswa->kelas->nama_kelas ?? '-' }}
                            </td>
                            
                            <td class="px-6 py-4">
                                @php
                                    $status = $siswa->status_pengerjaan ?? 'belum'; 
                                @endphp

                                @if($status == 'completed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-50 border border-emerald-200/80 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Sudah Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-rose-50 border border-rose-200/80 text-xs font-semibold text-rose-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Belum Mengerjakan
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($status != 'completed')
                                    <form action="{{ route('admin.laporan.ingatkan', $siswa->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 px-3.5 py-2 text-xs font-bold uppercase tracking-wider text-amber-700 border border-amber-200 hover:bg-amber-600 hover:text-white transition-all shadow-2xs cursor-pointer">
                                            🔔 Ingatkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-300 font-medium">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center text-slate-400 text-xs font-normal">
                                Tidak ada data siswa yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($semuaSiswa, 'hasPages') && $semuaSiswa->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $semuaSiswa->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // 1. Bar Chart Status Pengerjaan
    const ctxBar = document.getElementById('barChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Sudah Selesai', 'Belum Mengerjakan'],
            datasets: [{
                label: 'Jumlah Siswa',
                data: [{{ $jumlahSudah ?? 0 }}, {{ $jumlahBelum ?? 0 }}],
                backgroundColor: ['#10b981', '#f43f5e'],
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f8fafc' }, ticks: { font: { size: 10 } } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });

    // 2. Area Chart Rekapitulasi Bulanan
    const monthlyRecords = @json($monthlyData ?? []);
    const labels = monthlyRecords.map(item => item.bulan);
    const dataSudah = monthlyRecords.map(item => item.sudah);
    const dataBelum = monthlyRecords.map(item => item.belum);

    const ctxArea = document.getElementById('areaChart').getContext('2d');
    new Chart(ctxArea, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Sudah Mengerjakan',
                    data: dataSudah,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 3
                },
                {
                    label: 'Belum Mengerjakan',
                    data: dataBelum,
                    borderColor: '#f43f5e',
                    backgroundColor: 'rgba(244, 63, 94, 0.15)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    position: 'top',
                    labels: { font: { size: 10 }, usePointStyle: true, pointStyle: 'circle' }
                } 
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f8fafc' }, ticks: { font: { size: 10 } } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });
</script>
@endsection