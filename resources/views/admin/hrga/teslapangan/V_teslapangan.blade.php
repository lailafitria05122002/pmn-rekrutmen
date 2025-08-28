<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Tes Lapangan - Admin HRGA</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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
    .btn-primary, .btn-success, .btn-warning, .btn-danger {
      padding: 5px 15px;
      border-radius: 20px;
      font-weight: bold;
      font-size: 14px;
    }
    .icon-doc, .icon-profile {
      font-size: 20px;
      display: inline-block;
      cursor: pointer;
      margin: 0 5px;
    }
    .badge {
      font-size: 12px;
    }
  </style>
</head>
<body>

  {{-- Navbar include --}}
  @include('layouts.navbaradmin')

  <div class="main-container">
    <!-- Sidebar -->
    <aside>
      <div class="profile">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Foto Profil" />
        <p>{{ auth()->user()->name }}</p>
        <small>Admin HRGA</small>
      </div>
      <nav>
        <a href="{{ route('admin.hrga.rekrutmen') }}">Verifikasi Berkas</a>
        <a href="{{ route('admin.hrga.tes.lapangan') }}" class="active">Tes Lapangan</a>
        <a href="{{ route('admin.hrga.tes.pengalaman') }}">Tes Pengalaman</a>
        <a href="{{ route('admin.hrga.nilai.akhir') }}">Nilai Akhir</a>
        <a href="{{ route('admin.hrga.approval') }}">Approval</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main>
      <h3>Penilaian Tes Lapangan</h3>

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      <div class="card p-3">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Nama Pelamar</th>
              <th>Posisi</th>
              <th>Tanggal Apply</th>
              <th>Profil</th>
              <th>Nilai Tes</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pelamars as $index => $p)
              <tr data-pelamar-id="{{ $p->id }}">
                <td>{{ $index + 1 }}</td>
                <td>
                  <strong>{{ $p->nama }}</strong><br>
                  <small class="text-muted">{{ $p->email }}</small>
                </td>
                <td>{{ $p->posisi }}</td>
                <td>{{ $p->tanggal_apply }}</td>
                <td class="text-center">
                  <span class="icon-profile text-info" data-bs-toggle="modal" data-bs-target="#profilModal" onclick='showProfilModal(@json($p))' title="Lihat Profil">👤</span>
                </td>
                <td class="text-center">
                  @if($p->status_tes == 'sudah_dinilai')
                    <span class="badge bg-success">{{ $p->nilai_teslapangan }}</span>
                  @else
                    <span class="badge bg-secondary">Belum Dinilai</span>
                  @endif
                </td>
                <td>
                  @if($p->status_tes == 'sudah_dinilai')
                    <span class="badge bg-success">Sudah Dinilai</span>
                  @else
                    <span class="badge bg-warning">Menunggu Penilaian</span>
                  @endif
                </td>
                <td class="text-center">
                  @if($p->status_tes == 'sudah_dinilai')
                    <button class="btn btn-primary btn-sm me-1" onclick="editNilai({{ $p->id }}, {{ $p->nilai_teslapangan }}, '{{ $p->ket_lapangan }}')">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="hapusNilai({{ $p->id }})">Hapus</button>
                  @else
                    <button class="btn btn-success btn-sm" onclick="tambahNilai({{ $p->id }})">Beri Nilai</button>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-4">
                  <div class="text-muted">
                    <p>Belum ada data calon karyawan yang siap tes lapangan</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3 p-3 border-top">
          <span>Menampilkan {{ count($pelamars) }} data</span>
          <span>Total: {{ count($pelamars) }} calon karyawan</span>
        </div>
      </div>
    </main>
  </div>

  <!-- Modal Profil Pelamar -->
  <div class="modal fade" id="profilModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #CCF4FE;">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold">Profil Pelamar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row px-4 pb-4">
          <div class="col-md-6">
            <p><strong>Nama</strong><br> <span id="profil-nama">-</span></p>
            <p><strong>Email</strong><br> <span id="profil-email">-</span></p>
            <p><strong>No. HP</strong><br> <span id="profil-hp">-</span></p>
            <p><strong>Alamat</strong><br> <span id="profil-alamat">-</span></p>
            <p><strong>Pendidikan</strong><br> <span id="profil-pendidikan">-</span></p>
          </div>
          <div class="col-md-6">
            <p><strong>Posisi</strong><br> <span id="profil-posisi">-</span></p>
            <p><strong>CV</strong><br> 📄 <a id="profil-cv" href="#" target="_blank" class="text-decoration-none">Lihat CV</a></p>
            <p><strong>Ijazah</strong><br> 📄 <a id="profil-ijazah" href="#" target="_blank" class="text-decoration-none">Lihat Ijazah</a></p>
            <p><strong>Sertifikat</strong><br> 📄 <a id="profil-sertifikat" href="#" target="_blank" class="text-decoration-none">Lihat Sertifikat</a></p>
            <p><strong>Dokumen Tambahan</strong><br> 📄 <a id="profil-tambahan" href="#" target="_blank" class="text-decoration-none">Lihat Dokumen</a></p>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Input/Edit Nilai -->
  <div class="modal fade" id="nilaiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #dff8ff;">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold" id="nilaiModalTitle">Input Nilai Tes Lapangan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="formNilai">
          <div class="modal-body px-4 py-3">
            <input type="hidden" id="lamaran_id" name="lamaran_id">
            
            <div class="mb-3">
              <label for="nilai_teslapangan" class="form-label">Nilai Tes Lapangan (0-100)</label>
              <input type="number" class="form-control" id="nilai_teslapangan" name="nilai_teslapangan" min="0" max="100" step="0.01" required>
            </div>
            
            <div class="mb-3">
              <label for="ket_lapangan" class="form-label">Keterangan (Opsional)</label>
              <textarea class="form-control" id="ket_lapangan" name="ket_lapangan" rows="3" placeholder="Catatan penilaian tes lapangan"></textarea>
            </div>
          </div>
          <div class="modal-footer border-0">
            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success rounded-pill px-4" id="btnSimpan">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Footer --}}
  @include('partials.footer')

  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Show profil modal
    function showProfilModal(data) {
      document.getElementById("profil-nama").textContent = data.nama || '-';
      document.getElementById("profil-email").textContent = data.email || '-';
      document.getElementById("profil-hp").textContent = data.hp || '-';
      document.getElementById("profil-alamat").textContent = data.alamat || '-';
      document.getElementById("profil-pendidikan").textContent = data.pendidikan || '-';
      document.getElementById("profil-posisi").textContent = data.posisi || '-';
      
      const baseUrl = '/storage/berkas/';
      setFileLink('profil-cv', data.cv, baseUrl);
      setFileLink('profil-ijazah', data.ijazah, baseUrl);
      setFileLink('profil-sertifikat', data.sertifikat, baseUrl);
      setFileLink('profil-tambahan', data.dokumen_tambahan, baseUrl);
    }

    function setFileLink(elementId, filename, baseUrl) {
      const element = document.getElementById(elementId);
      if (filename) {
        element.textContent = filename;
        element.href = baseUrl + filename;
        element.style.display = 'inline';
      } else {
        element.textContent = 'Tidak ada';
        element.href = '#';
        element.style.display = 'none';
      }
    }

    function tambahNilai(lamaranId) {
      document.getElementById('nilaiModalTitle').textContent = 'Input Nilai Tes Lapangan';
      document.getElementById('lamaran_id').value = lamaranId;
      document.getElementById('nilai_teslapangan').value = '';
      document.getElementById('ket_lapangan').value = '';
      document.getElementById('btnSimpan').textContent = 'Simpan';
      
      const nilaiModal = new bootstrap.Modal(document.getElementById('nilaiModal'));
      nilaiModal.show();
    }

    function editNilai(lamaranId, nilai, keterangan) {
      document.getElementById('nilaiModalTitle').textContent = 'Edit Nilai Tes Lapangan';
      document.getElementById('lamaran_id').value = lamaranId;
      document.getElementById('nilai_teslapangan').value = nilai;
      document.getElementById('ket_lapangan').value = keterangan || '';
      document.getElementById('btnSimpan').textContent = 'Update';
      
      const nilaiModal = new bootstrap.Modal(document.getElementById('nilaiModal'));
      nilaiModal.show();
    }

    function hapusNilai(lamaranId) {
      if (confirm('Apakah Anda yakin ingin menghapus nilai tes lapangan ini?')) {
        fetch(`{{ route('admin.hrga.tes.lapangan.destroy', ':id') }}`.replace(':id', lamaranId), {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => location.reload(), 1500);
          } else {
            showAlert('danger', data.message);
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showAlert('danger', 'Terjadi kesalahan koneksi.');
        });
      }
    }

    document.getElementById('formNilai').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const formData = new FormData(this);
      const submitBtn = document.getElementById('btnSimpan');
      submitBtn.disabled = true;
      submitBtn.textContent = 'Menyimpan...';
      
      fetch('{{ route("admin.hrga.tes.lapangan.store") }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          showAlert('success', data.message);
          const nilaiModal = bootstrap.Modal.getInstance(document.getElementById('nilaiModal'));
          nilaiModal.hide();
          setTimeout(() => location.reload(), 1500);
        } else {
          showAlert('danger', data.message || 'Terjadi kesalahan saat menyimpan nilai.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Terjadi kesalahan koneksi.');
      })
      .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = document.getElementById('nilaiModalTitle').textContent.includes('Edit') ? 'Update' : 'Simpan';
      });
    });

    function showAlert(type, message) {
      const alertDiv = document.createElement('div');
      alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
      alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      `;
      
      const main = document.querySelector('main');
      main.insertBefore(alertDiv, main.firstElementChild.nextSibling);
      
      setTimeout(() => {
        alertDiv.remove();
      }, 5000);
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>