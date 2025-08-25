<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
    }
    aside {
      background-color: #d6ebf8;
      width: 260px;
      padding: 30px 20px;
      flex-shrink: 0;
    }
    aside .profile {
      text-align: center;
      margin-bottom: 40px;
    }
    aside .profile img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background-color: #000;
      display: block;
      margin: auto;
    }
    aside .profile p {
      margin: 10px 0 2px;
      font-weight: bold;
    }
    aside .profile small {
      font-size: 14px;
      color: #333;
    }
    aside nav a,
    aside nav div.nav-static {
      display: block;
      padding: 12px 15px;
      margin-bottom: 10px;
      border-radius: 8px;
      text-decoration: none;
    }
    aside nav a {
      color: #000;
    }
    aside nav a.active,
    aside nav a:hover {
      background-color: #0077B6;
      color: #fff;
    }
    aside nav div.nav-static {
      background-color: #0077B6;
      color: #fff;
      cursor: default;
    }
    .main-container {
      display: flex;
      flex: 1;
    }
    main {
      flex: 1;
      padding: 40px;
      background-color: #ffffff;
    }
  </style>
</head>
<body>

  {{-- ✅ Navbar --}}
  @include('layouts.navbaradmin')

  <div class="main-container">
    {{-- ✅ Sidebar --}}
    <aside>
      @php
        $user = Auth::user();
        $role = $user->role;
        $name = $user->name;
      @endphp

      <div class="profile">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Foto Profil">
        <p>{{ $name }}</p>
        <small>{{ ucfirst(str_replace('_', ' ', $role)) }}</small>
      </div>

      <nav>
        @if ($role === 'admin_hrga')
          <a href="{{ route('admin.hrga.rekrutmen') }}">Verifikasi Berkas</a>
          <a href="{{ route('admin.hrga.nilai.tes.lapangan') }}">Nilai Tes Lapangan</a>
          <a href="{{ route('admin.hrga.nilai.tes.pengalaman') }}">Nilai Tes Pengalaman</a>
          <a href="{{ route('admin.hrga.nilai.akhir') }}">Nilai Akhir</a>
          <a href="{{ route('admin.hrga.approval') }}">Approval</a>
        @elseif ($role === 'admin_she')
          <a href="{{ route('admin.she.rekrutmen') }}">Verifikasi Berkas</a>
          <a href="{{ route('admin.she.nilai.tes.lapangan') }}">Nilai Tes Lapangan</a>
          <a href="{{ route('admin.she.nilai.tes.pengalaman') }}">Nilai Tes Pengalaman</a>
          <a href="{{ route('admin.she.nilai.akhir') }}">Nilai Akhir</a>
          <a href="{{ route('admin.she.approval') }}">Approval</a>
        @elseif ($role === 'admin_maintenance')
          <a class="active">Nilai Tes Lapangan</a>
        @elseif ($role === 'admin_produksi')
          {{-- Tidak pakai link agar tidak bisa diklik (aktif langsung) --}}
          <div class="nav-static">Nilai Tes Pengalaman</div>
        @endif
      </nav>
    </aside>

    {{-- ✅ Konten Halaman --}}
    <main>
      @yield('content')
    </main>
  </div>

  {{-- ✅ Footer --}}
  @include('partials.footer')

  {{-- ✅ Script Tambahan --}}
  @yield('scripts')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
