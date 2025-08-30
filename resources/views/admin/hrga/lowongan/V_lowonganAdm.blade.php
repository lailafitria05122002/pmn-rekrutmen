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
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .content-section {
            flex: 1;
        }
        
        .hero { 
            color: black;
            text-align: center; 
            padding: 20px 15px; 
            margin-bottom: 20px;
        }

        .lowongan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 0 15px 40px;
            max-width: 1200px;
            margin: auto;
        }

        .lowongan-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .lowongan-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }

        .card-image {
            width: 100%;
            height: 180px;
            overflow: hidden;
            position: relative;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .lowongan-card:hover .card-image img {
            transform: scale(1.05);
        }

        .card-content {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .card-header {
            margin-bottom: 12px;
        }

        .card-title {
            color: #0d6efd;
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0 0 8px 0;
            line-height: 1.3;
        }

        .card-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 12px;
        }

        .card-meta-item {
            color: #6c757d;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .card-meta-item i {
            width: 14px;
            text-align: center;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #f1f3f4;
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-detail {
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 6px 16px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: background-color 0.2s;
            font-weight: 500;
        }

        .btn-detail:hover {
            background-color: #0056b3;
            color: white;
        }

        .deadline {
            color: #dc3545;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .empty-state {
            text-align: center;
            grid-column: 1 / -1;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state i {
            color: #dee2e6;
            margin-bottom: 20px;
        }

        .empty-state h5 {
            font-weight: 600;
            margin-bottom: 12px;
            color: #495057;
        }

        .add-btn {
            background-color: #0d6efd;
            border: none;
            transition: all 0.2s;
        }

        .add-btn:hover {
            background-color: #0056b3;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

@include('layouts.navbaradmin')

<div class="main-content-wrapper">
    <div class="content-section">
        <section class="hero">
            <h4 class="mb-1">PT Putra Mega Nanditama</h4>
            <small class="opacity-75">Site Gunung Selan, Bengkulu Utara</small>
            <p class="mb-0 mt-2"><strong>Mining Talent, Digging Deep</strong></p>
        </section>

        <div class="container-fluid" style="max-width: 1200px;">
            <div class="d-flex justify-content-end mb-3 px-3">
                <a href="{{ route('admin.hrga.lowongan.create') }}" class="btn btn-primary btn-sm add-btn">
                    <i class="fas fa-plus me-2"></i>Tambah Lowongan
                </a>
            </div>
        </div>

        <section class="lowongan-grid">
            @forelse ($lowongans as $item)
                <article class="lowongan-card">
                    <div class="card-image">
                        <img src="{{ $item->foto_url }}" alt="{{ $item->posisi }}">
                    </div>
                    
                    <div class="card-content">
                        <header class="card-header">
                            <h6 class="card-title">{{ $item->posisi }}</h6>
                            <div class="deadline">
                                <i class="fas fa-calendar-alt me-1"></i>{{ $item->batas_akhir_formatted }}
                            </div>
                        </header>
                        
                        <div class="card-meta">
                            <div class="card-meta-item">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                <span>Bengkulu Utara</span>
                            </div>
                            <div class="card-meta-item">
                                <i class="fas fa-building text-primary"></i>
                                <span>{{ $item->departement }}</span>
                            </div>
                        </div>

                        <footer class="card-footer">
                            <span class="badge status-badge {{ $item->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                            <a href="{{ route('admin.hrga.lowongan.show', $item->id) }}" class="btn-detail">
                                Detail
                            </a>
                        </footer>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i class="fas fa-briefcase fa-4x"></i>
                    <h5>Belum ada lowongan</h5>
                    <p class="mb-3">Tambahkan lowongan kerja pertama untuk PT Putra Mega Nanditama</p>
                    <a href="{{ route('admin.hrga.lowongan.create') }}" class="btn btn-primary add-btn">
                        <i class="fas fa-plus me-2"></i>Tambah Lowongan Pertama
                    </a>
                </div>
            @endforelse
        </section>

        @if($lowongans->hasPages())
            <div class="d-flex justify-content-center mt-4 mb-4">
                {{ $lowongans->links() }}
            </div>
        @endif
    </div>
    
    @include('partials.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>