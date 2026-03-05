@extends('layouts.app')

@section('title', 'Laporan Data Perbaikan')

@push('styles')
<style>
.page-header {
    margin-bottom: 24px;
}

.page-header h4 {
    font-size: 20px;
    font-weight: 700;
    color: #333;
    margin-bottom: 12px;
}

.info-alert {
    background: #e3f2fd;
    border: 1px solid #90caf9;
    border-radius: 6px;
    padding: 12px 16px;
    margin-bottom: 20px;
    color: #0d47a1;
    font-size: 13px;
}

.info-alert i {
    font-size: 16px;
    margin-right: 8px;
}

.filter-card {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}

.filter-card h5 {
    font-size: 14px;
    font-weight: 700;
    color: #333;
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.form-group {
    margin-bottom: 0;
}

.form-label {
    font-size: 12px;
    font-weight: 600;
    color: #555;
    margin-bottom: 6px;
    text-transform: uppercase;
}

.form-select {
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    font-size: 13px;
    transition: all 0.2s;
    background-color: white;
    height: auto;
}

.form-select:focus {
    outline: none;
    border-color: #8B1538;
    box-shadow: 0 0 0 2px rgba(139, 21, 56, 0.1);
}

.btn-action {
    padding: 8px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-tampilkan {
    background: linear-gradient(135deg, #8B1538 0%, #A91D3A 100%);
    color: white;
}

.btn-tampilkan:hover {
    background: linear-gradient(135deg, #6d1028 0%, #8B1538 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(139, 21, 56, 0.3);
}

.btn-reset {
    background: #6c757d;
    color: white;
}

.btn-reset:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

.btn-download {
    background: linear-gradient(135deg, #1565c0 0%, #1976d2 100%);
    color: white;
}

.btn-download:hover {
    background: linear-gradient(135deg, #0d47a1 0%, #1565c0 100%);
    transform: translateY(-1px);
}

.preview-section {
    margin-top: 20px;
    display: none;
}

.preview-section.show {
    display: block;
}

.preview-header {
    background: linear-gradient(135deg, #8B1538 0%, #A91D3A 100%);
    color: white;
    padding: 14px 20px;
    border-radius: 6px 6px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.preview-header h5 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
}

.preview-stats {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 12px;
    padding: 16px;
    background: #f8f9fa;
    border-left: 1px solid #dee2e6;
    border-right: 1px solid #dee2e6;
}

.stat-card {
    background: white;
    padding: 12px;
    border-radius: 6px;
    text-align: center;
    border: 1px solid #dee2e6;
}

.stat-card.total { border-left: 3px solid #1976d2; }
.stat-card.menunggu { border-left: 3px solid #f57f17; }
.stat-card.sedang { border-left: 3px solid #1565c0; }
.stat-card.selesai { border-left: 3px solid #2e7d32; }
.stat-card.biaya { border-left: 3px solid #8B1538; }

.stat-icon {
    font-size: 24px;
    margin-bottom: 6px;
}

.stat-card.total .stat-icon { color: #1976d2; }
.stat-card.menunggu .stat-icon { color: #f57f17; }
.stat-card.sedang .stat-icon { color: #1565c0; }
.stat-card.selesai .stat-icon { color: #2e7d32; }
.stat-card.biaya .stat-icon { color: #8B1538; }

.stat-label {
    font-size: 10px;
    color: #666;
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.stat-value {
    font-size: 20px;
    font-weight: 700;
    color: #333;
}

.preview-table-container {
    padding: 20px;
    max-height: 550px;
    overflow-y: auto;
    overflow-x: auto;
    background: white;
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 6px 6px;
}

.preview-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
    table-layout: fixed;
}

.preview-table thead th {
    background: linear-gradient(135deg, #8B1538 0%, #A91D3A 100%);
    color: white;
    padding: 10px 8px;
    text-align: left;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
    position: sticky;
    top: -1px;
    z-index: 100;
    vertical-align: middle;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.preview-table thead th::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 2px;
    background: rgba(0,0,0,0.2);
}

.preview-table thead th:first-child {
    border-radius: 6px 0 0 0;
}

.preview-table thead th:last-child {
    border-radius: 0 6px 0 0;
}

.preview-table tbody td {
    padding: 10px 8px;
    border-bottom: 1px solid #f0f0f0;
    color: #333;
    background: white;
    vertical-align: middle;
    word-wrap: break-word;
    overflow: hidden;
    text-overflow: ellipsis;
    position: relative;
    z-index: 1;
}

.preview-table tbody tr:hover td {
    background: rgba(139, 21, 56, 0.03);
    position: relative;
    z-index: 1;
}

.badge-preview {
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    display: inline-block;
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

.status-preview {
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    display: inline-block;
    white-space: nowrap;
}

.status-menunggu_perbaikan {
    background: #fff8e1;
    color: #f57f17;
    border: 1px solid #fff59d;
}

.status-sedang_diperbaiki {
    background: #e3f2fd;
    color: #1565c0;
    border: 1px solid #90caf9;
}

.status-selesai_diperbaiki {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}

.empty-preview {
    text-align: center;
    padding: 40px 20px;
    color: #999;
}

.empty-preview i {
    font-size: 3rem;
    opacity: 0.3;
    margin-bottom: 16px;
}

.loading-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    z-index: 9999;
    justify-content: center;
    align-items: center;
}

.loading-overlay.show {
    display: flex;
}

.loading-content {
    background: white;
    padding: 24px 40px;
    border-radius: 8px;
    text-align: center;
}

.loading-content .spinner-border {
    width: 2.5rem;
    height: 2.5rem;
    border-width: 3px;
}

.loading-content p {
    margin-top: 12px;
    font-size: 14px;
    font-weight: 600;
    color: #333;
}
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <h4>LAPORAN DATA PERBAIKAN</h4>
        <div class="info-alert">
            <i class="bi bi-info-circle-fill"></i>
            <strong>Informasi:</strong> Pilih filter kemudian klik "Tampilkan Data" untuk melihat laporan.
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="filter-card">
                <h5><i class="bi bi-funnel-fill"></i> Filter Laporan</h5>
                
                <form id="filterForm">
                    <div class="row g-3">
                        <!-- Unit Satuan -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Unit Satuan</label>
                                <select name="unit" class="form-select">
                                    <option value="all">-- Semua Unit --</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit }}">{{ $unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Kategori Roda -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Kategori Roda</label>
                                <select name="kategori_roda" class="form-select">
                                    <option value="all">-- Semua Kategori --</option>
                                    <option value="r2">R2 (Roda 2)</option>
                                    <option value="r4">R4 (Roda 4)</option>
                                    <option value="r6">R6 (Roda 6)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Status Perbaikan -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Status Perbaikan</label>
                                <select name="status" class="form-select">
                                    <option value="all">-- Semua Status --</option>
                                    <option value="menunggu">Menunggu Perbaikan</option>
                                    <option value="sedang">Sedang Diperbaiki</option>
                                    <option value="selesai">Selesai Diperbaiki</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tahun -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Tahun</label>
                                <select name="tahun" class="form-select">
                                    <option value="all">-- Semua Tahun --</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="button" onclick="tampilkanData()" class="btn-action btn-tampilkan">
                            <i class="bi bi-eye-fill"></i> Tampilkan Data
                        </button>
                        <button type="button" onclick="resetFilter()" class="btn-action btn-reset">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Preview Section -->
            <div class="preview-section" id="previewSection">
                <div class="preview-header">
                    <h5><i class="bi bi-file-earmark-text-fill"></i> Hasil Filter Data</h5>
                    <button onclick="downloadPDF()" class="btn-action btn-download">
                        <i class="bi bi-download"></i> Download PDF
                    </button>
                </div>

                <!-- Statistik -->
                <div class="preview-stats">
                    <div class="stat-card total">
                        <div class="stat-icon"><i class="bi bi-database-fill"></i></div>
                        <div class="stat-label">Total Data</div>
                        <div class="stat-value" id="statTotal">0</div>
                    </div>
                    <div class="stat-card menunggu">
                        <div class="stat-icon"><i class="bi bi-clock-fill"></i></div>
                        <div class="stat-label">Menunggu</div>
                        <div class="stat-value" id="statMenunggu">0</div>
                    </div>
                    <div class="stat-card sedang">
                        <div class="stat-icon"><i class="bi bi-tools"></i></div>
                        <div class="stat-label">Sedang</div>
                        <div class="stat-value" id="statSedang">0</div>
                    </div>
                    <div class="stat-card selesai">
                        <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                        <div class="stat-label">Selesai</div>
                        <div class="stat-value" id="statSelesai">0</div>
                    </div>
                    <div class="stat-card biaya">
                        <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                        <div class="stat-label">Total Biaya</div>
                        <div class="stat-value" id="statBiaya" style="font-size: 14px;">Rp 0</div>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="preview-table-container">
                    <div id="tableContent">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-content">
        <div class="spinner-border text-primary" role="status"></div>
        <p>Memuat data laporan...</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentData = [];

function tampilkanData() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    
    showLoading();
    
    // Build URL dengan filter yang benar
    let url = '/api/perbaikan/laporan?';
    
    if (formData.get('unit') !== 'all') {
        url += 'unit=' + formData.get('unit') + '&';
    }
    
    if (formData.get('kategori_roda') !== 'all') {
        url += 'kategori_roda=' + formData.get('kategori_roda') + '&';
    }
    
    if (formData.get('status') !== 'all') {
        url += 'status=' + formData.get('status') + '&';
    }
    
    if (formData.get('tahun') !== 'all') {
        url += 'tahun=' + formData.get('tahun') + '&';
    }
    
    console.log('Fetching:', url);
    
    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error('Server error: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Data loaded:', data);
            currentData = data;
            displayData(data);
            document.getElementById('previewSection').classList.add('show');
            hideLoading();
            
            // Scroll ke preview
            setTimeout(() => {
                document.getElementById('previewSection').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }, 100);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memuat data: ' + error.message);
            hideLoading();
        });
}

function displayData(perbaikan) {
    // Update Statistik
    const stats = {
        total: perbaikan.length,
        menunggu: perbaikan.filter(p => p.status_perbaikan === 'Menunggu Perbaikan').length,
        sedang: perbaikan.filter(p => p.status_perbaikan === 'Sedang Diperbaiki').length,
        selesai: perbaikan.filter(p => p.status_perbaikan === 'Selesai Diperbaiki').length,
        total_biaya: perbaikan.reduce((sum, p) => {
            if (p.biaya_aktual) {
                return sum + parseFloat(p.biaya_aktual);
            }
            return sum;
        }, 0)
    };

    document.getElementById('statTotal').textContent = stats.total;
    document.getElementById('statMenunggu').textContent = stats.menunggu;
    document.getElementById('statSedang').textContent = stats.sedang;
    document.getElementById('statSelesai').textContent = stats.selesai;
    document.getElementById('statBiaya').textContent = 'Rp ' + formatRupiah(stats.total_biaya);

    // Display Table
    const tableContent = document.getElementById('tableContent');
    
    if (perbaikan.length === 0) {
        tableContent.innerHTML = '<div class="empty-preview"><i class="bi bi-inbox"></i><p>Tidak ada data untuk filter yang dipilih</p></div>';
        return;
    }

    let html = '<table class="preview-table"><thead><tr>';
    html += '<th style="width: 4%;">NO</th>';
    html += '<th style="width: 10%;">UNIT</th>';
    html += '<th style="width: 11%;">NO POLISI</th>';
    html += '<th style="width: 7%;">RODA</th>';
    html += '<th style="width: 20%;">JENIS KERUSAKAN</th>';
    html += '<th style="width: 13%;">STATUS</th>';
    html += '<th style="width: 17%;">BENGKEL/TEKNISI</th>';
    html += '<th style="width: 9%;">TGL MASUK</th>';
    html += '<th style="width: 9%;">BIAYA</th>';
    html += '</tr></thead><tbody>';

    perbaikan.forEach((item, index) => {
        const statusClass = 'status-' + item.status_perbaikan.toLowerCase().replace(/ /g, '_');
        const biaya = item.biaya_aktual ? 'Rp ' + formatRupiah(item.biaya_aktual) : '-';

        html += '<tr>';
        html += '<td style="text-align: center; font-weight: 700;">' + (index + 1) + '</td>';
        html += '<td>' + (item.satuan_type || '-') + '</td>';
        html += '<td><strong>' + (item.no_polisi || '-') + '</strong></td>';
        html += '<td style="text-align: center;"><span class="badge-preview badge-' + item.kategori_roda.toLowerCase() + '">' + item.kategori_roda.toUpperCase() + '</span></td>';
        html += '<td style="white-space: normal;">' + (item.jenis_kerusakan || '-') + '</td>';
        html += '<td style="text-align: center;"><span class="status-preview ' + statusClass + '">' + item.status_perbaikan + '</span></td>';
        html += '<td style="white-space: normal;">' + (item.bengkel_teknisi || '-') + '</td>';
        html += '<td>' + item.tanggal_masuk + '</td>';
        html += '<td style="text-align: right;"><strong>' + biaya + '</strong></td>';
        html += '</tr>';
    });

    html += '</tbody></table>';
    tableContent.innerHTML = html;
}

function downloadPDF() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    
    showLoading();
    
    const downloadUrl = '/perbaikan/laporan/download?' + params.toString();
    window.location.href = downloadUrl;
    
    setTimeout(() => {
        hideLoading();
    }, 2000);
}

function resetFilter() {
    document.getElementById('filterForm').reset();
    document.getElementById('previewSection').classList.remove('show');
    currentData = [];
}

function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka);
}

function showLoading() {
    document.getElementById('loadingOverlay').classList.add('show');
}

function hideLoading() {
    document.getElementById('loadingOverlay').classList.remove('show');
}
</script>
@endpush