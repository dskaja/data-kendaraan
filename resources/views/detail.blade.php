@extends('layouts.app')

@section('title', 'Detail Kendaraan')

@push('styles')
<style>
.detail-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
}

.detail-header {
    background: linear-gradient(135deg, #8B1538 0%, #A91D3A 100%);
    color: white;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.detail-header h3 {
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 0;
}

.btn-back {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s;
    border: 1px solid rgba(255,255,255,0.3);
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-back:hover {
    background: rgba(255,255,255,0.3);
    color: white;
}

.detail-body {
    padding: 30px;
}

.vehicle-photo-container {
    width: 100%;
    max-width: 600px;
    margin: 0 auto 30px;
    background: #f5f5f5;
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid #e0e0e0;
}

.vehicle-photo {
    width: 100%;
    height: 300px;
    object-fit: cover;
    display: block;
}

.vehicle-photo-placeholder {
    width: 100%;
    height: 300px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 14px;
    background: #fafafa;
}

.vehicle-photo-placeholder i {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.5;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.detail-item {
    padding: 15px 18px;
    background: #fafafa;
    border-radius: 6px;
    border-left: 4px solid #8B1538;
    transition: all 0.2s;
}

.detail-item:hover {
    background: #f5f5f5;
    transform: translateX(2px);
}

.detail-label {
    font-size: 11px;
    color: #888;
    text-transform: uppercase;
    font-weight: 700;
    margin-bottom: 6px;
    letter-spacing: 0.5px;
}

.detail-value {
    font-size: 15px;
    color: #333;
    font-weight: 600;
}

.detail-item.full {
    grid-column: 1 / -1;
}

.detail-item.highlight .detail-value {
    font-size: 20px;
    color: #8B1538;
    font-weight: 700;
}

.badge-detail {
    padding: 6px 14px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
}

.badge-r2 {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}

.badge-r4 {
    background: #fff8e1;
    color: #f57f17;
    border: 1px solid #fff59d;
}

.badge-r6 {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ef9a9a;
}

.kondisi-badge-detail {
    padding: 6px 14px;
    border-radius: 4px;
    font-size: 12px;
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

.action-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #f0f0f0;
}

.btn-action-detail {
    padding: 10px 24px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
}

.btn-edit-detail {
    background: #1976d2;
    color: white;
}

.btn-edit-detail:hover {
    background: #1565c0;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(25, 118, 210, 0.3);
}

.btn-delete-detail {
    background: #d32f2f;
    color: white;
}

.btn-delete-detail:hover {
    background: #c62828;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(211, 47, 47, 0.3);
}

@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .detail-item.full {
        grid-column: 1;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-action-detail {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <div class="detail-card">
        <div class="detail-header">
            <h3><i class="bi bi-info-circle-fill"></i> Detail Kendaraan</h3>
            <a href="{{ route('pengelolaan') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="detail-body">
            <!-- Foto Kendaraan -->
            <div class="vehicle-photo-container">
                @if($vehicle->foto && file_exists(public_path('uploads/vehicles/' . $vehicle->foto)))
                    <img src="{{ asset('uploads/vehicles/' . $vehicle->foto) }}" 
                         alt="Foto {{ $vehicle->merek }}" 
                         class="vehicle-photo">
                @else
                    <div class="vehicle-photo-placeholder">
                        <i class="bi bi-car-front"></i>
                        <span>Foto Kendaraan Tidak Tersedia</span>
                    </div>
                @endif
            </div>

            <!-- Detail Grid -->
            <div class="detail-grid">
                <!-- Nomor ID -->
                <div class="detail-item">
                    <div class="detail-label">Nomor ID</div>
                    <div class="detail-value">{{ $vehicle->id }}</div>
                </div>

                <!-- Unit Satuan -->
                <div class="detail-item">
                    <div class="detail-label">Unit Satuan</div>
                    <div class="detail-value">{{ strtoupper($vehicle->satuan_type) }}</div>
                </div>

                <!-- Satfung -->
                <div class="detail-item">
                    <div class="detail-label">Satfung</div>
                    <div class="detail-value">{{ $vehicle->satfung }}</div>
                </div>

                <!-- Kategori Roda -->
                <div class="detail-item">
                    <div class="detail-label">Kategori Roda</div>
                    <div class="detail-value">
                        <span class="badge-detail badge-{{ strtolower($vehicle->kategori_roda) }}">
                            {{ strtoupper($vehicle->kategori_roda) }}
                        </span>
                    </div>
                </div>

                <!-- Merek -->
                <div class="detail-item">
                    <div class="detail-label">Merek</div>
                    <div class="detail-value">{{ $vehicle->merek }}</div>
                </div>

                <!-- Type -->
                <div class="detail-item">
                    <div class="detail-label">Type</div>
                    <div class="detail-value">{{ $vehicle->type }}</div>
                </div>

                <!-- Tahun Pembuatan -->
                <div class="detail-item">
                    <div class="detail-label">Tahun Pembuatan</div>
                    <div class="detail-value">{{ $vehicle->tahun }}</div>
                </div>

                <!-- Warna -->
                <div class="detail-item">
                    <div class="detail-label">Warna</div>
                    <div class="detail-value">{{ $vehicle->warna }}</div>
                </div>

                <!-- No Mesin -->
                <div class="detail-item full">
                    <div class="detail-label">Nomor Mesin</div>
                    <div class="detail-value">{{ $vehicle->no_mesin }}</div>
                </div>

                <!-- No Rangka -->
                <div class="detail-item full">
                    <div class="detail-label">Nomor Rangka</div>
                    <div class="detail-value">{{ $vehicle->no_rangka }}</div>
                </div>

                <!-- Jenis Bahan Bakar -->
                <div class="detail-item">
                    <div class="detail-label">Jenis Bahan Bakar</div>
                    <div class="detail-value">{{ $vehicle->bahan_bakar }}</div>
                </div>

                <!-- Kondisi -->
                <div class="detail-item">
                    <div class="detail-label">Kondisi</div>
                    <div class="detail-value">
                        <span class="kondisi-badge-detail kondisi-{{ strtolower($vehicle->kondisi) }}">
                            {{ $vehicle->kondisi }} - 
                            @if($vehicle->kondisi === 'BB')
                                Baik
                            @elseif($vehicle->kondisi === 'RR')
                                Rusak Ringan
                            @else
                                Rusak Berat
                            @endif
                        </span>
                    </div>
                </div>

                <!-- No Polisi (Highlight) -->
                <div class="detail-item highlight">
                    <div class="detail-label">Nomor Polisi</div>
                    <div class="detail-value">{{ $vehicle->no_polisi }}</div>
                </div>

                <!-- NUP -->
                <div class="detail-item">
                    <div class="detail-label">NUP (Nomor Urut Pendaftaran)</div>
                    <div class="detail-value">{{ $vehicle->nup }}</div>
                </div>

                <!-- Nama Pengguna -->
                <div class="detail-item full">
                    <div class="detail-label">Nama Pengguna</div>
                    <div class="detail-value">{{ $vehicle->nama_pengguna }}</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('pengelolaan.edit', $vehicle->id) }}" class="btn-action-detail btn-edit-detail">
                    <i class="bi bi-pencil-square"></i> Edit Data
                </a>
                
                <button type="button" onclick="confirmDeleteVehicle()" class="btn-action-detail btn-delete-detail">
                    <i class="bi bi-trash"></i> Hapus Data
                </button>
            </div>

            <!-- Hidden Form untuk Delete -->
            <form id="deleteForm" action="{{ route('pengelolaan.destroy', $vehicle->id) }}" 
                  method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Load Custom Modal System -->
<script src="{{ asset('js/custom-modal.js') }}"></script>

<script>
function confirmDeleteVehicle() {
    showModal({
        title: 'Konfirmasi Hapus',
        message: 'Apakah Anda yakin ingin menghapus data kendaraan ini? Tindakan ini tidak dapat dibatalkan.',
        details: {
            'Nomor Polisi': '{{ $vehicle->no_polisi }}',
            'Merek': '{{ $vehicle->merek }}',
            'Type': '{{ $vehicle->type }}',
            'Nama Pengguna': '{{ $vehicle->nama_pengguna }}'
        },
        confirmText: 'Hapus',
        cancelText: 'Batal',
        type: 'danger',
        onConfirm: function() {
            document.getElementById('deleteForm').submit();
        }
    });
}
</script>
@endpush