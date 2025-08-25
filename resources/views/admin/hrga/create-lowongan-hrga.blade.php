<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Lowongan - Admin HRGA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
      font-family: Arial, sans-serif;
    }

    .hero {
      padding: 60px 30px;
      text-align: center;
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

    form {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    input[type="text"],
    textarea,
    input[type="file"],
    input[type="date"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  @include('layouts.navbaradmin')

  <div class="container mt-5">
    <h2 class="text-center fw-bold" style="color: #060606; font-size: 40px;">PT Putra Maga Nanditama</h2>
    <p class="text-center" style="color: #FF7B00; font-size: 16px;">Site Gunung Selan, Bengkulu Utara</p>
    <p class="text-center" style="color: #151515; font-size: 20px;">Mining Talent, Digging Deep</p>

    <form id="form-create" action="{{ route('admin.hrga.lowongan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="judul">Posisi Pekerjaan <span class="text-danger">*</span></label>
        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required>

        <label for="deskripsi">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
        <textarea id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi') }}</textarea>

        <label for="departemen">Departemen</label>
        <input type="text" name="departemen" id="departemen" value="{{ old('departemen') }}">

        <label for="batas_akhir">Batas Akhir</label>
        <input type="date" name="batas_akhir" id="batas_akhir" value="{{ old('batas_akhir') }}">

        <label for="is_aktif">Status Aktif</label>
        <div class="form-check">
          <input type="checkbox" name="is_aktif" id="is_aktif" class="form-check-input" checked>
          <label for="is_aktif" class="form-check-label">Aktif</label>
        </div>

        <label for="foto">Foto</label>
        <input type="file" name="foto" id="foto">

        <div class="text-center mt-4">
            <button type="button" class="btn btn-primary px-4 py-2 rounded-pill" onclick="handleSimpan()">Simpan</button>
        </div>
    </form>
  </div>

  @include('partials.footer')

  <div id="popupWarning" class="popup-box d-none">
    <p>Lengkapi Kolom Terlebih Dahulu!</p>
    <button class="oke" onclick="closePopup('popupWarning')">Oke</button>
  </div>

  <div id="popupConfirm" class="popup-box d-none">
    <p>Apakah Anda Yakin<br>Untuk Menyimpan Data Ini?</p>
    <button class="ya" onclick="showSuccessPopup()">Ya</button>
    <button class="batal" onclick="closePopup('popupConfirm')">Batal</button>
  </div>

  <div id="popupSuccess" class="popup-box d-none">
    <p>Lowongan Berhasil Ditambahkan.</p>
    <button class="oke" onclick="submitForm()">Oke</button>
  </div>

  <script>
    function closePopup(id) {
      document.getElementById(id).classList.add('d-none');
    }

    function handleSimpan() {
      const judul = document.getElementById('judul').value.trim();
      const deskripsi = document.getElementById('deskripsi').value.trim();

      if (!judul || !deskripsi) {
        document.getElementById('popupWarning').classList.remove('d-none');
      } else {
        document.getElementById('popupConfirm').classList.remove('d-none');
      }
    }

    function showSuccessPopup() {
      closePopup('popupConfirm');
      document.getElementById('popupSuccess').classList.remove('d-none');
    }

    function submitForm() {
      document.getElementById('popupSuccess').classList.add('d-none');
      document.getElementById('form-create').submit();
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
