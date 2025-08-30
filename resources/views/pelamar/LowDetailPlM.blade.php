<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $lowongan->posisi }} - PT Putra Mega Nanditama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .detail-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }

        .detail-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .detail-card .card-header {
            background-color: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            padding: 20px;
        }

        .detail-card .card-header h4 {
            margin: 0;
            color: #495057;
            font-weight: 700;
        }

        .detail-card .card-body {
            padding: 25px;
        }

        .job-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .badge-status {
            font-size: 0.9rem;
            padding: 8px 15px;
            border-radius: 20px;
        }

        .job-meta {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .job-meta .row > div {
            margin-bottom: 15px;
        }

        .job-meta strong {
            color: #495057;
            display: block;
            margin-bottom: 5px;
        }

        .job-meta span {
            color: #6c757d;
        }

        .requirements-list {
            list-style: none;
            padding: 0;
        }

        .requirements-list li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            position: relative;
            padding-left: 25px;
        }

        .requirements-list li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
        }

        .requirements-list li:last-child {
            border-bottom: none;
        }

        .btn-apply {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
            color: white;
        }

        .btn-applied {
            background: #6c757d;
            cursor: not-allowed;
        }

        .btn-blocked {
            background: #dc3545;
            cursor: not-allowed;
            color: white;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            padding: 10px 25px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #5a6268;
            color: white;
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }

        .warning-box {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .warning-box h6 {
            color: #856404;
            margin-bottom: 10px;
        }

        .warning-box p {
            color: #856404;
            margin-bottom: 0;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

@include('layouts.navbaradmin')

<div class="detail-header">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-3">{{ $lowongan->posisi }}</h1>
                <p class="lead mb-0">
                    <i class="fas fa-building me-2"></i>{{ $lowongan->departement }} - PT Putra Mega Nanditama
                </p>
            </div>
            <div class="col-md-4 text-end">
                @if($lowongan->is_active)
                    <span class="badge badge-status bg-success">
                        <i class="fas fa-check-circle me-2"></i>Lowongan Aktif
                    </span>
                @else
                    <span class="badge badge-status bg-danger">
                        <i class="fas fa-times-circle me-2"></i>Lowongan Ditutup
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="container">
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

    <div class="row">
        <div class="col-md-8">
            @if($lowongan->foto)
            <div class="detail-card">
                <div class="card-body">
                    <img src="{{ $lowongan->foto_url }}" alt="{{ $lowongan->posisi }}" class="job-image">
                </div>
            </div>
            @endif

            <div class="detail-card">
                <div class="card-header">
                    <h4><i class="fas fa-info-circle me-2"></i>Deskripsi Pekerjaan</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted lh-lg">
                        {{ $lowongan->deskripsi ?? 'Deskripsi pekerjaan akan diinformasikan lebih lanjut.' }}
                    </p>
                </div>
            </div>

            <div class="detail-card">
                <div class="card-header">
                    <h4><i class="fas fa-list-check me-2"></i>Persyaratan</h4>
                </div>
                <div class="card-body">
                    @if($lowongan->persyaratan)
                        <ul class="requirements-list">
                            @foreach(explode("\n", $lowongan->persyaratan) as $requirement)
                                @if(trim($requirement))
                                    <li>{{ trim($requirement) }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Persyaratan akan diinformasikan lebih lanjut.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="detail-card">
                <div class="card-header">
                    <h4><i class="fas fa-calendar-alt me-2"></i>Informasi Lowongan</h4>
                </div>
                <div class="card-body">
                    <div class="job-meta">
                        <div class="row">
                            <div class="col-12">
                                <strong>Departemen:</strong>
                                <span>{{ $lowongan->departement }}</span>
                            </div>
                            <div class="col-12">
                                <strong>Batas Akhir:</strong>
                                <span class="{{ $lowongan->is_expired ? 'text-danger' : 'text-success' }}">
                                    {{ $lowongan->batas_akhir_formatted ?? 'Tidak ditentukan' }}
                                </span>
                            </div>
                            <div class="col-12">
                                <strong>Lokasi:</strong>
                                <span>Bengkulu Utara</span>
                            </div>
                            <div class="col-12">
                                <strong>Jenis:</strong>
                                <span>Full Time</span>
                            </div>
                            <div class="col-12">
                                <strong>Status:</strong>
                                @if($lowongan->is_active)
                                    <span class="text-success fw-bold">Aktif</span>
                                @else
                                    <span class="text-danger fw-bold">Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($hasAppliedAnywhere && !$hasApplied)
                        <div class="warning-box">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Informasi Penting</h6>
                            <p>Anda sudah melamar untuk posisi <strong>"{{ $anyLamaran->lowongan->posisi }}"</strong>. Setiap pelamar hanya dapat melamar satu posisi saja.</p>
                        </div>
                    @endif

                    <div class="d-grid gap-2">
                        @if($hasApplied)
                            <button class="btn btn-applied btn-lg" disabled>
                                <i class="fas fa-check me-2"></i>Sudah Melamar
                            </button>
                            @if($lamaran)
                                <small class="text-muted text-center">
                                    Status: <strong>{{ ucfirst($lamaran->status) }}</strong><br>
                                    Tanggal Lamaran: {{ $lamaran->created_at->format('d M Y') }}
                                </small>
                            @endif
                        @elseif($hasAppliedAnywhere)
                            <button class="btn btn-blocked btn-lg" disabled>
                                <i class="fas fa-ban me-2"></i>Tidak Dapat Melamar
                            </button>
                            <small class="text-muted text-center">
                                Anda sudah melamar posisi lain:<br>
                                <strong>"{{ $anyLamaran->lowongan->posisi }}"</strong><br>
                                pada {{ $anyLamaran->created_at->format('d M Y') }}
                            </small>
                        @elseif($lowongan->batas_akhir && \Carbon\Carbon::parse($lowongan->batas_akhir)->isPast())
                            <button class="btn btn-blocked btn-lg" disabled>
                                <i class="fas fa-clock me-2"></i>Batas Waktu Habis
                            </button>
                            <small class="text-danger text-center">
                                Batas waktu melamar telah berakhir pada:<br>
                                <strong>{{ $lowongan->batas_akhir_formatted }}</strong>
                            </small>
                        @elseif(!$lowongan->is_active)
                            <button class="btn btn-applied btn-lg" disabled>
                                <i class="fas fa-times me-2"></i>Lowongan Ditutup
                            </button>
                        @else
                            <form action="{{ route('pelamar.lowongan.apply', $lowongan->id) }}" method="POST" 
                                  onsubmit="return confirm('Anda yakin ingin melamar posisi ini? Setelah melamar, Anda tidak dapat melamar posisi lain.')">
                                @csrf
                                <button type="submit" class="btn btn-apply btn-lg w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Lamar Sekarang
                                </button>
                            </form>
                            <small class="text-warning text-center mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Perhatian: Setelah melamar, Anda tidak dapat melamar posisi lain.
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ route('pelamar.lowongan.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Lowongan
                </a>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>