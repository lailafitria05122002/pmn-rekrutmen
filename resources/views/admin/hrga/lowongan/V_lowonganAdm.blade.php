<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Lowongan - Admin HRGA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero { 
            color: black;
            text-align: center; 
            padding: 20px 15px; 
            margin-bottom: 20px;
        }
        .lowongan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 15px;
            padding: 0 15px 30px;
            max-width: 1200px;
            margin: auto;
        }
        .lowongan-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            position: relative;
            transition: transform 0.2s;
        }
        .lowongan-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .lowongan-card img {
            width: 100%;
            height: 140px;
            object-fit: cover;
        }
        .card-body { 
            padding: 12px; 
        }
        .card-body h6 { 
            color: #212529;
            margin-bottom: 4px;
            font-weight: 600;
        }
        .card-body small { 
            color: #6c757d; 
            display: block;
            margin-bottom: 2px;
        }
        .btn-detail {
            background-color: #0d6efd;
            color: white;
            border-radius: 4px;
            padding: 4px 12px;
            text-decoration: none;
            border: none;
            font-size: 12px;
            float: right;
            margin-top: 8px;
        }
        .btn-detail:hover {
            background-color: #0056b3;
            color: white;
        }
        .status-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .actions-group {
            position: absolute;
            top: 8px;
            right: 8px;
            display: flex;
            gap: 4px;
        }
        .action-btn {
            width: 26px;
            height: 26px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            font-size: 11px;
        }
        .empty-state {
            text-align: center;
            grid-column: 1 / -1;
            padding: 40px 20px;
            color: #6c757d;
        }
    </style>
</head>
<body>

@include('layouts.navbaradmin')

<section class="hero">
    <h4 class="mb-1">PT Putra Mega Nanditama</h4>
    <small class="opacity-75">Site Gunung Selan, Bengkulu Utara</small>
    <p class="mb-0 mt-2"><strong>Mining Talent, Digging Deep</strong></p>
</section>

<div class="container-fluid" style="max-width: 1200px;">
    <div class="d-flex justify-content-between align-items-center mb-3 px-3">
        <h5 class="mb-0">Kelola Lowongan</h5>
        <a href="{{ route('admin.hrga.lowongan.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Tambah Lowongan
        </a>
    </div>
</div>

<section class="lowongan-grid">
    @forelse ($lowongans as $item)
        <div class="lowongan-card">
            <span class="status-badge {{ $item->status === 'aktif' ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                {{ $item->status }}
            </span>
            
            <div class="actions-group">
                <a href="{{ route('admin.hrga.lowongan.edit', $item->id) }}" class="action-btn btn-warning">
                    <i class="fas fa-edit"></i>
                </a>
                <button onclick="deleteLowongan({{ $item->id }})" class="action-btn btn-danger">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <img src="{{ $item->foto_url }}" alt="{{ $item->posisi }}">
            <div class="card-body">
                <small><i class="fas fa-map-marker-alt text-primary me-1"></i>Bengkulu Utara</small>
                <h6>{{ $item->posisi }}</h6>
                <small><i class="fas fa-building text-primary me-1"></i>{{ $item->departement }}</small>
                <small class="text-danger">
                    <i class="fas fa-calendar-alt me-1"></i>{{ $item->batas_akhir_formatted }}
                </small>
                <a href="{{ route('admin.hrga.lowongan.show', $item->id) }}" class="btn-detail">Detail</a>
                <div class="clearfix"></div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <i class="fas fa-briefcase fa-3x mb-3"></i>
            <h5>Belum ada lowongan</h5>
            <p>Tambahkan lowongan kerja pertama untuk PT Putra Mega Nanditama</p>
            <a href="{{ route('admin.hrga.lowongan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Tambah Lowongan Pertama
            </a>
        </div>
    @endforelse
</section>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            location.reload();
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

@if(session('success'))
    showAlert('success', '{{ session('success') }}');
@endif

@if(session('error'))
    showAlert('error', '{{ session('error') }}');
@endif
</script>

</body>
</html>