@extends('layouts.app')

@section('title', 'Laporan Kendaraan')

@push('styles')
<style>
.filter-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: 1px solid #e5e7eb;
}

.filter-title {
    font-size: 14px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #8B1538;
    padding-bottom: 8px;
}

.filter-row {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: end;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-label {
    font-size: 12px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
    display: block;
}

.filter-select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s;
    background: white;
    color: #374151;
}

.filter-select:focus {
    outline: none;
    border-color: #8B1538;
    box-shadow: 0 0 0 3px rgba(139, 21, 56, 0.1);
}

.btn-filter {
    padding: 10px 24px;
    background: #8B1538;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-filter:hover {
    background: #6B0F2A;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(139, 21, 56, 0.25);
}

.btn-reset {
    padding: 10px 24px;
    background: white;
    color: #374151;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-reset:hover {
    background: #f9fafb;
    border-color: #9ca3af;
    color: #1f2937;
}

.action-buttons {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.btn-pdf {
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    border: 1px solid;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-preview {
    background: white;
    color: #1976d2;
    border-color: #1976d2;
}

.btn-preview:hover {
    background: #1976d2;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(25, 118, 210, 0.25);
}

.btn-download {
    background: white;
    color: #2e7d32;
    border-color: #2e7d32;
}

.btn-download:hover {
    background: #2e7d32;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(46, 125, 50, 0.25);
}

.info-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #8B1538;
    padding: 20px;
    border-radius: 6px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #f9fafb;
    border-radius: 6px;
}

.info-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 20px;
}

.info-icon.total {
    background: #dbeafe;
    color: #1e40af;
}

.info-icon.baik {
    background: #dcfce7;
    color: #15803d;
}

.info-icon.ringan {
    background: #fef3c7;
    color: #b45309;
}

.info-icon.berat {
    background: #fee2e2;
    color: #b91c1c;
}

.info-content {
    flex: 1;
}

.info-label {
    font-size: 11px;
    color: #6b7280;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
    line-height: 1;
    margin-top: 4px;
}

.table-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    border: 1px solid #e5e7eb;
}

.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
}

thead th {
    background: #f9fafb;
    color: #374151;
    padding: 12px 10px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 2px solid #8B1538;
    border-top: 1px solid #e5e7eb;
}

thead th:first-child {
    border-left: 1px solid #e5e7eb;
}

thead th:last-child {
    border-right: 1px solid #e5e7eb;
}

tbody td {
    padding: 12px 10px;
    border: 1px solid #e5e7eb;
    font-size: 12px;
    color: #374151;
    background: white;
}

tbody tr:nth-child(even) td {
    background: #f9fafb;
}

tbody tr:hover td {
    background: #f3f4f6;
}

.badge {
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    display: inline-block;
    letter-spacing: 0.3px;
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

.kondisi-badge {
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    display: inline-block;
    letter-spacing: 0.3px;
}

.kondisi-bb {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #86efac;
}

.kondisi-rr {
    background: #fef3c7;
    color: #b45309;
    border: 1px solid #fde68a;
}

.kondisi-rb {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fca5a5;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #9ca3af;
}

.empty-state i {
    font-size: 4rem;
    opacity: 0.3;
    margin-bottom: 20px;
}

@media (max-width: 768px) {
    .filter-row {
        flex-direction: column;
    }
    
    .filter-group {
        width: 100%;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-pdf {
        width: 100%;
        justify-content: center;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold" style="color: #1f2937;">LAPORAN DATA KENDARAAN</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Card -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="bi bi-funnel-fill"></i> FILTER LAPORAN
        </div>
        <form id="filterForm" method="GET" action="{{ route('laporan.kendaraan') }}">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Unit Satuan</label>
                    <select name="satuan_type" id="satuanType" class="filter-select">
                        <option value="">-- Semua Unit --</option>
                        <option value="polres" {{ request('satuan_type') == 'polres' ? 'selected' : '' }}>POLRES</option>
                        <option value="polsek" {{ request('satuan_type') == 'polsek' ? 'selected' : '' }}>POLSEK</option>
                        <option value="pinjam_pakai" {{ request('satuan_type') == 'pinjam_pakai' ? 'selected' : '' }}>PINJAM PAKAI</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Kategori Roda</label>
                    <select name="kategori_roda" id="kategoriRoda" class="filter-select">
                        <option value="">-- Semua Kategori --</option>
                        <option value="r2" {{ request('kategori_roda') == 'r2' ? 'selected' : '' }}>R2 (Roda 2)</option>
                        <option value="r4" {{ request('kategori_roda') == 'r4' ? 'selected' : '' }}>R4 (Roda 4)</option>
                        <option value="r6" {{ request('kategori_roda') == 'r6' ? 'selected' : '' }} id="optionR6">R6 (Roda 6)</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Kondisi</label>
                    <select name="kondisi" class="filter-select">
                        <option value="">-- Semua Kondisi --</option>
                        <option value="BB" {{ request('kondisi') == 'BB' ? 'selected' : '' }}>BB (Baik)</option>
                        <option value="RR" {{ request('kondisi') == 'RR' ? 'selected' : '' }}>RR (Rusak Ringan)</option>
                        <option value="RB" {{ request('kondisi') == 'RB' ? 'selected' : '' }}>RB (Rusak Berat)</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Tahun</label>
                    <select name="tahun" class="filter-select">
                        <option value="">-- Semua Tahun --</option>
                        @foreach($tahun as $t)
                            <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-filter">
                        <i class="bi bi-search"></i> Tampilkan
                    </button>
                    <a href="{{ route('laporan.kendaraan') }}" class="btn-reset">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="info-card">
        <div class="info-grid">
            <div class="info-item">
                <div class="info-icon total">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Total Kendaraan</div>
                    <div class="info-value">{{ $vehicles->count() }}</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon baik">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Kondisi Baik</div>
                    <div class="info-value">{{ $vehicles->where('kondisi', 'BB')->count() }}</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon ringan">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Rusak Ringan</div>
                    <div class="info-value">{{ $vehicles->where('kondisi', 'RR')->count() }}</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon berat">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Rusak Berat</div>
                    <div class="info-value">{{ $vehicles->where('kondisi', 'RB')->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('laporan.kendaraan.preview.pdf', request()->query()) }}" 
           target="_blank" 
           class="btn-pdf btn-preview">
            <i class="bi bi-eye"></i> Preview PDF
        </a>
        <a href="{{ route('laporan.kendaraan.export.pdf', request()->query()) }}" 
           class="btn-pdf btn-download">
            <i class="bi bi-download"></i> Download PDF
        </a>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="table-responsive">
            @if($vehicles->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">NO</th>
                            <th>SATUAN</th>
                            <th style="text-align: center; width: 80px;">RODA</th>
                            <th>SATFUNG</th>
                            <th>MEREK</th>
                            <th>TYPE</th>
                            <th style="width: 60px; text-align: center;">TAHUN</th>
                            <th>NO POLISI</th>
                            <th>NO MESIN</th>
                            <th>NO RANGKA</th>
                            <th>WARNA</th>
                            <th>BAHAN BAKAR</th>
                            <th style="text-align: center; width: 80px;">KONDISI</th>
                            <th>NUP</th>
                            <th>PENGGUNA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicles as $index => $vehicle)
                        <tr>
                            <td style="text-align: center; font-weight: 700;">{{ $index + 1 }}</td>
                            <td><strong>{{ strtoupper($vehicle->satuan_type) }}</strong></td>
                            <td style="text-align: center;">
                                <span class="badge badge-{{ strtolower($vehicle->kategori_roda) }}">
                                    {{ strtoupper($vehicle->kategori_roda) }}
                                </span>
                            </td>
                            <td>{{ $vehicle->satfung }}</td>
                            <td><strong>{{ $vehicle->merek }}</strong></td>
                            <td>{{ $vehicle->type }}</td>
                            <td style="text-align: center;">{{ $vehicle->tahun }}</td>
                            <td><strong>{{ $vehicle->no_polisi }}</strong></td>
                            <td>{{ $vehicle->no_mesin }}</td>
                            <td>{{ $vehicle->no_rangka }}</td>
                            <td>{{ $vehicle->warna }}</td>
                            <td>{{ $vehicle->bahan_bakar }}</td>
                            <td style="text-align: center;">
                                <span class="kondisi-badge kondisi-{{ strtolower($vehicle->kondisi) }}">
                                    {{ $vehicle->kondisi }}
                                </span>
                            </td>
                            <td>{{ $vehicle->nup }}</td>
                            <td>{{ $vehicle->nama_pengguna }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Tidak ada data kendaraan sesuai filter yang dipilih</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Handle R6 visibility based on unit selection
document.addEventListener('DOMContentLoaded', function() {
    const satuanType = document.getElementById('satuanType');
    const kategoriRoda = document.getElementById('kategoriRoda');
    const optionR6 = document.getElementById('optionR6');
    
    function toggleR6() {
        if (satuanType.value === 'polsek') {
            // Hide R6 for POLSEK
            optionR6.style.display = 'none';
            if (kategoriRoda.value === 'r6') {
                kategoriRoda.value = '';
            }
        } else {
            // Show R6 for POLRES, PINJAM PAKAI, or all
            optionR6.style.display = 'block';
        }
    }
    
    satuanType.addEventListener('change', toggleR6);
    toggleR6(); // Run on page load
});
</script>
@endpush