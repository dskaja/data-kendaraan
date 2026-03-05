@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #2c3e50;">Detail Data Perbaikan</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Informasi lengkap data perbaikan kendaraan</p>
        </div>
        <div>
            @if($perbaikan->status_perbaikan === 'Menunggu Perbaikan')
                <span class="badge badge-status-menunggu">
                    <i class="bi bi-clock"></i> {{ $perbaikan->status_perbaikan }}
                </span>
            @elseif($perbaikan->status_perbaikan === 'Sedang Diperbaiki')
                <span class="badge badge-status-sedang">
                    <i class="bi bi-tools"></i> {{ $perbaikan->status_perbaikan }}
                </span>
            @else
                <span class="badge badge-status-selesai">
                    <i class="bi bi-check-circle"></i> {{ $perbaikan->status_perbaikan }}
                </span>
            @endif
        </div>
    </div>

    <!-- INFO KENDARAAN -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-header">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-car-front me-2"></i>Informasi Kendaraan
            </h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="info-box">
                        <label>No Polisi</label>
                        <div class="info-value text-primary-custom">
                            {{ $perbaikan->vehicle->no_polisi }}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <label>Kategori Roda</label>
                        <div class="info-value">
                            @php
                                // Coba berbagai kemungkinan nama kolom
                                $kategoriValue = $perbaikan->vehicle->kategori 
                                    ?? $perbaikan->vehicle->kategori_roda 
                                    ?? $perbaikan->vehicle->roda 
                                    ?? null;
                            @endphp
                            
                            @if($kategoriValue)
                                @php
                                    // Lowercase untuk class CSS, tapi tampilkan KAPITAL
                                    $kategori = strtolower($kategoriValue);
                                    $kategoriClass = 'badge-' . str_replace(' ', '-', $kategori);
                                    $kategoriDisplay = strtoupper($kategoriValue); // Tampil KAPITAL
                                @endphp
                                <span class="badge-custom {{ $kategoriClass }}">
                                    {{ $kategoriDisplay }}
                                </span>
                            @else
                                <span class="text-muted">Data kategori tidak tersedia</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <label>Merek</label>
                        <div class="info-value">{{ $perbaikan->vehicle->merek ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <label>Type</label>
                        <div class="info-value">{{ $perbaikan->vehicle->type ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <label>Tahun</label>
                        <div class="info-value">{{ $perbaikan->vehicle->tahun ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <label>Satfung</label>
                        <div class="info-value">{{ $perbaikan->vehicle->satfung ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <label>Pengguna</label>
                        <div class="info-value">{{ $perbaikan->vehicle->nama_pengguna ?? 'Belum ada pengguna' }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <label>Kondisi Kendaraan</label>
                        <div class="info-value">
                            <span class="badge-custom badge-kondisi-{{ strtolower($perbaikan->vehicle->kondisi) }}">
                                {{ $perbaikan->vehicle->kondisi }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INFO KERUSAKAN -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-header">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-exclamation-triangle me-2"></i>Informasi Kerusakan
            </h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Kategori Kerusakan</label>
                        <div class="info-value">
                            <span class="badge-custom {{ $perbaikan->kategori_kerusakan == 'Rusak Ringan' ? 'badge-warning-custom' : 'badge-danger-custom' }}">
                                {{ $perbaikan->kategori_kerusakan ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Tanggal Masuk</label>
                        <div class="info-value">
                            {{ $perbaikan->tanggal_masuk ? date('d F Y', strtotime($perbaikan->tanggal_masuk)) : '-' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="info-box">
                        <label>Jenis Kerusakan</label>
                        <div class="info-value">{{ $perbaikan->jenis_kerusakan ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="info-box">
                        <label>Deskripsi Detail</label>
                        <div class="info-value text-muted" style="font-weight: 500;">
                            {{ $perbaikan->deskripsi_detail ?? 'Tidak ada deskripsi detail' }}
                        </div>
                    </div>
                </div>
                @if($perbaikan->foto_kerusakan)
                <div class="col-md-12">
                    <div class="info-box">
                        <label>Foto Kerusakan</label>
                        <div class="info-value mt-2">
                            <img src="{{ asset('storage/' . $perbaikan->foto_kerusakan) }}" 
                                 alt="Foto Kerusakan" 
                                 class="img-thumbnail" 
                                 style="max-width: 350px; cursor: pointer; border: 2px solid #e0e0e0;"
                                 onclick="window.open(this.src, '_blank')">
                            <p class="text-muted small mt-2 mb-0">
                                <i class="bi bi-info-circle"></i> Klik gambar untuk memperbesar
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- INFO PERBAIKAN -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-header">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-tools me-2"></i>Informasi Perbaikan
            </h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Bengkel/Teknisi</label>
                        <div class="info-value">{{ $perbaikan->bengkel_teknisi ?? 'Belum ditentukan' }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Status Perbaikan</label>
                        <div class="info-value">
                            @if($perbaikan->status_perbaikan === 'Menunggu Perbaikan')
                                <span class="badge-custom badge-warning-custom">
                                    <i class="bi bi-clock"></i> {{ $perbaikan->status_perbaikan }}
                                </span>
                            @elseif($perbaikan->status_perbaikan === 'Sedang Diperbaiki')
                                <span class="badge-custom badge-info-custom">
                                    <i class="bi bi-tools"></i> {{ $perbaikan->status_perbaikan }}
                                </span>
                            @else
                                <span class="badge-custom badge-success-custom">
                                    <i class="bi bi-check-circle"></i> {{ $perbaikan->status_perbaikan }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Estimasi Biaya</label>
                        <div class="info-value text-success" style="font-size: 15px;">
                            Rp {{ $perbaikan->estimasi_biaya ? number_format($perbaikan->estimasi_biaya, 0, ',', '.') : '0' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Estimasi Selesai</label>
                        <div class="info-value">
                            {{ $perbaikan->estimasi_selesai ? date('d F Y', strtotime($perbaikan->estimasi_selesai)) : 'Belum ditentukan' }}
                        </div>
                    </div>
                </div>
                @if($perbaikan->catatan_tambahan)
                <div class="col-md-12">
                    <div class="info-box">
                        <label>Catatan Tambahan</label>
                        <div class="info-value text-muted" style="font-weight: 500;">{{ $perbaikan->catatan_tambahan }}</div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- DURASI PERBAIKAN -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="stat-box">
                        <i class="bi bi-calendar-check" style="font-size: 2rem; color: #8B1538;"></i>
                        <h6 class="mt-2 mb-1 text-muted" style="font-size: 12px;">Tanggal Masuk</h6>
                        <h5 class="fw-bold mb-0" style="font-size: 16px; color: #2c3e50;">
                            {{ date('d/m/Y', strtotime($perbaikan->tanggal_masuk)) }}
                        </h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box">
                        <i class="bi bi-hourglass-split" style="font-size: 2rem; color: #17a2b8;"></i>
                        <h6 class="mt-2 mb-1 text-muted" style="font-size: 12px;">Durasi (Hari Ini)</h6>
                        <h5 class="fw-bold mb-0" style="font-size: 16px; color: #2c3e50;">
                            @php
                                $tanggalMasuk = \Carbon\Carbon::parse($perbaikan->tanggal_masuk);
                                $hariIni = \Carbon\Carbon::now();
                                $durasi = $tanggalMasuk->diffInDays($hariIni);
                            @endphp
                            {{ $durasi }} Hari
                        </h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box">
                        <i class="bi bi-calendar-event" style="font-size: 2rem; color: #ffc107;"></i>
                        <h6 class="mt-2 mb-1 text-muted" style="font-size: 12px;">Target Selesai</h6>
                        <h5 class="fw-bold mb-0" style="font-size: 16px; color: #2c3e50;">
                            {{ $perbaikan->estimasi_selesai ? date('d/m/Y', strtotime($perbaikan->estimasi_selesai)) : 'Belum ditentukan' }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOMBOL AKSI -->
    <div class="d-flex gap-2 mb-4">
        @if($perbaikan->status_perbaikan === 'Menunggu Perbaikan')
            <a href="{{ route('perbaikan.proses', $perbaikan->id) }}" class="btn btn-primary-custom">
                <i class="bi bi-arrow-right-circle me-1"></i> Proses Perbaikan
            </a>
        @elseif($perbaikan->status_perbaikan === 'Sedang Diperbaiki')
            <a href="{{ route('perbaikan.selesai', $perbaikan->id) }}" class="btn btn-success-custom">
                <i class="bi bi-check-circle me-1"></i> Tandai Selesai
            </a>
        @endif
        
        <a href="{{ route('perbaikan.index') }}" class="btn btn-light-custom">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        
        <button type="button" class="btn btn-danger-custom ms-auto" onclick="handleDelete()">
            <i class="bi bi-trash me-1"></i> Hapus Data
        </button>
    </div>

    <!-- Form Delete (Hidden) -->
    <form id="deleteForm" action="{{ route('perbaikan.destroy', $perbaikan->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<style>
/* Card Styling */
.card {
    border-radius: 6px;
    border: 1px solid #e8e8e8;
}

.card-header {
    padding: 14px 20px;
    border-radius: 6px 6px 0 0;
}

.bg-header {
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    color: #2c3e50;
}

/* Info Box */
.info-box {
    background: #fafafa;
    padding: 14px 16px;
    border-radius: 4px;
    border: 1px solid #ececec;
    transition: all 0.2s;
}

.info-box:hover {
    background: #f5f5f5;
    border-color: #d0d0d0;
}

.info-box label {
    font-size: 11px;
    font-weight: 600;
    color: #7a7a7a;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
    display: block;
}

.info-value {
    font-size: 14px;
    font-weight: 600;
    color: #2c3e50;
}

.text-primary-custom {
    color: #8B1538 !important;
    font-size: 15px;
}

/* Stat Box */
.stat-box {
    padding: 20px;
    background: #fafafa;
    border-radius: 4px;
    border: 1px solid #ececec;
}

/* Badge Styling */
.badge-custom {
    padding: 5px 12px;
    border-radius: 3px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}

/* Badge untuk semua format kategori */
.badge-r2, .badge-roda-2 {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.badge-r4, .badge-roda-4 {
    background: #fff9e6;
    color: #bf8f00;
    border: 1px solid #ffe599;
}

.badge-r6, .badge-roda-6 {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

/* Fallback jika tidak ada class yang cocok */
.info-value .badge-custom {
    background: #e0e0e0;
    color: #555;
    border: 1px solid #bdbdbd;
}

.badge-kondisi-bb {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.badge-kondisi-rr {
    background: #fff9e6;
    color: #bf8f00;
    border: 1px solid #ffe599;
}

.badge-kondisi-rb {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

.badge-warning-custom {
    background: #fff9e6;
    color: #bf8f00;
    border: 1px solid #ffe599;
}

.badge-danger-custom {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

.badge-info-custom {
    background: #e3f2fd;
    color: #1565c0;
    border: 1px solid #90caf9;
}

.badge-success-custom {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

/* Status Badge Header */
.badge-status-menunggu {
    background: #fff9e6;
    color: #bf8f00;
    border: 1px solid #ffe599;
    padding: 8px 16px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 4px;
}

.badge-status-sedang {
    background: #e3f2fd;
    color: #1565c0;
    border: 1px solid #90caf9;
    padding: 8px 16px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 4px;
}

.badge-status-selesai {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
    padding: 8px 16px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 4px;
}

/* Button Styling */
.btn-primary-custom {
    background: #8B1538;
    color: white;
    border: 1px solid #8B1538;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 4px;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-primary-custom:hover {
    background: #6d1028;
    border-color: #6d1028;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(139, 21, 56, 0.2);
}

.btn-success-custom {
    background: #059669;
    color: white;
    border: 1px solid #059669;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 4px;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-success-custom:hover {
    background: #047857;
    border-color: #047857;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(5, 150, 105, 0.2);
}

.btn-light-custom {
    background: #f8f9fa;
    color: #495057;
    border: 1px solid #d0d0d0;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 4px;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-light-custom:hover {
    background: #e9ecef;
    border-color: #adb5bd;
    color: #495057;
}

.btn-danger-custom {
    background: white;
    color: #dc3545;
    border: 1px solid #dc3545;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 4px;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
}

.btn-danger-custom:hover {
    background: #dc3545;
    color: white;
}

@media (max-width: 768px) {
    .info-box {
        margin-bottom: 10px;
    }
}
</style>
@endsection

@push('scripts')
<script src="{{ asset('js/custom-modal.js') }}"></script>
<script>
function handleDelete() {
    const status = '{{ $perbaikan->status_perbaikan }}';
    let message = 'Apakah Anda yakin ingin menghapus data perbaikan ini? ';
    
    if (status === 'Menunggu Perbaikan') {
        message += 'Data yang belum diproses akan dihapus permanen dan tidak dapat dikembalikan.';
    } else if (status === 'Sedang Diperbaiki') {
        message += 'Proses perbaikan yang sedang berlangsung akan dihapus secara permanen.';
    } else {
        message += 'Data perbaikan yang sudah selesai ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.';
    }
    
    showModal({
        title: '⚠️ Konfirmasi Hapus Data Perbaikan',
        message: message,
        details: {
            'No Polisi': '{{ $perbaikan->vehicle->no_polisi }}',
            'Jenis Kerusakan': '{{ $perbaikan->jenis_kerusakan }}',
            'Status': '{{ $perbaikan->status_perbaikan }}'
        },
        confirmText: '🗑️ Ya, Hapus Data',
        cancelText: '✖ Batal',
        type: 'danger',
        onConfirm: function() {
            document.getElementById('deleteForm').submit();
        }
    });
}
</script>
@endpush