<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profil Pelamar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { 
      background-color: #f8f9fa; 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .form-section { 
      padding: 40px 20px; 
    }
    
    .breadcrumb-custom { 
      background-color: transparent; 
      padding: 0; 
      margin-bottom: 30px; 
      font-size: 16px;
    }
    
    .breadcrumb-item + .breadcrumb-item::before { 
      content: ">"; 
      color: #666;
      margin: 0 8px;
    }
    
    .breadcrumb-item a {
      color: #666;
      text-decoration: none;
    }
    
    .breadcrumb-item.active {
      color: #000;
      font-weight: 500;
    }
    
    .form-container {
      background: white;
      border-radius: 8px;
      padding: 40px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      max-width: 1000px;
      margin: 0 auto;
    }
    
    .form-label {
      color: #333;
      font-weight: 500;
      margin-bottom: 8px;
      font-size: 14px;
    }
    
    .form-label.required::after { 
      content: " *"; 
      color: red; 
    }
    
    .form-control, .form-select {
      border: 1px solid #ddd;
      border-radius: 4px;
      padding: 10px 12px;
      font-size: 14px;
      margin-bottom: 20px;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: #0077B6;
      box-shadow: 0 0 0 2px rgba(0, 119, 182, 0.1);
    }
    
    textarea.form-control {
      resize: vertical;
      min-height: 80px;
    }
    
    .btn-save-container {
      text-align: right;
      margin-top: 30px;
    }
    
    .btn-save { 
      background-color: #0077B6; 
      color: white; 
      font-weight: 500; 
      padding: 12px 40px; 
      border: none; 
      border-radius: 4px;
      font-size: 14px;
      cursor: pointer;
    }
    
    .btn-save:hover { 
      background-color: #005f91; 
    }
    
    .file-info {
      font-size: 12px;
      color: #666;
      margin-top: 4px;
    }

    .popup-box {
      position: fixed; 
      top: 50%; 
      left: 50%; 
      transform: translate(-50%, -50%);
      background-color: white; 
      border-radius: 8px; 
      padding: 30px 40px;
      text-align: center; 
      z-index: 9999; 
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      border: 1px solid #ddd;
    }
    
    .popup-box button { 
      border: none; 
      padding: 10px 25px; 
      border-radius: 4px; 
      font-weight: 500; 
      margin: 5px 8px; 
      cursor: pointer;
      font-size: 14px;
    }
    
    .popup-box .oke { 
      background-color: #0077B6; 
      color: white;
    }
    
    .popup-box .ya { 
      background-color: #28a745; 
      color: white;
    }
    
    .popup-box .batal { 
      background-color: #dc3545; 
      color: white;
    }
    
    .d-none { 
      display: none; 
    }

    /* Alert styles */
    .alert {
      border-radius: 4px;
      margin-bottom: 20px;
      padding: 12px 16px;
      font-size: 14px;
    }

    .alert-danger {
      background-color: #f8d7da;
      border: 1px solid #f5c6cb;
      color: #721c24;
    }

    .alert-success {
      background-color: #d4edda;
      border: 1px solid #c3e6cb;
      color: #155724;
    }

    .invalid-feedback {
      color: #dc3545;
      font-size: 12px;
      margin-top: 4px;
    }

    .is-invalid {
      border-color: #dc3545;
    }
  </style>
</head>
<body>

@include('layouts.navbaradmin')

<section class="form-section">
  <div class="container-fluid">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item">
          <a href="{{ route('pelamar.dashboard') }}">Home</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Profil</li>
      </ol>
    </nav>

    <!-- Form Container -->
    <div class="form-container">
      
      <!-- Display Validation Errors -->
      @if($errors->any())
        <div class="alert alert-danger">
          <strong>Terjadi kesalahan:</strong>
          <ul style="margin: 8px 0 0 20px; padding: 0;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- PERBAIKAN UTAMA: Form action dan method -->
      @if($profil && $profil->exists)
        <!-- Update existing profile -->
        <form id="form-profil" method="POST" action="{{ route('pelamar.profil.update') }}" enctype="multipart/form-data">
          @csrf
          @method('PUT')
      @else
        <!-- Create new profile -->
        <form id="form-profil" method="POST" action="{{ route('pelamar.profil.store') }}" enctype="multipart/form-data">
          @csrf
      @endif

        <div class="row">
          <!-- Left Column -->
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label required">Nama Lengkap</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                     value="{{ old('name', $user->name) }}" 
                     placeholder="Nama Lengkap" required>
              <small class="file-info">Sesuaikan dengan KTP</small>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label required">Email</label>
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                     value="{{ old('email', $user->email) }}" 
                     placeholder="Alamat Email" required>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label required">Tanggal Lahir</label>
              <input type="date" name="dob" class="form-control @error('dob') is-invalid @enderror" 
                     value="{{ old('dob', $profil->dob ?? '') }}" required>
              @error('dob')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label required">Pendidikan Terakhir</label>
              <select name="education" class="form-select @error('education') is-invalid @enderror" required>
                <option value="">-- Pilih Pendidikan --</option>
                <option value="SMA/SMK" {{ (old('education', $profil->education ?? '') == 'SMA/SMK') ? 'selected' : '' }}>SMA/SMK</option>
                <option value="D3" {{ (old('education', $profil->education ?? '') == 'D3') ? 'selected' : '' }}>D3</option>
                <option value="S1" {{ (old('education', $profil->education ?? '') == 'S1') ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ (old('education', $profil->education ?? '') == 'S2') ? 'selected' : '' }}>S2</option>
              </select>
              @error('education')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label required">Ijazah</label>
              <input type="file" name="ijazah" class="form-control @error('ijazah') is-invalid @enderror">
              <small class="file-info">Format: PDF, JPG, PNG. Maksimal 10MB</small>
              @if($profil && $profil->ijazah)
                <div class="current-file">File saat ini: {{ $profil->ijazah }}</div>
              @endif
              @error('ijazah')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Sertifikat Pengalaman</label>
              <input type="file" name="sertifikat" class="form-control @error('sertifikat') is-invalid @enderror">
              <small class="file-info">Format: PDF, JPG, PNG. Maksimal 10MB</small>
              @if($profil && $profil->sertifikat)
                <div class="current-file">File saat ini: {{ $profil->sertifikat }}</div>
              @endif
              @error('sertifikat')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Right Column -->
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label required">Alamat</label>
              <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                        placeholder="Alamat" required>{{ old('address', $profil->address ?? '') }}</textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label required">Handphone</label>
              <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                     value="{{ old('phone', $profil->phone ?? '') }}" 
                     placeholder="Nomor yang bisa dihubungi" required>
              @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label required">Media Sosial (Instagram/Linkedin)</label>
              <input type="text" name="social" class="form-control @error('social') is-invalid @enderror" 
                     value="{{ old('social', $profil->social ?? '') }}" 
                     placeholder="Gunakan @ untuk nama akun Instagram" required>
              @error('social')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label required">CV</label>
              <input type="file" name="cv" class="form-control @error('cv') is-invalid @enderror" 
                     {{ !$profil || !$profil->cv ? 'required' : '' }}>
              <small class="file-info">Format: PDF, DOC, DOCX. Maksimal 10MB</small>
              @if($profil && $profil->cv)
                <div class="current-file">File saat ini: {{ $profil->cv }}</div>
              @endif
              @error('cv')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label required">Dokumen Tambahan</label>
              <input type="file" name="dokumen_tambahan" class="form-control @error('dokumen_tambahan') is-invalid @enderror" 
                     {{ !$profil || !$profil->dokumen_tambahan ? 'required' : '' }}>
              <small class="file-info">Format: PDF, JPG, PNG. Maksimal 10MB</small>
              @if($profil && $profil->dokumen_tambahan)
                <div class="current-file">File saat ini: {{ $profil->dokumen_tambahan }}</div>
              @endif
              @error('dokumen_tambahan')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="btn-save-container">
          <button type="button" class="btn-save" onclick="handleSimpan()">
            {{ ($profil && $profil->exists) ? 'Update Profil' : 'Simpan Profil' }}
          </button>
        </div>
      </form>

      <!-- Dokumen yang sudah diupload -->
      @if($profil && ($profil->cv || $profil->ijazah || $profil->sertifikat || $profil->dokumen_tambahan))
      <div style="margin-top: 40px; padding-top: 30px; border-top: 1px solid #eee;">
        <h6 style="color: #333; font-weight: 600; margin-bottom: 20px;">Dokumen Saat Ini</h6>
        <div class="row">
          @if ($profil->cv)
            <div class="col-md-6 mb-3">
              <div style="display: flex; align-items: center; padding: 12px; background-color: #f8f9fa; border-radius: 4px; border-left: 4px solid #28a745;">
                <span style="background-color: #28a745; color: white; padding: 4px 8px; border-radius: 3px; font-size: 11px; margin-right: 12px; min-width: 40px; text-align: center;">CV</span>
                <a href="{{ asset('uploads/' . $profil->cv) }}" target="_blank" style="color: #0077B6; text-decoration: none; font-size: 14px; flex-grow: 1;">
                  {{ basename($profil->cv) }}
                </a>
                <span style="color: #666; font-size: 12px; margin-left: 8px;">
                  {{ number_format(filesize(public_path('uploads/' . $profil->cv)) / 1024, 1) }} KB
                </span>
              </div>
            </div>
          @endif
          
          @if ($profil->ijazah)
            <div class="col-md-6 mb-3">
              <div style="display: flex; align-items: center; padding: 12px; background-color: #f8f9fa; border-radius: 4px; border-left: 4px solid #007bff;">
                <span style="background-color: #007bff; color: white; padding: 4px 8px; border-radius: 3px; font-size: 11px; margin-right: 12px; min-width: 50px; text-align: center;">Ijazah</span>
                <a href="{{ asset('uploads/' . $profil->ijazah) }}" target="_blank" style="color: #0077B6; text-decoration: none; font-size: 14px; flex-grow: 1;">
                  {{ basename($profil->ijazah) }}
                </a>
                <span style="color: #666; font-size: 12px; margin-left: 8px;">
                  {{ file_exists(public_path('uploads/' . $profil->ijazah)) ? number_format(filesize(public_path('uploads/' . $profil->ijazah)) / 1024, 1) . ' KB' : 'N/A' }}
                </span>
              </div>
            </div>
          @endif
          
          @if ($profil->sertifikat)
            <div class="col-md-6 mb-3">
              <div style="display: flex; align-items: center; padding: 12px; background-color: #f8f9fa; border-radius: 4px; border-left: 4px solid #17a2b8;">
                <span style="background-color: #17a2b8; color: white; padding: 4px 8px; border-radius: 3px; font-size: 11px; margin-right: 12px; min-width: 70px; text-align: center;">Sertifikat</span>
                <a href="{{ asset('uploads/' . $profil->sertifikat) }}" target="_blank" style="color: #0077B6; text-decoration: none; font-size: 14px; flex-grow: 1;">
                  {{ basename($profil->sertifikat) }}
                </a>
                <span style="color: #666; font-size: 12px; margin-left: 8px;">
                  {{ file_exists(public_path('uploads/' . $profil->sertifikat)) ? number_format(filesize(public_path('uploads/' . $profil->sertifikat)) / 1024, 1) . ' KB' : 'N/A' }}
                </span>
              </div>
            </div>
          @endif
          
          @if ($profil->dokumen_tambahan)
            <div class="col-md-6 mb-3">
              <div style="display: flex; align-items: center; padding: 12px; background-color: #f8f9fa; border-radius: 4px; border-left: 4px solid #6c757d;">
                <span style="background-color: #6c757d; color: white; padding: 4px 8px; border-radius: 3px; font-size: 11px; margin-right: 12px; min-width: 80px; text-align: center;">Dokumen</span>
                <a href="{{ asset('uploads/' . $profil->dokumen_tambahan) }}" target="_blank" style="color: #0077B6; text-decoration: none; font-size: 14px; flex-grow: 1;">
                  {{ basename($profil->dokumen_tambahan) }}
                </a>
                <span style="color: #666; font-size: 12px; margin-left: 8px;">
                  {{ file_exists(public_path('uploads/' . $profil->dokumen_tambahan)) ? number_format(filesize(public_path('uploads/' . $profil->dokumen_tambahan)) / 1024, 1) . ' KB' : 'N/A' }}
                </span>
              </div>
            </div>
          @endif
        </div>
      </div>
      @endif
    </div>

  </div>
</section>

<!-- Include your footer partial here -->
<footer>
  <!-- Footer content -->
</footer>

<!-- Popup Warning -->
<div id="popupWarning" class="popup-box d-none">
  <p style="margin-bottom: 20px;">Lengkapi Kolom yang Kosong!</p>
  <button class="oke" onclick="closePopup('popupWarning')">Oke</button>
</div>

<!-- Popup Konfirmasi -->
<div id="popupConfirm" class="popup-box d-none">
  <p style="margin-bottom: 20px;">Apakah Anda Yakin<br>Untuk Menyimpan Perubahan Ini?</p>
  <button class="ya" onclick="submitForm()">Ya</button>
  <button class="batal" onclick="closePopup('popupConfirm')">Batal</button>
</div>

<!-- Popup Sukses -->
<div id="popupSuccess" class="popup-box d-none">
  <p id="successMessage" style="margin-bottom: 20px;"></p>
  <button class="oke" onclick="closePopup('popupSuccess')">Oke</button>
</div>

<script>
  // Show success popup if there's a success message
  @if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
      document.getElementById('successMessage').textContent = '{{ session('success') }}';
      document.getElementById('popupSuccess').classList.remove('d-none');
    });
  @endif

  function closePopup(id) {
    document.getElementById(id).classList.add('d-none');
  }

  function handleSimpan() {
    const form = document.getElementById('form-profil');
    const requiredInputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let kosong = false;

    requiredInputs.forEach(input => {
      if (!input.value.trim()) {
        kosong = true;
        input.classList.add('is-invalid');
      } else {
        input.classList.remove('is-invalid');
      }
    });

    if (kosong) {
      document.getElementById('popupWarning').classList.remove('d-none');
    } else {
      document.getElementById('popupConfirm').classList.remove('d-none');
    }
  }

  function submitForm() {
    closePopup('popupConfirm');
    document.getElementById('form-profil').submit();
  }

  // Real-time validation
  document.addEventListener('DOMContentLoaded', function() {
    const requiredInputs = document.querySelectorAll('input[required], select[required], textarea[required]');
    
    requiredInputs.forEach(input => {
      input.addEventListener('input', function() {
        if (this.value.trim()) {
          this.classList.remove('is-invalid');
        }
      });
    });
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>