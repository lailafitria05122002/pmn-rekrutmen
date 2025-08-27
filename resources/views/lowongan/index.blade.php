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
      transition: transform 0.2s ease;
    }

    .lowongan-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .lowongan-card img {
      width: 100%;
      height: 170px;
      object-fit: cover;
    }

    .card-body {
      padding: 15px 20px 20px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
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
      flex-grow: 1;
    }

    .card-footer {
      padding: 0 20px 20px;
      background: transparent;
      border: none;
      text-align: right;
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
      transition: background-color 0.2s ease;
    }

    .btn-detail:hover {
      background-color: #e4b37e;
      color: #155E95;
      text-decoration: none;
    }

    .no-lowongan {
      text-align: center;
      padding: 60px 20px;
      color: #666;
    }

    .status-badge {
      position: absolute;
      top: 10px;
      right: 10px;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: bold;
    }

    .badge-active {
      background-color: #d4edda;
      color: #155724;
    }

    .badge-inactive {
      background-color: #f8d7da;
      color: #721c24;
    }
  </style>
</head>
<body>

@include('partials.navbar')

<section class="hero">
  <h2>PT Putra Maga Nanditama</h2>
  <p style="color: #FF7B00;">Site Gunung Selan, Bengkulu Utara</p>
  <p><strong>Mining Talent, Digging Deep</strong></p>
</section>

<div class="search-bar">
  <input type="text" id="searchInput" placeholder="Cari lowongan...">
  <button onclick="searchLowongan()">🔍</button>
</div>

<section class="lowongan-grid">
  @forelse ($lowongans as $lowongan)
    <div class="lowongan-card" data-title="{{ strtolower($lowongan->judul) }}">
      @if(property_exists($lowongan, 'is_active'))
        <span class="status-badge {{ $lowongan->is_active ? 'badge-active' : 'badge-inactive' }}">
          {{ $lowongan->is_active ? 'Aktif' : 'Tutup' }}
        </span>
      @endif
      
      <img src="{{ asset('mechanic.png') }}" alt="{{ $lowongan->judul }}">
      
      <div class="card-body">
        <small>📍 {{ $lowongan->lokasi ?? 'Bengkulu Utara' }}</small>
        <h5>{{ $lowongan->judul }}</h5>
        <small class="text-muted">
          @if(property_exists($lowongan, 'total_applicants'))
            {{ $lowongan->total_applicants }} pelamar
          @endif
          • Dibuat {{ $lowongan->created_at->diffForHumans() }}
        </small>
      </div>
      
      <div class="card-footer">
        @if(!property_exists($lowongan, 'is_active') || $lowongan->is_active)
          <a href="{{ route('pelamar.lowongan.detail', $lowongan->slug) }}" class="btn-detail">Detail</a>
        @else
          <span class="btn-detail" style="opacity: 0.6; cursor: not-allowed;">Tutup</span>
        @endif
      </div>
    </div>
  @empty
    <div class="no-lowongan" style="grid-column: 1 / -1;">
      <h4>Belum ada lowongan tersedia</h4>
      <p>Silakan kembali lagi nanti untuk melihat lowongan terbaru.</p>
    </div>
  @endforelse
</section>

@include('partials.footer')

<script>
function searchLowongan() {
  const searchTerm = document.getElementById('searchInput').value.toLowerCase();
  const cards = document.querySelectorAll('.lowongan-card');
  
  cards.forEach(card => {
    const title = card.dataset.title;
    if (title.includes(searchTerm)) {
      card.style.display = 'flex';
    } else {
      card.style.display = 'none';
    }
  });
}

// Real-time search
document.getElementById('searchInput').addEventListener('input', searchLowongan);
</script>

</body>
</html>