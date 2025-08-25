<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kelola Lowongan - Admin SHE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f4f4; }
    .hero { text-align: center; padding: 40px 30px 10px; }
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
    .card-body { padding: 15px 20px 20px; }
    .card-body small { color: #666; font-size: 13px; display: block; }
    .btn-detail {
      background-color: #F6C794;
      color: #155E95;
      font-weight: bold;
      border-radius: 15px;
      padding: 5px 15px;
      float: right;
    }
    .top-action {
      max-width: 1100px;
      margin: 0 auto;
      display: flex;
      justify-content: flex-end;
      padding: 10px;
    }
  </style>
</head>
<body>

@include('layouts.navbaradmin')

<section class="hero">
  <h2>PT Putra Maga Nanditama</h2>
  <p style="color: #FF7B00;">Site Gunung Selan, Bengkulu Utara</p>
  <p><strong>Mining Talent, Digging Deep</strong></p>
</section>

<div class="top-action">
  <a href="{{ route('admin.she.lowongan.create') }}" class="btn btn-sm btn-primary rounded-pill px-3">+ Tambah Lowongan Baru</a>
</div>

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
        <a href="{{ route('admin.she.lowongan.detail', ['slug' => $item['slug']]) }}" class="btn-detail">Detail</a>
      </div>
    </div>
  @endforeach
</section>

@include('partials.footer')

</body>
</html>
