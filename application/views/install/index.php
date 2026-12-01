<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Web Installer — BATAKUN</title>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
</head>
<body class="bg-light py-5">
<div class="container" style="max-width: 780px;">
  <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="p-4 text-white" style="background: linear-gradient(135deg, #344E41, #31577D);">
      <h3 class="fw-bold mb-1"><i class="bi bi-magic me-2"></i>Web Installer BATAKUN</h3>
      <p class="mb-0 opacity-75 small">Panduan pemasangan otomatis pada server PHP 7.3+ tanpa konfigurasi manual.</p>
    </div>
    <div class="card-body p-4">
      <?php if (!empty($result)): ?>
        <div class="alert alert-<?= $result['ok'] ? 'success' : 'danger' ?> rounded-3">
          <i class="bi <?= $result['ok'] ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?> me-2"></i>
          <?= htmlspecialchars($result['message']) ?>
          <?php if ($result['ok']): ?>
            <div class="mt-2"><a href="<?= site_url('login') ?>" class="btn btn-sm btn-success">Masuk ke Platform &rarr;</a></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($locked && empty($result)): ?>
        <div class="alert alert-info rounded-3 mb-0">
          <i class="bi bi-shield-lock me-2"></i>Aplikasi sudah terpasang (<code>application/config/installed.lock</code> ditemukan). Hapus file lock tersebut jika ingin menjalankan ulang installer.
          <div class="mt-3"><a href="<?= site_url() ?>" class="btn btn-sm btn-primary">Kembali ke Beranda</a></div>
        </div>
      <?php elseif (!$locked): ?>
        <h6 class="fw-bold mb-2">1. Pemeriksaan Persyaratan Server</h6>
        <div class="row g-2 mb-4">
          <?php foreach ($checks as $c): ?>
            <div class="col-md-6">
              <div class="d-flex align-items-center justify-content-between border rounded-3 px-3 py-2 bg-white small">
                <span><?= htmlspecialchars($c['label']) ?></span>
                <?php if ($c['ok']): ?>
                  <span class="badge bg-success-subtle text-success"><i class="bi bi-check-lg"></i> OK</span>
                <?php else: ?>
                  <span class="badge bg-danger-subtle text-danger"><i class="bi bi-x-lg"></i> Gagal</span>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <form method="post" action="<?= site_url('install') ?>" class="row g-3">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <div class="col-12"><h6 class="fw-bold mb-0">2. Konfigurasi Database MySQL / MariaDB</h6></div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Host Database</label>
            <input type="text" name="db_host" class="form-control" value="localhost" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Nama Database</label>
            <input type="text" name="db_name" class="form-control" value="batakun_db" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Username Database</label>
            <input type="text" name="db_user" class="form-control" value="root" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Password Database</label>
            <input type="password" name="db_pass" class="form-control" placeholder="Kosongkan jika tidak ada">
          </div>

          <div class="col-12 pt-2"><h6 class="fw-bold mb-0">3. Akun Super Administrator Pertama</h6></div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="admin_name" class="form-control" value="Super Administrator" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Username</label>
            <input type="text" name="admin_user" class="form-control" value="admin" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="admin_email" class="form-control" value="admin@example.com" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Kata Sandi (min. 6 karakter)</label>
            <input type="password" name="admin_pass" class="form-control" required minlength="6">
          </div>

          <div class="col-12 pt-2">
            <button type="submit" class="btn btn-primary px-4" <?= !$all_ok ? 'disabled' : '' ?>>
              <i class="bi bi-rocket-takeoff me-1"></i> Pasang BATAKUN Sekarang
            </button>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
