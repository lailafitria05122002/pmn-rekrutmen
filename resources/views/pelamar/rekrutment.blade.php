
@php
  use Illuminate\Support\Facades\Auth;

  $user = Auth::user();
  $role = $user->role;

  $routePrefix = match($role) {
      'admin_hrga' => 'admin.hrga',
      'admin_she' => 'admin.she', 
      'admin_maintenance' => 'admin.maintenance',
      'admin_produksi' => 'admin.produksi',
      default => 'pelamar',
  };
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Status Rekrutmen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .main-container {
      max-width: 1000px;
      margin: 40px auto;
      border-radius: 12px;
      overflow: hidden;
    }

    .header-section {
      color: black;
      padding: 40px;
      text-align: center;
    }

    .lamaran-card {
      padding: 40px;
      border-bottom: 1px solid #eee;
    }

    .lamaran-card:last-child {
      border-bottom: none;
    }

    .job-title {
      font-size: 24px;
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 8px;
    }

    .job-meta {
      color: #7f8c8d;
      font-size: 14px;
      margin-bottom: 30px;
    }

    .job-department {
      background: #e8f4fd;
      color: #2980b9;
      padding: 4px 12px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: 500;
      display: inline-block;
      margin-bottom: 10px;
    }

    .status-badge {
      display: inline-block;
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 20px;
    }

    .status-menunggu {
      background-color: #fff3cd;
      color: #856404;
    }

    .status-diterima {
      background-color: #d4edda;
      color: #155724;
    }

    .status-ditolak {
      background-color: #f8d7da;
      color: #721c24;
    }

    .status-proses {
      background-color: #e7f3ff;
      color: #0c5460;
    }

    .progress-section {
      background: #f8f9fa;
      padding: 30px;
      border-radius: 8px;
      margin: 30px 0;
    }

    .progress-steps {
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      margin-bottom: 30px;
    }

    .progress-line {
      position: absolute;
      top: 15px;
      left: 30px;
      right: 30px;
      height: 2px;
      background: #e9ecef;
      z-index: 1;
    }

    .progress-fill {
      height: 100%;
      background: #28a745;
      transition: width 0.5s ease;
    }

    .step {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: #e9ecef;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      z-index: 2;
      font-size: 12px;
      font-weight: 600;
      color: #6c757d;
    }

    .step.active {
      background: #ffc107;
      color: #000;
    }

    .step.completed {
      background: #28a745;
      color: white;
    }

    .step.rejected {
      background: #dc3545;
      color: white;
    }

    .step-label {
      text-align: center;
      margin-top: 10px;
      font-size: 12px;
      font-weight: 500;
      color: #495057;
    }

    .step-date {
      font-size: 11px;
      color: #6c757d;
      margin-top: 2px;
    }

    .verification-box {
      background: white;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 20px;
      margin: 20px 0;
    }

    .verification-box.success {
      border-left: 4px solid #28a745;
    }

    .verification-box.warning {
      border-left: 4px solid #ffc107;
    }

    .verification-box.danger {
      border-left: 4px solid #dc3545;
    }

    .scores-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 15px;
      margin: 20px 0;
    }

    .score-item {
      text-align: center;
      background: white;
      padding: 15px;
      border-radius: 8px;
      border: 1px solid #e9ecef;
    }

    .score-value {
      font-size: 20px;
      font-weight: 600;
      color: #2c3e50;
    }

    .score-label {
      font-size: 12px;
      color: #6c757d;
      margin-top: 5px;
    }

    .empty-state {
      text-align: center;
      padding: 80px 40px;
      color: #6c757d;
    }

    .empty-state i {
      font-size: 48px;
      color: #dee2e6;
      margin-bottom: 20px;
    }

    .btn-primary {
      background: #2c3e50;
      border-color: #2c3e50;
      padding: 10px 24px;
      border-radius: 6px;
    }

    .btn-primary:hover {
      background: #34495e;
      border-color: #34495e;
    }

    .position-info {
      background: #f8f9fa;
      border-left: 4px solid #0077B6;
      padding: 15px 20px;
      margin-bottom: 20px;
      border-radius: 0 8px 8px 0;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0077B6;">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ route($routePrefix . '.dashboard') }}">
      <img src="{{ asset('logo full.png') }}" alt="Logo" style="width: 200px; height: auto;" class="me-2">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin"
      aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarAdmin">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a href="{{ route($routePrefix . '.dashboard') }}"
             class="nav-link text-white {{ Route::is($routePrefix . '.dashboard') ? 'fw-bold' : '' }}">
             Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route($routePrefix . '.tentang') }}"
             class="nav-link text-white {{ Route::is($routePrefix . '.tentang') ? 'fw-bold' : '' }}">
             Tentang Kami
          </a>
        </li>
        @if ($role === 'pelamar')
          <li class="nav-item">
            <a href="{{ route($routePrefix . '.profil') }}"
               class="nav-link text-white {{ Route::is($routePrefix . '.profil') ? 'fw-bold' : '' }}">
               Profil
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route($routePrefix . '.lowongan.index') }}"
              class="nav-link text-white {{ Route::is($routePrefix . '.lowongan.*') ? 'fw-bold' : '' }}">
              Lowongan
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route($routePrefix . '.rekrutmen') }}"
              class="nav-link text-white {{ Route::is($routePrefix . '.rekrutmen') ? 'fw-bold' : '' }}">
              Lamaran
            </a>
          </li>
        @endif
        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ asset('profile-icon.png') }}" alt="Profil" width="35" height="35"
                 class="rounded-circle bg-white p-1">
          </a>
          <ul class="dropdown-menu dropdown-menu-end mt-2">
            <li class="dropdown-item-text text-center">
              <div class="fw-bold text-primary">{{ $user->name }}</div>
              <small class="text-muted">Pelamar</small>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="{{ route($routePrefix . '.profil') }}">
                <i class="fas fa-user me-2"></i>Edit Profil
              </a>
            </li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                  <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="main-container">
    <div class="header-section">
      <h2 class="mb-2">Status Lamaran Kerja</h2>
      <p class="mb-0">PT Putra Maga Nanditama</p>
      <small style="opacity: 0.8;">Site Gunung Selan, Bengkulu Utara</small>
    </div>

    @if($lamarans->count() > 0)
      @foreach($lamarans as $lamaran)
        <div class="lamaran-card">
        
          <div class="job-title">{{ $lamaran->lowongan->posisi }}</div>
          <div class="job-meta">
            Departement: <strong>{{ $lamaran->lowongan->departement }}</strong> • 
            Dilamar pada {{ $lamaran->created_at->format('d M Y') }} • 
            {{ $lamaran->created_at->diffForHumans() }}
            @if($lamaran->lowongan->batas_akhir)
              • Batas Akhir: {{ \Carbon\Carbon::parse($lamaran->lowongan->batas_akhir)->format('d M Y') }}
            @endif
          </div>

          <div class="status-badge status-{{ $lamaran->status }}">
            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
            {{ $lamaran->status_display }}
          </div>

          @if($lamaran->alasan_penolakan)
            <div class="verification-box danger">
              <h6 class="mb-2"><i class="fas fa-exclamation-circle me-2"></i>Alasan Penolakan:</h6>
              <p class="mb-0">{{ $lamaran->alasan_penolakan }}</p>
            </div>
          @endif

          @if($lamaran->status_verifikasi)
            @php
              $verificationClass = match($lamaran->status_verifikasi) {
                'diterima' => 'success',
                'ditolak' => 'danger',
                default => 'warning'
              };
              $verificationIcon = match($lamaran->status_verifikasi) {
                'diterima' => 'fas fa-check-circle',
                'ditolak' => 'fas fa-times-circle',
                default => 'fas fa-clock'
              };
            @endphp
            <div class="verification-box {{ $verificationClass }}">
              <h6 class="mb-2">
                <i class="{{ $verificationIcon }} me-2"></i>Status Verifikasi Berkas:
              </h6>
              @if($lamaran->status_verifikasi === 'diterima')
                <p class="mb-1"><strong>Berkas Diterima</strong></p>
                <small class="text-muted">Berkas Anda telah lolos verifikasi dan dapat melanjutkan ke tahap berikutnya.</small>
              @elseif($lamaran->status_verifikasi === 'ditolak')
                <p class="mb-1"><strong>Berkas Ditolak</strong></p>
                <small class="text-muted">Berkas belum memenuhi persyaratan yang ditetapkan.</small>
              @else
                <p class="mb-1"><strong>Sedang Diverifikasi</strong></p>
                <small class="text-muted">Tim HR sedang melakukan verifikasi berkas Anda.</small>
              @endif

              @if($lamaran->catatan_admin)
                <div class="mt-2 p-2 bg-light rounded">
                  <small><strong>Catatan:</strong> {{ $lamaran->catatan_admin }}</small>
                </div>
              @endif
            </div>
          @endif

          <div class="progress-section">
            <div class="progress-steps">
              <div class="progress-line">
                @php
                  $progress = 0;
                  if ($lamaran->isDiterimaVerifikasi()) $progress = 25;
                  if ($lamaran->sudahTestLapangan()) $progress = 50;
                  if ($lamaran->sudahTestPengalaman()) $progress = 75;
                  if ($lamaran->sudahInterview()) $progress = 100;
                  if ($lamaran->isDitolakVerifikasi() || $lamaran->isDitolak()) $progress = 0;
                @endphp
                <div class="progress-fill" style="width: {{ $progress }}%"></div>
              </div>

              @php
                $step1Class = 'step';
                $step2Class = 'step';
                $step3Class = 'step';
                $step4Class = 'step';

                if($lamaran->status_verifikasi === 'diterima') {
                  $step1Class .= ' completed';
                  if(!$lamaran->sudahTestLapangan()) {
                    $step2Class .= ' active';
                  } elseif($lamaran->sudahTestLapangan()) {
                    $step2Class .= ' completed';
                    if(!$lamaran->sudahTestPengalaman()) {
                      $step3Class .= ' active';
                    } elseif($lamaran->sudahTestPengalaman()) {
                      $step3Class .= ' completed';
                      if(!$lamaran->sudahInterview()) {
                        $step4Class .= ' active';
                      } else {
                        $step4Class .= ' completed';
                      }
                    }
                  }
                } elseif($lamaran->status_verifikasi === 'ditolak') {
                  $step1Class .= ' rejected';
                } else {
                  $step1Class .= ' active';
                }
              @endphp

              <div>
                <div class="{{ $step1Class }}">1</div>
                <div class="step-label">Seleksi Berkas</div>
                <div class="step-date">{{ $lamaran->created_at->format('d/m/Y') }}</div>
              </div>

              <div>
                <div class="{{ $step2Class }}">2</div>
                <div class="step-label">Tes Lapangan</div>
                <div class="step-date">
                  @if($lamaran->tgl_teslapangan)
                    {{ \Carbon\Carbon::parse($lamaran->tgl_teslapangan)->format('d/m/Y') }}
                  @else
                    -
                  @endif
                </div>
              </div>

              <div>
                <div class="{{ $step3Class }}">3</div>
                <div class="step-label">Tes Pengalaman</div>
                <div class="step-date">
                  @if($lamaran->tgl_tespengalaman)
                    {{ \Carbon\Carbon::parse($lamaran->tgl_tespengalaman)->format('d/m/Y') }}
                  @else
                    -
                  @endif
                </div>
              </div>

              <div>
                <div class="{{ $step4Class }}">4</div>
                <div class="step-label">Interview</div>
                <div class="step-date">
                  @if($lamaran->tgl_interview)
                    {{ \Carbon\Carbon::parse($lamaran->tgl_interview)->format('d/m/Y') }}
                  @else
                    -
                  @endif
                </div>
              </div>
            </div>

            @if($lamaran->nilai_teslapangan || $lamaran->nilai_tespengalaman || $lamaran->nilai_akhir)
              <div class="scores-grid">
                @if($lamaran->nilai_teslapangan)
                  <div class="score-item">
                    <div class="score-value">{{ $lamaran->nilai_teslapangan }}</div>
                    <div class="score-label">Tes Lapangan</div>
                  </div>
                @endif
                
                @if($lamaran->nilai_tespengalaman)
                  <div class="score-item">
                    <div class="score-value">{{ $lamaran->nilai_tespengalaman }}</div>
                    <div class="score-label">Tes Pengalaman</div>
                  </div>
                @endif

                @if($lamaran->nilai_akhir)
                  <div class="score-item">
                    <div class="score-value">{{ $lamaran->nilai_akhir }}</div>
                    <div class="score-label">Nilai Akhir</div>
                  </div>
                @endif

                @if($lamaran->nilai_teslapangan && $lamaran->nilai_tespengalaman)
                  <div class="score-item">
                    <div class="score-value">{{ $lamaran->nilai_gabungan }}</div>
                    <div class="score-label">Rata-rata</div>
                  </div>
                @endif
              </div>
            @endif

            <div class="text-center mt-3">
              <small class="text-muted">
                Tahap saat ini: <strong>{{ $lamaran->tahap_rekrutmen }}</strong>
                @if($lamaran->nilai_gabungan > 0)
                  • Rekomendasi: <strong>{{ $lamaran->rekomendasi_display }}</strong>
                @endif
              </small>
            </div>
          </div>
        </div>
      @endforeach
    @else
      <div class="empty-state">
        <i class="fas fa-briefcase"></i>
        <h4>Belum Ada Lamaran</h4>
        <p>Anda belum mengajukan lamaran pekerjaan.</p>
        <a href="{{ route('pelamar.lowongan.index') }}" class="btn btn-primary">
          <i class="fas fa-search me-2"></i>Cari Lowongan
        </a>
      </div>
    @endif
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>