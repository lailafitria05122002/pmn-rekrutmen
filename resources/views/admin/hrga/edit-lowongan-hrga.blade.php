<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Lowongan - Admin HRGA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
      font-family: Arial, sans-serif;
    }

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
    input[type="date"],
    select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 10px;
    }

    img.preview {
      margin-bottom: 15px;
      border-radius: 8px;
      max-width: 100%;
      height: auto;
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

  {{-- ✅ Navbar --}}
  @include('layouts.navbaradmin')

  <div class="container mt-5">
    <h2 class="text-center fw-bold" style="color: #060606; font-size: 40px;">PT Putra Maga Nanditama</h2>
    <p class="text-center" style="color: #FF7B00; font-size: 16px;">Site Gunung Selan, Bengkulu Utara</p>
    <p class="text-center" style="color: #151515; font-size: 20px;">Mining Talent, Digging Deep</p>

    {{-- ✅ Form Edit Lowongan --}}
    <form id="form-edit" action="{{ route('admin.hrga.lowongan.update', $lowongan->slug) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      {{-- Posisi Pekerjaan --}}
      <label for="judul">Posisi Pekerjaan <span class="text-danger">*</span></label>
      <input type="text" id="judul" name="judul" value="{{ old('judul', $lowongan->judul) }}" required>

      {{-- Deskripsi Pekerjaan --}}
      <label for="deskripsi">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
      <textarea id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>

      {{-- Departemen --}}
      <label for="departemen">Departemen</label>
      <select id="departemen" name="departemen">
        <option value="">-- Pilih Departemen --</option>
        <option value="HRGA" {{ $lowongan->departemen === 'HRGA' ? 'selected' : '' }}>HRGA</option>
        <option value="SHE" {{ $lowongan->departemen === 'SHE' ? 'selected' : '' }}>SHE</option>
        <option value="Maintenance" {{ $lowongan->departemen === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
        <option value="Produksi" {{ $lowongan->departemen === 'Produksi' ? 'selected' : '' }}>Produksi</option>
      </select>

      {{-- Batas Akhir Pendaftaran --}}
      <label for="batas_akhir">Batas Akhir Pendaftaran</label>
      <input type="date" name="batas_akhir" id="batas_akhir" value="{{ old('batas_akhir', $lowongan->batas_akhir) }}">

      {{-- Foto --}}
      <label for="foto">Foto</label>
      @if ($lowongan->foto)
        <img src="{{ asset('storage/lowongan/' . $lowongan->foto) }}" alt="Foto Lowongan" class="preview">
      @endif
      <input type="file" name="foto" id="foto">

      {{-- Status --}}
      <label for="is_aktif">Status</label>
      <select name="is_aktif" id="is_aktif">
        <option value="1" {{ $lowongan->is_aktif ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ !$lowongan->is_aktif ? 'selected' : '' }}>Tidak Aktif</option>
      </select>

      {{-- Tombol Simpan --}}
      <div class="text-center mt-4">
        <button type="button" class="btn btn-primary px-4 py-2 rounded-pill" onclick="handleSimpan()">Simpan</button>
      </div>
    </form>
  </div>

  {{-- ✅ Footer --}}
  @include('partials.footer')

  {{-- ✅ Popup Warning --}}
  <div id="popupWarning" class="popup-box d-none">
    <p>Lengkapi Kolom Terlebih Dahulu!</p>
    <button class="oke" onclick="closePopup('popupWarning')">Oke</button>
  </div>

  {{-- ✅ Popup Konfirmasi --}}
  <div id="popupConfirm" class="popup-box d-none">
    <p>Apakah Anda Yakin<br>Untuk Menyimpan Perubahan Ini?</p>
    <button class="ya" onclick="showSuccessPopup()">Ya</button>
    <button class="batal" onclick="closePopup('popupConfirm')">Batal</button>
  </div>

  {{-- ✅ Popup Sukses --}}
  <div id="popupSuccess" class="popup-box d-none">
    <p>Lowongan Berhasil Diupdate.</p>
    <button class="oke" onclick="submitForm()">Oke</button>
  </div>

  {{-- ✅ Script --}}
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
      document.getElementById('form-edit').submit();
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
