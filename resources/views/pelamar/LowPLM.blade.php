<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lowongan Tersedia - PT Putra Mega Nanditama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Layout */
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
        
        /* Main content wrapper untuk flex layout */
        .main-content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        /* Content area yang akan expand */
        .content-section {
            flex: 1;
        }

        /* Hero Section */
        .hero { 
            color: black;
            text-align: center; 
            padding: 30px 15px; 
            margin-bottom: 20px;
        }

        .hero h2 {
            color: #0d6efd;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .hero small {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* Alert Styling */
        .alert {
            border-radius: 10px;
            border: none;
            margin: 0 15px 20px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .alert-success {
            background-color: #d1e7dd;
            color: #0a3622;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #58151c;
        }

        /* Lowongan Grid */
        .lowongan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            padding: 0 15px 40px;
            max-width: 1200px;
            margin: auto;
        }

        /* Lowongan Card */
        .lowongan-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .lowongan-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        /* Card Image */
        .lowongan-card img {
            width: calc(100% - 20px);
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin: 10px;
        }

        /* Card Header */
        .card-header-custom {
            background-color: #0d6efd;
            color: white;
            padding: 15px;
            margin: 0;
        }

        .card-header-custom h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .card-header-custom small {
            opacity: 0.85;
            font-size: 0.85rem;
        }

        /* Card Body */
        .card-body-custom { 
            padding: 16px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .card-meta {
            margin-bottom: 12px;
        }

        .card-meta small {
            display: block;
            color: #6c757d;
            font-size: 0.85rem;
            margin-bottom: 6px;
        }

        .card-meta i {
            color: #0d6efd;
            width: 14px;
        }

        /* Status Badge */
        .status-badges {
            margin-bottom: 15px;
        }

        .badge {
            font-size: 0.75rem;
            padding: 6px 10px;
            border-radius: 6px;
            margin-right: 8px;
        }

        .bg-success {
            background-color: #28a745 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }

        /* Card Footer */
        .card-footer-custom {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
            padding: 12px 16px;
            position: relative;
        }

        .btn-detail {
            background-color: #0d6efd;
            color: white;
            border-radius: 6px;
            padding: 5px 14px;
            text-decoration: none;
            border: none;
            font-size: 13px;
            font-weight: 500;
            position: absolute;
            bottom: 12px;
            right: 16px;
            transition: all 0.2s ease;
        }

        .btn-detail:hover {
            background-color: #0056b3;
            color: white;
            transform: translateY(-1px);
        }

        .btn-detail i {
            margin-right: 6px;
        }

        /* Empty State */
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
            margin-bottom: 10px;
            color: #495057;
        }

        .empty-state p {
            margin-bottom: 25px;
            color: #6c757d;
        }

        .empty-state .btn {
            background-color: #0d6efd;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
        }

        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin: 30px 0;
            padding: 0 15px;
        }

        .pagination .page-link {
            color: #0d6efd;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            margin: 0 2px;
        }

        .pagination .page-link:hover {
            background-color: #0d6efd;
            color: white;
        }

        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .lowongan-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 0 10px 30px;
            }

            .hero {
                padding: 20px 10px;
            }

            .alert {
                margin: 0 10px 15px;
            }
        }
    </style>
</head>
<body>

@include('layouts.navbaradmin')

<div class="main-content-wrapper">
    <div class="content-section">
        <!-- Hero Section -->
        <section class="hero">
            <h2>
                <i class="fas fa-briefcase me-2"></i>Lowongan Tersedia
            </h2>
            <small>PT Putra Mega Nanditama - Mining Talent, Digging Deep</small>
        </section>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Error Alert -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Lowongan Grid -->
        <section class="lowongan-grid">
            @if($lowongans->count() > 0)
                @foreach($lowongans as $lowongan)
                    <div class="lowongan-card">
                        @if($lowongan->foto)
                            <img src="{{ $lowongan->foto_url }}" alt="{{ $lowongan->posisi }}">
                        @endif
                        
                        <div class="card-header-custom">
                            <h5>{{ $lowongan->posisi }}</h5>
                            <small>{{ $lowongan->departement }}</small>
                        </div>
                        
                        <div class="card-body-custom">
                            <div class="card-meta">
                                <small>
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    Batas: {{ $lowongan->batas_akhir_formatted ?? '-' }}
                                </small>
                                <small>
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    Bengkulu Utara
                                </small>
                            </div>
                            
                            <div class="status-badges">
                                @if($lowongan->is_active)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>Tidak Aktif
                                    </span>
                                @endif
                                
                                @if(in_array($lowongan->id, $userLamarans))
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Sudah Melamar
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="card-footer-custom">
                            {{-- ✅ PERBAIKAN: Gunakan route dengan prefix pelamar --}}
                            <a href="{{ route('pelamar.lowongan.show', $lowongan->id) }}" class="btn-detail">
                                <i class="fas fa-eye me-1"></i>Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="fas fa-briefcase fa-4x"></i>
                    <h5>Belum ada lowongan tersedia</h5>
                    <p>Lowongan akan muncul di sini ketika tersedia</p>
                </div>
            @endif
        </section>

        <!-- Pagination -->
        @if($lowongans->count() > 0)
            <div class="pagination-wrapper">
                {{ $lowongans->links() }}
            </div>
        @endif
    </div>
    
   @include('partials.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>