<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id" data-bs-theme="<?= e($branding->default_theme) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <?php if (!empty($branding->favicon_path)): ?>
    <link rel="icon" href="<?= base_url($branding->favicon_path) ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
</head>
<body>
<div class="btk-login-wrapper">
  <div class="btk-login-card p-4 p-md-5" style="max-width:420px;">
    <div class="text-center mb-4">
      <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3 text-white fs-3" style="width:56px;height:56px;background:linear-gradient(135deg,#344E41,#5885B5);">
        <i class="bi bi-shield-lock-fill"></i>
      </div>
      <h4 class="fw-bold mb-1">Verifikasi Dua Langkah (2FA)</h4>
      <p class="text-muted small mb-0">Masukkan kode 6 digit dari aplikasi Authenticator Anda untuk akun <strong><?= e($user->username) ?></strong>.</p>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger py-2 small rounded-3">
        <i class="bi bi-exclamation-triangle me-1"></i> <?= e($this->session->flashdata('error')) ?>
      </div>
    <?php endif; ?>

    <?= form_open('auth/verify_2fa') ?>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Kode Authenticator (6 digit)</label>
        <input type="text" name="totp_code" class="form-control form-control-lg text-center font-monospace fw-bold" maxlength="6" pattern="\d{6}" inputmode="numeric" placeholder="000000" autofocus required>
      </div>
      <button type="submit" class="btn btn-btk-primary w-100 py-2 mb-2">
        <i class="bi bi-check2-circle me-1"></i> Verifikasi &amp; Masuk
      </button>
      <a href="<?= site_url('login') ?>" class="btn btn-outline-secondary btn-sm w-100">Kembali ke Login</a>
    <?= form_close() ?>
  </div>
</div>
</body>
</html>
