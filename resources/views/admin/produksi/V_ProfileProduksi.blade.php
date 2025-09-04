<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profil Admin Produksi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
      border-color: #28a745;
      box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.1);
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
      background-color: #28a745; 
      color: white; 
      font-weight: 500; 
      padding: 12px 40px; 
      border: none; 
      border-radius: 4px;
      font-size: 14px;
      cursor: pointer;
    }
    
    .btn-save:hover { 
      background-color: #218838; 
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
      background-color: #28a745; 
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

    .readonly-field {
      background-color: #f8f9fa;
      color: #6c757d;
      cursor: not-allowed;
    }

    .admin-info-section {
      background: linear-gradient(135deg, #28a745 0%, #218838 100%);
      color: white;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 30px;
    }

    .admin-info-section h5 {
      margin-bottom: 15px;
      font-weight: 600;
    }

    .admin-info-section .info-item {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }

    .admin-info-section .info-item i {
      width: 20px;
      margin-right: 10px;
    }
  </style>
</head>
<body>

@include('layouts.navbaradmin')

<section class="form-section">
  <div class="container-fluid">

    <nav aria-label="breadcrumb">
      <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item">
          <a href="{{ route('admin.produksi.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Profil</li>
      </ol>
    </nav>

    <div class="form-container">

      <div class="admin-info-section">
        <h5><i class="fas fa-industry me-2"></i>Informasi Admin Produksi</h5>
        <div class="row">
          <div class="col-md-4">
            <div class="info-item">
              <i class="fas fa-user"></i>
              <span>{{ $user->name }}</span>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-item">
              <i class="fas fa-envelope"></i>
              <span>{{ $user->email }}</span>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-item">
              <i class="fas fa-user-tag"></i>
              <span>Admin Produksi</span>
            </div>
          </div>
        </div>
      </div>
      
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

      @if($profil && $profil->exists)
        <form id="form-profil" method="POST" action="{{ route('admin.produksi.profil.update') }}">
          @csrf
          @method('PUT')
      @else
        <form id="form-profil" method="POST" action="{{ route('admin.produksi.profil.store') }}">
          @csrf
      @endif

        <div class="row">

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="name" class="form-control readonly-field" 
                     value="{{ $user->name }}" readonly>
              <small class="file-info">Data akun tidak dapat diubah</small>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control readonly-field" 
                     value="{{ $user->email }}" readonly>
              <small class="file-info">Data akun tidak dapat diubah</small>
            </div>

            <div class="mb-3">
              <label class="form-label">Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                     value="{{ old('tanggal_lahir', $profil->tanggal_lahir ? $profil->tanggal_lahir->format('Y-m-d') : '') }}">
              @error('tanggal_lahir')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Nomor Telepon</label>
              <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                     value="{{ old('phone', $profil->phone ?? '') }}" 
                     placeholder="Contoh: +62812345678">
              @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Social Media</label>
              <input type="text" name="sosmed" class="form-control @error('sosmed') is-invalid @enderror" 
                     value="{{ old('sosmed', $profil->sosmed ?? '') }}" 
                     placeholder="Instagram, LinkedIn, dll">
              @error('sosmed')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Alamat Lengkap</label>
              <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                        placeholder="Alamat lengkap Anda" rows="4">{{ old('address', $profil->address ?? '') }}</textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="btn-save-container">
          <button type="button" class="btn-save" onclick="handleSimpan()">
            <i class="fas fa-save me-2"></i>
            {{ ($profil && $profil->exists) ? 'Update Profil' : 'Simpan Profil' }}
          </button>
        </div>
      </form>

    </div>

  </div>
</section>

<div id="popupWarning" class="popup-box d-none">
  <p style="margin-bottom: 20px;"><i class="fas fa-exclamation-triangle" style="color: #dc3545; margin-right: 10px;"></i>Mohon lengkapi data yang diperlukan!</p>
  <button class="oke" onclick="closePopup('popupWarning')">Oke</button>
</div>

<div id="popupConfirm" class="popup-box d-none">
  <p style="margin-bottom: 20px;"><i class="fas fa-question-circle" style="color: #28a745; margin-right: 10px;"></i>Apakah Anda yakin untuk menyimpan perubahan ini?</p>
  <button class="ya" onclick="submitForm()">Ya</button>
  <button class="batal" onclick="closePopup('popupConfirm')">Batal</button>
</div>

<div id="popupSuccess" class="popup-box d-none">
  <p id="successMessage" style="margin-bottom: 20px;"><i class="fas fa-check-circle" style="color: #28a745; margin-right: 10px;"></i></p>
  <button class="oke" onclick="closePopup('popupSuccess')">Oke</button>
</div>

<script>
  @if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
      document.getElementById('successMessage').innerHTML = '<i class="fas fa-check-circle" style="color: #28a745; margin-right: 10px;"></i>{{ session('success') }}';
      document.getElementById('popupSuccess').classList.remove('d-none');
    });
  @endif

  function closePopup(id) {
    document.getElementById(id).classList.add('d-none');
  }

  function handleSimpan() {
    document.getElementById('popupConfirm').classList.remove('d-none');
  }

  function submitForm() {
    closePopup('popupConfirm');
    document.getElementById('form-profil').submit();
  }

  document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.querySelector('input[name="phone"]');
    if (phoneInput) {
      phoneInput.addEventListener('input', function() {
        let value = this.value;
        value = value.replace(/[^\d\+\-\(\)\s]/g, '');
        this.value = value;
      });
    }
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>