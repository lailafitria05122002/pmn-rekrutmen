<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Pelamar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero {
      padding: 60px 30px;
      background-color: #f8f9fa;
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

    .hero-image {
      width: 200px;
      height: auto;
    }

    .hero-content h2 {
      font-weight: 800;
    }

    .info-img {
      width: 140px;
      height: 140px;
      object-fit: cover;
      border-radius: 10px;
      flex-shrink: 0;
    }

    .lowongan-section {
      padding: 60px 30px;
      background-color: #f8f9fa;
    }

    .lowongan-container {
      display: flex;
      overflow-x: auto;
      gap: 20px;
      padding-bottom: 20px;
      scrollbar-width: thin;
    }

    .lowongan-card {
      flex-direction: column;
      width: 270px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 2px;
      flex-shrink: 0;
      justify-content: flex-start;
      height: 480px;
      background-color: white;
    }

    .lowongan-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      margin-top: 20px;
      margin-left: 5px;
      margin-bottom: -90px;
    }

    .card-body-custom {
      padding: 20px;
      padding-top: 30px;
    }

    .logo-full {
      width: 200px;
      height: auto;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<!-- ✅ Navbar -->
@include('layouts.navbaradmin')

<!-- ✅ Hero Section -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <!-- Logo -->
      <div class="col-md-4 text-center mb-4 mb-md-0">
        <img src="{{ asset('logo.jpg') }}" alt="Logo PMN" class="hero-image">
      </div>
      <!-- Teks -->
      <div class="col-md-8 hero-content">
        <p class="fw-semibold mb-1">Welcome To</p>
        <h2 class="fw-bold">Pusat Lowongan Pekerjaan Khusus<br>PT Putra Maga Nanditama</h2>
        <p class="mb-1" style="color: #FF7B00;">Site Gunung Selan, Bengkulu Utara</p>
        <p class="fw-semibold">Mining Talent, Digging Deep</p>
        <a href="#lowongan" class="btn btn-yellow mt-2">Temukan Lowongan Sekarang →</a>
      </div>
    </div>
  </div>
</section>

<!-- ✅ Info Cards -->
<section class="container my-5">
  <div class="row g-4 justify-content-center">
    <!-- Tentang Kami -->
    <div class="col-md-6">
      <div class="d-flex align-items-center border rounded shadow-sm p-3 bg-white h-100">
        <img src="{{ asset('tentang-kami.png') }}" alt="Tentang Kami" class="info-img me-3">
        <div class="flex-grow-1">
          <h5 class="fw-bold mb-1">Tentang Kami</h5>
          <p class="mb-1">We value teamwork and innovation</p>
          <small class="text-muted">HR Department</small>
        </div>
      </div>
    </div>

    <!-- Lowongan -->
    <div class="col-md-6">
      <div class="d-flex align-items-center border rounded shadow-sm p-3 bg-white h-100">
        <img src="{{ asset('lowongan.png') }}" alt="Lowongan" class="info-img me-3">
        <div class="flex-grow-1">
          <h5 class="fw-bold mb-1">Lowongan</h5>
          <p class="mb-1">Opportunities for career development</p>
          <small class="text-muted">Training Manager</small>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ Nama Perusahaan -->
<section class="text-center mt-5">
  <h3 class="fw-bold">PT Putra Maga Nanditama</h3>
  <p style="color: orange;">Site Gunung Selan, Bengkulu Utara</p>
  <a href="#lowongan" class="btn btn-yellow">Eksplor Lowongan</a>
</section>

<!-- ✅ Lowongan Section -->
<section id="lowongan" class="lowongan-section">
  <div class="container">
    <div class="lowongan-container">
      @php
        $lowongans = [
          ['judul' => 'Mekanik'],
          ['judul' => 'Operator Excavator'],
          ['judul' => 'Welder'],
          ['judul' => 'Staff GA'],
          ['judul' => 'Driver Dump Truck'],
          ['judul' => 'Geologist'],
          ['judul' => 'Operator Dozer'],
          ['judul' => 'Operator Grader'],
          ['judul' => 'Admin Produksi'],
        ];
      @endphp

      @foreach ($lowongans as $item)
        <div class="lowongan-card">
          <img src="{{ asset('mechanic.png') }}" alt="{{ $item['judul'] }}">
          <div class="card-body-custom">
            <p class="mb-1"><small>📍 Bengkulu Utara</small></p>
            <h5 class="fw-bold">{{ $item['judul'] }}</h5>
            <p class="mb-2"><strong>Kriteria:</strong></p>
            <ul style="font-size: 14px;">
              <li>Minimal pendidikan SMK/sederajat</li>
              <li>Pengalaman kerja min. 2 tahun</li>
              <li>Memiliki SIM B2 Umum</li>
              <li>Bersedia ditempatkan di site</li>
            </ul>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ✅ Footer -->
@include('partials.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
