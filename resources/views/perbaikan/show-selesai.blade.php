@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #2c3e50; 25px;">Detail Data Perbaikan</h4>
            <p class="text-muted mb-0" style="font-size: 17px;">Informasi lengkap data perbaikan kendaraan</p>
        </div>
        <div>
            <span class="badge badge-status-selesai">
                <i class="bi bi-check-circle-fill"></i> Selesai Diperbaiki
            </span>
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
                                // Cek berbagai kemungkinan nama field
                                $kategori = $perbaikan->vehicle->kategori 
                                         ?? $perbaikan->vehicle->kategori_roda 
                                         ?? null;
                            @endphp
                            
                            @if($kategori)
                                <span class="badge-custom badge-{{ strtolower($kategori) }}">
                                    {{ strtoupper($kategori) }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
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
                <i class="bi bi-check-circle-fill me-2"></i>Informasi Perbaikan
            </h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Bengkel/Teknisi</label>
                        <div class="info-value">{{ $perbaikan->bengkel_teknisi ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Status Perbaikan</label>
                        <div class="info-value">
                            <span class="badge-custom badge-success-custom">
                                <i class="bi bi-check-circle-fill"></i> {{ $perbaikan->status_perbaikan }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Estimasi Biaya</label>
                        <div class="info-value text-muted" style="font-size: 14px; font-weight: 500;">
                            Rp {{ $perbaikan->estimasi_biaya ? number_format($perbaikan->estimasi_biaya, 0, ',', '.') : '0' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <label>Biaya Aktual</label>
                        <div class="info-value text-success" style="font-size: 16px;">
                            Rp {{ $perbaikan->biaya_aktual ? number_format($perbaikan->biaya_aktual, 0, ',', '.') : '0' }}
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

    <!-- TIMELINE PERBAIKAN -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-header">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-clock-history me-2"></i>Timeline Perbaikan
            </h6>
        </div>
        <div class="card-body p-4">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="timeline-box">
                        <div class="timeline-icon bg-warning-soft">
                            <i class="bi bi-calendar-plus"></i>
                        </div>
                        <h6 class="mt-3 mb-1 text-muted" style="font-size: 12px;">Tanggal Masuk</h6>
                        <h5 class="fw-bold" style="font-size: 15px; color: #2c3e50;">
                            {{ date('d/m/Y', strtotime($perbaikan->tanggal_masuk)) }}
                        </h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="timeline-box">
                        <div class="timeline-icon bg-info-soft">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <h6 class="mt-3 mb-1 text-muted" style="font-size: 12px;">Estimasi Selesai</h6>
                        <h5 class="fw-bold" style="font-size: 15px; color: #2c3e50;">
                            {{ $perbaikan->estimasi_selesai ? date('d/m/Y', strtotime($perbaikan->estimasi_selesai)) : '-' }}
                        </h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="timeline-box">
                        <div class="timeline-icon bg-success-soft">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h6 class="mt-3 mb-1 text-muted" style="font-size: 12px;">Tanggal Selesai</h6>
                        <h5 class="fw-bold text-success" style="font-size: 15px;">
                            {{ $perbaikan->tanggal_selesai ? date('d/m/Y', strtotime($perbaikan->tanggal_selesai)) : '-' }}
                        </h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="timeline-box">
                        <div class="timeline-icon bg-primary-soft">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <h6 class="mt-3 mb-1 text-muted" style="font-size: 12px;">Total Durasi</h6>
                        <h5 class="fw-bold text-primary-custom" style="font-size: 15px;">
                            @if($perbaikan->tanggal_selesai)
                                @php
                                    $tanggalMasuk = \Carbon\Carbon::parse($perbaikan->tanggal_masuk);
                                    $tanggalSelesai = \Carbon\Carbon::parse($perbaikan->tanggal_selesai);
                                    $durasi = $tanggalMasuk->diffInDays($tanggalSelesai);
                                @endphp
                                {{ $durasi }} Hari
                            @else
                                -
                            @endif
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PERBANDINGAN BIAYA -->
    @if($perbaikan->estimasi_biaya && $perbaikan->biaya_aktual)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-header">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-calculator me-2"></i>Perbandingan Biaya
            </h6>
        </div>
        <div class="card-body p-4">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="cost-box">
                        <i class="bi bi-clipboard-data text-info" style="font-size: 2rem;"></i>
                        <h6 class="mt-3 mb-1 text-muted" style="font-size: 12px;">Estimasi Biaya</h6>
                        <h4 class="fw-bold text-info mb-0" style="font-size: 18px;">
                            Rp {{ number_format($perbaikan->estimasi_biaya, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cost-box">
                        <i class="bi bi-cash-coin text-success" style="font-size: 2rem;"></i>
                        <h6 class="mt-3 mb-1 text-muted" style="font-size: 12px;">Biaya Aktual</h6>
                        <h4 class="fw-bold text-success mb-0" style="font-size: 18px;">
                            Rp {{ number_format($perbaikan->biaya_aktual, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cost-box">
                        @php
                            $selisih = $perbaikan->biaya_aktual - $perbaikan->estimasi_biaya;
                        @endphp
                        <i class="bi bi-{{ $selisih > 0 ? 'arrow-up-circle text-danger' : ($selisih < 0 ? 'arrow-down-circle text-success' : 'dash-circle text-secondary') }}" 
                           style="font-size: 2rem;"></i>
                        <h6 class="mt-3 mb-1 text-muted" style="font-size: 12px;">Selisih</h6>
                        <h4 class="fw-bold mb-0 {{ $selisih > 0 ? 'text-danger' : ($selisih < 0 ? 'text-success' : 'text-secondary') }}" style="font-size: 18px;">
                            {{ $selisih > 0 ? '+' : '' }} Rp {{ number_format(abs($selisih), 0, ',', '.') }}
                        </h4>
                        <small class="text-muted" style="font-size: 11px;">
                            {{ $selisih > 0 ? 'Lebih mahal' : ($selisih < 0 ? 'Lebih murah' : 'Sesuai estimasi') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- TOMBOL AKSI -->
    <div class="d-flex gap-2 mb-4">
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

/* Timeline & Cost Box */
.timeline-box, .cost-box {
    padding: 20px;
    background: #fafafa;
    border-radius: 4px;
    border: 1px solid #ececec;
}

.timeline-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.bg-warning-soft {
    background: #fff9e6;
    color: #bf8f00;
}

.bg-info-soft {
    background: #e3f2fd;
    color: #1565c0;
}

.bg-success-soft {
    background: #e8f5e9;
    color: #2e7d32;
}

.bg-primary-soft {
    background: #ffe8ee;
    color: #8B1538;
}

/* Badge Styling */
.badge-custom {
    padding: 5px 12px;
    border-radius: 3px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}

/* Kategori Roda Badges */
.badge-r2, .badge-kondisi-bb {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.badge-r4, .badge-kondisi-rr {
    background: #fff9e6;
    color: #bf8f00;
    border: 1px solid #ffe599;
}

.badge-r6, .badge-kondisi-rb {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

/* Kerusakan Badges */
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

.badge-success-custom {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

/* Status Badge */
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
    showModal({
        title: 'Konfirmasi Hapus Data Perbaikan',
        message: 'Apakah Anda yakin ingin menghapus data perbaikan yang sudah selesai ini? Tindakan ini tidak dapat dibatalkan.',
        details: {
            'No Polisi': '{{ $perbaikan->vehicle->no_polisi }}',
            'Jenis Kerusakan': '{{ $perbaikan->jenis_kerusakan }}',
            'Status': '{{ $perbaikan->status_perbaikan }}',
            'Biaya Aktual': 'Rp {{ number_format($perbaikan->biaya_aktual, 0, ",", ".") }}'
        },
        confirmText: 'Ya, Hapus Data',
        cancelText: 'Batal',
        type: 'danger',
        onConfirm: function() {
            document.getElementById('deleteForm').submit();
        }
    });
}
</script>
@endpush