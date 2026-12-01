<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= e($page_title) ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <style>
    body { background: #f8fafc; font-family: system-ui, sans-serif; }
    .card-peserta { border: 1.5px solid #cbd5e1; border-radius: 12px; background: #fff; page-break-inside: avoid; }
    @media print {
      .no-print { display: none !important; }
      body { background: #fff; }
    }
  </style>
</head>
<body class="p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
      <h4 class="fw-bold mb-0">Kartu Peserta Ujian: <?= e($quiz->title) ?></h4>
      <div class="small text-muted">Total <?= count($students) ?> peserta aktif</div>
    </div>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i> Cetak / Simpan PDF</button>
  </div>

  <?php if (empty($students)): ?>
    <div class="alert alert-info">Belum ada data siswa aktif untuk ujian ini.</div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($students as $st): ?>
        <div class="col-md-6">
          <div class="card-peserta p-3 d-flex justify-content-between align-items-center gap-3">
            <div class="flex-grow-1">
              <div class="small fw-bold text-uppercase text-success"><?= e($branding->app_name ?? 'BATAKUN') ?> &bull; Kartu Ujian</div>
              <div class="fw-bold fs-6 mb-1"><?= e($quiz->title) ?></div>
              <table class="table table-sm table-borderless mb-0 small">
                <tr><td class="text-muted ps-0" style="width:110px;">Nama</td><td class="fw-semibold"><?= e($st['name']) ?></td></tr>
                <tr><td class="text-muted ps-0">Username</td><td><code><?= e($st['username']) ?></code></td></tr>
                <tr><td class="text-muted ps-0">No. Peserta</td><td class="fw-semibold"><?= e($st['nomor_peserta'] ?: ($st['nisn'] ?: '-')) ?></td></tr>
                <tr><td class="text-muted ps-0">Rombel / Absen</td><td><?= e($st['rombel_nama'] ?: ($st['kelas'] ?: '-')) ?> / <?= e($st['no_absen'] ?: '-') ?></td></tr>
              </table>
            </div>
            <div class="text-center">
              <div data-btk-qr="<?= e($exam_url) ?>" data-btk-qr-size="96" class="border p-1 rounded bg-white"></div>
              <div class="text-muted" style="font-size:10px;">Scan Masuk Ujian</div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<script src="<?= base_url('assets/js/btk-qrcode.js') ?>"></script>
</body>
</html>
