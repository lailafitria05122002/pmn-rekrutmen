<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Rekrutmen - Admin HRGA</title>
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
    .form-label {
      font-weight: 600;
      color: #374151;
    }
    .form-control:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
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
        <a href="{{ route('admin.hrga.rekrutmen') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen') ? 'active' : '' }}">Verifikasi Berkas</a>
        <a href="{{ route('admin.hrga.rekrutmen.tes.lapangan') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen.tes.lapangan') ? 'active' : '' }}">Tes Lapangan</a>
        <a href="{{ route('admin.hrga.rekrutmen.tes.pengalaman') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen.tes.pengalaman') ? 'active' : '' }}">Tes Pengalaman</a>
        <a href="{{ route('admin.hrga.rekrutmen.nilai.akhir') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen.nilai.akhir') ? 'active' : '' }}">Nilai Akhir</a>
        <a href="{{ route('admin.hrga.rekrutmen.approval') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen.approval') ? 'active' : '' }}">Approval</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main>
      <h3>Verifikasi Berkas</h3>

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
              <th>Berkas</th>
              <th>Status</th>
              <th>Verifikasi</th>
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
                  <span class="icon-doc text-primary" data-bs-toggle="modal" data-bs-target="#berkasModal" onclick='showModal(@json($p))' title="Lihat Berkas">📄</span>
                </td>
                <td>
                  @if($p->status_verifikasi == 'diterima')
                    <span class="badge bg-success">Diterima</span>
                    @if($p->tgl_teslapangan)
                      <br><small class="text-muted">Tes: {{ \Carbon\Carbon::parse($p->tgl_teslapangan)->format('d/m/Y') }}</small>
                    @endif
                  @elseif($p->status_verifikasi == 'ditolak')
                    <span class="badge bg-danger">Ditolak</span>
                  @else
                    <span class="badge bg-warning">Belum Diverifikasi</span>
                  @endif
                </td>
                <td class="verifikasi-cell">
                  @if($p->status_verifikasi == 'belum')
                    <button class="btn btn-danger btn-sm me-1 btn-tolak" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiTolak">Tolak</button>
                    <button class="btn btn-success btn-sm btn-terima" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiTerima">Terima</button>
                  @else
                    <small class="text-muted">Sudah diverifikasi</small>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-4">
                  <div class="text-muted">
                    <i class="fas fa-inbox fa-2x mb-2"></i>
                    <p>Belum ada data lamaran</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>

        <div class="pagination-info">
          <span>Menampilkan {{ count($pelamars) }} data</span>
          <span>Total: {{ count($pelamars) }} pelamar</span>
        </div>
      </div>
    </main>
  </div>

  <!-- Modal Berkas -->
  <div class="modal fade" id="berkasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #CCF4FE;">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold">Detail Berkas Pelamar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row px-4 pb-4">
          <div class="col-md-6">
            <p><strong>Nama</strong><br> <span id="modal-nama">-</span></p>
            <p><strong>Email</strong><br> <span id="modal-email">-</span></p>
            <p><strong>No. HP</strong><br> <span id="modal-hp">-</span></p>
            <p><strong>Alamat</strong><br> <span id="modal-alamat">-</span></p>
            <p><strong>Pendidikan</strong><br> <span id="modal-pendidikan">-</span></p>
          </div>
          <div class="col-md-6">
            <p><strong>Sosial Media</strong><br> <span id="modal-sosial">-</span></p>
            <p><strong>CV</strong><br> 📄 <a id="modal-cv" href="#" target="_blank" class="text-decoration-none">Lihat CV</a></p>
            <p><strong>Ijazah</strong><br> 📄 <a id="modal-ijazah" href="#" target="_blank" class="text-decoration-none">Lihat Ijazah</a></p>
            <p><strong>Dokumen Tambahan</strong><br> 📄 <a id="modal-tambahan" href="#" target="_blank" class="text-decoration-none">Lihat Dokumen</a></p>
            <p><strong>Sertifikat</strong><br> 📄 <a id="modal-sertif" href="#" target="_blank" class="text-decoration-none">Lihat Sertifikat</a></p>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Terima -->
  <div class="modal fade" id="modalKonfirmasiTerima" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #dff8ff;">
        <div class="modal-body text-center px-4 py-5">
          <h5 class="fw-bold mb-3 text-success">Terima Kelengkapan Berkas?</h5>
          <p class="mb-4">Notifikasi akan dikirimkan ke Pelamar</p>
          
          <div class="mb-3">
            <label for="tgl-teslapangan" class="form-label">Tanggal Tes Lapangan <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="tgl-teslapangan" required>
            <small class="text-muted">Minimal H+1 dari hari ini</small>
          </div>
          
          <div class="d-flex justify-content-center gap-3">
            <button id="btn-konfirmasi-terima" class="btn btn-success px-4 rounded-pill">Ya, Terima</button>
            <button class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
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
          <h5 class="fw-bold mb-3 text-danger">Tolak Kelengkapan Berkas?</h5>
          <p class="mb-4">Pelamar akan menerima notifikasi penolakan.</p>
          <div class="mb-3">
            <label for="catatan-tolak" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="catatan-tolak" placeholder="Jelaskan alasan penolakan..." rows="3" required></textarea>
          </div>
          <div class="d-flex justify-content-center gap-3">
            <button id="btn-konfirmasi-tolak" class="btn btn-danger px-4 rounded-pill">Ya, Tolak</button>
            <button class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Footer --}}
  @include('partials.footer')

  <script>
    // Variables
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let selectedPelamarId = null;
    let selectedVerifikasiCell = null;

    // Set minimum date untuk input tanggal (besok)
    document.addEventListener('DOMContentLoaded', function() {
      const today = new Date();
      const tomorrow = new Date(today);
      tomorrow.setDate(tomorrow.getDate() + 1);
      const minDate = tomorrow.toISOString().split('T')[0];
      document.getElementById('tgl-teslapangan').setAttribute('min', minDate);
    });

    // Show modal berkas
    function showModal(data) {
      document.getElementById("modal-nama").textContent = data.nama || '-';
      document.getElementById("modal-email").textContent = data.email || '-';
      document.getElementById("modal-hp").textContent = data.hp || '-';
      document.getElementById("modal-alamat").textContent = data.alamat || '-';
      document.getElementById("modal-pendidikan").textContent = data.pendidikan || '-';
      document.getElementById("modal-sosial").textContent = data.sosial || '-';
      
      // Handle file links
      const baseUrl = '/storage/berkas/';
      
      if (data.cv) {
        document.getElementById("modal-cv").textContent = data.cv;
        document.getElementById("modal-cv").href = baseUrl + data.cv;
        document.getElementById("modal-cv").style.display = 'inline';
      } else {
        document.getElementById("modal-cv").textContent = 'Tidak ada';
        document.getElementById("modal-cv").href = '#';
        document.getElementById("modal-cv").style.display = 'none';
      }
      
      if (data.ijazah) {
        document.getElementById("modal-ijazah").textContent = data.ijazah;
        document.getElementById("modal-ijazah").href = baseUrl + data.ijazah;
        document.getElementById("modal-ijazah").style.display = 'inline';
      } else {
        document.getElementById("modal-ijazah").textContent = 'Tidak ada';
        document.getElementById("modal-ijazah").href = '#';
        document.getElementById("modal-ijazah").style.display = 'none';
      }
      
      if (data.tambahan) {
        document.getElementById("modal-tambahan").textContent = data.tambahan;
        document.getElementById("modal-tambahan").href = baseUrl + data.tambahan;
        document.getElementById("modal-tambahan").style.display = 'inline';
      } else {
        document.getElementById("modal-tambahan").textContent = 'Tidak ada';
        document.getElementById("modal-tambahan").href = '#';
        document.getElementById("modal-tambahan").style.display = 'none';
      }
      
      if (data.sertif) {
        document.getElementById("modal-sertif").textContent = data.sertif;
        document.getElementById("modal-sertif").href = baseUrl + data.sertif;
        document.getElementById("modal-sertif").style.display = 'inline';
      } else {
        document.getElementById("modal-sertif").textContent = 'Tidak ada';
        document.getElementById("modal-sertif").href = '#';
        document.getElementById("modal-sertif").style.display = 'none';
      }
    }

    // Event listeners untuk tombol verifikasi
    document.querySelectorAll('.btn-terima').forEach(btn => {
      btn.addEventListener('click', function () {
        selectedVerifikasiCell = this.closest('.verifikasi-cell');
        selectedPelamarId = this.closest('tr').dataset.pelamarId;
        
        // Reset form
        document.getElementById('tgl-teslapangan').value = '';
      });
    });

    document.querySelectorAll('.btn-tolak').forEach(btn => {
      btn.addEventListener('click', function () {
        selectedVerifikasiCell = this.closest('.verifikasi-cell');
        selectedPelamarId = this.closest('tr').dataset.pelamarId;
        
        // Reset form
        document.getElementById('catatan-tolak').value = '';
      });
    });

    // Function untuk kirim verifikasi
    function kirimStatusVerifikasi(status, catatan = '', tglTesLapangan = '') {
      if (!selectedPelamarId || !selectedVerifikasiCell) return;

      // Disable buttons sementara
      const terima = document.getElementById('btn-konfirmasi-terima');
      const tolak = document.getElementById('btn-konfirmasi-tolak');
      terima.disabled = true;
      tolak.disabled = true;

      const requestData = { 
        status: status,
        catatan: catatan 
      };

      if (status === 'diterima' && tglTesLapangan) {
        requestData.tgl_teslapangan = tglTesLapangan;
      }

      fetch(`{{ route('admin.hrga.rekrutmen.verifikasi', ':id') }}`.replace(':id', selectedPelamarId), {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify(requestData)
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update UI
          const badgeClass = status === 'diterima' ? 'bg-success' : 'bg-danger';
          const badgeText = status === 'diterima' ? 'Diterima' : 'Ditolak';
          
          selectedVerifikasiCell.innerHTML = '<small class="text-muted">Sudah diverifikasi</small>';
          
          // Update status badge dengan info tanggal tes jika diterima
          const statusCell = selectedVerifikasiCell.closest('tr').children[5];
          let statusHtml = `<span class="badge ${badgeClass}">${badgeText}</span>`;
          if (status === 'diterima' && data.data.tgl_teslapangan) {
            statusHtml += `<br><small class="text-muted">Tes: ${data.data.tgl_teslapangan}</small>`;
          }
          statusCell.innerHTML = statusHtml;
          
          // Show success message
          showAlert('success', data.message);
          
          // Close modals
          const modals = document.querySelectorAll('.modal.show');
          modals.forEach(modal => {
            const modalInstance = bootstrap.Modal.getInstance(modal);
            modalInstance.hide();
          });
          
        } else {
          showAlert('danger', data.message || 'Terjadi kesalahan saat memproses verifikasi.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Terjadi kesalahan koneksi.');
      })
      .finally(() => {
        // Re-enable buttons
        terima.disabled = false;
        tolak.disabled = false;
        
        // Reset variables
        selectedPelamarId = null;
        selectedVerifikasiCell = null;
      });
    }

    // Event listeners untuk konfirmasi
    document.getElementById('btn-konfirmasi-terima').addEventListener('click', function () {
      const tglTesLapangan = document.getElementById('tgl-teslapangan').value;
      
      if (!tglTesLapangan) {
        showAlert('warning', 'Tanggal tes lapangan wajib diisi!');
        return;
      }
      
      // Validasi tanggal tidak boleh hari ini atau sebelumnya
      const today = new Date();
      const selectedDate = new Date(tglTesLapangan);
      today.setHours(0, 0, 0, 0);
      selectedDate.setHours(0, 0, 0, 0);
      
      if (selectedDate <= today) {
        showAlert('warning', 'Tanggal tes lapangan harus minimal besok!');
        return;
      }
      
      kirimStatusVerifikasi('diterima', '', tglTesLapangan);
    });

    document.getElementById('btn-konfirmasi-tolak').addEventListener('click', function () {
      const catatan = document.getElementById('catatan-tolak').value;
      
      if (!catatan.trim()) {
        showAlert('warning', 'Alasan penolakan wajib diisi!');
        return;
      }
      
      kirimStatusVerifikasi('ditolak', catatan);
    });

    // Function untuk show alert
    function showAlert(type, message) {
      const alertDiv = document.createElement('div');
      alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
      alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      `;
      
      const main = document.querySelector('main');
      main.insertBefore(alertDiv, main.firstElementChild.nextSibling);
      
      // Auto remove after 5 seconds
      setTimeout(() => {
        alertDiv.remove();
      }, 5000);
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>