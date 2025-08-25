<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard MAINTENANCE</title>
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
        <p class="fw-semibold text-secondary">Admin MAINTENANCE Side</p>
        <a href="#" class="btn btn-yellow mt-2">Kelola Lowongan Sekarang →</a>
      </div>
    </div>
  </div>
</section>

{{-- ✅ Statistik Section --}}
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-3">
        <div class="stat-card bg-primary">
          <p class="fs-5 fw-semibold">Jumlah Lowongan Aktif</p>
          <h4>9 Posisi</h4>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-info">
          <p class="fs-5 fw-semibold">Total Pelamar Aktif</p>
          <h4>54 Pelamar</h4>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-primary">
          <p class="fs-5 fw-semibold">Jumlah Lowongan Non-Aktif</p>
          <h4>9 Posisi</h4>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-info">
          <p class="fs-5 fw-semibold">Total Pelamar Non-Aktif</p>
          <h4>54 Pelamar</h4>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-primary">
          <p class="fs-6">Pelamar per Tahapan: Verifikasi Berkas</p>
          <h5>5 Pelamar</h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-info">
          <p class="fs-6">Pelamar per Tahapan: Tes Lapangan</p>
          <h5>4 Pelamar</h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-primary">
          <p class="fs-6">Pelamar per Tahapan: Tes Pengalaman</p>
          <h5>15 Pelamar</h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-info">
          <p class="fs-6">Pelamar per Tahapan: Interview</p>
          <h5>10 Pelamar</h5>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ✅ Footer --}}
@include('layouts.footer')

</body>
</html>



