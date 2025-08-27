@php
    // Ambil lamaran terakhir milik user yang sedang login
    $p = $lamarans->last(); // atau ->first() kalau mau ambil paling awal
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Status Lamaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .status-section {
      background-color: #f8f9fa;
      padding: 50px 30px;
      border-radius: 20px;
      margin: 40px auto;
      max-width: 900px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .status-tracker {
      background-color: #d7ecf6;
      padding: 30px;
      border-radius: 25px;
      position: relative;
    }

    .step {
      display: inline-block;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background-color: #ccc;
      margin: 0 60px;
    }

    .step.active {
      background-color: #FFD000;
    }

    .step.completed {
      background-color: #28a745;
    }

    .step.rejected {
      background-color: #dc3545;
    }

    .step-labels {
      display: flex;
      justify-content: space-around;
      margin-top: 10px;
      font-size: 12px;
    }

    .btn-status {
      background-color: #FFD000;
      color: #000;
      font-weight: bold;
      border: none;
      padding: 5px 15px;
      border-radius: 25px;
    }

    .legend {
      font-size: 12px;
      margin-top: 30px;
    }

    .legend span {
      display: inline-block;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      margin-right: 5px;
    }

    .legend .diproses { background-color: #FFD000; }
    .legend .ditolak { background-color: red; }
    .legend .diterima { background-color: green; }

    .verification-status {
      margin-top: 15px;
      padding: 12px;
      border-radius: 8px;
      border-left: 4px solid;
    }

    .verification-status.diterima {
      background-color: #d4edda;
      border-color: #28a745;
      color: #155724;
    }

    .verification-status.ditolak {
      background-color: #f8d7da;
      border-color: #dc3545;
      color: #721c24;
    }

    .verification-status.belum {
      background-color: #fff3cd;
      border-color: #ffc107;
      color: #856404;
    }
  </style>
</head>
<body>

<!-- Navbar -->
@include('partials.navbar')

<!-- Hero Section -->
<section class="text-center mt-4">
  <h2 class="fw-bold">PT Putra Maga Nanditama</h2>
  <p style="color: #FF7B00;">Site Gunung Selan, Bengkulu Utara</p>
  <p><strong>Mining Talent, Digging Deep</strong></p>
</section>

<!-- Status Lamaran Section -->
<section class="status-section">
  <div class="row">
    <!-- Info Lowongan -->
    <div class="col-md-6">
      <h6 class="fw-bold">Lamaran yang Aktif Saat Ini:</h6>
      <h4 class="fw-bold">{{ $p->lowongan->judul ?? 'Belum ada lamaran' }}</h4>
      <p class="mb-1 fw-bold">Kriteria :</p>
      <ol style="font-size: 14px;">
        <li>Minimal pendidikan SMK/sederajat</li>
        <li>Memiliki pengalaman kerja minimal 2 Tahun</li>
        <li>Wajib memiliki SIM</li>
        <li>Memiliki skill problem solving yang baik</li>
        <li>Bersedia ditempatkan di Site</li>
      </ol>
      
      <p class="fw-bold mt-3">Status Lamaran:</p>
      @php
        $warna = $p->status == 'diterima' ? 'success' : ($p->status == 'ditolak' ? 'danger' : 'warning');
        $statusText = ucfirst($p->status);
      @endphp

      <button class="btn btn-{{ $warna }} btn-sm rounded-pill">{{ $statusText }}</button>

      @if ($p->alasan_penolakan)
        <div class="alert alert-{{ $warna }} mt-3">
          {!! nl2br(e($p->alasan_penolakan)) !!}
        </div>
      @endif

      <!-- Status Verifikasi Berkas -->
      @if($p->status_verifikasi)
        <div class="verification-status {{ $p->status_verifikasi }} mt-3">
          <h6 class="fw-bold mb-2">Status Verifikasi Berkas:</h6>
          @if($p->status_verifikasi === 'diterima')
            <p class="mb-2"><strong>✅ Berkas Diterima</strong></p>
            <p class="mb-0" style="font-size: 13px;">
              Selamat! Berkas Anda telah lolos verifikasi. Silakan pantau email untuk informasi tahap selanjutnya.
            </p>
          @elseif($p->status_verifikasi === 'ditolak')
            <p class="mb-2"><strong>❌ Berkas Ditolak</strong></p>
            <p class="mb-0" style="font-size: 13px;">
              Berkas Anda belum memenuhi persyaratan. Silakan periksa email untuk detail dan panduan perbaikan.
            </p>
          @else
            <p class="mb-2"><strong>⏳ Sedang Diverifikasi</strong></p>
            <p class="mb-0" style="font-size: 13px;">
              Berkas Anda sedang dalam proses verifikasi oleh tim kami. Harap tunggu notifikasi lebih lanjut.
            </p>
          @endif

          @if($p->catatan_admin)
            <div class="mt-2 p-2" style="background: rgba(0,0,0,0.05); border-radius: 4px;">
              <small><strong>Catatan Tim HR:</strong></small>
              <small class="d-block mt-1">{{ $p->catatan_admin }}</small>
            </div>
          @endif
        </div>
      @endif
    </div>

    <!-- Step Proses -->
    <div class="col-md-6">
      <div class="status-tracker text-center">
        <div>
          @php
            // Logika untuk menentukan status setiap step
            $step1Class = 'step';
            $step2Class = 'step';
            $step3Class = 'step';
            $step4Class = 'step';

            if($p->status_verifikasi === 'diterima') {
              $step1Class .= ' completed';
              $step2Class .= ' active';
            } elseif($p->status_verifikasi === 'ditolak') {
              $step1Class .= ' rejected';
            } else {
              $step1Class .= ' active';
            }
          @endphp
          
          <span class="{{ $step1Class }}"></span>
          <span class="{{ $step2Class }}"></span>
          <span class="{{ $step3Class }}"></span>
          <span class="{{ $step4Class }}"></span>
        </div>
        <div class="step-labels">
          <span>Seleksi Berkas</span>
          <span>Tes Lapangan</span>
          <span>Tes Pengalaman</span>
          <span>Interview</span>
        </div>

        <p class="mt-3" style="font-size: 13px;">Pantau Terus Email Kamu, ya!</p>

        <!-- Legend -->
        <div class="legend text-start mt-4">
          <p><span class="diproses"></span> Sedang Diproses</p>
          <p><span class="diterima"></span> Selesai/Diterima</p>
          <p><span class="ditolak"></span> Ditolak</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
@include('partials.footer')

</body>
</html>