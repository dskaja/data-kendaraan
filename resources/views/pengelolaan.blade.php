@extends('layouts.app')

@section('title', 'Data Kendaraan')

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

.category-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none;
}

.category-btn:disabled:hover {
    border-color: #ddd;
    color: #666;
}

/* Search Box Styling */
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

.kondisi-badge {
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    display: inline-block;
}

.kondisi-bb {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}

.kondisi-rr {
    background: #fff8e1;
    color: #f57f17;
    border: 1px solid #fff59d;
}

.kondisi-rb {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ef9a9a;
}

.btn-action {
    padding: 8px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 16px;
    margin: 2px;
    background: white;
    color: #555;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-action i {
    font-size: 16px;
}

.btn-view:hover {
    background: #555;
    color: white;
    border-color: #555;
}

.btn-edit:hover {
    background: #1976d2;
    color: white;
    border-color: #1976d2;
}

.btn-delete:hover {
    background: #d32f2f;
    color: white;
    border-color: #d32f2f;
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

/* Highlight search results */
.highlight {
    background-color: #fff59d;
    padding: 2px 4px;
    border-radius: 2px;
    font-weight: 600;
}
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold" id="pageTitle">DATA KENDARAAN POLRES</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.kendaraan') }}" class="btn btn-success">
                <i class="bi bi-file-earmark-text"></i> Laporan Kendaraan
            </a>
            <a href="{{ route('pengelolaan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Kendaraan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Dropdown Unit Satuan -->
            <div class="filter-section mb-3">
                <div class="filter-title">
                    <i class="bi bi-building"></i> PILIH UNIT SATUAN
                </div>
                <div class="category-buttons">
                    <button class="category-btn active" data-unit="polres" id="btnPolres">
                        <i class="bi bi-shield-fill"></i> POLRES
                    </button>
                    <button class="category-btn" data-unit="polsek" id="btnPolsek">
                        <i class="bi bi-shield"></i> POLSEK
                    </button>
                    <button class="category-btn" data-unit="pinjam_pakai" id="btnPinjamPakai">
                        <i class="bi bi-arrow-left-right"></i> PINJAM PAKAI
                    </button>
                </div>
            </div>

            <!-- Filter Kategori Roda -->
            <div class="filter-section">
                <div class="filter-title">
                    <i class="bi bi-funnel-fill"></i> PILIH KATEGORI RODA
                </div>
                <div class="category-buttons">
                    <button class="category-btn" data-filter="r2" id="btnR2">
                        <i class="bi bi-bicycle"></i> R2
                    </button>
                    <button class="category-btn" data-filter="r4" id="btnR4">
                        <i class="bi bi-car-front"></i> R4
                    </button>
                    <button class="category-btn" data-filter="r6" id="btnR6">
                        <i class="bi bi-truck"></i> R6
                    </button>
                    <button class="category-btn active" data-filter="all" id="btnAll">
                        <i class="bi bi-grid-3x3-gap-fill"></i> Semua
                    </button>
                </div>
                
                <!-- SEARCH BOX -->
                <div class="search-box">
                    <input type="text" 
                           id="searchInput" 
                           class="search-input" 
                           placeholder="Cari berdasarkan Satfung, Merek, Type, No Polisi, Pengguna, Tahun, Warna...">
                    <button class="clear-search" id="clearSearch">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                    <i class="bi bi-search search-icon"></i>
                </div>
                
                <div class="info-box">
                    <i class="bi bi-info-circle-fill"></i> 
                    Menampilkan <strong id="vehicleCount">0</strong> kendaraan
                    <span id="searchInfo" style="display: none;"> | Hasil pencarian: <strong id="searchTerm"></strong></span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">NO</th>
                            <th>SATFUNG</th>
                            <th style="width: 120px; text-align: center;">KATEGORI</th>
                            <th>MEREK</th>
                            <th>TYPE</th>
                            <th>NO POLISI</th>
                            <th style="width: 120px; text-align: center;">KONDISI</th>
                            <th>PENGGUNA</th>
                            <th style="width: 200px; text-align: center;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="vehicleTableBody">
                        <tr>
                            <td colspan="9" class="text-center">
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
@endsection


@push('scripts')
<script>
let currentFilter = 'all';
let currentUnit = 'polres';
let searchQuery = '';
let searchTimeout = null;

// Load data saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    // RESTORE filter dari localStorage
    restoreFilters();
    
    loadVehicles();
    
    // Event listener untuk tombol unit (Polres/Polsek/Pinjam Pakai)
    document.querySelectorAll('[data-unit]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('[data-unit]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            currentUnit = this.dataset.unit;
            
            // Simpan ke localStorage
            saveFilters();
            
            const pageTitle = document.getElementById('pageTitle');
            const unitText = currentUnit.replace(/_/g, ' ').toUpperCase();
            pageTitle.textContent = 'DATA KENDARAAN ' + unitText;
            
            currentFilter = 'all';
            document.querySelectorAll('[data-filter]').forEach(b => b.classList.remove('active'));
            document.getElementById('btnAll').classList.add('active');
            
            toggleR6Button();
            loadVehicles();
        });
    });
    
    // Event listener untuk filter kategori roda
    document.querySelectorAll('[data-filter]').forEach(btn => {
        btn.addEventListener('click', function() {
            if (this.disabled) return;
            
            document.querySelectorAll('[data-filter]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            currentFilter = this.dataset.filter;
            
            // Simpan ke localStorage
            saveFilters();
            
            loadVehicles();
        });
    });
    
    // Event listener untuk search input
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
            loadVehicles();
        }, 500);
    });
    
    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        searchQuery = '';
        this.classList.remove('show');
        saveFilters();
        loadVehicles();
    });
    
    toggleR6Button();
});

// FUNGSI SIMPAN FILTER KE LOCALSTORAGE
function saveFilters() {
    localStorage.setItem('vehicleFilters', JSON.stringify({
        unit: currentUnit,
        filter: currentFilter,
        search: searchQuery
    }));
}

// FUNGSI RESTORE FILTER DARI LOCALSTORAGE
function restoreFilters() {
    const saved = localStorage.getItem('vehicleFilters');
    
    if (saved) {
        const filters = JSON.parse(saved);
        
        // Restore unit
        currentUnit = filters.unit || 'polres';
        document.querySelectorAll('[data-unit]').forEach(b => b.classList.remove('active'));
        const unitBtn = document.querySelector(`[data-unit="${currentUnit}"]`);
        if (unitBtn) {
            unitBtn.classList.add('active');
        }
        
        // Update judul
        const pageTitle = document.getElementById('pageTitle');
        const unitText = currentUnit.replace(/_/g, ' ').toUpperCase();
        pageTitle.textContent = 'DATA KENDARAAN ' + unitText;
        
        // Restore kategori roda
        currentFilter = filters.filter || 'all';
        document.querySelectorAll('[data-filter]').forEach(b => b.classList.remove('active'));
        const filterBtn = document.querySelector(`[data-filter="${currentFilter}"]`);
        if (filterBtn && !filterBtn.disabled) {
            filterBtn.classList.add('active');
        } else {
            // Jika filter tidak tersedia (misal R6 di Polsek), set ke 'all'
            currentFilter = 'all';
            document.getElementById('btnAll').classList.add('active');
        }
        
        // Restore search
        searchQuery = filters.search || '';
        if (searchQuery) {
            document.getElementById('searchInput').value = searchQuery;
            document.getElementById('clearSearch').classList.add('show');
        }
    }
}

function toggleR6Button() {
    const btnR6 = document.getElementById('btnR6');
    
    if (currentUnit === 'polsek') {
        btnR6.style.display = 'none';
        
        if (currentFilter === 'r6') {
            currentFilter = 'all';
            document.querySelectorAll('[data-filter]').forEach(b => b.classList.remove('active'));
            document.getElementById('btnAll').classList.add('active');
        }
    } else {
        btnR6.style.display = 'inline-block';
    }
}

function loadVehicles() {
    const tableBody = document.getElementById('vehicleTableBody');
    const searchInfo = document.getElementById('searchInfo');
    const searchTerm = document.getElementById('searchTerm');
    
    tableBody.innerHTML = `
        <tr>
            <td colspan="9" class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </td>
        </tr>
    `;
    
    let url = '{{ route("api.vehicles.filtered") }}?satuan_type=' + currentUnit;
    
    if (currentFilter !== 'all') {
        url += '&kategori_roda=' + currentFilter;
    }
    
    if (searchQuery) {
        url += '&search=' + encodeURIComponent(searchQuery);
        searchInfo.style.display = 'inline';
        searchTerm.textContent = '"' + searchQuery + '"';
    } else {
        searchInfo.style.display = 'none';
    }
    
    fetch(url, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            displayVehicles(data.data);
            updateCount(data.count);
        } else {
            showError('Gagal memuat data');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Terjadi kesalahan saat memuat data');
    });
}

function displayVehicles(vehicles) {
    const tableBody = document.getElementById('vehicleTableBody');
    
    if (vehicles.length === 0) {
        const message = searchQuery 
            ? `Tidak ditemukan data untuk pencarian "${searchQuery}"`
            : 'Tidak ada data kendaraan';
            
        tableBody.innerHTML = `
            <tr>
                <td colspan="9">
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>${message}</p>
                        ${searchQuery ? '<button onclick="clearSearchFromEmpty()" class="btn btn-sm btn-primary mt-3"><i class="bi bi-x-circle"></i> Hapus Pencarian</button>' : ''}
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    const showUrl = '{{ url("pengelolaan") }}';
    const editUrl = '{{ url("pengelolaan") }}';
    
    let html = '';
    vehicles.forEach((vehicle, index) => {
        const kategoriClass = 'badge-' + vehicle.kategori_roda.toLowerCase();
        const kondisiClass = 'kondisi-' + vehicle.kondisi.toLowerCase();
        
        html += `
            <tr>
                <td style="text-align: center; font-weight: 700;">${index + 1}</td>
                <td>${vehicle.satfung || '-'}</td>
                <td style="text-align: center;">
                    <span class="badge ${kategoriClass}">${vehicle.kategori_roda.toUpperCase()}</span>
                </td>
                <td><strong>${vehicle.merek || '-'}</strong></td>
                <td>${vehicle.type || '-'}</td>
                <td><strong>${vehicle.no_polisi || '-'}</strong></td>
                <td style="text-align: center;">
                    <span class="kondisi-badge ${kondisiClass}">${vehicle.kondisi}</span>
                </td>
                <td>${vehicle.nama_pengguna || '-'}</td>
                <td style="text-align: center;">
                    <a href="${showUrl}/${vehicle.id}" 
                    class="btn-action btn-view" title="Lihat Detail">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="${editUrl}/${vehicle.id}/edit" 
                    class="btn-action btn-edit" title="Edit Data">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <button onclick="deleteVehicle(${vehicle.id})" 
                            class="btn-action btn-delete" title="Hapus Data">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tableBody.innerHTML = html;
}

function updateCount(count) {
    document.getElementById('vehicleCount').textContent = count;
}

function showError(message) {
    const tableBody = document.getElementById('vehicleTableBody');
    tableBody.innerHTML = `
        <tr>
            <td colspan="9">
                <div class="empty-state text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    <p>${message}</p>
                    <button onclick="loadVehicles()" class="btn btn-sm btn-primary mt-3">
                        <i class="bi bi-arrow-clockwise"></i> Coba Lagi
                    </button>
                </div>
            </td>
        </tr>
    `;
}

function clearSearchFromEmpty() {
    document.getElementById('searchInput').value = '';
    document.getElementById('clearSearch').classList.remove('show');
    searchQuery = '';
    saveFilters();
    loadVehicles();
}

// GUNAKAN MODAL UNIVERSAL
function deleteVehicle(id) {
    confirmDelete({
        itemName: 'data kendaraan ini',
        onConfirm: () => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ url("pengelolaan") }}/' + id;
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush