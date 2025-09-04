<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami - PT PMN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .banner {
            padding: 60px 30px;
            background-color: #ffffff;
        }
        .banner h1 {
            font-weight: bold;
        }
        .highlight {
            background-color: #fff3cd;
            padding: 30px 10px;
            border-radius: 20px;
            margin-top: 40px;
        }
        .highlight img {
            width: 200px; 
            height: auto;
        }
        .legal-box {
            background: #ddd;
            border-radius: 20px;
            padding: 40px;
        }
      
        .image-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
        }
        .image-container img {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    {{-- ✅ Include Navbar Pelamar --}}
   @include('layouts.navbaradmin')

    <!-- ✅ Section Tentang Kami -->
    <section class="banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h5 class="text-muted">Welcome To</h5>
                    <h1 class="mb-3">PT Putra Maga Nanditama</h1>
                    <p class="text-warning">📍 Site Gunung Selan, Bengkulu Utara</p>
                    <p>
                        Kami bergerak di bidang Pertambangan Batubara sejak 2018. Akses Jalan untuk menuju ke lokasi tambang
                        berasal dari Kota Bengkulu ke Kecamatan Arga Makmur, Kabupaten Bengkulu Utara melalui akses darat
                        Jalur Provinsi dengan estimasi perjalanan 1–2 jam.
                    </p>
                    <p>
                        <strong>PT. Putra Maga Nanditama memiliki Izin Usaha Pertambangan Operasi Produksi Sesuai dengan Keputusan Menteri Investasi/kepala Badan Koordinasi Penanaman Modal dengan nomor: 1141/I/IUP/PMDN/2022.</strong>
                    </p>
                    <p>
                        Tentang Persetujuan Penggabungan Wilayah Perpanjangan Izin Usaha Pertambangan Tahap Kegiatan Operasi Produksi
                        Untuk Komoditas Batubara Atas Nama PT. Putra Maga Nanditama, dengan masa berlaku 23-12-2023 sampai dengan 26-07-2031.
                    </p>
                </div>
                <div class="col-md-5">
                    <!-- Menggunakan flexbox untuk membuat gambar dan text sejajar di tengah -->
                    <div class="image-container">
                        <img src="{{ asset('tambang.jpg') }}" alt="Tambang" class="img-fluid rounded shadow" style="width: 400px;  object-fit: cover;">
                        <p class="text-center mt-2"><small><em>Mining Talent, Digging Deep</em></small></p>
                    </div>
                </div>
            </div>

            <!-- ✅ Highlight Section -->
            <div class="highlight mt-5">
                <div class="row text-center">
                    <div class="col-md-4">
                        <img src="{{ asset('eksplorasi.png') }}" alt="Produksi">
                        <h6 class="mt-2">Produksi & Eksplorasi</h6>
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('pengolahan.png') }}" alt="Pengolahan">
                        <h6 class="mt-2">Pengolahan</h6>
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('penjualan.png') }}" alt="Penjualan">
                        <h6 class="mt-2">Penjualan</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ✅ Section Legalitas -->
    <section class="text-center py-5" style="background-color: #f1f1f1;">
        <div class="container legal-box">
            <h3 class="fw-bold">Aspek Legalitas</h3>
            <p class="mt-3">
                PT. Putra Maga Nanditama memiliki Izin Usaha Pertambangan Operasi Produksi Sesuai dengan Keputusan Menteri Investasi/kepala Badan Koordinasi Penanaman Modal dengan nomor: 1141/I/IUP/PMDN/2022.<br>
                Tentang Persetujuan Penggabungan Wilayah Perpanjangan Izin Usaha Pertambangan Tahap Kegiatan Operasi Produksi Untuk Komoditas Batubara Atas Nama PT. Putra Maga Nanditama, dengan masa berlaku 23-12-2023 sampai dengan 26-07-2031.
            </p>
        </div>
    </section>

    {{-- ✅ Include Footer Pelamar --}}
    @include('partials.footer')

    {{-- ✅ Script Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>