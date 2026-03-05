<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kendaraan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            padding: 15px;
            font-size: 9px;
            line-height: 1.4;
        }
        
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #8B1538;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        
        .kop-surat h1 {
            color: #8B1538;
            font-size: 16px;
            margin-bottom: 3px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .kop-surat h2 {
            color: #333;
            font-size: 14px;
            margin-bottom: 6px;
            font-weight: 600;
        }
        
        .kop-surat p {
            color: #666;
            font-size: 9px;
            margin: 2px 0;
        }
        
        .info-section {
            margin-bottom: 15px;
            background: #f9fafb;
            padding: 10px;
            border-left: 4px solid #8B1538;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        
        .info-label {
            font-weight: 700;
            color: #333;
            font-size: 9px;
        }
        
        .info-value {
            color: #666;
            font-size: 9px;
            text-decoration: none;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        
        th {
            background: #8B1538;
            color: white;
            padding: 8px 4px;
            text-align: left;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            border: 1px solid #6B0F2A;
        }
        
        td {
            padding: 6px 4px;
            border: 1px solid #ddd;
            font-size: 8px;
            color: #333;
        }
        
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        .text-center {
            text-align: center;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: 700;
            display: inline-block;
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
        
        .badge-bb {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        
        .badge-rr {
            background: #fff8e1;
            color: #f57f17;
            border: 1px solid #fff59d;
        }
        
        .badge-rb {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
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
            text-align: center;
            font-size: 8px;
            color: #999;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        
        .summary-table {
            width: 100%;
            margin-bottom: 15px;
        }
        
        .summary-table td {
            padding: 6px;
            border: 1px solid #ddd;
            font-size: 9px;
        }
        
        .summary-label {
            background: #f3f4f6;
            font-weight: 700;
            width: 40%;
        }
    </style>
</head>
<body>
    <!-- Kop Surat -->
    <div class="kop-surat">
        <h1>KEPOLISIAN NEGARA REPUBLIK INDONESIA<br>
            DAERAH JAWA BARAT<br>
            RESOR PANGANDARAN
        </h1>
        <h2>LAPORAN DATA KENDARAAN OPERASIONAL</h2>
        <p>Jl. Raya Cijulang No.69, Wonoharjo</p>
        <p>Kec. Pangandaran, Kab. Pangandaran, Jawa Barat 46396</p>
    </div>
    
    <!-- Info Section -->
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Tanggal Cetak:</span>
            <span class="info-value">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Waktu Cetak:</span>
            <span class="info-value">{{ \Carbon\Carbon::now()->format('H:i') }} WIB</span>
        </div>
        @if(request('satuan_type'))
        <div class="info-row">
            <span class="info-label">Unit Satuan:</span>
            <span class="info-value">{{ strtoupper(request('satuan_type')) }}</span>
        </div>
        @endif
        @if(request('kategori_roda'))
        <div class="info-row">
            <span class="info-label">Kategori Roda:</span>
            <span class="info-value">{{ strtoupper(request('kategori_roda')) }}</span>
        </div>
        @endif
        @if(request('kondisi'))
        <div class="info-row">
            <span class="info-label">Kondisi:</span>
            <span class="info-value">
                @if(request('kondisi') == 'BB') Baik
                @elseif(request('kondisi') == 'RR') Rusak Ringan
                @else Rusak Berat
                @endif
            </span>
        </div>
        @endif
    </div>
    
    <!-- Summary Table -->
    <table class="summary-table">
        <tr>
            <td class="summary-label">Total Kendaraan</td>
            <td><strong>{{ $vehicles->count() }} Unit</strong></td>
            <td class="summary-label">Kondisi Baik (BB)</td>
            <td><strong>{{ $vehicles->where('kondisi', 'BB')->count() }} Unit</strong></td>
        </tr>
        <tr>
            <td class="summary-label">Rusak Ringan (RR)</td>
            <td><strong>{{ $vehicles->where('kondisi', 'RR')->count() }} Unit</strong></td>
            <td class="summary-label">Rusak Berat (RB)</td>
            <td><strong>{{ $vehicles->where('kondisi', 'RB')->count() }} Unit</strong></td>
        </tr>
    </table>
    
    <!-- Main Table -->
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">No</th>
                <th style="width: 45px;">Satuan</th>
                <th class="text-center" style="width: 35px;">Roda</th>
                <th>Satfung</th>
                <th>Merek</th>
                <th>Type</th>
                <th class="text-center" style="width: 35px;">Thn</th>
                <th>No Polisi</th>
                <th>No Mesin</th>
                <th>No Rangka</th>
                <th>Warna</th>
                <th>B. Bakar</th>
                <th class="text-center" style="width: 35px;">Kond</th>
                <th style="width: 35px;">NUP</th>
                <th>Pengguna</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vehicles as $index => $vehicle)
            <tr>
                <td class="text-center"><strong>{{ $index + 1 }}</strong></td>
                <td><strong>{{ strtoupper($vehicle->satuan_type) }}</strong></td>
                <td class="text-center">
                    <span class="badge badge-{{ strtolower($vehicle->kategori_roda) }}">
                        {{ strtoupper($vehicle->kategori_roda) }}
                    </span>
                </td>
                <td>{{ $vehicle->satfung }}</td>
                <td><strong>{{ $vehicle->merek }}</strong></td>
                <td>{{ $vehicle->type }}</td>
                <td class="text-center">{{ $vehicle->tahun }}</td>
                <td><strong>{{ $vehicle->no_polisi }}</strong></td>
                <td>{{ $vehicle->no_mesin }}</td>
                <td>{{ $vehicle->no_rangka }}</td>
                <td>{{ $vehicle->warna }}</td>
                <td>{{ $vehicle->bahan_bakar }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ strtolower($vehicle->kondisi) }}">
                        {{ $vehicle->kondisi }}
                    </span>
                </td>
                <td class="text-center">{{ $vehicle->nup }}</td>
                <td>{{ $vehicle->nama_pengguna }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="15" class="text-center">Tidak ada data kendaraan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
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
        © {{ date('Y') }} Kepolisian Republik Indonesia
    </div>
</body>
</html>