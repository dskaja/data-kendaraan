@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-2" style="color: #2c3e50; font-size: 25px;">Proses Perbaikan Kendaraan</h4>
        <p class="text-muted mb-0" style="font-size: 17px;">Isi formulir di bawah untuk memproses perbaikan kendaraan</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('perbaikan.store-proses', $perbaikan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Kolom Kiri -->
                    <div class="col-md-6">
                        <!-- INFO KENDARAAN (READ ONLY) -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="font-size: 15px;">Informasi Kendaraan</label>
                            <div class="vehicle-info-box">
                                <div class="info-grid">
                                    <div class="info-item">
                                        <span class="info-label">No Polisi</span>
                                        <span class="info-value">{{ $perbaikan->vehicle->no_polisi }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Merek & Type</span>
                                        <span class="info-value">{{ $perbaikan->vehicle->merek }} {{ $perbaikan->vehicle->type }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Tahun</span>
                                        <span class="info-value">{{ $perbaikan->vehicle->tahun }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Satfung</span>
                                        <span class="info-value">{{ $perbaikan->vehicle->satfung }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Pengguna</span>
                                        <span class="info-value">{{ $perbaikan->vehicle->nama_pengguna ?? 'Belum ada pengguna' }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Kondisi</span>
                                        <span class="info-value">
                                            <span class="kondisi-badge rr">
                                                Rusak Ringan
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="jenis_kerusakan" class="form-label fw-semibold">
                                Jenis Kerusakan <span class="text-danger">*</span>
                            </label>
                            <textarea name="jenis_kerusakan" id="jenis_kerusakan" rows="3" 
                                      class="form-control @error('jenis_kerusakan') is-invalid @enderror" 
                                      placeholder="Contoh: Kampas rem habis, bearing roda kiri oblak" 
                                      required>{{ old('jenis_kerusakan', $perbaikan->jenis_kerusakan) }}</textarea>
                            @error('jenis_kerusakan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi_detail" class="form-label fw-semibold">
                                Deskripsi Detail
                            </label>
                            <textarea name="deskripsi_detail" id="deskripsi_detail" rows="3" 
                                      class="form-control @error('deskripsi_detail') is-invalid @enderror" 
                                      placeholder="Keterangan tambahan tentang kerusakan (opsional)">{{ old('deskripsi_detail', $perbaikan->deskripsi_detail) }}</textarea>
                            @error('deskripsi_detail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto_kerusakan" class="form-label fw-semibold">
                                Foto Kerusakan
                            </label>
                            @if($perbaikan->foto_kerusakan)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $perbaikan->foto_kerusakan) }}" 
                                         alt="Foto Kerusakan" 
                                         class="img-thumbnail" 
                                         style="max-width: 200px;">
                                    <p class="text-muted small mb-0 mt-1">Foto saat ini</p>
                                </div>
                            @endif
                            <input type="file" name="foto_kerusakan" id="foto_kerusakan" 
                                   class="form-control @error('foto_kerusakan') is-invalid @enderror" 
                                   accept="image/*">
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
                            @error('foto_kerusakan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_masuk" class="form-label fw-semibold">
                                Tanggal Masuk <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal_masuk" id="tanggal_masuk" 
                                   class="form-control @error('tanggal_masuk') is-invalid @enderror" 
                                   value="{{ old('tanggal_masuk', $perbaikan->tanggal_masuk ?? date('Y-m-d')) }}" required>
                            @error('tanggal_masuk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="bengkel_teknisi" class="form-label fw-semibold">
                                Bengkel/Teknisi <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="bengkel_teknisi" id="bengkel_teknisi" 
                                   class="form-control @error('bengkel_teknisi') is-invalid @enderror" 
                                   placeholder="Nama bengkel atau teknisi" 
                                   value="{{ old('bengkel_teknisi', $perbaikan->bengkel_teknisi) }}" required>
                            @error('bengkel_teknisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="estimasi_biaya" class="form-label fw-semibold">
                                Estimasi Biaya
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="estimasi_biaya" id="estimasi_biaya" 
                                       class="form-control @error('estimasi_biaya') is-invalid @enderror" 
                                       placeholder="0" 
                                       value="{{ old('estimasi_biaya', $perbaikan->estimasi_biaya ? number_format($perbaikan->estimasi_biaya, 0, ',', '.') : '') }}">
                                @error('estimasi_biaya')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Contoh: 1.500.000</small>
                        </div>

                        <div class="mb-3">
                            <label for="estimasi_selesai" class="form-label fw-semibold">
                                Estimasi Tanggal Selesai
                            </label>
                            <input type="date" name="estimasi_selesai" id="estimasi_selesai" 
                                   class="form-control @error('estimasi_selesai') is-invalid @enderror" 
                                   value="{{ old('estimasi_selesai', $perbaikan->estimasi_selesai) }}">
                            @error('estimasi_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Perkiraan tanggal perbaikan akan selesai</small>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_tambahan" class="form-label fw-semibold">
                                Catatan Tambahan
                            </label>
                            <textarea name="catatan_tambahan" id="catatan_tambahan" rows="4" 
                                      class="form-control @error('catatan_tambahan') is-invalid @enderror" 
                                      placeholder="Catatan lainnya (opsional)">{{ old('catatan_tambahan', $perbaikan->catatan_tambahan) }}</textarea>
                            @error('catatan_tambahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-check-circle me-1"></i>Proses Perbaikan
                    </button>
                    <a href="{{ route('perbaikan.index') }}" class="btn btn-light btn-sm px-3">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 6px;
    border: 1px solid #e0e0e0;
}

.form-label {
    color: #2c3e50;
    font-size: 14px;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.form-control, .form-select {
    border-radius: 4px;
    border: 1px solid #dee2e6;
    padding: 0.65rem 0.85rem;
    font-size: 14px;
}

.form-control:focus, .form-select:focus {
    border-color: #8B1538;
    box-shadow: 0 0 0 0.15rem rgba(139, 21, 56, 0.1);
}

.btn-primary {
    background-color: #8B1538;
    border-color: #8B1538;
    font-size: 14px;
    font-weight: 500;
    padding: 0.6rem 1.2rem;
}

.btn-primary:hover {
    background-color: #6d1028;
    border-color: #6d1028;
}

.btn-light {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    color: #495057;
    font-size: 14px;
    font-weight: 500;
    padding: 0.6rem 1.2rem;
}

.btn-light:hover {
    background-color: #e9ecef;
}

.input-group-text {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    color: #495057;
    font-weight: 600;
    font-size: 14px;
    padding: 0.65rem 0.85rem;
}

.input-group .form-control {
    border-left: 0;
}

.input-group .form-control:focus {
    border-color: #8B1538;
    box-shadow: none;
}

.input-group:focus-within .input-group-text {
    border-color: #8B1538;
}

/* Vehicle Info Box */
.vehicle-info-box {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px solid #dee2e6;
    border-radius: 6px;
    padding: 18px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.info-label {
    font-size: 11px;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.info-value {
    font-size: 14px;
    font-weight: 600;
    color: #212529;
}

.kondisi-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.kondisi-badge.rr {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

textarea.form-control {
    resize: vertical;
}

small.text-muted {
    font-size: 12px;
    display: block;
    margin-top: 4px;
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function formatRupiah(input) {
        let value = input.value.replace(/\D/g, '');
        
        if (value) {
            value = parseInt(value).toLocaleString('id-ID');
        }
        
        input.value = value;
    }

    const estimasiBiaya = document.getElementById('estimasi_biaya');
    
    if (estimasiBiaya) {
        estimasiBiaya.addEventListener('input', function() {
            formatRupiah(this);
        });
    }

    document.querySelector('form').addEventListener('submit', function() {
        if (estimasiBiaya) {
            estimasiBiaya.value = estimasiBiaya.value.replace(/\./g, '');
        }
    });
});
</script>
@endpush