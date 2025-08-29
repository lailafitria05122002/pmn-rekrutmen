<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Interview Final - Admin HRGA</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    .profil-section {
      background-color: #f8f9fa;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
    }
    .btn-download {
      position: absolute;
      top: 10px;
      right: 10px;
      z-index: 10;
    }
    .table-container {
      position: relative;
    }
    .btn-group .btn {
      margin: 0 2px;
    }
    .text-file-link {
      color: #0077B6;
      text-decoration: none;
    }
    .text-file-link:hover {
      text-decoration: underline;
    }
    .form-highlight {
      background-color: #fff3cd;
      border: 1px solid #ffeaa7;
      border-radius: 5px;
      padding: 15px;
    }
    .nilai-summary {
      background-color: #e3f2fd;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
    }
    .nilai-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
    }
  </style>
</head>
<body>

  @include('layouts.navbaradmin')

  <div class="main-container">
    <aside>
      <div class="profile">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Foto Profil" />
        <p>{{ auth()->user()->name }}</p>
        <small>Admin HRGA</small>
      </div>
      <nav>
        <a href="{{ route('admin.hrga.rekrutmen') }}">Verifikasi Berkas</a>
        <a href="{{ route('admin.hrga.tes.lapangan') }}">Tes Lapangan</a>
        <a href="{{ route('admin.hrga.tes.pengalaman') }}">Tes Pengalaman</a>
        <a href="{{ route('admin.hrga.nilai.akhir') }}" class="active">Interview Final</a>
        <a href="{{ route('admin.hrga.approval') }}">Approval</a>
      </nav>
    </aside>

    <main>
      <h3>Penilaian Interview Final</h3>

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

      <div class="card p-3 table-container">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Nama Pelamar</th>
              <th>Posisi</th>
              <th>Nilai Lapangan</th>
              <th>Nilai Pengalaman</th>
              <th>Rata-rata</th>
              <th>Profil</th>
              <th>Nilai Interview</th>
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
                <td class="text-center">
                  <span class="badge bg-primary">{{ $p->nilai_lapangan }}</span>
                </td>
                <td class="text-center">
                  <span class="badge bg-info">{{ $p->nilai_pengalaman }}</span>
                </td>
                <td class="text-center">
                  <span class="badge bg-secondary">{{ $p->nilai_gabungan }}</span>
                </td>
                <td class="text-center">
                  <button class="btn btn-link p-0" onclick="showProfilInForm({{ $p->id }})" title="Lihat Profil">
                    <i class="fas fa-user" style="font-size: 18px; color: #0077B6;"></i>
                  </button>
                </td>
                <td class="text-center">
                  @if($p->status_interview == 'sudah_dinilai')
                    <span class="badge bg-success">{{ $p->nilai_akhir }}</span>
                  @else
                    <span class="badge bg-warning">Belum Dinilai</span>
                  @endif
                </td>
                <td>
                  @if($p->status_interview == 'sudah_dinilai')
                    <span class="badge bg-success">Sudah Interview</span>
                  @else
                    <span class="badge bg-warning">Menunggu Interview</span>
                  @endif
                </td>
                <td class="text-center">
                  @if($p->status_interview == 'sudah_dinilai')
                    <div class="btn-group" role="group">
                      <button class="btn btn-outline-primary btn-sm" onclick="editNilai({{ $p->id }})" title="Edit Nilai">
                        <i class="fas fa-edit"></i>
                      </button>
                      @if($p->berkas_interview ?? null)
                        <a href="{{ route('admin.hrga.nilai.akhir.download', $p->id) }}" class="btn btn-outline-info btn-sm" title="Download Berkas">
                          <i class="fas fa-download"></i>
                        </a>
                      @endif
                      <button class="btn btn-outline-danger btn-sm" onclick="hapusNilai({{ $p->id }})" title="Hapus Nilai">
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  @else
                    <button class="btn btn-success btn-sm" onclick="tambahNilai({{ $p->id }})">
                      <i class="fas fa-plus me-1"></i>Beri Nilai
                    </button>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="text-center py-4">
                  <div class="text-muted">
                    <p>Belum ada data calon karyawan yang siap interview</p>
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

  <!-- Modal untuk Input/Edit Nilai Interview -->
  <div class="modal fade" id="nilaiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #dff8ff;">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold" id="nilaiModalTitle">Input Nilai Interview Final</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        
        <!-- Profil Pelamar -->
        <div class="profil-section mx-4">
          <h6 class="fw-bold mb-3">Profil Pelamar</h6>
          <div class="row">
            <div class="col-md-6">
              <p><strong>Nama:</strong> <span id="modal-nama">-</span></p>
              <p><strong>Email:</strong> <span id="modal-email">-</span></p>
              <p><strong>No. HP:</strong> <span id="modal-hp">-</span></p>
              <p><strong>Alamat:</strong> <span id="modal-alamat">-</span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Posisi:</strong> <span id="modal-posisi">-</span></p>
              <p><strong>Pendidikan:</strong> <span id="modal-pendidikan">-</span></p>
              <p><strong>CV:</strong> <a id="modal-cv" href="#" target="_blank" class="text-file-link">Lihat CV</a></p>
              <p><strong>Ijazah:</strong> <a id="modal-ijazah" href="#" target="_blank" class="text-file-link">Lihat Ijazah</a></p>
            </div>
          </div>
        </div>

        <!-- Ringkasan Penilaian Sebelumnya -->
        <div class="nilai-summary mx-4">
          <h6 class="fw-bold mb-3">Ringkasan Penilaian</h6>
          <div class="nilai-item">
            <span>Nilai Tes Lapangan:</span>
            <span class="badge bg-primary" id="modal-nilai-lapangan">-</span>
          </div>
          <div class="nilai-item">
            <span>Nilai Tes Pengalaman:</span>
            <span class="badge bg-info" id="modal-nilai-pengalaman">-</span>
          </div>
          <div class="nilai-item">
            <span><strong>Rata-rata:</strong></span>
            <span class="badge bg-secondary" id="modal-nilai-gabungan">-</span>
          </div>
          <div class="nilai-item">
            <span>Keterangan Lapangan:</span>
            <span id="modal-ket-lapangan" class="text-muted">-</span>
          </div>
          <div class="nilai-item">
            <span>Keterangan Pengalaman:</span>
            <span id="modal-ket-pengalaman" class="text-muted">-</span>
          </div>
        </div>
        
        <!-- Form Input Nilai -->
        <form id="formNilai" enctype="multipart/form-data">
          <div class="modal-body px-4 py-3">
            <input type="hidden" id="lamaran_id" name="lamaran_id">
            
            <div class="mb-3">
              <label for="nilai_akhir" class="form-label">Nilai Interview Final (0-100)</label>
              <input type="number" class="form-control" id="nilai_akhir" name="nilai_akhir" min="0" max="100" step="0.01" required>
              <div class="form-text">Nilai di bawah 70 akan otomatis tidak lolos</div>
            </div>
            
            <div class="mb-3">
              <label for="ket_interview" class="form-label">Keterangan Interview (Opsional)</label>
              <textarea class="form-control" id="ket_interview" name="ket_interview" rows="3" placeholder="Catatan hasil interview final"></textarea>
            </div>

            <div class="mb-3">
              <label for="berkas_interview" class="form-label">Upload Berkas Interview (Opsional)</label>
              <input type="file" class="form-control" id="berkas_interview" name="berkas_interview" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
              <div class="form-text">Format: PDF, DOC, DOCX, JPG, JPEG, PNG. Max: 10MB</div>
            </div>

            <div class="mb-3 form-highlight" id="approval_info_container" style="display: none;">
              <h6 class="fw-bold mb-2">
                <i class="fas fa-info-circle me-2"></i>Informasi Lanjutan
              </h6>
              <div id="approval_info_content">
                <!-- Content will be filled by JavaScript based on score -->
              </div>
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

  @include('partials.footer')

  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let currentPelamarData = {};

    function showProfilInForm(pelamarId) {
      fetch(`/admin/hrga/nilai-akhir/${pelamarId}`, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        }
      })
      .then(response => {
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then(data => {
        if (data.success) {
          currentPelamarData = data.data;
          populateProfilData(data.data);
        } else {
          showAlert('danger', 'Gagal memuat data profil: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        showAlert('danger', 'Terjadi kesalahan saat memuat data profil: ' + error.message);
      });
    }

    function populateProfilData(data) {
      document.getElementById('modal-nama').textContent = data.nama || 'Tidak ada data';
      document.getElementById('modal-email').textContent = data.email || 'Tidak ada data';
      document.getElementById('modal-hp').textContent = data.hp || 'Tidak ada data';
      document.getElementById('modal-alamat').textContent = data.alamat || 'Tidak ada data';
      document.getElementById('modal-posisi').textContent = data.posisi || 'Tidak ada data';
      document.getElementById('modal-pendidikan').textContent = data.pendidikan || 'Tidak ada data';
      
      // Set nilai penilaian sebelumnya
      document.getElementById('modal-nilai-lapangan').textContent = data.nilai_teslapangan || '0';
      document.getElementById('modal-nilai-pengalaman').textContent = data.nilai_tespengalaman || '0';
      document.getElementById('modal-nilai-gabungan').textContent = data.nilai_gabungan || '0';
      document.getElementById('modal-ket-lapangan').textContent = data.ket_lapangan || '-';
      document.getElementById('modal-ket-pengalaman').textContent = data.ket_pengalaman || '-';
      
      const baseUrl = '/storage/berkas/';
      setFileLink('modal-cv', data.cv, baseUrl);
      setFileLink('modal-ijazah', data.ijazah, baseUrl);
      
      document.getElementById('lamaran_id').value = data.lamaran_id || '';
      
      // Jika sudah ada nilai interview, isi form dengan data yang ada
      if (data.nilai_akhir && data.nilai_akhir > 0) {
        document.getElementById('nilai_akhir').value = data.nilai_akhir;
        updateApprovalInfo(data.nilai_akhir);
      }
      if (data.ket_interview) {
        document.getElementById('ket_interview').value = data.ket_interview;
      }
    }

    function setFileLink(elementId, filename, baseUrl) {
      const element = document.getElementById(elementId);
      if (filename && filename !== '-' && filename !== 'Tidak ada data') {
        element.textContent = 'Lihat File';
        element.href = baseUrl + filename;
        element.target = '_blank';
        element.style.display = 'inline';
        element.style.color = '#0077B6';
        element.onclick = null;
      } else {
        element.textContent = 'Tidak ada file';
        element.href = '#';
        element.style.display = 'inline';
        element.style.color = '#6c757d';
        element.onclick = function(e) { e.preventDefault(); };
      }
    }

    function updateApprovalInfo(nilai) {
      const container = document.getElementById('approval_info_container');
      const content = document.getElementById('approval_info_content');
      
      if (nilai >= 70) {
        container.style.display = 'block';
        content.innerHTML = `
          <p class="text-success mb-2">
            <i class="fas fa-check-circle me-1"></i>
            <strong>Pelamar LULUS interview final</strong>
          </p>
          <p class="mb-1">Pelamar akan menerima email pemberitahuan kelulusan dan akan dilanjutkan ke tahap approval final.</p>
        `;
      } else {
        container.style.display = 'block';
        content.innerHTML = `
          <p class="text-danger mb-2">
            <i class="fas fa-times-circle me-1"></i>
            <strong>Pelamar TIDAK LULUS interview final</strong>
          </p>
          <p class="mb-1">Pelamar akan menerima email pemberitahuan bahwa mereka belum berhasil lulus pada tahap interview final.</p>
        `;
      }
    }

    function tambahNilai(lamaranId) {
      document.getElementById('nilaiModalTitle').textContent = 'Input Nilai Interview Final';
      document.getElementById('btnSimpan').textContent = 'Simpan';
      
      document.getElementById('lamaran_id').value = lamaranId;
      document.getElementById('nilai_akhir').value = '';
      document.getElementById('ket_interview').value = '';
      document.getElementById('berkas_interview').value = '';
      document.getElementById('approval_info_container').style.display = 'none';
      
      fetch(`/admin/hrga/nilai-akhir/${lamaranId}`, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          populateProfilData(data.data);
          const nilaiModal = new bootstrap.Modal(document.getElementById('nilaiModal'));
          nilaiModal.show();
        } else {
          showAlert('danger', 'Gagal memuat data: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Terjadi kesalahan saat memuat data.');
      });
    }

    function editNilai(lamaranId) {
      document.getElementById('nilaiModalTitle').textContent = 'Edit Nilai Interview Final';
      document.getElementById('btnSimpan').textContent = 'Update';
      
      fetch(`/admin/hrga/nilai-akhir/${lamaranId}`, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          populateProfilData(data.data);
          const nilaiModal = new bootstrap.Modal(document.getElementById('nilaiModal'));
          nilaiModal.show();
        } else {
          showAlert('danger', 'Gagal memuat data: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Terjadi kesalahan saat memuat data.');
      });
    }

    function hapusNilai(lamaranId) {
      if (confirm('Apakah Anda yakin ingin menghapus nilai interview final ini?')) {
        fetch(`/admin/hrga/nilai-akhir/${lamaranId}`, {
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
      const nilai = parseFloat(formData.get('nilai_akhir'));
      
      console.log('Form data being sent:');
      console.log('Nilai:', nilai);
      
      let confirmMessage = `Nilai interview final yang diinput: ${nilai}\n\n`;
      if (nilai < 70) {
        confirmMessage += 'PERHATIAN: Nilai di bawah 70 akan otomatis TIDAK LOLOS dan pelamar akan menerima email penolakan.\n\nApakah Anda yakin ingin melanjutkan?';
      } else {
        confirmMessage += 'Pelamar akan LULUS interview final dan menerima email pemberitahuan serta dilanjutkan ke tahap approval.\n\nApakah Anda yakin ingin melanjutkan?';
      }
      
      if (!confirm(confirmMessage)) {
        return;
      }
      
      submitBtn.disabled = true;
      submitBtn.textContent = 'Menyimpan...';
      
      fetch('/admin/hrga/nilai-akhir', {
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
          let message = data.message;
          if (data.data && data.data.status === 'lulus') {
            message += ' Pelamar berhasil lulus interview final dan akan dilanjutkan ke tahap approval.';
          } else if (data.data && data.data.status === 'tidak_lulus') {
            message += ' Pelamar tidak lulus interview final.';
          }
          
          showAlert('success', message);
          
          const nilaiModal = bootstrap.Modal.getInstance(document.getElementById('nilaiModal'));
          if (nilaiModal) {
            nilaiModal.hide();
          }
          
          setTimeout(() => location.reload(), 2000);
        } else {
          showAlert('danger', data.message || 'Terjadi kesalahan saat menyimpan nilai.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Terjadi kesalahan koneksi: ' + error.message);
      })
      .finally(() => {
        submitBtn.disabled = false;
        const isEdit = document.getElementById('nilaiModalTitle').textContent.includes('Edit');
        submitBtn.textContent = isEdit ? 'Update' : 'Simpan';
      });
    });

    function showAlert(type, message) {
      const existingAlerts = document.querySelectorAll('.alert');
      existingAlerts.forEach(alert => alert.remove());
      
      const alertDiv = document.createElement('div');
      alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
      alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      `;
      
      const main = document.querySelector('main');
      const h3 = main.querySelector('h3');
      main.insertBefore(alertDiv, h3.nextSibling);
      
      setTimeout(() => {
        if (alertDiv.parentNode) {
          alertDiv.remove();
        }
      }, 5000);
    }

    document.getElementById('nilai_akhir').addEventListener('input', function() {
      const nilai = parseFloat(this.value) || 0;
      if (nilai > 0) {
        updateApprovalInfo(nilai);
      } else {
        document.getElementById('approval_info_container').style.display = 'none';
      }
    });


    document.getElementById('nilaiModal').addEventListener('hidden.bs.modal', function () {
      document.getElementById('approval_info_container').style.display = 'none';
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>