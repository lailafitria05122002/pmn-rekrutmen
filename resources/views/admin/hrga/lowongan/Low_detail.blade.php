@extends('layouts.app')

@section('title', 'Detail Lowongan - ' . $lowongan->posisi)

@section('content')
@include('layouts.navbaradmin')

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-eye me-2"></i>
                        <div>
                            <h6 class="mb-0">Detail Lowongan</h6>
                            <small>PT Putra Mega Nanditama</small>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.hrga.lowongan.edit', $lowongan->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('admin.hrga.lowongan.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if($lowongan->foto)
                        <img src="{{ $lowongan->foto_url }}" alt="{{ $lowongan->posisi }}" 
                             class="img-fluid w-100" style="max-height: 200px; object-fit: cover;">
                    @endif
                    
                    <div class="p-3">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="d-flex align-items-start justify-content-between mb-2">
                                    <div>
                                        <h5 class="text-primary mb-1">{{ $lowongan->posisi }}</h5>
                                        <p class="text-muted small mb-0">
                                            <i class="fas fa-building me-1"></i>{{ $lowongan->departement }}
                                        </p>
                                        <p class="text-muted small mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>Site Gunung Selan, Bengkulu Utara
                                        </p>
                                    </div>
                                    <span class="badge {{ $lowongan->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($lowongan->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="bg-light rounded p-2">
                                    <small class="text-muted d-block">Batas Akhir</small>
                                    <strong class="text-danger">
                                        <i class="fas fa-calendar-alt me-1"></i>{{ $lowongan->batas_akhir_formatted }}
                                    </strong>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="mb-3">
                            <h6 class="text-primary mb-2">
                                <i class="fas fa-file-alt me-2"></i>Deskripsi Pekerjaan
                            </h6>
                            <div class="bg-light rounded p-3">
                                <p class="mb-0" style="white-space: pre-line;">{{ $lowongan->deskripsi }}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="bg-primary bg-opacity-10 rounded p-2 mb-2">
                                    <small class="text-muted d-block">Departement</small>
                                    <strong class="text-primary">{{ $lowongan->departement }}</strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-primary bg-opacity-10 rounded p-2 mb-2">
                                    <small class="text-muted d-block">Status</small>
                                    <strong class="text-primary">{{ ucfirst($lowongan->status) }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="bg-warning bg-opacity-10 border border-warning rounded p-2 mt-3">
                            <small class="text-warning">
                                <i class="fas fa-info-circle me-1"></i>
                                <strong>Info:</strong> Lowongan ini 
                                @if($lowongan->is_active)
                                    masih aktif dan menerima lamaran.
                                @else
                                    sudah tidak aktif atau melewati batas waktu.
                                @endif
                            </small>
                        </div>

                        <div class="d-flex gap-2 justify-content-end mt-3">
                            <button onclick="deleteLowongan({{ $lowongan->id }})" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash me-1"></i>Hapus
                            </button>
                            <a href="{{ route('admin.hrga.lowongan.edit', $lowongan->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit me-1"></i>Edit Lowongan
                            </a>
                        </div>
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