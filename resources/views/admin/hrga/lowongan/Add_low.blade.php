@extends('layouts.app')

@section('title', 'Tambah Lowongan - PT Putra Mega Nanditama')

@section('content')
@include('layouts.navbaradmin')

<style>
    .btnsubmit {
        background-color: #0d6efd;
        color: white;
    }
    .btnsubmit:hover {
        background-color: #0056b3;
        color: white;
    }
    .container {
        margin-bottom: 40px;
    }
</style>

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <form action="{{ route('admin.hrga.lowongan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Posisi Lowongan</label>
                                <input type="text" name="posisi" class="form-control form-control-sm @error('posisi') is-invalid @enderror" 
                                       value="{{ old('posisi') }}" placeholder="Contoh: Software Developer" required>
                                @error('posisi')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-2">
                                 <label class="form-label small fw-bold">Departement</label>          
                                 <input type="text" name="departement" class="form-control form-control-sm @error('departement') is-invalid @enderror" 
                                       value="{{ old('departement') }}" placeholder="Contoh: Software Developer" required>
                                @error('departement')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold">Deskripsi Pekerjaan</label>
                            <textarea name="deskripsi" rows="4" class="form-control form-control-sm @error('deskripsi') is-invalid @enderror" 
                                      placeholder="Jelaskan detail pekerjaan..." required>{{ old('deskripsi') }}</textarea>
                            <small class="text-muted">Minimal 100 karakter</small>
                            @error('deskripsi')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Batas Akhir Pendaftaran</label>
                                <input type="date" name="batas_akhir" class="form-control form-control-sm @error('batas_akhir') is-invalid @enderror" 
                                       value="{{ old('batas_akhir') }}" required>
                                @error('batas_akhir')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Status Lowongan</label>
                                <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror" required>
                                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Foto Lowongan (Opsional)</label>
                            <input type="file" name="foto" class="form-control form-control-sm @error('foto') is-invalid @enderror" 
                                   accept="image/*" onchange="previewImage(this)">
                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                            @error('foto')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                            
                            <div id="imagePreview" class="mt-2 d-none">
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
                            <a href="{{ route('admin.hrga.lowongan.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="reset" class="btn btn-outline-primary btn-sm px-3">
                                <i class="fas fa-undo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btnsubmit btn-sm px-3">
                                    Simpan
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
</script>
@endpush