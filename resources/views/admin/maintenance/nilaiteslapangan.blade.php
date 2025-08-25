@extends('layouts.admin')

@section('title', 'Nilai Tes Lapangan')

@section('content')
<div class="top-bar d-flex justify-content-between align-items-center mb-3">
  <h3 class="fw-bold">Tes Lapangan</h3>
  <a href="#" class="btn btn-sm btn-primary rounded-pill px-3">
    ⬇ Download Template Berkas Nilai Disini
  </a>
</div>

@php
  $pelamars = [
    [
      'nama' => 'Prasetya Hidayanto', 'posisi' => 'Operator Excavator',
      'email' => 'prasetiahidayanto@gmail.com', 'hp' => '08226765xxxx',
      'alamat' => 'Arga Makmur', 'pendidikan' => 'S1',
      'media_sosial' => 'Prasetya Hidayanto (LinkedIn)', 'cv' => 'CV1',
      'ijazah' => 'Ijazah1', 'dokumen' => 'Dokumen1', 'sertifikat' => 'Sertifikat1'
    ],
    ['nama' => 'Umaya Gunawan', 'posisi' => 'Operator Excavator'],
    ['nama' => 'Baktiadi Prasasta', 'posisi' => 'Operator Excavator'],
    ['nama' => 'Bagus Andriawan', 'posisi' => 'Operator Excavator'],
    ['nama' => 'Dirja Prasasta', 'posisi' => 'Operator Excavator'],
  ];
@endphp

<div class="card p-3 rounded-4">
  <table class="table align-middle">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Nama Pelamar</th>
        <th>Posisi</th>
        <th>Nilai</th>
        <th>Berkas</th>
        <th>Verifikasi</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @foreach ($pelamars as $index => $p)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $p['nama'] }}</td>
          <td>{{ $p['posisi'] }}</td>
          <td class="nilai-col">-</td>
          <td class="berkas-col">-</td>
          <td class="verifikasi-col">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Diproses</span>
          </td>
          <td class="text-end">
            <button class="btn btn-outline-primary btn-sm rounded-pill px-3"
              data-bs-toggle="modal"
              data-bs-target="#modalEditNilai"
              onclick='isiModal(@json($p), this)'>
              ✏️ Edit
            </button>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="d-flex justify-content-between px-2 mt-3">
    <span>1 to {{ count($pelamars) }} of {{ count($pelamars) }}</span>
    <span>&lt; Page 1 of 1 &gt;</span>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalEditNilai" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-4">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Edit/Update Berkas Tes Lapangan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body px-4">
        <div class="row mb-2">
          <div class="col-md-6">
            <p><strong>Nama Lengkap</strong><br><span id="modal_nama">-</span></p>
            <p><strong>Email</strong><br><span id="modal_email">-</span></p>
            <p><strong>Handphone</strong><br><span id="modal_hp">-</span></p>
            <p><strong>Alamat</strong><br><span id="modal_alamat">-</span></p>
            <p><strong>Pendidikan Terakhir</strong><br><span id="modal_pendidikan">-</span></p>
          </div>
          <div class="col-md-6">
            <p><strong>Media Sosial</strong><br><span id="modal_sosmed">-</span></p>
            <p><strong>CV</strong><br><span id="modal_cv">-</span></p>
            <p><strong>Ijazah</strong><br><span id="modal_ijazah">-</span></p>
            <p><strong>Dokumen Tambahan</strong><br><span id="modal_dokumen">-</span></p>
            <p><strong>Sertifikat Pengalaman</strong><br><span id="modal_sertifikat">-</span></p>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-4">
            <label for="nilaiTes" class="form-label">Nilai Tes Lapangan</label>
            <select class="form-select" id="nilaiTes">
              <option value="-">-</option>
              @for ($i = 100; $i >= 0; $i--)
                <option value="{{ $i }}">{{ $i }}</option>
              @endfor
            </select>
          </div>
          <div class="col-md-8">
            <label for="berkasTes" class="form-label">Berkas Penilaian Tes</label>
            <input class="form-control" type="file" id="berkasTes">
          </div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary rounded-pill px-4" onclick="validasiForm()">Simpan Perubahan</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  let currentRow = null;

  function isiModal(data, btn) {
    currentRow = btn.closest('tr');

    // Ambil nilai sebelumnya jika ada
    const nilaiTersimpan = currentRow.querySelector('.nilai-col').innerText;
    document.getElementById('nilaiTes').value = nilaiTersimpan !== '-' ? nilaiTersimpan : '-';

    // Reset file input (karena tidak bisa isi ulang otomatis)
    document.getElementById('berkasTes').value = '';

    // Isi informasi pelamar
    document.getElementById('modal_nama').innerText = data.nama ?? '-';
    document.getElementById('modal_email').innerText = data.email ?? '-';
    document.getElementById('modal_hp').innerText = data.hp ?? '-';
    document.getElementById('modal_alamat').innerText = data.alamat ?? '-';
    document.getElementById('modal_pendidikan').innerText = data.pendidikan ?? '-';
    document.getElementById('modal_sosmed').innerText = data.media_sosial ?? '-';
    document.getElementById('modal_cv').innerText = data.cv ?? '-';
    document.getElementById('modal_ijazah').innerText = data.ijazah ?? '-';
    document.getElementById('modal_dokumen').innerText = data.dokumen ?? '-';
    document.getElementById('modal_sertifikat').innerText = data.sertifikat ?? '-';
  }

  function validasiForm() {
    const nilai = document.getElementById('nilaiTes').value;
    const berkasInput = document.getElementById('berkasTes');
    const fileName = berkasInput.files.length > 0 ? berkasInput.files[0].name : null;

    if (nilai === '-' || (!fileName && currentRow.querySelector('.berkas-col').innerText === '-')) {
      Swal.fire({
        icon: 'warning',
        title: 'Data belum lengkap!',
        text: 'Masukkan nilai dan berkas terlebih dahulu.',
        confirmButtonText: 'Oke',
        confirmButtonColor: '#007BFF'
      });
      return;
    }

    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: 'Nilai dan berkas berhasil disimpan.',
      confirmButtonText: 'Oke',
      confirmButtonColor: '#28a745'
    }).then(() => {
      if (currentRow) {
        currentRow.querySelector('.nilai-col').innerText = nilai;

        if (fileName) {
          currentRow.querySelector('.berkas-col').innerHTML = `
            <i class="bi bi-file-earmark-text-fill text-primary me-1"></i>
            <span title="${fileName}">${fileName}</span>`;
        }

        const verifikasiCol = currentRow.querySelector('.verifikasi-col');
        if (parseInt(nilai) >= 70) {
          verifikasiCol.innerHTML = '<span class="badge bg-success rounded-pill px-3 py-2">Diterima</span>';
        } else {
          verifikasiCol.innerHTML = '<span class="badge bg-danger rounded-pill px-3 py-2">Ditolak</span>';
        }
      }

      const modalEl = document.getElementById('modalEditNilai');
      const modalInstance = bootstrap.Modal.getInstance(modalEl);
      if (modalInstance) modalInstance.hide();

      document.body.classList.remove('modal-open');
      document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

      currentRow = null;
    });
  }
</script>
@endsection
