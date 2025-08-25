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
