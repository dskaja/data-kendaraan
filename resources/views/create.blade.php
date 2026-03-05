@extends('layouts.app')

@section('title', 'Tambah Data Kendaraan')

@section('content')

<div class="container my-4">
    <!-- Header dengan tombol Kembali dan Simpan -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('pengelolaan') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h4 class="mb-0 fw-bold text-center flex-grow-1">TAMBAH DATA KENDARAAN</h4>
        <div style="width: 100px;"></div>
    </div>

    <!-- Form -->
    <form action="{{ route('pengelolaan.store') }}" method="POST" id="formCreate" enctype="multipart/form-data">
        @csrf
        
        <!-- Card Filter Kendaraan -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-bold text-secondary">Filter Kendaraan</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Satuan Type -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Satuan Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('satuan_type') is-invalid @enderror" name="satuan_type" id="satuanTypeSelect" required>
                            <option value="">-- Pilih Satuan Type --</option>
                            <option value="polres" {{ old('satuan_type') == 'polres' ? 'selected' : '' }}>POLRES</option>
                            <option value="polsek" {{ old('satuan_type') == 'polsek' ? 'selected' : '' }}>POLSEK</option>
                            <option value="pinjam_pakai" {{ old('satuan_type') == 'pinjam_pakai' ? 'selected' : '' }}>PINJAM PAKAI</option>
                        </select>
                        @error('satuan_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori Roda -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori Roda <span class="text-danger">*</span></label>
                        <select class="form-select @error('kategori_roda') is-invalid @enderror" name="kategori_roda" id="kategoriRodaSelect" required>
                            <option value="">-- Pilih Kategori Roda --</option>
                            <option value="r2" {{ old('kategori_roda') == 'r2' ? 'selected' : '' }}>R2 (Motor)</option>
                            <option value="r4" {{ old('kategori_roda') == 'r4' ? 'selected' : '' }}>R4 (Mobil)</option>
                            <option value="r6" {{ old('kategori_roda') == 'r6' ? 'selected' : '' }}>R6 (Truk/Bus)</option>
                        </select>
                        @error('kategori_roda')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Informasi Umum -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-bold text-secondary">Informasi Umum</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Upload Foto -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Foto Kendaraan</label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                            name="foto" accept="image/*" onchange="previewImage(event)">
                        <small class="text-muted">Format: JPG, PNG, JPEG (Max: 2MB)</small>
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <!-- Preview Image -->
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px;">
                            <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage()">
                                <i class="bi bi-x-circle"></i> Hapus Foto
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Satfung Pengguna <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('satfung') is-invalid @enderror" 
                               name="satfung" value="{{ old('satfung') }}" required>
                        @error('satfung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Pengguna <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_pengguna') is-invalid @enderror" 
                               name="nama_pengguna" value="{{ old('nama_pengguna') }}" required>
                        @error('nama_pengguna')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Polisi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_polisi') is-invalid @enderror" 
                               name="no_polisi" value="{{ old('no_polisi') }}" required>
                        @error('no_polisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">NUP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nup') is-invalid @enderror" 
                               name="nup" value="{{ old('nup') }}" required>
                        @error('nup')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Spesifikasi Kendaraan -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-bold text-secondary">Spesifikasi Kendaraan</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Merek <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('merek') is-invalid @enderror" 
                               name="merek" value="{{ old('merek') }}" required>
                        @error('merek')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('type') is-invalid @enderror" 
                               name="type" value="{{ old('type') }}" required>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tahun Pembuatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('tahun') is-invalid @enderror" 
                               name="tahun" value="{{ old('tahun') }}" maxlength="4" required>
                        @error('tahun')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Warna <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('warna') is-invalid @enderror" 
                               name="warna" value="{{ old('warna') }}" required>
                        @error('warna')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Jenis Bahan Bakar <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('bahan_bakar') is-invalid @enderror" 
                               name="bahan_bakar" value="{{ old('bahan_bakar') }}" required>
                        @error('bahan_bakar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Detail Teknis -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-bold text-secondary">Detail Teknis</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Mesin <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_mesin') is-invalid @enderror" 
                               name="no_mesin" value="{{ old('no_mesin') }}" required>
                        @error('no_mesin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Rangka <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_rangka') is-invalid @enderror" 
                               name="no_rangka" value="{{ old('no_rangka') }}" required>
                        @error('no_rangka')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                        <select class="form-select @error('kondisi') is-invalid @enderror" name="kondisi" required>
                            <option value="">Pilih Kondisi</option>
                            <option value="BB" {{ old('kondisi') == 'BB' ? 'selected' : '' }}>BB - Baik</option>
                            <option value="RR" {{ old('kondisi') == 'RR' ? 'selected' : '' }}>RR - Rusak Ringan</option>
                            <option value="RB" {{ old('kondisi') == 'RB' ? 'selected' : '' }}>RB - Rusak Berat</option>
                        </select>
                        @error('kondisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi di bawah -->
        <div class="d-flex justify-content-between mb-4">
            <a href="{{ route('pengelolaan') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary px-5">
                <i class="bi bi-save"></i> Simpan Data
            </button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
// Preview Image before upload
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}

// Remove Image
function removeImage() {
    document.querySelector('input[name="foto"]').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('preview').src = '';
}

// Disable R6 HANYA jika POLSEK dipilih (POLRES dan PINJAM PAKAI boleh R6)
document.getElementById('satuanTypeSelect').addEventListener('change', function() {
    const kategoriSelect = document.getElementById('kategoriRodaSelect');
    const r6Option = kategoriSelect.querySelector('option[value="r6"]');
    
    if (this.value === 'polsek') {
        // POLSEK tidak boleh pilih R6
        r6Option.disabled = true;
        if (kategoriSelect.value === 'r6') {
            kategoriSelect.value = '';
        }
    } else {
        // POLRES dan PINJAM PAKAI boleh pilih R6
        r6Option.disabled = false;
    }
});

// Trigger on page load jika ada old value
window.addEventListener('DOMContentLoaded', function() {
    const satuanSelect = document.getElementById('satuanTypeSelect');
    if (satuanSelect.value) {
        satuanSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush