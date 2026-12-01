<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <span class="badge bg-info text-dark mb-1">Komponen 4 • KINDAI Bapandir</span>
    <h3 class="fw-bold mb-0">Literasi &amp; Etika Digital</h3>
  </div>
  <a href="<?= site_url('kindai') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Hub KINDAI</a>
</div>

<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div class="card btk-card h-100">
      <div class="card-body p-4">
        <h6 class="fw-bold text-info"><i class="bi bi-chat-dots me-1"></i>Bijak di Grup Kelas &amp; Medsos</h6>
        <p class="small text-muted mb-0">Dalam temuan penelitian LKTIR SMAN 1 Martapura, sebagian besar kasus perundungan siber berawal dari <strong>Status WhatsApp</strong>, <strong>Instagram Stories</strong>, dan <strong>grup kelas</strong>. Hindari menyebar tangkapan layar atau stiker yang merendahkan.</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card btk-card h-100">
      <div class="card-body p-4">
        <h6 class="fw-bold text-primary"><i class="bi bi-pause-circle me-1"></i>Manajemen Emosi Digital</h6>
        <p class="small text-muted mb-0">Terapkan jeda sebelum membalas pesan saat emosi memuncak. Ingat prinsip <strong>THINK</strong> sebelum memposting: <em>True</em> (Benar), <em>Helpful</em> (Bermanfaat), <em>Inspiring</em> (Menginspirasi), <em>Necessary</em> (Perlu), dan <em>Kind</em> (Santun).</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card btk-card h-100">
      <div class="card-body p-4">
        <h6 class="fw-bold text-success"><i class="bi bi-lock me-1"></i>Jaga Privasi &amp; Bukti Digital</h6>
        <p class="small text-muted mb-0">Jangan mempublikasikan data pribadi, foto, atau masalah orang lain tanpa persetujuan. Jika mengalami perundungan siber, simpan tangkapan layar sebagai bukti lalu laporkan ke <strong>KINDAI Bapadah</strong>.</p>
      </div>
    </div>
  </div>
</div>

<!-- Cek Etika Kalimat Digital -->
<div class="card btk-card">
  <div class="card-header bg-transparent py-3">
    <h6 class="fw-bold mb-0"><i class="bi bi-shield-check me-1 text-info"></i>Simulasi Cek Etika Komentar Digital</h6>
  </div>
  <div class="card-body">
    <p class="small text-muted mb-2">Coba ketik draf komentar atau status media sosial untuk memeriksa apakah kalimat tersebut berpotensi menyakiti/merendahkan:</p>
    <div class="input-group input-group-sm mb-2">
      <input type="text" id="bapandirInput" class="form-control" placeholder="Contoh: Wah keren presentasinya hari ini!">
      <button type="button" class="btn btn-info text-dark fw-semibold" id="btnCheckBapandir">Periksa Etika</button>
    </div>
    <div id="bapandirResult" class="small"></div>
  </div>
</div>

<script>
(function () {
  var flagged = ['bodoh', 'goblok', 'tolol', 'jelek', 'cupu', 'lemah', 'bego', 'sampah', 'malu-maluin', 'norak', 'anjing', 'bangsat'];
  document.getElementById('btnCheckBapandir').addEventListener('click', function () {
    var txt = (document.getElementById('bapandirInput').value || '').trim().toLowerCase();
    var res = document.getElementById('bapandirResult');
    if (!txt) {
      res.innerHTML = '<span class="text-muted">Tuliskan kalimat terlebih dahulu.</span>';
      return;
    }
    var hit = flagged.filter(function (w) { return txt.indexOf(w) !== -1; });
    if (hit.length > 0) {
      res.innerHTML = '<div class="alert alert-danger py-2 mb-0"><i class="bi bi-exclamation-triangle me-1"></i>Kalimat mengandung kata yang berpotensi merendahkan/menyakiti (<code>' + hit.join(', ') + '</code>). Sebaiknya ubah menjadi komunikasi yang santun.</div>';
    } else {
      res.innerHTML = '<div class="alert alert-success py-2 mb-0"><i class="bi bi-check-circle me-1"></i>Tidak terdeteksi kata merendahkan. Tetap pastikan konteksnya tidak menyindir atau mempermalukan pihak lain.</div>';
    }
  });
})();
</script>
