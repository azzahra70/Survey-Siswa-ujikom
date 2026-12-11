@extends('layouts.admin')

@section('title', 'Statistik Komparasi Kelas')
@section('header_title', 'Grafik Keaktifan Per Kelas')

@section('content')
<div class="space-y-6 pb-20 font-sans antialiased text-slate-600 animate-fade-in">

    <!-- Header Elegan & Modern -->
    <div class="relative overflow-hidden rounded-3xl border border-indigo-100/60 bg-gradient-to-r from-white via-indigo-50/20 to-white p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-[11px] font-bold tracking-wider text-indigo-600 border border-indigo-100 uppercase">
                ✨ Analisis Komparasi Bulanan
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-800">
                Statistik Keaktifan Kelas
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 font-normal">
                Visualisasi peringkat kelas teraktif secara horizontal dengan label data real-time yang presisi dan estetis.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.laporan.index') }}" class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-5 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-[0.98]">
                &larr; Kembali ke Laporan Global
            </a>
        </div>
    </div>

    <!-- Filter Bulan & Tahun yang Estetis -->
    <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-xs">
        <form method="GET" action="{{ route('admin.laporan.statistikKelas') }}" class="flex flex-col sm:flex-row sm:items-end gap-4">
            
            <!-- Filter Bulan -->
            <div class="w-full sm:w-64 space-y-1.5">
                <label class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pilih Periode Bulan</label>
                <div class="relative">
                    <select name="bulan" class="w-full rounded-2xl border border-slate-200 bg-slate-50/40 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-700 outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none transition-all">
                        @foreach($daftarBulan as $key => $namaBulan)
                            <option value="{{ $key }}" {{ $bulanPilih == $key ? 'selected' : '' }}>
                                {{ $namaBulan }}
                            </option>
                        @endforeach
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </div>
            </div>

            <!-- Filter Tahun -->
            <div class="w-full sm:w-48 space-y-1.5">
                <label class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pilih Tahun</label>
                <div class="relative">
                    <select name="tahun" class="w-full rounded-2xl border border-slate-200 bg-slate-50/40 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-700 outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none transition-all">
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

            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-800 px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-slate-900 transition-all active:scale-[0.98] cursor-pointer shrink-0">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Tampilkan Grafik
            </button>
        </form>
    </div>

    <!-- Kotak Grafik Bar Chart Horizontal yang Lebih Luas & Bersih -->
    <div class="rounded-3xl border border-slate-100 bg-white p-6 sm:p-8 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-4 gap-2">
            <div>
                <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-700">
                    Peringkat Keaktifan Kelas &mdash; {{ $daftarBulan[$bulanPilih] }} {{ $tahun }}
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Komparasi jumlah siswa yang menyelesaikan pengisian survei tiap rombongan belajar.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-2xl bg-indigo-50/70 border border-indigo-100 text-xs font-semibold text-indigo-700">
                <span class="h-2 w-2 rounded-full bg-indigo-500 animate-pulse"></span> Live Data Aktif
            </div>
        </div>
        
        <!-- Container Kanvas dengan Tinggi Dinamis & Ruang Nyaman -->
        <div class="relative h-[520px] w-full pt-2">
            <canvas id="horizontalClassChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js & Plugin ChartDataLabels CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

<script>
    const classLabels = @json($labels);
    const classData = @json($dataCounts);
    const classColors = @json($colors);

    const ctx = document.getElementById('horizontalClassChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: classLabels, // Nama kelas tersusun di sebelah kiri
            datasets: [{
                label: 'Jumlah Siswa',
                data: classData, // Data angka keaktifan
                backgroundColor: classColors,
                borderRadius: 8, // Membuat ujung batang melengkung halus
                borderSkipped: false,
                barPercentage: 0.65, // Mengatur ketebalan batang agar pas dipandang
                categoryPercentage: 0.75
            }]
        },
        options: {
            indexAxis: 'y', // Batang memanjang horizontal ke samping
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return ' Total Keaktifan: ' + context.raw + ' Siswa';
                        }
                    }
                },
                // Desain angka/label di ujung batang agar sangat kontras dan cantik
                datalabels: {
                    anchor: 'end',
                    align: 'end',
                    color: '#334155',
                    font: {
                        weight: 'bold',
                        size: 12,
                        family: 'sans-serif'
                    },
                    formatter: function(value) {
                        return value > 0 ? value + ' Siswa' : ''; // Hanya tampilkan angka jika > 0 agar tidak penuh nol
                    }
                }
            },
            scales: {
                x: { 
                    beginAtZero: true, 
                    grid: { 
                        color: '#f1f5f9',
                        drawBorder: false
                    }, 
                    ticks: { 
                        font: { size: 11 }, 
                        stepSize: 1,
                        color: '#94a3b8'
                    } 
                },
                y: { 
                    grid: { display: false }, 
                    ticks: { 
                        font: { size: 12, weight: 'bold' },
                        color: '#1e293b'
                    } 
                }
            }
        },
        plugins: [ChartDataLabels]
    });
</script>
@endsection