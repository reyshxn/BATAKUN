<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <span class="badge bg-primary mb-1">Komponen 1 • KINDAI Mangarti</span>
    <h3 class="fw-bold mb-0">Mengenali Perundungan &amp; Batasannya</h3>
  </div>
  <a href="<?= site_url('kindai') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Hub KINDAI</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6 col-lg-3">
    <div class="card btk-card h-100">
      <div class="card-body">
        <h6 class="fw-bold text-danger"><i class="bi bi-hand-index-thumb me-1"></i>1. Perundungan Fisik</h6>
        <p class="small text-muted mb-0">Memukul, mendorong, menendang, menjegal, merusak barang milik teman secara sengaja dan berulang dengan ketimpangan kekuatan.</p>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card btk-card h-100">
      <div class="card-body">
        <h6 class="fw-bold text-warning"><i class="bi bi-chat-square-quote me-1"></i>2. Perundungan Verbal</h6>
        <p class="small text-muted mb-0">Mengejek, memberi julukan merendahkan, menghina fisik/keluarga, mengancam, atau mempermalukan di depan kelas.</p>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card btk-card h-100">
      <div class="card-body">
        <h6 class="fw-bold text-info"><i class="bi bi-people me-1"></i>3. Perundungan Sosial</h6>
        <p class="small text-muted mb-0">Mengucilkan dari kelompok belajar, mengajak orang lain memusuhi seseorang, atau menyebarkan rumor untuk merusak relasi.</p>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card btk-card h-100">
      <div class="card-body">
        <h6 class="fw-bold text-primary"><i class="bi bi-phone me-1"></i>4. Perundungan Siber</h6>
        <p class="small text-muted mb-0">Sindiran menyakitkan di Instagram Stories/Status WhatsApp, penyebaran foto/video tanpa izin, atau pesan teror di grup kelas.</p>
      </div>
    </div>
  </div>
</div>

<!-- Perbedaan Candaan vs Konflik vs Perundungan -->
<div class="card btk-card mb-4">
  <div class="card-header bg-transparent py-3">
    <h6 class="fw-bold mb-0"><i class="bi bi-signpost-split me-1 text-primary"></i>Membedakan Candaan, Konflik Sosial, dan Perundungan</h6>
  </div>
  <div class="card-body">
    <div class="row g-3 small">
      <div class="col-md-4">
        <div class="p-3 rounded border bg-light h-100">
          <div class="fw-bold text-success mb-1">Candaan Sehat</div>
          <p class="mb-0 text-muted">Setara, kedua pihak merasa nyaman, tidak merendahkan martabat, dan langsung berhenti jika ada yang merasa tidak nyaman.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3 rounded border bg-light h-100">
          <div class="fw-bold text-warning mb-1">Konflik Sosial</div>
          <p class="mb-0 text-muted">Perbedaan pendapat atau perselisihan yang masih setara kekuatannya dan dapat diselesaikan melalui dialog yang sehat.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3 rounded border bg-light h-100">
          <div class="fw-bold text-danger mb-1">Tindakan Perundungan</div>
          <p class="mb-0 text-muted">Dilakukan <strong>sengaja</strong>, <strong>berulang</strong>, dan terdapat <strong>ketimpangan kekuatan</strong> sehingga menimbulkan rasa takut atau sakit hati pada korban.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Kuis Refleksi Cepat KINDAI Mangarti -->
<div class="card btk-card">
  <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
    <h6 class="fw-bold mb-0"><i class="bi bi-patch-question me-1 text-primary"></i>Cek Pemahaman KINDAI Mangarti</h6>
    <span class="badge bg-primary-subtle text-primary" id="mangartiScoreBadge">0 / 3 Benar</span>
  </div>
  <div class="card-body" id="mangartiQuizBox">
    <div class="mb-3 p-3 border rounded" data-answer="b">
      <div class="fw-semibold small mb-2">1. Mengunggah foto teman di grup kelas dengan stiker mengejek tanpa izin termasuk bentuk perundungan apa?</div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="a">A. Candaan biasa</button>
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="b">B. Perundungan Siber (Cyberbullying)</button>
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="c">C. Konflik setara</button>
      </div>
      <div class="small mt-2 m-feedback" style="display:none;"></div>
    </div>

    <div class="mb-3 p-3 border rounded" data-answer="c">
      <div class="fw-semibold small mb-2">2. Apa tiga ciri utama tindakan perundungan?</div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="a">A. Spontan dan sama-sama tertawa</button>
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="b">B. Hanya terjadi secara fisik</button>
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="c">C. Sengaja, berulang, dan ada ketimpangan kekuatan</button>
      </div>
      <div class="small mt-2 m-feedback" style="display:none;"></div>
    </div>

    <div class="p-3 border rounded" data-answer="a">
      <div class="fw-semibold small mb-2">3. Jika kamu menyaksikan teman terus diejek di kelas, langkah aman pertama adalah...</div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="a">A. Menemani korban &amp; melaporkan ke Guru BK / KINDAI Bapadah</button>
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="b">B. Merekam dan menyebarkannya ke media sosial</button>
        <button type="button" class="btn btn-sm btn-outline-secondary m-opt" data-val="c">C. Diam saja agar tidak ikut campur</button>
      </div>
      <div class="small mt-2 m-feedback" style="display:none;"></div>
    </div>
  </div>
</div>

<script>
(function () {
  var score = 0;
  document.querySelectorAll('#mangartiQuizBox [data-answer]').forEach(function (qBox) {
    var correct = qBox.getAttribute('data-answer');
    var fb = qBox.querySelector('.m-feedback');
    qBox.querySelectorAll('.m-opt').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (qBox.getAttribute('data-done') === '1') return;
        qBox.setAttribute('data-done', '1');
        var val = this.getAttribute('data-val');
        fb.style.display = 'block';
        if (val === correct) {
          score++;
          this.className = 'btn btn-sm btn-success';
          fb.innerHTML = '<span class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>Tepat! Pemahaman ini membantu menjaga sekolah tetap aman.</span>';
        } else {
          this.className = 'btn btn-sm btn-danger';
          fb.innerHTML = '<span class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i>Kurang tepat. Perhatikan ciri sengaja, berulang, dan ketimpangan kekuatan.</span>';
        }
        document.getElementById('mangartiScoreBadge').textContent = score + ' / 3 Benar';
      });
    });
  });
})();
</script>
