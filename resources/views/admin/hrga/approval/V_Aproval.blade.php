<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Approval - Admin HRGA</title>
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
    .rekomendasi-badge {
      font-size: 12px;
      padding: 4px 8px;
      border-radius: 12px;
      font-weight: 500;
    }
    .sangat-direkomendasikan { background: #dcfce7; color: #166534; }
    .direkomendasikan { background: #dbeafe; color: #1e40af; }
    .cukup-direkomendasikan { background: #fef3c7; color: #92400e; }
    .tidak-direkomendasikan { background: #fee2e2; color: #dc2626; }
    
    /* Status row styling */
    .row-menunggu {
      background-color: #fff3cd !important;
    }
    .row-diterima {
      background-color: #d1edff !important;
    }
    .row-ditolak {
      background-color: #f8d7da !important;
    }
    
    /* Filter tabs */
    .nav-tabs .nav-link {
      color: #495057;
      border: none;
      border-bottom: 2px solid transparent;
    }
    .nav-tabs .nav-link.active {
      color: #0077B6;
      border-bottom-color: #0077B6;
      background-color: transparent;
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
        <a href="{{ route('admin.hrga.rekrutmen') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen') ? 'active' : '' }}">Verifikasi Berkas</a>
        <a href="{{ route('admin.hrga.rekrutmen.tes.lapangan') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen.tes.lapangan') ? 'active' : '' }}">Tes Lapangan</a>
        <a href="{{ route('admin.hrga.rekrutmen.tes.pengalaman') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen.tes.pengalaman') ? 'active' : '' }}">Tes Pengalaman</a>
        <a href="{{ route('admin.hrga.rekrutmen.nilai.akhir') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen.nilai.akhir') ? 'active' : '' }}">Interview</a>
        <a href="{{ route('admin.hrga.rekrutmen.approval') }}" class="{{ request()->routeIs('admin.hrga.rekrutmen.approval') ? 'active' : '' }}">Approval</a>
      </nav>
    </aside>

    <main>
      <h3>Approval Final</h3>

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

      <!-- Filter Tabs -->
      <ul class="nav nav-tabs mb-3" id="statusTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="semua-tab" data-bs-toggle="tab" data-bs-target="#semua" type="button" role="tab">
            Semua <span class="badge bg-secondary ms-1" id="count-semua">{{ count($pelamars) }}</span>
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="menunggu-tab" data-bs-toggle="tab" data-bs-target="#menunggu" type="button" role="tab">
            Menunggu <span class="badge bg-warning ms-1" id="count-menunggu">{{ $pelamars->where('status', 'menunggu')->count() }}</span>
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="diterima-tab" data-bs-toggle="tab" data-bs-target="#diterima" type="button" role="tab">
            Diterima <span class="badge bg-success ms-1" id="count-diterima">{{ $pelamars->where('status', 'diterima')->count() }}</span>
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="ditolak-tab" data-bs-toggle="tab" data-bs-target="#ditolak" type="button" role="tab">
            Ditolak <span class="badge bg-danger ms-1" id="count-ditolak">{{ $pelamars->where('status', 'ditolak')->count() }}</span>
          </button>
        </li>
      </ul>

      <div class="card p-3">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Nama Pelamar</th>
              <th>Posisi</th>
              <th>Nilai Akhir</th>
              <th>Rekomendasi</th>
              <th>Status</th>
              <th>Verifikasi</th>
            </tr>
          </thead>
          <tbody id="table-body">
            @forelse ($pelamars as $index => $p)
              <tr data-pelamar-id="{{ $p->id }}" class="row-{{ $p->status }}" data-status="{{ $p->status }}">
                <td>{{ $index + 1 }}</td>
                <td>
                  <strong>{{ $p->nama }}</strong><br>
                  <small class="text-muted">{{ $p->email }}</small>
                </td>
                <td>{{ $p->posisi }}</td>
                <td>
                  <span class="badge bg-primary">{{ number_format($p->nilai_akhir, 2) }}</span>
                </td>
                <td>
                  @php
                    $rekomendasiClass = '';
                    switch($p->rekomendasi) {
                      case 'Sangat Direkomendasikan':
                        $rekomendasiClass = 'sangat-direkomendasikan';
                        break;
                      case 'Direkomendasikan':
                        $rekomendasiClass = 'direkomendasikan';
                        break;
                      case 'Cukup Direkomendasikan':
                        $rekomendasiClass = 'cukup-direkomendasikan';
                        break;
                      default:
                        $rekomendasiClass = 'tidak-direkomendasikan';
                    }
                  @endphp
                  <span class="rekomendasi-badge {{ $rekomendasiClass }}">{{ $p->rekomendasi }}</span>
                </td>
                <td>
                  @if($p->status == 'diterima')
                    <span class="badge bg-success">Diterima</span>
                    @if($p->tgl_checkin)
                      <br><small class="text-muted">Masuk: {{ \Carbon\Carbon::parse($p->tgl_checkin)->format('d/m/Y') }}</small>
                    @endif
                  @elseif($p->status == 'ditolak')
                    <span class="badge bg-danger">Ditolak</span>
                    @if($p->alasan_penolakan)
                      <br><small class="text-muted" title="{{ $p->alasan_penolakan }}">{{ Str::limit($p->alasan_penolakan, 50) }}</small>
                    @endif
                  @else
                    <span class="badge bg-warning">Menunggu</span>
                  @endif
                </td>
                <td class="approval-cell">
                  @if($p->status == 'menunggu')
                    <button class="btn btn-danger btn-sm me-1 btn-tolak" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiTolak">Tolak</button>
                    <button class="btn btn-success btn-sm btn-terima" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiTerima">Terima</button>
                  @elseif($p->status == 'diterima')
                    <span class="text-success fw-bold">✓ Approved</span>
                    <br><small class="text-muted">{{ $p->ket_approval }}</small>
                  @else
                    <span class="text-danger fw-bold">✗ Rejected</span>
                    <br><small class="text-muted">{{ $p->alasan_penolakan ?? 'Ditolak' }}</small>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-4">
                  <div class="text-muted">
                    <i class="fas fa-inbox fa-2x mb-2"></i>
                    <p>Belum ada data untuk approval</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>

        <div class="pagination-info">
          <span>Menampilkan <span id="visible-count">{{ count($pelamars) }}</span> data</span>
          <span>Total: {{ count($pelamars) }} pelamar</span>
        </div>
      </div>
    </main>
  </div>

  <!-- Modal Konfirmasi Terima -->
  <div class="modal fade" id="modalKonfirmasiTerima" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4" style="background-color: #dff8ff;">
        <div class="modal-body text-center px-4 py-5">
          <h5 class="fw-bold mb-3 text-success">Terima Pelamar?</h5>
          <p class="mb-4">Pelamar akan diterima dan diangkat sebagai karyawan</p>
          
          <div class="mb-3">
            <label for="tgl-checkin" class="form-label">Tanggal Masuk Kerja Hari Pertama <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="tgl-checkin" required>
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
          <h5 class="fw-bold mb-3 text-danger">Tolak Pelamar?</h5>
          <p class="mb-4">Pelamar akan ditolak secara final dari proses rekrutmen.</p>
          <div class="mb-3">
            <label for="alasan-tolak" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="alasan-tolak" placeholder="Jelaskan alasan penolakan..." rows="3" required></textarea>
          </div>
          <div class="d-flex justify-content-center gap-3">
            <button id="btn-konfirmasi-tolak" class="btn btn-danger px-4 rounded-pill">Ya, Tolak</button>
            <button class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  @include('partials.footer')

  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let selectedPelamarId = null;
    let selectedApprovalCell = null;

    document.addEventListener('DOMContentLoaded', function() {
      // Set minimum date to tomorrow
      const today = new Date();
      const tomorrow = new Date(today);
      tomorrow.setDate(tomorrow.getDate() + 1);
      const minDate = tomorrow.toISOString().split('T')[0];
      document.getElementById('tgl-checkin').setAttribute('min', minDate);

      // Setup filter tabs
      setupFilterTabs();
    });

    function setupFilterTabs() {
      const tabs = document.querySelectorAll('[data-bs-toggle="tab"]');
      tabs.forEach(tab => {
        tab.addEventListener('click', function() {
          const status = this.id.replace('-tab', '');
          filterByStatus(status);
        });
      });
    }

    function filterByStatus(status) {
      const rows = document.querySelectorAll('#table-body tr');
      let visibleCount = 0;

      rows.forEach((row, index) => {
        const rowStatus = row.dataset.status;
        if (status === 'semua' || rowStatus === status) {
          row.style.display = 'table-row';
          visibleCount++;
          // Update row number
          row.children[0].textContent = visibleCount;
        } else {
          row.style.display = 'none';
        }
      });

      document.getElementById('visible-count').textContent = visibleCount;
    }

    // Event listeners for buttons
    document.querySelectorAll('.btn-terima').forEach(btn => {
      btn.addEventListener('click', function () {
        selectedApprovalCell = this.closest('.approval-cell');
        selectedPelamarId = this.closest('tr').dataset.pelamarId;
        document.getElementById('tgl-checkin').value = '';
      });
    });

    document.querySelectorAll('.btn-tolak').forEach(btn => {
      btn.addEventListener('click', function () {
        selectedApprovalCell = this.closest('.approval-cell');
        selectedPelamarId = this.closest('tr').dataset.pelamarId;
        document.getElementById('alasan-tolak').value = '';
      });
    });

    function kirimApproval(keputusan, alasan = '', tglCheckin = '') {
      if (!selectedPelamarId || !selectedApprovalCell) return;

      const terima = document.getElementById('btn-konfirmasi-terima');
      const tolak = document.getElementById('btn-konfirmasi-tolak');
      terima.disabled = true;
      tolak.disabled = true;

      const requestData = { 
        keputusan: keputusan,
        alasan: alasan 
      };

      if (keputusan === 'diterima' && tglCheckin) {
        requestData.tgl_checkin = tglCheckin;
      }

      fetch(`{{ route('admin.hrga.rekrutmen.approval.update', ':id') }}`.replace(':id', selectedPelamarId), {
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
          const row = selectedApprovalCell.closest('tr');
          const badgeClass = keputusan === 'diterima' ? 'bg-success' : 'bg-danger';
          const badgeText = keputusan === 'diterima' ? 'Diterima' : 'Ditolak';
          
          // Update row class and status
          row.className = `row-${keputusan}`;
          row.dataset.status = keputusan;
      
          // Update approval cell
          if (keputusan === 'diterima') {
            selectedApprovalCell.innerHTML = `
              <span class="text-success fw-bold">✓ Approved</span>
              <br><small class="text-muted">Selamat! Anda diterima bekerja di perusahaan kami.</small>
            `;
          } else {
            selectedApprovalCell.innerHTML = `
              <span class="text-danger fw-bold">✗ Rejected</span>
              <br><small class="text-muted">${alasan}</small>
            `;
          }

          // Update status cell
          const statusCell = selectedApprovalCell.closest('tr').children[5];
          let statusHtml = `<span class="badge ${badgeClass}">${badgeText}</span>`;
          if (keputusan === 'diterima' && data.data.tgl_checkin) {
            statusHtml += `<br><small class="text-muted">Masuk: ${data.data.tgl_checkin}</small>`;
          } else if (keputusan === 'ditolak') {
            statusHtml += `<br><small class="text-muted" title="${alasan}">${alasan.length > 50 ? alasan.substring(0, 50) + '...' : alasan}</small>`;
          }
          statusCell.innerHTML = statusHtml;

          // Update tab counters
          updateTabCounters();

          showAlert('success', data.message);
          
          // Close modal
          const modals = document.querySelectorAll('.modal.show');
          modals.forEach(modal => {
            const modalInstance = bootstrap.Modal.getInstance(modal);
            modalInstance.hide();
          });
          
        } else {
          showAlert('danger', data.message || 'Terjadi kesalahan saat memproses approval.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Terjadi kesalahan koneksi.');
      })
      .finally(() => {
        terima.disabled = false;
        tolak.disabled = false;
        selectedPelamarId = null;
        selectedApprovalCell = null;
      });
    }

    function updateTabCounters() {
      const allRows = document.querySelectorAll('#table-body tr[data-status]');
      const menungguCount = document.querySelectorAll('#table-body tr[data-status="menunggu"]').length;
      const diterimaCount = document.querySelectorAll('#table-body tr[data-status="diterima"]').length;
      const ditolakCount = document.querySelectorAll('#table-body tr[data-status="ditolak"]').length;
      
      document.getElementById('count-semua').textContent = allRows.length;
      document.getElementById('count-menunggu').textContent = menungguCount;
      document.getElementById('count-diterima').textContent = diterimaCount;
      document.getElementById('count-ditolak').textContent = ditolakCount;
    }

    // Confirm acceptance
    document.getElementById('btn-konfirmasi-terima').addEventListener('click', function () {
      const tglCheckin = document.getElementById('tgl-checkin').value;
      
      if (!tglCheckin) {
        showAlert('warning', 'Tanggal masuk kerja wajib diisi!');
        return;
      }

      const today = new Date();
      const selectedDate = new Date(tglCheckin);
      today.setHours(0, 0, 0, 0);
      selectedDate.setHours(0, 0, 0, 0);
      
      if (selectedDate <= today) {
        showAlert('warning', 'Tanggal masuk kerja harus minimal besok!');
        return;
      }
      
      kirimApproval('diterima', '', tglCheckin);
    });

    // Confirm rejection
    document.getElementById('btn-konfirmasi-tolak').addEventListener('click', function () {
      const alasan = document.getElementById('alasan-tolak').value;
      
      if (!alasan.trim()) {
        showAlert('warning', 'Alasan penolakan wajib diisi!');
        return;
      }
      
      kirimApproval('ditolak', alasan);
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