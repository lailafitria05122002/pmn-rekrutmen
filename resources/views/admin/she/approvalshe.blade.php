@extends('layouts.admin')

@section('title', 'Approval')

@section('content')
<div class="top-bar mb-3">
  <h3 class="fw-bold">Approval</h3>
</div>

<div class="card p-3 rounded-4">
  <table class="table align-middle">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Nama Pelamar</th>
        <th>Posisi</th>
        <th class="text-center">Verifikasi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($pelamars as $index => $p)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $p['nama'] }}</td>
          <td>{{ $p['posisi'] }}</td>
          <td class="text-center verifikasi-cell">
            <button class="btn btn-sm btn-danger rounded-pill px-3 me-2 btn-tolak" data-nama="{{ $p['nama'] }}">Tolak</button>
            <button class="btn btn-sm btn-success rounded-pill px-3 btn-terima" data-nama="{{ $p['nama'] }}">Terima</button>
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
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  // ✅ Fungsi saat klik tombol TERIMA
  document.querySelectorAll('.btn-terima').forEach(button => {
    button.addEventListener('click', function () {
      const row = this.closest('tr');
      const nama = this.getAttribute('data-nama');

      Swal.fire({
        title: `Terima pelamar sebagai karyawan?`,
        text: `Notifikasi akan dikirimkan ke ${nama}`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Oke',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#dc3545'
      }).then((result) => {
        if (result.isConfirmed) {
          const cell = row.querySelector('.verifikasi-cell');
          cell.innerHTML = `
            <span class="badge bg-success rounded-pill px-3 py-2">Diterima</span>
          `;
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: `${nama} telah diterima.`,
            confirmButtonColor: '#28a745'
          });
        }
      });
    });
  });

  // 🔴 Fungsi saat klik tombol TOLAK
  document.querySelectorAll('.btn-tolak').forEach(button => {
    button.addEventListener('click', function () {
      const row = this.closest('tr');
      const nama = this.getAttribute('data-nama');

      Swal.fire({
        title: `Tolak pelamar ini?`,
        text: `Notifikasi akan dikirimkan ke ${nama}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oke',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
      }).then((result) => {
        if (result.isConfirmed) {
          const cell = row.querySelector('.verifikasi-cell');
          cell.innerHTML = `
            <span class="badge bg-danger rounded-pill px-3 py-2">Ditolak</span>
          `;
          Swal.fire({
            icon: 'info',
            title: 'Ditolak!',
            text: `${nama} telah ditolak.`,
            confirmButtonColor: '#dc3545'
          });
        }
      });
    });
  });
</script>
@endsection
