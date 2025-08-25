<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Nilai Tes Pengalaman - Admin PRODUKSI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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
    aside nav a {
      display: block;
      padding: 12px 15px;
      margin-bottom: 10px;
      color: #000;
      text-decoration: none;
      border-radius: 8px;
    }
    aside nav a.active,
    aside nav a:hover {
      background-color: #0077B6;
      color: #fff;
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
    h3 {
      font-weight: bold;
      margin-bottom: 25px;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .btn-danger, .btn-success {
      padding: 5px 15px;
      border-radius: 20px;
      font-weight: bold;
      font-size: 14px;
    }
    .icon-doc {
      font-size: 20px;
      display: inline-block;
      cursor: pointer;
    }
    .pagination-info {
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      border-top: 1px solid #ddd;
      font-size: 14px;
    }
  </style>
</head>
<body>

  @include('layouts.navbaradmin')

  <div class="main-container">
    <aside>
      <div class="profile">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Foto Profil" />
        <p>Arga Setiawan</p>
        <small>Admin Produksi</small>
      </div>
      <nav>
        <a href="{{ route('admin.produksi.nilai.tes.pengalaman') }}" class="active">Nilai Tes Pengalaman</a>
      </nav>
    </aside>

    <main>
      @yield('content')
    </main>
  </div>

  @include('partials.footer')
  @yield('scripts')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
