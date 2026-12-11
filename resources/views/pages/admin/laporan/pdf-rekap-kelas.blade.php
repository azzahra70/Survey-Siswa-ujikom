<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Survei - {{ $kelas->nama_kelas }} ({{ $tahun }})</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            font-size: 11px; 
            color: #1e293b; 
            margin: 0; 
            padding: 40px; 
            background-color: #f8fafc;
        }
        .page-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            max-width: 1000px;
            margin: 0 auto;
        }
        .no-print {
            margin-bottom: 30px;
            text-align: right;
        }
        .btn-print {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transition: all 0.2s ease;
        }
        .btn-print:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }
        .header { 
            margin-bottom: 25px; 
            border-bottom: 2px solid #f1f5f9; 
            padding-bottom: 20px; 
        }
        .header-title {
            font-size: 18px; 
            font-weight: 800;
            color: #0f172a; 
            margin: 0 0 10px 0; 
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .meta-grid {
            display: table;
            width: 100%;
            margin-top: 10px;
        }
        .meta-item {
            display: table-cell;
            font-size: 12px;
            color: #475569;
        }
        .meta-item strong {
            color: #1e293b;
        }
        table { 
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0;
            margin-top: 15px; 
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        th, td { 
            padding: 9px 10px; 
            text-align: center; 
        }
        th { 
            background-color: #f1f5f9; 
            color: #334155;
            font-weight: 700; 
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
        }
        th:last-child, td:last-child {
            border-right: none;
        }
        td {
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #f1f5f9;
            font-size: 11px;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        tbody tr:hover {
            background-color: #f8fafc;
        }
        td:nth-child(2) { 
            text-align: left; 
        }
        .nama-siswa {
            font-weight: 700;
            color: #1e293b;
        }
        .nisn-siswa {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
            font-family: monospace;
        }
        .status-hadir {
            color: #059669;
            font-weight: bold;
            font-size: 13px;
        }
        .status-kosong {
            color: #cbd5e1;
        }
        .badge-total {
            background-color: #e0e7ff;
            color: #3730a3;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 700;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; background-color: #ffffff; }
            .page-container { box-shadow: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="page-container">
    <!-- Tombol Cetak / Unduh PDF -->
    <div class="no-print">
        <button onclick="window.print()" class="btn-print">
            🖨️ Cetak / Unduh Dokumen PDF
        </button>
    </div>

    <div class="header">
        <div class="header-title">Rekapitulasi Keaktifan Survei Siswa</div>
        <div class="meta-grid">
            <div class="meta-item">
                <strong>Kelas:</strong> {{ $kelas->nama_kelas }} ({{ $kelas->tahun_ajaran }})<br>
                <strong>Tahun Laporan:</strong> {{ $tahun }}
            </div>
            <div class="meta-item" style="text-align: right;">
                <strong>Target Survei:</strong> {{ $surveiAktif->judul ?? '-' }}<br>
                <strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 45px;">No</th>
                <th style="text-align: left;">Nama Siswa & NISN</th>
                @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] as $bln)
                    <th style="width: 32px;">{{ $bln }}</th>
                @endforeach
                <th style="width: 60px;">Akumulasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $index => $siswa)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="nama-siswa">{{ $siswa->user->name ?? '-' }}</div>
                        <div class="nisn-siswa">NISN: {{ $siswa->nisn ?? '-' }}</div>
                    </td>
                    @for($m = 1; $m <= 12; $m++)
                        <td>
                            @if(in_array($m, $siswa->bulan_selesai))
                                <span class="status-hadir" title="Sudah Mengisi">✓</span>
                            @else
                                <span class="status-kosong">&middot;</span>
                            @endif
                        </td>
                    @endfor
                    <td>
                        <span class="badge-total">{{ $siswa->total_pengerjaan }}x</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="15" style="text-align: center; padding: 30px; color: #64748b;">
                        Tidak ada data siswa aktif pada kelas ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>