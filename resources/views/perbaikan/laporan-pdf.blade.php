<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Perbaikan Kendaraan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #8B1538;
        }

        .header h1 {
            font-size: 16px;
            color: #8B1538;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
        }

        .header h2 {
            font-size: 14px;
            color: #8B1538;
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .header p {
            font-size: 9px;
            color: #666;
            margin-top: 2px;
        }

        .meta-info {
            background: #f8f9fa;
            padding: 10px 12px;
            margin-bottom: 15px;
            border-left: 4px solid #8B1538;
            font-size: 9px;
        }

        .meta-info p {
            margin: 2px 0;
            color: #555;
        }

        .meta-info strong {
            font-weight: 700;
            color: #333;
        }

        .filter-section {
            margin-bottom: 15px;
            padding: 10px 12px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }

        .filter-section table {
            width: 100%;
        }

        .filter-section td {
            padding: 3px 0;
            font-size: 9px;
        }

        .filter-section td:first-child {
            font-weight: 700;
            width: 100px;
            color: #555;
        }

        .stats-section {
            margin-bottom: 15px;
        }

        .stats-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }

        .stat-row {
            display: table-row;
        }

        .stat-box {
            display: table-cell;
            padding: 10px;
            text-align: center;
            border: 1px solid #dee2e6;
            background: #f8f9fa;
            width: 20%;
        }

        .stat-label {
            font-size: 8px;
            color: #666;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 14px;
            font-weight: 700;
            color: #333;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data-table thead th {
            background: #8B1538;
            color: white;
            padding: 8px 6px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: left;
            border: 1px solid #6d1028;
        }

        table.data-table tbody td {
            padding: 7px 6px;
            font-size: 8px;
            border: 1px solid #dee2e6;
            vertical-align: middle;
        }

        table.data-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-r2 {
            background: #e3f2fd;
            color: #1565c0;
            border: 1px solid #90caf9;
        }

        .badge-r4 {
            background: #f3e5f5;
            color: #6a1b9a;
            border: 1px solid #ce93d8;
        }

        .badge-r6 {
            background: #e0f2f1;
            color: #00695c;
            border: 1px solid #80cbc4;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: 700;
            white-space: nowrap;
            background: #f5f5f5;
            color: #333;
            border: 1px solid #ccc;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
        
        .signature-section {
            display: inline-block;
            text-align: center;
            margin-top: 10px;
        }

        .footer-text {
            clear: both;
            margin-top: 80px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 8px;
            color: #999;
        }

        .empty-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
            font-size: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>KEPOLISIAN NEGARA REPUBLIK INDONESIA</h1>
        <h1>DAERAH JAWA BARAT</h1>
        <h1>RESOR PANGANDARAN</h1>
        <h2>LAPORAN DATA PERBAIKAN KENDARAAN</h2>
        <p>Jl. Raya Cijulang No.69, Wonoharjo</p>
        <p>Kec. Pangandaran, Kab. Pangandaran, Jawa Barat 46396</p>
    </div>

    <!-- Meta Info -->
    <div class="meta-info">
        <p><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
        <p><strong>Waktu Cetak:</strong> {{ \Carbon\Carbon::now()->format('H:i') }} WIB</p>
    </div>

    <!-- Filter Info -->
    <div class="filter-section">
        <table>
            <tr>
                <td>Unit Satuan</td>
                <td>: {{ $filters['unit'] === 'all' ? 'Semua Unit' : $filters['unit'] }}</td>
            </tr>
            <tr>
                <td>Kategori Roda</td>
                <td>: 
                    @if($filters['kategori_roda'] === 'all')
                        Semua Kategori
                    @else
                        {{ strtoupper($filters['kategori_roda']) }}
                    @endif
                </td>
            </tr>
            <tr>
                <td>Status Perbaikan</td>
                <td>: 
                    @php
                        $statusLabel = [
                            'all' => 'Semua Status',
                            'menunggu' => 'Menunggu Perbaikan',
                            'sedang' => 'Sedang Diperbaiki',
                            'selesai' => 'Selesai Diperbaiki'
                        ];
                    @endphp
                    {{ $statusLabel[$filters['status']] ?? 'Semua Status' }}
                </td>
            </tr>
            <tr>
                <td>Tahun</td>
                <td>: {{ $filters['tahun'] === 'all' ? 'Semua Tahun' : $filters['tahun'] }}</td>
            </tr>
        </table>
    </div>

    <!-- Statistik -->
    <div class="stats-section">
        <div class="stats-grid">
            <div class="stat-row">
                <div class="stat-box">
                    <div class="stat-label">Total Data</div>
                    <div class="stat-value">{{ $stats['total'] }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Menunggu</div>
                    <div class="stat-value">{{ $stats['menunggu'] }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Sedang</div>
                    <div class="stat-value">{{ $stats['sedang'] }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Selesai</div>
                    <div class="stat-value">{{ $stats['selesai'] }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Total Biaya</div>
                    <div class="stat-value" style="font-size: 10px;">Rp {{ number_format($stats['total_biaya'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    @if($perbaikan->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 20px;" class="text-center">NO</th>
                    <th style="width: 60px;">SATUAN</th>
                    <th style="width: 40px;" class="text-center">RODA</th>
                    <th style="width: 55px;">NO POLISI</th>
                    <th>JENIS KERUSAKAN</th>
                    <th style="width: 70px;">STATUS</th>
                    <th style="width: 70px;">BENGKEL/TEKNISI</th>
                    <th style="width: 50px;">TGL MASUK</th>
                    <th style="width: 55px;" class="text-right">BIAYA</th>
                </tr>
            </thead>
            <tbody>
                @foreach($perbaikan as $index => $item)
                <tr>
                    <td class="text-center"><strong>{{ $index + 1 }}</strong></td>
                    <td><strong>{{ $item->vehicle->satuan_type ?? '-' }}</strong></td>
                    <td class="text-center">
                        <span class="badge badge-{{ strtolower($item->vehicle->kategori_roda ?? '') }}">
                            {{ strtoupper($item->vehicle->kategori_roda ?? '-') }}
                        </span>
                    </td>
                    <td><strong>{{ $item->vehicle->no_polisi ?? '-' }}</strong></td>
                    <td>{{ $item->jenis_kerusakan ?? '-' }}</td>
                    <td class="text-center">
                        <span class="status-badge">
                            {{ $item->status_perbaikan }}
                        </span>
                    </td>
                    <td>{{ $item->bengkel_teknisi ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d/m/Y') }}</td>
                    <td class="text-right">
                        @if($item->biaya_aktual)
                            <strong>{{ number_format($item->biaya_aktual, 0, ',', '.') }}</strong>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-data">
            <p>Tidak ada data untuk filter yang dipilih</p>
        </div>
    @endif

    <!-- Footer & Signature -->
    <div class="footer">
        <div class="signature-section">
            <p style="margin-bottom: 2px; font-size: 9px;">Pangandaran, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</p>
            <p style="margin-bottom: 50px; font-weight: 700; font-size: 10px;">KABAG LOG</p>
            <p style="margin-bottom: 0px;"><strong>WAHYU HIDAYAT, S.H.</strong></p>
            <div style="margin: 2px auto; border-top: 1px solid #000; width: 250px;"></div>
            <p style="margin-top: 2px; font-size: 8px;"><strong>AJUN KOMISARIS POLISI NRP 77050073</strong></p>
        </div>
    </div>

    <!-- Footer Text -->
    <div class="footer-text">
        Dokumen ini dicetak secara otomatis dari Sistem Pengelolaan Data Kendaraan<br>
        © 2024 Kepolisian Republik Indonesia
    </div>
</body>
</html>