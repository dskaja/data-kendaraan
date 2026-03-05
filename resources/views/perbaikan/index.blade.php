@extends('layouts.app')

@section('title', 'Data Perbaikan')

@push('styles')
<style>
.filter-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #e0e0e0;
}

.filter-title {
    font-size: 14px;
    font-weight: 700;
    color: #333;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.category-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.category-btn {
    padding: 10px 24px;
    border: 2px solid #ddd;
    background: white;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 14px;
    font-weight: 600;
    color: #666;
}

.category-btn:hover {
    border-color: #8B1538;
    color: #8B1538;
    transform: translateY(-2px);
}

.category-btn.active {
    background: #8B1538;
    color: white;
    border-color: #8B1538;
}

.search-box {
    position: relative;
    margin-bottom: 15px;
}

.search-input {
    width: 100%;
    padding: 12px 45px 12px 20px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
}

.search-input:focus {
    outline: none;
    border-color: #8B1538;
    box-shadow: 0 0 0 3px rgba(139, 21, 56, 0.1);
}

.search-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
    font-size: 18px;
}

.clear-search {
    position: absolute;
    right: 45px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    font-size: 18px;
    padding: 5px;
    display: none;
}

.clear-search:hover {
    color: #d32f2f;
}

.clear-search.show {
    display: block;
}

.info-box {
    padding: 12px 16px;
    background: white;
    border-left: 4px solid #8B1538;
    border-radius: 4px;
    font-size: 14px;
    color: #555;
}

.info-box strong {
    color: #8B1538;
    font-weight: 700;
}

.table-responsive {
    margin-top: 20px;
}

table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
}

thead th {
    background: linear-gradient(135deg, #8B1538 0%, #A91D3A 100%);
    color: #ffffff !important;
    padding: 14px 12px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
    border: none;
    position: sticky;
    top: 0;
    z-index: 10;
}

thead th:first-child {
    border-radius: 8px 0 0 0;
}

thead th:last-child {
    border-radius: 0 8px 0 0;
}

tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 13px;
    color: #333;
    background: white;
    vertical-align: middle;
}

tbody tr:hover td {
    background: rgba(139, 21, 56, 0.03);
}

tbody tr:last-child td:first-child {
    border-radius: 0 0 0 8px;
}

tbody tr:last-child td:last-child {
    border-radius: 0 0 8px 0;
}

.badge {
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 11px;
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

.status-badge {
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    display: inline-block;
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

/* TOMBOL AKSI DINAMIS */
.btn-action {
    padding: 6px 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 13px;
    margin: 2px;
    background: white;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
}

.btn-action i {
    font-size: 14px;
}

/* Tombol Next/Arrow (Proses & Selesai) */
.btn-next {
    background: linear-gradient(135deg, #8B1538 0%, #A91D3A 100%);
    color: white;
    border-color: #8B1538;
}

.btn-next:hover {
    background: linear-gradient(135deg, #6d1028 0%, #8B1538 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(139, 21, 56, 0.3);
}

/* Tombol View */
.btn-view {
    color: #555;
    border-color: #ddd;
}

.btn-view:hover {
    background: #555;
    color: white;
    border-color: #555;
}

/* Tombol Delete */
.btn-delete {
    color: #d32f2f;
    border-color: #ef9a9a;
}

.btn-delete:hover {
    background: #d32f2f;
    color: white;
    border-color: #d32f2f;
}

.action-group {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}

.empty-state i {
    font-size: 4rem;
    opacity: 0.3;
    margin-bottom: 20px;
}

.empty-state p {
    font-size: 16px;
    margin: 0;
}

/* Info Alert */
.alert-info-custom {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border: 2px solid #90caf9;
    border-radius: 8px;
    padding: 15px 20px;
    margin-bottom: 20px;
    color: #0d47a1;
}

.alert-info-custom i {
    font-size: 1.2rem;
    margin-right: 10px;
}

/* Tombol Laporan - Hijau seperti Laporan Kendaraan */
.btn-laporan {
    padding: 10px 24px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    box-shadow: 0 2px 4px rgba(40, 167, 69, 0.2);
}

.btn-laporan:hover {
    background: #218838;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
}

.btn-laporan i {
    font-size: 15px;
}
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 fw-bold">DATA PERBAIKAN KENDARAAN</h4>
            <a href="{{ route('perbaikan.laporan') }}" class="btn-laporan">
                <i class="bi bi-file-earmark-text-fill"></i> Laporan Perbaikan
            </a>
        </div>
        <div class="alert-info-custom">
            <i class="bi bi-info-circle-fill"></i>
            <strong>Informasi:</strong> Data perbaikan otomatis ditambahkan ketika kondisi kendaraan diubah menjadi <strong>Rusak Ringan (RR)</strong> di menu Data Kendaraan.
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Filter Status Perbaikan -->
            <div class="filter-section">
                <div class="filter-title">
                    <i class="bi bi-gear-fill"></i> FILTER STATUS PERBAIKAN
                </div>
                <div class="category-buttons">
                    <button class="category-btn" data-status="menunggu">
                        <i class="bi bi-clock"></i> Menunggu Perbaikan
                    </button>
                    <button class="category-btn" data-status="sedang">
                        <i class="bi bi-tools"></i> Sedang Diperbaiki
                    </button>
                    <button class="category-btn" data-status="selesai">
                        <i class="bi bi-check-circle"></i> Selesai Diperbaiki
                    </button>
                    <button class="category-btn active" data-status="all">
                        <i class="bi bi-grid-3x3-gap-fill"></i> Semua
                    </button>
                </div>
                
                <!-- SEARCH BOX -->
                <div class="search-box">
                    <input type="text" 
                           id="searchInput" 
                           class="search-input" 
                           placeholder="Cari berdasarkan No Polisi, Jenis Kerusakan, Bengkel/Teknisi...">
                    <button class="clear-search" id="clearSearch">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                    <i class="bi bi-search search-icon"></i>
                </div>
                
                <div class="info-box">
                    <i class="bi bi-info-circle-fill"></i> 
                    Menampilkan <strong id="perbaikanCount">0</strong> data perbaikan
                    <span id="searchInfo" style="display: none;"> | Hasil pencarian: <strong id="searchTerm"></strong></span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">NO</th>
                            <th>NO POLISI</th>
                            <th style="width: 120px; text-align: center;">KATEGORI RODA</th>
                            <th>JENIS KERUSAKAN</th>
                            <th style="width: 150px; text-align: center;">STATUS</th>
                            <th>TGL MASUK</th>
                            <th style="width: 200px; text-align: center;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="perbaikanTableBody">
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Form Delete Hidden (untuk submit) -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script src="{{ asset('js/custom-modal.js') }}"></script>
<script>
let currentStatus = 'all';
let searchQuery = '';
let searchTimeout = null;
let currentDeleteId = null;

document.addEventListener('DOMContentLoaded', function() {
    restoreFilters();
    loadPerbaikan();
    
    // Event listener untuk filter status
    document.querySelectorAll('[data-status]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('[data-status]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            currentStatus = this.dataset.status;
            saveFilters();
            loadPerbaikan();
        });
    });
    
    // Event listener untuk search
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    
    searchInput.addEventListener('input', function() {
        const value = this.value.trim();
        
        if (value) {
            clearSearch.classList.add('show');
        } else {
            clearSearch.classList.remove('show');
        }
        
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            searchQuery = value;
            saveFilters();
            loadPerbaikan();
        }, 500);
    });
    
    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        searchQuery = '';
        this.classList.remove('show');
        saveFilters();
        loadPerbaikan();
    });
});

function saveFilters() {
    localStorage.setItem('perbaikanFilters', JSON.stringify({
        status: currentStatus,
        search: searchQuery
    }));
}

function restoreFilters() {
    const saved = localStorage.getItem('perbaikanFilters');
    
    if (saved) {
        const filters = JSON.parse(saved);
        
        currentStatus = filters.status || 'all';
        document.querySelectorAll('[data-status]').forEach(b => b.classList.remove('active'));
        const statusBtn = document.querySelector('[data-status="' + currentStatus + '"]');
        if (statusBtn) statusBtn.classList.add('active');
        
        searchQuery = filters.search || '';
        if (searchQuery) {
            document.getElementById('searchInput').value = searchQuery;
            document.getElementById('clearSearch').classList.add('show');
        }
    }
}

function loadPerbaikan() {
    const tableBody = document.getElementById('perbaikanTableBody');
    const searchInfo = document.getElementById('searchInfo');
    const searchTerm = document.getElementById('searchTerm');
    
    tableBody.innerHTML = '<tr><td colspan="7" class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>';
    
    let url = '/api/perbaikan?';
    
    if (currentStatus !== 'all') {
        url += 'status=' + currentStatus + '&';
    }
    
    if (searchQuery) {
        url += 'search=' + encodeURIComponent(searchQuery);
        searchInfo.style.display = 'inline';
        searchTerm.textContent = '"' + searchQuery + '"';
    } else {
        searchInfo.style.display = 'none';
    }
    
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 15000);
    
    fetch(url, { signal: controller.signal })
        .then(response => {
            clearTimeout(timeoutId);
            if (!response.ok) {
                throw new Error('Server error: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Data loaded:', data);
            displayPerbaikan(data);
        })
        .catch(error => {
            clearTimeout(timeoutId);
            console.error('Error:', error);
            
            if (error.name === 'AbortError') {
                showError('Request timeout - Server tidak merespon');
            } else {
                showError('Terjadi kesalahan: ' + error.message);
            }
        });
}

function displayPerbaikan(perbaikan) {
    const tableBody = document.getElementById('perbaikanTableBody');
    
    if (perbaikan.length === 0) {
        displayEmptyState();
        return;
    }
    
    let html = '';
    perbaikan.forEach((item, index) => {
        const kategoriClass = 'badge-' + item.kategori_roda.toLowerCase();
        const statusSlug = item.status_perbaikan.toLowerCase().replace(/ /g, '_');
        const statusClass = 'status-' + statusSlug;
        
        let actionButtons = '';
        
        if (item.status_perbaikan === 'Menunggu Perbaikan') {
            actionButtons = '<a href="/perbaikan/' + item.id + '/proses" class="btn-action btn-next" title="Proses Perbaikan"><i class="bi bi-arrow-right-circle"></i></a>' +
                          '<a href="/perbaikan/' + item.id + '" class="btn-action btn-view" title="Lihat Detail"><i class="bi bi-eye"></i></a>' +
                          '<button onclick="confirmDeletePerbaikan(' + item.id + ', `' + item.no_polisi + '`, `' + item.jenis_kerusakan.replace(/`/g, '') + '`, `' + item.status_perbaikan + '`)" class="btn-action btn-delete" title="Hapus Data"><i class="bi bi-trash"></i></button>';
        } else if (item.status_perbaikan === 'Sedang Diperbaiki') {
            actionButtons = '<a href="/perbaikan/' + item.id + '/selesai" class="btn-action btn-next" title="Tandai Selesai"><i class="bi bi-arrow-right-circle"></i></a>' +
                          '<a href="/perbaikan/' + item.id + '" class="btn-action btn-view" title="Lihat Detail"><i class="bi bi-eye"></i></a>' +
                          '<button onclick="confirmDeletePerbaikan(' + item.id + ', `' + item.no_polisi + '`, `' + item.jenis_kerusakan.replace(/`/g, '') + '`, `' + item.status_perbaikan + '`)" class="btn-action btn-delete" title="Hapus Data"><i class="bi bi-trash"></i></button>';
        } else {
            actionButtons = '<a href="/perbaikan/' + item.id + '" class="btn-action btn-view" title="Lihat Detail"><i class="bi bi-eye"></i></a>' +
                          '<button onclick="confirmDeletePerbaikan(' + item.id + ', `' + item.no_polisi + '`, `' + item.jenis_kerusakan.replace(/`/g, '') + '`, `' + item.status_perbaikan + '`)" class="btn-action btn-delete" title="Hapus Data"><i class="bi bi-trash"></i></button>';
        }
        
        // Tampilkan kategori roda dalam KAPITAL
        const kategoriDisplay = item.kategori_roda ? item.kategori_roda.toUpperCase() : '-';
        
        html += '<tr>' +
                '<td style="text-align: center; font-weight: 700;">' + (index + 1) + '</td>' +
                '<td><strong>' + (item.no_polisi || '-') + '</strong></td>' +
                '<td style="text-align: center;"><span class="badge ' + kategoriClass + '">' + kategoriDisplay + '</span></td>' +
                '<td>' + item.jenis_kerusakan + '</td>' +
                '<td style="text-align: center;"><span class="status-badge ' + statusClass + '">' + item.status_perbaikan + '</span></td>' +
                '<td>' + item.tanggal_masuk + '</td>' +
                '<td><div class="action-group">' + actionButtons + '</div></td>' +
                '</tr>';
    });
    
    tableBody.innerHTML = html;
    updateCount(perbaikan.length);
}

function displayEmptyState() {
    const tableBody = document.getElementById('perbaikanTableBody');
    const message = searchQuery 
        ? 'Tidak ditemukan data untuk pencarian "' + searchQuery + '"'
        : 'Tidak ada data perbaikan. Data akan otomatis muncul ketika ada kendaraan dengan kondisi Rusak Ringan.';
    
    const clearBtn = searchQuery ? '<button onclick="clearSearchFromEmpty()" class="btn btn-sm btn-primary mt-3"><i class="bi bi-x-circle"></i> Hapus Pencarian</button>' : '';
        
    tableBody.innerHTML = '<tr><td colspan="7"><div class="empty-state"><i class="bi bi-wrench"></i><p>' + message + '</p>' + clearBtn + '</div></td></tr>';
    updateCount(0);
}

function updateCount(count) {
    document.getElementById('perbaikanCount').textContent = count;
}

function showError(message) {
    const tableBody = document.getElementById('perbaikanTableBody');
    tableBody.innerHTML = '<tr><td colspan="7"><div class="empty-state text-danger"><i class="bi bi-exclamation-triangle"></i><p>' + message + '</p><button onclick="loadPerbaikan()" class="btn btn-sm btn-primary mt-3"><i class="bi bi-arrow-clockwise"></i> Coba Lagi</button></div></td></tr>';
}

function clearSearchFromEmpty() {
    document.getElementById('searchInput').value = '';
    document.getElementById('clearSearch').classList.remove('show');
    searchQuery = '';
    saveFilters();
    loadPerbaikan();
}

function confirmDeletePerbaikan(id, noPolisi, jenisKerusakan, status) {
    let title = '⚠️ Konfirmasi Hapus Data Perbaikan';
    let message = 'Apakah Anda yakin ingin menghapus data perbaikan ini? ';
    let details = {
        'No Polisi': noPolisi,
        'Jenis Kerusakan': jenisKerusakan,
        'Status': status
    };
    
    // Customize pesan berdasarkan status
    if (status === 'Menunggu Perbaikan') {
        message += 'Data yang belum diproses akan dihapus permanen dan tidak dapat dikembalikan.';
    } else if (status === 'Sedang Diperbaiki') {
        message += 'Proses perbaikan yang sedang berlangsung akan dihapus secara permanen.';
    } else if (status === 'Selesai Diperbaiki') {
        message += 'Data perbaikan yang sudah selesai ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.';
    }
    
    showModal({
        title: title,
        message: message,
        details: details,
        confirmText: '🗑️ Ya, Hapus Data',
        cancelText: '✖ Batal',
        type: 'danger',
        onConfirm: function() {
            deletePerbaikan(id);
        }
    });
}

function deletePerbaikan(id) {
    const form = document.getElementById('deleteForm');
    form.action = '/perbaikan/' + id;
    form.submit();
}
</script>
@endpush