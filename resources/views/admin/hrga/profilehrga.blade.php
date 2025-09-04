<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profil Admin HRGA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .form-section { padding: 60px 30px; }
    .form-box {
      background-color: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.08);
    }
    .form-label.required::after {
      content: " *";
      color: red;
    }
    .form-text-hint {
      font-size: 13px;
      color: gray;
      margin-top: -8px;
      margin-bottom: 10px;
    }
    .btn-save {
      background-color: #0077B6;
      color: #fff;
      font-weight: bold;
      padding: 8px 30px;
      border: none;
      border-radius: 5px;
    }
    .btn-save:hover {
      background-color: #005f91;
    }
    .top-actions {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 20px;
    }
    .breadcrumb-custom {
      background-color: transparent;
      padding: 0;
      margin-bottom: 30px;
    }
    .breadcrumb-item + .breadcrumb-item::before {
      content: ">";
    }
    .popup-box {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: #CCF4FE;
      border-radius: 60px;
      padding: 30px 40px;
      text-align: center;
      z-index: 9999;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    .popup-box button {
      border: none;
      padding: 8px 30px;
      border-radius: 30px;
      font-weight: bold;
      color: white;
      margin: 5px 10px;
    }
    .popup-box .oke { background-color: #0077B6; }
    .popup-box .ya { background-color: green; }
    .popup-box .batal { background-color: red; }
    .d-none { display: none; }
  </style>
</head>
<body>

@include('layouts.navbaradmin')

<section class="form-section">
  <div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item"><a href="{{ url('/admin/hrga/dashboard') }}" style="color: black;">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Profil</li>
      </ol>
    </nav>

    <!-- Tombol Simpan -->
    <div class="top-actions">
      <button type="button" class="btn btn-save" onclick="handleSimpan()">Simpan</button>
    </div>

    <!-- Form Profil -->
    <form id="form-profil" method="POST" action="{{ url('/admin/hrga/profil') }}" enctype="multipart/form-data" class="form-box">
      @csrf
      <div class="row">
        <div class="col-md-6">
          <label class="form-label required">Nama Lengkap</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" placeholder="Nama Lengkap">
          <div class="form-text-hint">Sesuai dengan KTP</div>

          <label class="form-label required">Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" placeholder="Alamat Email">

          <label class="form-label required">Tanggal Lahir</label>
          <input type="date" name="dob" class="form-control" value="{{ old('dob', $user->dob) }}">

          <label class="form-label required">Pendidikan Terakhir</label>
          <select name="education" class="form-select">
            <option value="">-- Pilih Pendidikan --</option>
            <option value="SMA/SMK" {{ old('education', $user->education) == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
            <option value="D3" {{ old('education', $user->education) == 'D3' ? 'selected' : '' }}>D3</option>
            <option value="S1" {{ old('education', $user->education) == 'S1' ? 'selected' : '' }}>S1</option>
          </select>

          <label class="form-label required">Ijazah</label>
          <input type="file" name="ijazah" class="form-control">

          <label class="form-label required">Sertifikat Pengalaman</label>
          <input type="file" name="sertifikat" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label required">Alamat</label>
          <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" placeholder="Alamat">

          <label class="form-label required">Handphone</label>
          <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Nomor yang bisa dihubungi">

          <label class="form-label required">Media Sosial</label>
          <input type="text" name="social" class="form-control" value="{{ old('social', $user->social) }}" placeholder="@Instagram / LinkedIn">

          <label class="form-label required">CV</label>
          <input type="file" name="cv" class="form-control">

          <label class="form-label required">Dokumen Tambahan</label>
          <input type="file" name="dokumen_tambahan" class="form-control">
        </div>
      </div>
    </form>
  </div>
</section>

@include('partials.footer')

<!-- Popup Warning -->
<div id="popupWarning" class="popup-box d-none">
  <p>Lengkapi Kolom yang Kosong!</p>
  <button class="oke" onclick="closePopup('popupWarning')">Oke</button>
</div>

<!-- Popup Konfirmasi -->
<div id="popupConfirm" class="popup-box d-none">
  <p>Apakah Anda Yakin<br>Untuk Menyimpan Perubahan Ini?</p>
  <button class="ya" onclick="submitForm()">Ya</button>
  <button class="batal" onclick="closePopup('popupConfirm')">Batal</button>
</div>

<!-- Popup Sukses -->
@if(session('success'))
  <div id="popupSuccess" class="popup-box">
    <p>{{ session('success') }}</p>
    <button class="oke" onclick="closePopup('popupSuccess')">Oke</button>
  </div>
@endif

<!-- Script Validasi -->
<script>
  function closePopup(id) {
    document.getElementById(id).classList.add('d-none');
  }

  function handleSimpan() {
    const form = document.getElementById('form-profil');
    const requiredInputs = form.querySelectorAll('[name][type="text"], [name][type="email"], [name][type="date"], select, [name][type="file"]');
    let kosong = false;

    requiredInputs.forEach(input => {
      if (!input.value || input.value.trim() === "") kosong = true;
    });

    if (kosong) {
      document.getElementById('popupWarning').classList.remove('d-none');
    } else {
      document.getElementById('popupConfirm').classList.remove('d-none');
    }
  }

  function submitForm() {
    document.getElementById('form-profil').submit();
  }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
