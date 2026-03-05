@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-2" style="color: #2c3e50; font-size: 25px;">Selesaikan Perbaikan Kendaraan</h4>
        <p class="text-muted mb-0" style="font-size: 17px;">Isi data biaya aktual dan tanggal selesai perbaikan</p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <!-- INFO KENDARAAN & PERBAIKAN (READ ONLY) -->
            <div class="info-section mb-4">
                <h6 class="fw-bold mb-3" style="color: #2c3e50; font-size: 16px;">
                    <i class="bi bi-info-circle me-1"></i> Informasi Kendaraan & Perbaikan
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="info-label">No Polisi</label>
                            <div class="info-value">{{ $perbaikan->vehicle->no_polisi }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="info-label">Merek & Type</label>
                            <div class="info-value">{{ $perbaikan->vehicle->merek }} {{ $perbaikan->vehicle->type }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="info-label">Kategori Kerusakan</label>
                            <div class="info-value">
                                <span class="badge bg-warning badge-sm">
                                    Rusak Ringan
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="info-label">Jenis Kerusakan</label>
                            <div class="info-value">{{ $perbaikan->jenis_kerusakan }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="info-label">Bengkel/Teknisi</label>
                            <div class="info-value">{{ $perbaikan->bengkel_teknisi }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="info-label">Tanggal Masuk</label>
                            <div class="info-value">{{ date('d/m/Y', strtotime($perbaikan->tanggal_masuk)) }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="info-label">Estimasi Biaya</label>
                            <div class="info-value text-success">
                                Rp {{ $perbaikan->estimasi_biaya ? number_format($perbaikan->estimasi_biaya, 0, ',', '.') : '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="info-label">Estimasi Selesai</label>
                            <div class="info-value">
                                {{ $perbaikan->estimasi_selesai ? date('d/m/Y', strtotime($perbaikan->estimasi_selesai)) : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- FORM INPUT DATA SELESAI -->
            <form action="{{ route('perbaikan.store-selesai', $perbaikan->id) }}" method="POST">
                @csrf

                <h6 class="fw-bold mb-3" style="color: #059669; font-size: 16px;">
                    <i class="bi bi-check-circle me-1"></i> Data Penyelesaian Perbaikan
                </h6>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="biaya_aktual" class="form-label fw-semibold">
                                Biaya Aktual <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="biaya_aktual" id="biaya_aktual" 
                                       class="form-control @error('biaya_aktual') is-invalid @enderror" 
                                       placeholder="0" 
                                       value="{{ old('biaya_aktual', $perbaikan->biaya_aktual ? number_format($perbaikan->biaya_aktual, 0, ',', '.') : '') }}" 
                                       required>
                                @error('biaya_aktual')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Masukkan biaya yang sebenarnya dikeluarkan
                            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_selesai" class="form-label fw-semibold">
                                Tanggal Selesai Aktual <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" 
                                   class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                   value="{{ old('tanggal_selesai', $perbaikan->tanggal_selesai ?? date('Y-m-d')) }}" 
                                   required>
                            @error('tanggal_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Tanggal perbaikan selesai dikerjakan
                            </small>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="catatan_tambahan" class="form-label fw-semibold">
                                Catatan Tambahan
                            </label>
                            <textarea name="catatan_tambahan" id="catatan_tambahan" rows="3" 
                                      class="form-control @error('catatan_tambahan') is-invalid @enderror" 
                                      placeholder="Catatan hasil perbaikan atau informasi lainnya (opsional)">{{ old('catatan_tambahan', $perbaikan->catatan_tambahan) }}</textarea>
                            @error('catatan_tambahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- PERBANDINGAN ESTIMASI VS AKTUAL -->
                <div class="alert alert-info alert-sm" id="comparisonAlert" style="display: none;">
                    <h6 class="alert-heading fw-bold mb-2" style="font-size: 14px;">
                        <i class="bi bi-calculator"></i> Perbandingan Biaya
                    </h6>
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted d-block" style="font-size: 12px;">Estimasi Biaya</small>
                            <strong style="font-size: 16px;">Rp <span id="estimasiDisplay">{{ $perbaikan->estimasi_biaya ? number_format($perbaikan->estimasi_biaya, 0, ',', '.') : '0' }}</span></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block" style="font-size: 12px;">Biaya Aktual</small>
                            <strong style="font-size: 16px;" class="text-primary">Rp <span id="aktualDisplay">0</span></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block" style="font-size: 12px;">Selisih</small>
                            <strong style="font-size: 16px;" id="selisihDisplay">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm px-3">
                        <i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai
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

.info-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 6px;
    border: 1px solid #e0e0e0;
}

.info-card {
    background: white;
    padding: 12px 14px;
    border-radius: 4px;
    border: 1px solid #dee2e6;
}

.info-label {
    font-size: 11px;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 4px;
    display: block;
}

.info-value {
    font-size: 14px;
    font-weight: 600;
    color: #212529;
}

.form-label {
    color: #2c3e50;
    font-size: 14px;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.form-control {
    border-radius: 4px;
    border: 1px solid #dee2e6;
    padding: 0.65rem 0.85rem;
    font-size: 14px;
}

.form-control:focus {
    border-color: #059669;
    box-shadow: 0 0 0 0.15rem rgba(5, 150, 105, 0.1);
}

.btn-success {
    background-color: #059669;
    border-color: #059669;
    font-size: 14px;
    font-weight: 500;
    padding: 0.6rem 1.2rem;
}

.btn-success:hover {
    background-color: #047857;
    border-color: #047857;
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
    background-color: #059669;
    border: 1px solid #059669;
    color: white;
    font-weight: 600;
    font-size: 14px;
    padding: 0.65rem 0.85rem;
}

.input-group .form-control {
    border-left: 0;
}

.input-group .form-control:focus {
    border-color: #059669;
    box-shadow: none;
}

.input-group:focus-within .input-group-text {
    border-color: #047857;
    background-color: #047857;
}

.alert-info {
    background-color: #e3f2fd;
    border-color: #90caf9;
    color: #0d47a1;
    padding: 14px 18px;
    border-radius: 4px;
}

.alert-sm {
    font-size: 14px;
}

#selisihDisplay.text-success {
    color: #059669 !important;
}

#selisihDisplay.text-danger {
    color: #dc3545 !important;
}

.badge-sm {
    font-size: 11px;
    padding: 5px 10px;
}

small.text-muted {
    font-size: 12px;
}

textarea.form-control {
    resize: vertical;
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const biayaAktualInput = document.getElementById('biaya_aktual');
    const comparisonAlert = document.getElementById('comparisonAlert');
    const estimasiValue = {{ $perbaikan->estimasi_biaya ?? 0 }};
    
    function formatRupiah(input) {
        let value = input.value.replace(/\D/g, '');
        
        if (value) {
            value = parseInt(value).toLocaleString('id-ID');
        }
        
        input.value = value;
        return parseInt(value.replace(/\./g, '')) || 0;
    }

    function updateComparison() {
        const aktualValue = parseInt(biayaAktualInput.value.replace(/\./g, '')) || 0;
        
        if (aktualValue > 0) {
            comparisonAlert.style.display = 'block';
            document.getElementById('aktualDisplay').textContent = aktualValue.toLocaleString('id-ID');
            
            const selisih = aktualValue - estimasiValue;
            const selisihDisplay = document.getElementById('selisihDisplay');
            
            if (selisih > 0) {
                selisihDisplay.textContent = '+ Rp ' + Math.abs(selisih).toLocaleString('id-ID');
                selisihDisplay.className = 'text-danger';
                selisihDisplay.style.fontSize = '16px';
            } else if (selisih < 0) {
                selisihDisplay.textContent = '- Rp ' + Math.abs(selisih).toLocaleString('id-ID');
                selisihDisplay.className = 'text-success';
                selisihDisplay.style.fontSize = '16px';
            } else {
                selisihDisplay.textContent = 'Rp 0 (Sesuai)';
                selisihDisplay.className = 'text-info';
                selisihDisplay.style.fontSize = '16px';
            }
        } else {
            comparisonAlert.style.display = 'none';
        }
    }

    if (biayaAktualInput) {
        biayaAktualInput.addEventListener('input', function() {
            formatRupiah(this);
            updateComparison();
        });
    }

    document.querySelector('form').addEventListener('submit', function() {
        if (biayaAktualInput) {
            biayaAktualInput.value = biayaAktualInput.value.replace(/\./g, '');
        }
    });

    if (biayaAktualInput && biayaAktualInput.value) {
        updateComparison();
    }
});
</script>
@endpush