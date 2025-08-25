<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Verifikasi Berkas - Admin MAINTENANCE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

  {{-- ✅ Navbar --}}
  @include('layouts.navbaradmin')

  <div class="main-container">
    <!-- Sidebar -->
    <aside>
      <div class="profile">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Foto Profil">
        <p>Arga Setiawan</p>
        <small>Admin Maintenance</small>
      </div>
      <nav>
        <a href="{{ route('admin.maintenance.rekrutmen') }}">Verifikasi Berkas</a>
        <a href="{{ route('admin.maintenance.nilai.tes.lapangan') }}">Nilai Tes Lapangan</a>
        <a href="{{ route('admin.maintenance.nilai.tes.pengalaman') }}">Nilai Tes Pengalaman</a>
        <a href="{{ route('admin.maintenance.nilai.akhir') }}">Nilai Akhir</a>
        <a href="{{ route('admin.maintenance.approval') }}">Approval</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main>
      @php
        $pelamars = [
          ['nama' => 'Prasetya Hidayanto','posisi' => 'Operator Excavator','email' => 'prasetiahidayanto@gmail.com','hp' => '082267651111','alamat' => 'Arga Makmur','pendidikan' => 'S1','sosial' => 'LinkedIn: Prasetya','cv' => 'CV_Prasetya.pdf','ijazah' => 'Ijazah_Prasetya.pdf','tambahan' => 'Identitas_Prasetya.pdf','sertif' => 'Sertifikat_Prasetya.pdf'],
          ['nama' => 'Umaya Gunawan','posisi' => 'Operator Excavator','email' => 'umaya.gunawan@gmail.com','hp' => '082267652222','alamat' => 'Bengkulu Tengah','pendidikan' => 'SMA','sosial' => 'Instagram: @umaya','cv' => 'CV_Umaya.pdf','ijazah' => 'Ijazah_Umaya.pdf','tambahan' => 'KTP_Umaya.pdf','sertif' => 'Sertif_Umaya.pdf'],
          ['nama' => 'Bagus Andriawan','posisi' => 'Operator Excavator','email' => 'bagus.andriawan@gmail.com','hp' => '082267653333','alamat' => 'Kepahiang','pendidikan' => 'S1','sosial' => 'Facebook: Bagus A.','cv' => 'CV_Bagus.pdf','ijazah' => 'Ijazah_Bagus.pdf','tambahan' => 'KTP_Bagus.pdf','sertif' => 'Sertif_Bagus.pdf'],
          ['nama' => 'Dirja Prasasta','posisi' => 'Operator Excavator','email' => 'dirja.prasasta@gmail.com','hp' => '082267654444','alamat' => 'Bengkulu Selatan','pendidikan' => 'D3','sosial' => 'LinkedIn: Dirja','cv' => 'CV_Dirja.pdf','ijazah' => 'Ijazah_Dirja.pdf','tambahan' => 'KTP_Dirja.pdf','sertif' => 'Sertif_Dirja.pdf'],
          ['nama' => 'Baktiadi Prasasta','posisi' => 'Operator Excavator','email' => 'baktiadi.prasasta@gmail.com','hp' => '082267655555','alamat' => 'Bengkulu Utara','pendidikan' => 'SMK','sosial' => 'IG: @baktiadi','cv' => 'CV_Baktiadi.pdf','ijazah' => 'Ijazah_Baktiadi.pdf','tambahan' => 'KTP_Baktiadi.pdf','sertif' => 'Sertif_Baktiadi.pdf'],
        ];
      @endphp

      <h3>Verifikasi Berkas</h3>

      <div class="card p-3">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Nama Pelamar</th>
              <th>Posisi</th>
              <th>Berkas</th>
              <th>Verifikasi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($pelamars as $index => $p)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p['nama'] }}</td>
                <td>{{ $p['posisi'] }}</td>
                <td class="text-center">
                  <span class="icon-doc" data-bs-toggle="modal" data-bs-target="#berkasModal" onclick='showModal(@json($p))'>📄</span>
                </td>
                <td class="verifikasi-cell">
                  <button class="btn btn-danger btn-sm me-1 btn-tolak" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiTolak">Tolak</button>
                  <button class="btn btn-success btn-sm btn-terima" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiTerima">Terima</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div class="pagination-info">
          <span>1 to {{ count($pelamars) }} of {{ count($pelamars) }}</span>
          <span>Page 1 of 1</span>
        </div>
      </div>
    </main>
  </div>
   <!-- Modal Berkas -->
  <div class="modal fade" id="berkasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #CCF4FE;">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold">Detail Berkas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row px-4 pb-4">
          <div class="col-md-6">
            <p><strong>Nama</strong><br> <span id="modal-nama"></span></p>
            <p><strong>Email</strong><br> <span id="modal-email"></span></p>
            <p><strong>HP</strong><br> <span id="modal-hp"></span></p>
            <p><strong>Alamat</strong><br> <span id="modal-alamat"></span></p>
            <p><strong>Pendidikan</strong><br> <span id="modal-pendidikan"></span></p>
          </div>
          <div class="col-md-6">
            <p><strong>Sosial Media</strong><br> <span id="modal-sosial"></span></p>
            <p><strong>CV</strong><br> 📄 <a id="modal-cv" href="#" target="_blank"></a></p>
            <p><strong>Ijazah</strong><br> 📄 <a id="modal-ijazah" href="#" target="_blank"></a></p>
            <p><strong>Tambahan</strong><br> 📄 <a id="modal-tambahan" href="#" target="_blank"></a></p>
            <p><strong>Sertifikat</strong><br> 📄 <a id="modal-sertif" href="#" target="_blank"></a></p>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal">Keluar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Terima -->
  <div class="modal fade" id="modalKonfirmasiTerima" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #dff8ff;">
        <div class="modal-body text-center px-4 py-5">
          <h5 class="fw-bold mb-3">Terima Kelengkapan Berkas?</h5>
          <p class="mb-4">Notifikasi akan dikirimkan ke pelamar.</p>
          <div class="d-flex justify-content-center gap-3">
            <button id="btn-konfirmasi-terima" class="btn btn-success px-4 rounded-pill" data-bs-dismiss="modal">Ya</button>
            <button class="btn btn-danger px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Tolak -->
  <div class="modal fade" id="modalKonfirmasiTolak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #dff8ff;">
        <div class="modal-body text-center px-4 py-5">
          <h5 class="fw-bold mb-3 text-dark">Tolak Kelengkapan Berkas?</h5>
          <p class="mb-4">Notifikasi akan dikirimkan ke pelamar.</p>
          <div class="d-flex justify-content-center gap-3">
            <button id="btn-konfirmasi-tolak" class="btn btn-success px-4 rounded-pill" data-bs-dismiss="modal">Ya</button>
            <button class="btn btn-danger px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
          </div>
        </div>
      </div>
    </div>
  </div>


  {{-- ✅ Footer --}}
  @include('partials.footer')

  <script>
    function showModal(data) {
      document.getElementById("modal-nama").textContent = data.nama;
      document.getElementById("modal-email").textContent = data.email;
      document.getElementById("modal-hp").textContent = data.hp;
      document.getElementById("modal-alamat").textContent = data.alamat;
      document.getElementById("modal-pendidikan").textContent = data.pendidikan;
      document.getElementById("modal-sosial").textContent = data.sosial;
      document.getElementById("modal-cv").textContent = data.cv;
      document.getElementById("modal-cv").href = '/storage/berkas/' + data.cv;
      document.getElementById("modal-ijazah").textContent = data.ijazah;
      document.getElementById("modal-ijazah").href = '/storage/berkas/' + data.ijazah;
      document.getElementById("modal-tambahan").textContent = data.tambahan;
      document.getElementById("modal-tambahan").href = '/storage/berkas/' + data.tambahan;
      document.getElementById("modal-sertif").textContent = data.sertif;
      document.getElementById("modal-sertif").href = '/storage/berkas/' + data.sertif;
    }

    let selectedVerifikasiCell = null;

    document.querySelectorAll('.btn-terima').forEach(btn => {
      btn.addEventListener('click', function () {
        selectedVerifikasiCell = this.closest('.verifikasi-cell');
      });
    });

    document.getElementById('btn-konfirmasi-terima').addEventListener('click', function () {
      if (selectedVerifikasiCell) {
        selectedVerifikasiCell.innerHTML = '<span class="badge bg-success px-3 py-2">Diterima</span>';
        selectedVerifikasiCell = null;
      }
    });

    document.querySelectorAll('.btn-tolak').forEach(btn => {
      btn.addEventListener('click', function () {
        selectedVerifikasiCell = this.closest('.verifikasi-cell');
      });
    });

    document.getElementById('btn-konfirmasi-tolak').addEventListener('click', function () {
      if (selectedVerifikasiCell) {
        selectedVerifikasiCell.innerHTML = '<span class="badge bg-danger px-3 py-2">Ditolak</span>';
        selectedVerifikasiCell = null;
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>






