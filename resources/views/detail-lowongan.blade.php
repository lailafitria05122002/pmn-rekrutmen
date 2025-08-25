<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Detail Lowongan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .btn-apply {
      background-color: #F6C794;
      color: #155E95;
      font-weight: bold;
      padding: 6px 20px;
      border-radius: 20px;
      font-size: 14px;
      border: none;
    }

    .btn-apply:hover {
      background-color: #e4b37e;
      color: #155E95;
    }

    .btn-modal {
      padding: 5px 30px;
      font-weight: bold;
      border-radius: 20px;
      border: none;
      color: white;
    }

    .btn-yes {
      background-color: green;
    }

    .btn-cancel {
      background-color: red;
    }

    .btn-oke {
      background-color: green;
      padding: 5px 30px;
      font-weight: bold;
      border-radius: 20px;
      color: white;
      border: none;
    }

    .modal-content {
      background-color: #d4f5fa;
      border-radius: 40px;
      padding: 30px 20px;
      text-align: center;
    }

    .hero {
      padding: 60px 30px;
    }

    .card-detail {
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      overflow: hidden;
      max-width: 768px;
      margin: auto;
      background-color: #fff;
    }

    .card-detail img {
      width: 100%;
      height: 280px;
      object-fit: cover;
    }

    .card-body-detail {
      padding: 25px;
    }

    ul {
      font-size: 14px;
      padding-left: 20px;
    }
  </style>
</head>
<body>

<!-- ✅ Navbar -->
@include('partials.navbar')

<!-- ✅ Hero Section -->
<section class="hero text-center">
  <h2 class="fw-bold">PT Putra Maga Nanditama</h2>
  <p class="mb-2" style="color: #FF7B00;">📍 Site Gunung Selan, Bengkulu Utara</p>
  <p class="mt-3 fw-bold">Mining Talent, Digging Deep</p>
</section>

<!-- ✅ Detail Lowongan -->
<div class="card-detail mb-5">
  <img src="{{ asset('sample.jpg') }}" alt="{{ $lowongan['judul'] }}">
  <div class="card-body-detail">
    <p><small>📍 Bengkulu Utara</small></p>
    <h5 class="fw-bold">{{ $lowongan['judul'] }}</h5>
    <p class="mb-2"><strong>Kriteria :</strong></p>
    <ul>
      <li>Minimal pendidikan SMK/sederajat</li>
      <li>Memiliki pengalaman kerja minimal 2 tahun</li>
      <li>Wajib memiliki SIM</li>
      <li>Memiliki skill problem solving yang baik</li>
      <li>Bersedia ditempatkan di site</li>
    </ul>
    <div class="text-end mt-3">
      <button class="btn-apply" data-bs-toggle="modal" data-bs-target="#applyModal">Apply</button>
    </div>
  </div>
</div>

<!-- ✅ Modal Konfirmasi -->
<!-- ✅ Modal Konfirmasi -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <p class="fw-semibold mb-3">Anda Yakin Ingin Mengirim Lamaran<br>Sebagai {{ $lowongan['judul'] }}?</p>
      <div class="d-flex justify-content-center gap-3">

        <!-- 🔁 Ubah tombol ini menjadi form -->
        <form action="{{ route('pelamar.lowongan.apply', $lowongan['slug']) }}" method="POST"> 
          @csrf
          <button type="submit" class="btn btn-modal btn-yes">Ya</button>
          <button type="button" class="btn btn-modal btn-cancel" data-bs-dismiss="modal">Batal</button>
        </form>

        <button class="btn btn-modal btn-cancel" data-bs-dismiss="modal">Batal</button>
      </div>
    </div>
  </div>
</div>


<!-- ✅ Modal Sukses -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <p class="fw-semibold mb-3">
        Lamaran Sudah Dikirim!<br>
        Pantau Terus Halaman Lamaran Kamu, Ya!
      </p>
      <div class="text-center">
        <button class="btn-oke" onclick="closeSuccessModal()">Oke</button>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Footer -->
@include('partials.footer')

<!-- ✅ Script Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Script Modal -->
<script>
  function showSuccessModal() {
    const applyModal = bootstrap.Modal.getInstance(document.getElementById('applyModal'));
    applyModal.hide();

    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
  }

  function closeSuccessModal() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('successModal'));
    modal.hide();

    // Reset body agar menu lain bisa diklik
    document.body.classList.remove('modal-open');
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
  }
</script>

</body>
</html>
