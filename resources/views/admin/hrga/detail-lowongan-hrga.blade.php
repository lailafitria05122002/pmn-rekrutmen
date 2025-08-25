<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Detail Lowongan - Admin HRGA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .btn-edit {
      background-color: #007bff;
      color: white;
      font-weight: bold;
      padding: 6px 20px;
      border-radius: 20px;
      font-size: 14px;
      border: none;
    }

    .btn-delete {
      background-color: red;
      color: white;
      font-weight: bold;
      padding: 6px 20px;
      border-radius: 20px;
      font-size: 14px;
      border: none;
    }

    .hero {
      padding: 60px 30px;
    }

    .card-detail {
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      overflow: hidden;
      max-width: 768px;
      margin: auto;
      background-color: #fff;
    }

    .card-detail img {
      width: 100%;
      height: 280px;
      object-fit: cover;
    }

    .card-body-detail {
      padding: 25px;
    }

    ul {
      font-size: 14px;
      padding-left: 20px;
    }
  </style>
</head>
<body>

@include('layouts.navbaradmin')

<!-- ✅ Hero Section -->
<section class="hero text-center">
  <h2 class="fw-bold">PT Putra Maga Nanditama</h2>
  <p class="mb-2" style="color: #FF7B00;">📍 Site Gunung Selan, Bengkulu Utara</p>
  <p class="mt-3 fw-bold">Mining Talent, Digging Deep</p>
</section>

<!-- ✅ Detail Lowongan -->
<div class="card-detail mb-5">
  <img src="{{ asset('mechanic.png') }}" alt="{{ $lowongan->judul }}">
  <div class="card-body-detail">
    <p><small>📍 Bengkulu Utara</small></p>
    <h5 class="fw-bold">{{ $lowongan->judul }}</h5>
    <p class="mb-2"><strong>Deskripsi :</strong></p>
    <p>{{ $lowongan->deskripsi }}</p>

    <div class="text-end mt-3 d-flex justify-content-end gap-2">
      {{-- ✅ Tombol Edit --}}
      <a href="{{ route('admin.hrga.lowongan.edit', $lowongan->slug) }}" class="btn-edit">Edit</a>

      {{-- ✅ Form Hapus --}}
      <form action="{{ route('admin.hrga.lowongan.delete', $lowongan->slug) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-delete">Hapus</button>
      </form>
    </div>
  </div>
</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
