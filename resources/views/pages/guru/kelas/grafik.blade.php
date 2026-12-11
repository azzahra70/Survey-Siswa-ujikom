@extends('layouts.guru')

@section('title', 'Statistik Keaktifan Kelas')
@section('header_title', 'Wali Kelas - Statistik Kelas')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Info Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-semibold text-orange-600 border border-orange-100">
                        Wali Kelas
                    </span>
                    <h2 class="mt-2 text-xl font-bold text-slate-800">Statistik Keaktifan Pengisian Survei Kelas</h2>
                    <p class="text-sm text-slate-500 mt-1">Visualisasi data siswa bimbingan berdasarkan status bulanan (Sudah Selesai & Belum Mengerjakan).</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('guru.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Chart Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-base font-bold text-slate-800">Status Pengerjaan Survei Kelas Bulan Ini</h3>
                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
            </div>
            <p class="text-xs text-slate-500 mb-6">Grafik rinci status pengerjaan siswa di kelas bimbingan Anda pada periode bulan berjalan.</p>
            
            <div class="relative h-80 w-full">
                <canvas id="statusSurveiChart"></canvas>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('statusSurveiChart').getContext('2d');

    // Gradien Warna untuk 'Sudah Selesai' (Hijau)
    const gradSudah = ctx.createLinearGradient(0, 0, 0, 300);
    gradSudah.addColorStop(0, '#34d399');
    gradSudah.addColorStop(1, '#059669');

    // Gradien Warna untuk 'Belum Mengerjakan' (Merah / Rose)
    const gradBelum = ctx.createLinearGradient(0, 0, 0, 300);
    gradBelum.addColorStop(0, '#fb7185');
    gradBelum.addColorStop(1, '#e11d48');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Sudah Selesai', 'Belum Mengerjakan'],
            datasets: [{
                label: 'Jumlah Siswa',
                data: [
                    {{ (int) $jumlahSudah }}, 
                    {{ (int) $jumlahBelum }}
                ],
                backgroundColor: [gradSudah, gradBelum],
                borderRadius: 10,
                barPercentage: 0.45,
                categoryPercentage: 0.6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { weight: '700', size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f8fafc' },
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        font: { weight: '600' }
                    }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endsection