<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{ $lowongan->judul }} - Detail Lowongan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { 
      background-color: #f8f9fa;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    
    .header-section {
      background-color: white;
      padding: 20px 0;
      border-bottom: 1px solid #e9ecef;
    }
    
    .company-title {
      text-align: center;
      margin-bottom: 5px;
    }
    
    .company-title h2 {
      color: #333;
      font-size: 24px;
      font-weight: 600;
      margin: 0;
    }
    
    .company-subtitle {
      text-align: center;
      color: #ff7b00;
      font-size: 14px;
      margin-bottom: 5px;
    }
    
    .company-tagline {
      text-align: center;
      color: #333;
      font-size: 14px;
      font-weight: 500;
    }
    
    .content-wrapper {
      max-width: 1200px;
      margin: 30px auto;
      padding: 0 20px;
    }
    
    .detail-card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      overflow: hidden;
      padding: 20px 25px;
    }
    
    .job-header {
      margin-bottom: 20px;
    }
    
    .job-image {
      width: 280px;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      float: left;
      margin-right: 20px;
      margin-bottom: 15px;
    }
    
    .job-location {
      color: #666;
      font-size: 14px;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
    }
    
    .job-location::before {
      content: "📍";
      margin-right: 5px;
    }
    
    .job-title {
      color: #333;
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 8px;
    }
    
    .job-department {
      color: #666;
      font-size: 14px;
      margin-bottom: 15px;
    }
    
    .job-deadline {
      color: #dc3545;
      font-size: 13px;
      margin-bottom: 20px;
    }
    
    .section-title {
      color: #333;
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 12px;
      margin-top: 20px;
      clear: both;
    }
    
    .section-content {
      color: #555;
      font-size: 14px;
      line-height: 1.6;
      margin-bottom: 15px;
      text-align: justify;
    }
    
    .requirements-list, .responsibilities-list {
      margin: 0;
      padding-left: 20px;
    }
    
    .requirements-list li, .responsibilities-list li {
      margin-bottom: 6px;
      color: #555;
      font-size: 14px;
      line-height: 1.5;
    }
    
    .apply-button {
      background-color: #ffa726;
      color: white;
      border: none;
      padding: 10px 25px;
      border-radius: 20px;
      font-weight: 500;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s;
      margin-top: 25px;
      float: right;
      clear: both;
    }
    
    .apply-button:hover {
      background-color: #ff9800;
    }
    
    .apply-button:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }
    
    .profile-warning {
      background-color: #fff3cd;
      border: 1px solid #ffeaa7;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      clear: both;
    }
    
    .profile-warning h6 {
      color: #856404;
      margin-bottom: 8px;
      font-size: 14px;
    }
    
    .profile-warning ul {
      color: #856404;
      margin: 8px 0 0 20px;
      font-size: 13px;
    }
    
    .already-applied {
      background-color: #d4edda;
      border: 1px solid #c3e6cb;
      color: #155724;
      padding: 15px;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 20px;
      clear: both;
    }
    
    .content-with-image {
      overflow: hidden;
      min-height: 220px;
    }
    
    @media (max-width: 768px) {
      .job-image {
        float: none;
        width: 100%;
        height: 200px;
        margin-right: 0;
        margin-bottom: 20px;
      }
      
      .content-with-image {
        min-height: auto;
      }
      
      .content-wrapper {
        margin: 20px auto;
        padding: 0 15px;
      }
      
      .detail-card {
        padding: 15px 20px;
      }
    }
    
    @media (max-width: 480px) {
      .job-image {
        width: 100%;
        height: 180px;
      }
      
      .job-title {
        font-size: 20px;
      }
      
      .apply-button {
        float: none;
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>
<body>

@include('partials.navbar')

<!-- Header Section -->
<div class="header-section">
  <div class="company-title">
    <h2>PT Putra Maga Nanditama</h2>
  </div>
  <div class="company-subtitle">
    Site Gunung Selan, Bengkulu Utara
  </div>
  <div class="company-tagline">
    Mining Talent, Digging Deep
  </div>
</div>

<!-- Content -->
<div class="content-wrapper">
  
  <!-- Alert Messages -->
  @if(session('success'))
    <div class="alert alert-success mb-3">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger mb-3">{{ session('error') }}</div>
  @endif
  @if(session('warning'))
    <div class="alert alert-warning mb-3">{{ session('warning') }}</div>
  @endif

  <div class="detail-card">
    
    <!-- Content Section with Image -->
    <div class="content-with-image">
      <img src="{{ asset('mechanic.png') }}" alt="{{ $lowongan->judul }}" class="job-image">
      
      <div class="job-header">
        <div class="job-location">{{ $lowongan->lokasi ?? 'Bengkulu Utara' }}</div>
        <h1 class="job-title">{{ $lowongan->judul }}</h1>
        <div class="job-department">Departemen Umum Teknologi</div>
        <div class="job-deadline">Ditutup tanggal 8 Jul 2025</div>
      </div>

      @auth
        <!-- @if(Auth::user()->isPelamar())
          {{-- Warning jika profil belum lengkap --}}
          @if(!$profileComplete)
            <div class="profile-warning">
              <h6>⚠ Profil Belum Lengkap</h6>
              <p style="margin: 0; font-size: 13px;">Lengkapi profil untuk melamar:</p>
              <ul style="margin: 5px 0 0 20px;">
                @foreach($missingFields as $field)
                  <li>{{ $field }}</li>
                @endforeach
              </ul>
              <a href="{{ route('pelamar.profil') }}" class="btn btn-warning btn-sm mt-2" style="font-size: 12px;">
                Lengkapi Profil
              </a>
            </div>
          @endif -->

          {{-- Status jika sudah melamar --}}
          @if($sudahMelamar)
            <div class="already-applied">
              <strong>✓ Anda sudah melamar posisi ini</strong>
              <p class="mb-0" style="font-size: 13px; margin-top: 5px;">
                Pantau status di <a href="{{ route('pelamar.lamaran') }}">Lamaran Saya</a>
              </p>
            </div>
          @endif
        @endif
      @endauth

      <!-- Job Description -->
      <div class="section-title">Penjelasan dan Tanggung Jawab</div>
      <div class="section-content">
        @if($lowongan->deskripsi)
          {!! nl2br(e($lowongan->deskripsi)) !!}
        @else
          Seorang Operator Excavator bertanggung jawab untuk mengoperasikan alat berat excavator ini dengan aman dan efisien di lokasi pertambangan atau konstruksi. Operator harus memiliki pemahaman mendalam mengenai kontrol mesin dan kemampuan untuk menjalankan tugas penggalian, pemuatan, dan pergerakan material. Posisi ini membutuhkan keterampilan teknis yang baik, ketelitian dalam bekerja, dan pemahaman terhadap standar keselamatan kerja. Operator akan bekerja dalam tim untuk mendukung operasional harian di lokasi tambang dan memastikan produktivitas yang optimal.
        @endif
      </div>
    </div>

    <div class="section-title">Kualifikasi dan kebutuhan</div>
    <div class="section-content">
      @if($lowongan->requirements)
        <ol class="requirements-list">
          @php
            $requirements = explode("\n", $lowongan->requirements);
          @endphp
          @foreach($requirements as $requirement)
            @if(trim($requirement))
              <li>{{ trim($requirement) }}</li>
            @endif
          @endforeach
        </ol>
      @else
        <ol class="requirements-list">
          <li>Memiliki sertifikat atau lisensi untuk menjalankan alat berat excavator dari lembaga yang diakui pemerintah (minimal DPK atau sejenis).</li>
          <li>Memiliki pengalaman kerja minimal yang diterima untuk mencegah terjadinya risiko.</li>
          <li>Memiliki pengetahuan teknik yang baik mengenai mesin dan komponen hydraulic dari MHE (Alat AST alat dan bagian operasional).</li>
          <li>Mengeapgai fungsi setiap komponen agar bisa menjalaskan indikator atau tanda yang mengindikasikan kerusakan.</li>
          <li>Memahami perja iaga dalam kondisi cuaca atau lingkungan yang cukup mennatang dalam mobevenent teknologi opak menuju atau bangunan penting lain.</li>
          <li>Memiliki kemampuan untuk menjaga kesesuaian menani pada ekuisatur terpakai pengajuan tegangan atau trim minimal serta perawatan reguler.</li>
        </ol>
      @endif
    </div>

    <div class="section-title">Pernikahan dan tanggung Keuangan</div>
    <div class="section-content">
      <ol class="responsibilities-list">
        <li>Bertanggung jawab dengan perundyar apparatus konstruktor operaso contrikir, dan registra ini dimana untuk mengoperasilkan operasi peseporian banis babak of sistem tightish, serta mengaporan operating.</li>
        <li>Menjalankan pemeriksaial sehai setelm-sistem dan saluran-saluran keselurahn test dengan standar standar material.</li>
        <li>Menjangkab keeswean atau mecankan merainn pada excavatar terpakai perguraaan tegangan atau trim minimal serta perawangan koppen.</li>
      </ol>
    </div>

    <div class="section-title">Kegahatan Material</div>
    <div class="section-content">
      <ol class="responsibilities-list">
        <li>Memiliki kualifikasi dan keajaaran material untuk mengelolai aur kerta dan jenskaliknan yang efisien.</li>
        <li>Memiliki mayem dengan kararal ia akan pabem imai dan dwisarankan.</li>
      </ol>
    </div>

    <!-- Apply Button -->
    <div style="clear: both; text-align: right; margin-top: 30px;">
      @auth
        @if(Auth::user()->isPelamar())
          @if(!$sudahMelamar)
            @if($profileComplete)
              <form method="POST" action="{{ route('pelamar.lowongan.apply', $lowongan->slug) }}" style="display: inline;">
                @csrf
                <button type="submit" class="apply-button" onclick="return confirm('Yakin ingin melamar posisi ini?')">
                  Apply
                </button>
              </form>
            @else
              <button class="apply-button" disabled>
                Lengkapi Profil Dulu
              </button>
            @endif
          @endif
        @endif
      @else
        <a href="{{ route('login') }}" class="apply-button" style="text-decoration: none;">Login untuk Apply</a>
      @endauth
    </div>
  </div>
</div>

@include('partials.footer')

</body>
</html>