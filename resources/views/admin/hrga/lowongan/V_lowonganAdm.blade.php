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
        /* TAMBAHKAN CSS INI UNTUK MEMPERBAIKI FOOTER */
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
        
        .hero { 
            color: black;
            text-align: center; 
            padding: 20px 15px; 
            margin-bottom: 20px;
        }
        .lowongan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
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
            transition: transform 0.2s;
        }
        .lowongan-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        }
        .lowongan-card img {
            width: calc(100% - 20px);
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            margin: 10px;
        }
        .card-body { 
            padding: 14px 16px 16px; 
        }
        .card-header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }
        .card-body h6 { 
            color: #0d6efd;
            margin: 0;
            font-weight: 700;
            font-size: 1rem;
        }
        .card-body small { 
            color: #6c757d; 
            display: block;
            margin-bottom: 4px;
            font-size: 0.85rem;
        }
        .btn-detail {
            background-color: #0d6efd;
            color: white;
            border-radius: 6px;
            padding: 5px 14px;
            text-decoration: none;
            border: none;
            font-size: 13px;
            float: right;
            margin-top: 8px;
        }
        .btn-detail:hover {
            background-color: #0056b3;
            color: white;
        }
        .empty-state {
            text-align: center;
            grid-column: 1 / -1;
            padding: 50px 20px;
            color: #6c757d;
        }
        .empty-state h5 {
            font-weight: 600;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

@include('layouts.navbaradmin')

<!-- Bungkus semua konten utama dalam wrapper ini -->
<div class="main-content-wrapper">
    <div class="content-section">
        <section class="hero">
            <h4 class="mb-1">PT Putra Mega Nanditama</h4>
            <small class="opacity-75">Site Gunung Selan, Bengkulu Utara</small>
            <p class="mb-0 mt-2"><strong>Mining Talent, Digging Deep</strong></p>
        </section>

        <div class="container-fluid" style="max-width: 1200px;">
            <div class="d-flex justify-content-end mb-3 px-3">
                <a href="{{ route('admin.hrga.lowongan.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Tambah Lowongan
                </a>
            </div>
        </div>

        <section class="lowongan-grid">
            @forelse ($lowongans as $item)
                <div class="lowongan-card">
                    <img src="{{ $item->foto_url }}" alt="{{ $item->posisi }}">
                    
                    <div class="card-body">
                        <!-- Header posisi + batas akhir -->
                        <div class="card-header-flex">
                            <h6>{{ $item->posisi }}</h6>
                            <small class="text-danger">
                                <i class="fas fa-calendar-alt me-1"></i>{{ $item->batas_akhir_formatted }}
                            </small>
                        </div>
                        
                        <small><i class="fas fa-map-marker-alt text-primary me-1"></i>Bengkulu Utara</small>
                        <small><i class="fas fa-building text-primary me-1"></i>{{ $item->departement }}</small>
                        
                        <!-- Status dalam body -->
                        <span class="badge {{ $item->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $item->status }}
                        </span>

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
    </div>
    
    @include('partials.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>