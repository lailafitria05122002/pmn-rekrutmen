@extends('layouts.app')

@section('title', 'Edit Lowongan - ' . $lowongan->posisi)

@section('content')
@include('layouts.navbaradmin')

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-edit me-2"></i>
                        <div>
                            <h6 class="mb-0">Edit Lowongan</h6>
                            <small>PT Putra Mega Nanditama</small>
                        </div>
                    </div>
                    <a href="{{ route('admin.hrga.lowongan.show', $lowongan->id) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>

                <div class="card-body p-3">
                    <form id="updateForm" action="{{ route('admin.hrga.lowongan.update', $lowongan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Posisi Lowongan</label>
                                <input type="text" name="posisi" class="form-control form-control-sm @error('posisi') is-invalid @enderror" 
                                       value="{{ old('posisi', $lowongan->posisi) }}" placeholder="Contoh: Software Developer" required>
                                @error('posisi')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Departement</label>
                                <select name="departement" class="form-select form-select-sm @error('departement') is-invalid @enderror" required>
                                    <option value="">Pilih Departement</option>
                                    @php
                                        $departments = ['Mining Operations','Heavy Equipment','Safety & HSE','Engineering','Administration','Human Resources','Finance','IT'];
                                    @endphp
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept }}" {{ old('departement', $lowongan->departement) == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                    @endforeach
                                </select>
                                @error('departement')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold">Deskripsi Pekerjaan</label>
                            <textarea name="deskripsi" rows="4" class="form-control form-control-sm @error('deskripsi') is-invalid @enderror" 
                                      placeholder="Jelaskan detail pekerjaan..." required>{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                            <small class="text-muted">Minimal 100 karakter</small>
                            @error('deskripsi')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Batas Akhir Pendaftaran</label>
                                <input type="date" name="batas_akhir" class="form-control form-control-sm @error('batas_akhir') is-invalid @enderror" 
                                       value="{{ old('batas_akhir', $lowongan->batas_akhir?->format('Y-m-d')) }}" required>
                                @error('batas_akhir')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Status Lowongan</label>
                                <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror" required>
                                    <option value="aktif" {{ old('status', $lowongan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="tidak_aktif" {{ old('status', $lowongan->status) == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Foto Lowongan</label>
                            <input type="file" name="foto" class="form-control form-control-sm @error('foto') is-invalid @enderror" 
                                   accept="image/*" onchange="previewImage(this)">
                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                            @error('foto')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                            
                            @if($lowongan->foto)
                                <div class="mt-2">
                                    <small class="text-muted d-block">Foto saat ini:</small>
                                    <div class="position-relative d-inline-block">
                                        <img src="{{ $lowongan->foto_url }}" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                                    </div>
                                </div>
                            @endif
                            
                            <div id="imagePreview" class="mt-2 d-none">
                                <small class="text-success d-block">Foto baru:</small>
                                <div class="position-relative d-inline-block">
                                    <img id="previewImg" src="" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle" 
                                            style="width: 25px; height: 25px; padding: 0;" onclick="removeImage()">
                                        <i class="fas fa-times small"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.hrga.lowongan.show', $lowongan->id) }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="reset" class="btn btn-outline-primary btn-sm px-3">
                                <i class="fas fa-undo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                <i class="fas fa-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@include('partials.footer')
@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('d-none');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.querySelector('input[name="foto"]').value = '';
    document.getElementById('imagePreview').classList.add('d-none');
    document.getElementById('previewImg').src = '';
}

document.getElementById('updateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => {
                window.location.href = '{{ route("admin.hrga.lowongan.show", $lowongan->id) }}';
            }, 1500);
        } else {
            showAlert('error', data.message || 'Terjadi kesalahan');
        }
    })
    .catch(error => {
        showAlert('error', 'Terjadi kesalahan sistem');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    const alertElement = document.createElement('div');
    alertElement.className = `alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
    alertElement.style.zIndex = '9999';
    alertElement.innerHTML = `
        <i class="fas ${iconClass} me-2"></i>${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertElement);
    setTimeout(() => alertElement.remove(), 4000);
}
</script>
@endpush