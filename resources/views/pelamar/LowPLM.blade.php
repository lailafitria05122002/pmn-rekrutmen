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

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .alert-info .alert-title {
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .alert-info .alert-title i {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        .lowongan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            padding: 0 15px 40px;
            max-width: 1200px;
            margin: auto;
        }

        .lowongan-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .lowongan-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .lowongan-card.applied {
            border: 2px solid #28a745;
            background: linear-gradient(135deg, #ffffff 0%, #f8fff8 100%);
        }

        .lowongan-card.blocked {
            opacity: 0.7;
            border: 2px solid #ffc107;
            background: linear-gradient(135deg, #ffffff 0%, #fffef8 100%);
        }

        .lowongan-card.blocked:hover {
            transform: translateY(-2px);
        }

        .lowongan-card img {
            width: calc(100% - 20px);
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin: 10px;
        }

        .card-header-custom {
            background-color: #0d6efd;
            color: white;
            padding: 15px;
            margin: 0;
        }

        .card-header-custom.applied {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .card-header-custom.blocked {
            background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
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

        .status-badges {
            margin-bottom: 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .badge {
            font-size: 0.75rem;
            padding: 6px 10px;
            border-radius: 6px;
        }

        .bg-success {
            background-color: #28a745 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }

        .bg-warning {
            background-color: #ffc107 !important;
            color: #000 !important;
        }

        .bg-info {
            background-color: #17a2b8 !important;
        }

        .application-indicator {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
        }

        .application-indicator .badge {
            font-size: 0.7rem;
            padding: 4px 8px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card-footer-custom {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
            padding: 12px 16px;
            position: relative;
            min-height: 50px;
        }

        .card-footer-custom.applied {
            background-color: #f8fff8;
            border-top-color: #28a745;
        }

        .card-footer-custom.blocked {
            background-color: #fffef8;
            border-top-color: #ffc107;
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

        .status-text {
            font-size: 0.8rem;
            color: #6c757d;
            position: absolute;
            bottom: 12px;
            left: 16px;
            max-width: calc(100% - 100px);
        }

        .status-text.applied {
            color: #28a745;
            font-weight: 600;
        }

        .status-text.blocked {
            color: #856404;
            font-weight: 600;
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

            .application-indicator {
                top: 5px;
                right: 5px;
            }
        }
    </style>
</head>
<body>

@include('layouts.navbaradmin')

<div class="main-content-wrapper">
    <div class="content-section">
        <section class="hero">
            <h2>
                <i class="fas fa-briefcase me-2"></i>Lowongan Tersedia
            </h2>
            <small>PT Putra Mega Nanditama - Mining Talent, Digging Deep</small>
        </section>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <section class="lowongan-grid">
            @if($lowongans->count() > 0)
                @foreach($lowongans as $lowongan)
                    @php
                        $isAppliedHere = isset($userLamaran) && $userLamaran && $userLamaran->lowongan_id == $lowongan->id;
                        $isBlockedHere = isset($userHasApplied) && $userHasApplied && !$isAppliedHere;
                        $isExpired = $lowongan->batas_akhir && \Carbon\Carbon::parse($lowongan->batas_akhir)->isPast();
                        
                        $cardClass = $isAppliedHere ? 'applied' : ($isBlockedHere || $isExpired ? 'blocked' : '');
                        $headerClass = $isAppliedHere ? 'applied' : ($isBlockedHere || $isExpired ? 'blocked' : '');
                        $footerClass = $isAppliedHere ? 'applied' : ($isBlockedHere || $isExpired ? 'blocked' : '');
                    @endphp
                    
                    <div class="lowongan-card {{ $cardClass }}">
                        @if($isAppliedHere)
                            <div class="application-indicator">
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>Sudah Melamar
                                </span>
                            </div>
                        @elseif($isExpired)
                            <div class="application-indicator">
                                <span class="badge bg-danger">
                                    <i class="fas fa-clock me-1"></i>Batas Waktu Habis
                                </span>
                            </div>
                        @elseif($isBlockedHere)
                            <div class="application-indicator">
                                <span class="badge bg-warning">
                                    <i class="fas fa-ban me-1"></i>Tidak Dapat Melamar
                                </span>
                            </div>
                        @endif

                        @if($lowongan->foto)
                            <img src="{{ $lowongan->foto_url }}" alt="{{ $lowongan->posisi }}">
                        @endif
                        
                        <div class="card-header-custom {{ $headerClass }}">
                            <h5>{{ $lowongan->posisi }}</h5>
                            <small>{{ $lowongan->departement }}</small>
                        </div>
                        
                        <div class="card-body-custom">
                            <div class="card-meta">
                                <small class="{{ $isExpired ? 'text-danger' : '' }}">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    Batas: {{ $lowongan->batas_akhir_formatted ?? '-' }}
                                    @if($isExpired)
                                        (Berakhir)
                                    @endif
                                </small>
                                <small>
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    Bengkulu Utara
                                </small>
                            </div>
                            
                            <div class="status-badges">
                                @if($isExpired)
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>Batas Waktu Habis
                                    </span>
                                @elseif($lowongan->is_active)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>Tidak Aktif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="card-footer-custom {{ $footerClass }}">
                            @if($isAppliedHere)
                                <div class="status-text applied">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Lamaran Dikirim
                                </div>
                            @elseif($isExpired)
                                <div class="status-text blocked">
                                    <i class="fas fa-clock me-1"></i>
                                    Batas waktu habis
                                </div>
                            @elseif($isBlockedHere)
                                <div class="status-text blocked">
                                    <i class="fas fa-lock me-1"></i>
                                    Sudah melamar tempat lain
                                </div>
                            @endif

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