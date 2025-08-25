<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lowongan Kerja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f4f4;
    }

    .hero {
      text-align: center;
      padding: 40px 30px 10px;
    }

    .hero h2 {
      font-weight: bold;
    }

    .hero p {
      margin-bottom: 8px;
    }

    .hero .btn-yellow {
      background-color: #FFD000;
      border: none;
      font-weight: bold;
      color: black;
    }

    .hero .btn-yellow:hover {
      background-color: #e6c000;
    }

    .search-bar {
      display: flex;
      justify-content: center;
      margin: 20px 0;
    }

    .search-bar input {
      width: 400px;
      max-width: 100%;
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 25px 0 0 25px;
      outline: none;
    }

    .search-bar button {
      background-color: white;
      border: 1px solid #ccc;
      border-left: none;
      border-radius: 0 25px 25px 0;
      padding: 0 15px;
    }

    .lowongan-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 25px;
      padding: 30px 10px 60px;
      max-width: 1100px;
      margin: auto;
    }

    .lowongan-card {
      background-color: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
    }

    .lowongan-card img {
      width: 100%;
      height: 170px;
      object-fit: cover;
    }

    .card-body {
      padding: 15px 20px 20px;
    }

    .card-body small {
      display: block;
      color: #666;
      font-size: 13px;
      margin-bottom: 4px;
    }

    .card-body h5 {
      font-weight: bold;
      font-size: 16px;
      margin-bottom: 12px;
    }

    .btn-detail {
      background-color: #F6C794;
      color: #155E95;
      font-weight: bold;
      font-size: 13px;
      padding: 5px 15px;
      border: none;
      border-radius: 15px;
      text-decoration: none;
      float: right;
    }

    .btn-detail:hover {
      background-color: #e4b37e;
    }
  </style>
</head>
<body>

<!-- ✅ Navbar -->
@include('partials.navbar')

<!-- ✅ Hero -->
<section class="hero">
  <h2>PT Putra Maga Nanditama</h2>
  <p style="color: #FF7B00;">Site Gunung Selan, Bengkulu Utara</p>
  <p><strong>Mining Talent, Digging Deep</strong></p>
</section>

<!-- ✅ Search -->
<div class="search-bar">
  <input type="text" placeholder="Search">
  <button><i class="bi bi-search"></i>🔍</button>
</div>

<!-- ✅ Lowongan Cards -->
<section class="lowongan-grid">
  @php
    $lowongans = [
      ['judul' => 'Mekanik', 'slug' => 'mekanik'],
      ['judul' => 'Operator Excavator', 'slug' => 'operator-excavator'],
      ['judul' => 'Welder', 'slug' => 'welder'],
      ['judul' => 'Staff GA', 'slug' => 'staff-ga'],
      ['judul' => 'Driver Dump Truck', 'slug' => 'driver-dump-truck'],
      ['judul' => 'Geologist', 'slug' => 'geologist'],
      ['judul' => 'Operator Dozer', 'slug' => 'operator-dozer'],
      ['judul' => 'Operator Grader', 'slug' => 'operator-grader'],
      ['judul' => 'Admin Produksi', 'slug' => 'admin-produksi'],
    ];
  @endphp

  @foreach ($lowongans as $item)
    <div class="lowongan-card">
      <img src="{{ asset('mechanic.png') }}" alt="{{ $item['judul'] }}">
      <div class="card-body">
        <small>📍 Bengkulu Utara</small>
        <h5>{{ $item['judul'] }}</h5>
        <a href="{{ url('/lowongan/' . $item['slug']) }}" class="btn-detail">Detail</a>
      </div>
    </div>
  @endforeach
</section>

<!-- ✅ Footer -->
@include('partials.footer')

</body>
</html>
