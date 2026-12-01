<?php defined('BASEPATH') OR exit('No direct script access allowed');
$app_name = isset($branding->app_name) && $branding->app_name ? $branding->app_name : 'BATAKUN';
$theme    = (isset($branding->default_theme) && $branding->default_theme === 'dark') ? 'dark' : 'light';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= e($theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> — <?= e($app_name) ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <style>
    body { background: var(--btk-blue-bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
    .vault-login-card { max-width: 420px; width: 100%; border-radius: 1.25rem; }
  </style>
</head>
<body>
  <div class="card btk-card vault-login-card shadow-sm">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-2" style="width:56px;height:56px;">
          <i class="bi bi-shield-lock-fill fs-3"></i>
        </div>
        <h5 class="fw-bold mb-1">KINDAI Key Vault</h5>
        <div class="small text-muted">Autentikasi khusus manajemen kode aktivasi KINDAI (terpisah dari akun aplikasi reguler).</div>
      </div>

      <?php if ($err = $this->session->flashdata('vault_error')): ?>
        <div class="alert alert-danger py-2 small mb-3"><i class="bi bi-exclamation-triangle me-1"></i><?= e($err) ?></div>
      <?php endif; ?>
      <?php if ($ok = $this->session->flashdata('vault_success')): ?>
        <div class="alert alert-success py-2 small mb-3"><i class="bi bi-check-circle me-1"></i><?= e($ok) ?></div>
      <?php endif; ?>

      <?= form_open('k1nd4i-lk1r') ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Username Vault</label>
          <input type="text" name="vault_username" class="form-control form-control-sm" placeholder="Masukkan username vault" required autofocus autocomplete="off">
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold">Password Vault</label>
          <input type="password" name="vault_password" class="form-control form-control-sm" placeholder="Masukkan password vault" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-btk-primary w-100 btn-sm py-2 fw-semibold">
          <i class="bi bi-unlock-fill me-1"></i>Buka Vault
        </button>
      <?= form_close() ?>
    </div>
  </div>
</body>
</html>
