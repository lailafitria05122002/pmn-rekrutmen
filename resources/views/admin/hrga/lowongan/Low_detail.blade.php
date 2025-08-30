@extends('layouts.app')

@section('title', 'Detail Lowongan - ' . $lowongan->posisi)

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
    .info-box {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 10px;
    }
    .info-box label {
        color: #6c757d;
        font-size: 0.8rem;
        margin-bottom: 2px;
        display: block;
    }
    .info-box .value {
        color: #212529;
        font-weight: 500;
    }
</style>

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    
                    @if($lowongan->foto)
                        <div class="mb-3 text-center">
                            <img src="{{ $lowongan->foto_url }}" alt="{{ $lowongan->posisi }}" 
                                 class="img-thumbnail" style="max-width: 200px; max-height: 150px; object-fit: cover;">
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="info-box">
                                <label>Posisi Lowongan</label>
                                <div class="value">{{ $lowongan->posisi }}</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-2">
                            <div class="info-box">
                                <label>Departement</label>
                                <div class="value">{{ $lowongan->departement }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="info-box">
                            <label>Deskripsi Pekerjaan</label>
                            <div class="value" style="white-space: pre-line;">{{ $lowongan->deskripsi }}</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="info-box">
                                <label>Batas Akhir Pendaftaran</label>
                                <div class="value text-danger">
                                    <i class="fas fa-calendar-alt me-1"></i>{{ $lowongan->batas_akhir_formatted }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-2">
                            <div class="info-box">
                                <label>Status Lowongan</label>
                                <span class="badge {{ $lowongan->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($lowongan->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-1"></i>
                            <strong>Info:</strong> Lowongan ini 
                            @if($lowongan->is_active)
                                masih aktif dan menerima lamaran.
                            @else
                                sudah tidak aktif atau melewati batas waktu.
                            @endif
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <button onclick="deleteLowongan({{ $lowongan->id }})" class="btn btn-outline-danger btn-sm px-3">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </button>
                        <a href="{{ route('admin.hrga.lowongan.edit', $lowongan->id) }}" class="btn btn-outline-primary btn-sm px-3">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('admin.hrga.lowongan.index') }}" class="btn btnsubmit btn-sm px-3">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                    
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-3">
                <i class="fas fa-trash-alt fa-2x text-danger mb-2"></i>
                <p class="mb-1">Yakin ingin menghapus lowongan ini?</p>
                <small class="text-muted">Data tidak dapat dikembalikan.</small>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-sm" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')
@endsection

@push('scripts')
<script>
let deleteId = null;

function deleteLowongan(id) {
    deleteId = id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirmDelete').addEventListener('click', function() {
    if (!deleteId) return;
    
    fetch(`/admin/hrga/lowongan/${deleteId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            showAlert('success', data.message);
            setTimeout(() => {
                window.location.href = '{{ route("admin.hrga.lowongan.index") }}';
            }, 1500);
        } else {
            showAlert('error', data.message || 'Terjadi kesalahan');
        }
    })
    .catch(() => showAlert('error', 'Terjadi kesalahan sistem'));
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