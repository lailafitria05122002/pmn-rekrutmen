<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard HRGA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }

    .btn-yellow {
      background-color: #FFD000;
      border: none;
      font-weight: bold;
      color: black;
      padding: 10px 25px;
      border-radius: 10px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.2);
    }

    .btn-yellow:hover {
      background-color: #e6c000;
    }

    .stat-card {
      padding: 20px;
      color: white;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }

    .stat-card:hover {
      transform: translateY(-2px);
    }

    .footer {
      background-color: #2c2c2c;
      color: white;
      padding: 40px 20px;
    }

    .footer a {
      color: white;
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    .stat-number {
      font-size: 2rem;
      font-weight: bold;
    }

    .stat-label {
      font-size: 0.9rem;
      opacity: 0.9;
    }
  </style>
</head>
<body>

{{-- ✅ Navbar --}}
@include('layouts.navbaradmin')

{{-- ✅ Hero Section --}}
<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4 text-center mb-4 mb-md-0">
        <img src="{{ asset('logo.jpg') }}" alt="Logo" width="200">
      </div>
      <div class="col-md-8">
        <h1 class="fw-bold">Welcome To</h1>
        <h2 class="fw-bold">Pusat Lowongan Pekerjaan Khusus <br>PT Putra Maga Nanditama</h2>
        <p class="fw-semibold text-secondary">Admin HRGA Side</p>
        <a href="{{ route('admin.hrga.lowongan.index') }}" class="btn btn-yellow mt-2">Kelola Lowongan Sekarang →</a>
      </div>
    </div>
  </div>
</section>

{{-- ✅ Statistik Section --}}
<section class="py-5">
  <div class="container">
    <h3 class="mb-4 fw-bold text-center">Statistik Dashboard</h3>
    
    {{-- Statistik Utama --}}
    <div class="row g-4 mb-5">
      <div class="col-md-3">
        <div class="stat-card bg-primary">
          <div class="stat-label">Jumlah Lowongan Aktif</div>
          <div class="stat-number">{{ $lowonganAktif }}</div>
          <small>Posisi</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-info">
          <div class="stat-label">Total Pelamar Aktif</div>
          <div class="stat-number">{{ $pelamarAktif }}</div>
          <small>Pelamar</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-secondary">
          <div class="stat-label">Jumlah Lowongan Non-Aktif</div>
          <div class="stat-number">{{ $lowonganNonAktif }}</div>
          <small>Posisi</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-dark">
          <div class="stat-label">Total Pelamar Non-Aktif</div>
          <div class="stat-number">{{ $pelamarNonAktif }}</div>
          <small>Pelamar</small>
        </div>
      </div>
    </div>

    {{-- Statistik per Tahapan --}}
    <h4 class="mb-3 fw-bold">Pelamar per Tahapan Rekrutmen</h4>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="stat-card bg-warning text-dark">
          <div class="stat-label">Verifikasi Berkas</div>
          <div class="stat-number">{{ $verifikasiBerkas }}</div>
          <small>Pelamar</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-success">
          <div class="stat-label">Tes Lapangan</div>
          <div class="stat-number">{{ $tesLapangan }}</div>
          <small>Pelamar</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-primary">
          <div class="stat-label">Tes Pengalaman</div>
          <div class="stat-number">{{ $tesPengalaman }}</div>
          <small>Pelamar</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-info">
          <div class="stat-label">Interview</div>
          <div class="stat-number">{{ $interview }}</div>
          <small>Pelamar</small>
        </div>
      </div>
    </div>

    {{-- Quick Actions --}}
    <div class="row g-4 mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Aksi Cepat</h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <a href="{{ route('admin.hrga.rekrutmen') }}" class="btn btn-outline-primary w-100">
                  <i class="fas fa-user-check"></i> Kelola Rekrutmen
                </a>
              </div>
              <div class="col-md-3">
                <a href="{{ route('admin.hrga.lowongan.index') }}" class="btn btn-outline-success w-100">
                  <i class="fas fa-briefcase"></i> Kelola Lowongan
                </a>
              </div>
              <div class="col-md-3">
                <a href="{{ route('admin.hrga.tes.lapangan') }}" class="btn btn-outline-warning w-100">
                  <i class="fas fa-clipboard-check"></i> Tes Lapangan
                </a>
              </div>
              <div class="col-md-3">
                <a href="{{ route('admin.hrga.approval') }}" class="btn btn-outline-info w-100">
                  <i class="fas fa-check-circle"></i> Approval
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ✅ Footer --}}
@include('layouts.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>

</body>
</html>
