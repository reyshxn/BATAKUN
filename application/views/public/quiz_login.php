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
<div class="btk-login-wrapper" <?php if (!empty($branding->login_bg_path)): ?>style="background-image:url('<?= base_url($branding->login_bg_path) ?>');background-size:cover;background-position:center;"<?php endif; ?>>
  <div class="btk-login-card p-4 p-md-5">
    <div class="text-center mb-4">
      <?php if (!empty($branding->logo_path)): ?>
        <img src="<?= base_url($branding->logo_path) ?>" alt="<?= e($branding->app_name) ?>" style="max-height:56px;" class="mb-3">
      <?php else: ?>
        <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3 text-white fw-bold fs-3" style="width:56px;height:56px;background:linear-gradient(135deg,#344E41,#5885B5);">B</div>
      <?php endif; ?>
      <h3 class="fw-bold mb-1"><?= e($branding->app_name) ?></h3>
      <p class="text-muted small mb-2"><?= e($branding->tagline) ?></p>
      <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
        <i class="bi bi-mortarboard me-1"></i>Login Siswa &middot; Kuis &amp; Ujian
      </span>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger py-2 small rounded-3" role="alert">
        <i class="bi bi-exclamation-circle me-1"></i> <?= e($error) ?>
      </div>
    <?php endif; ?>

    <?= form_open('quiz/login') ?>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="username" class="form-control" placeholder="Masukkan username siswa" required autofocus autocomplete="username">
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label small fw-semibold">Kata Sandi</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required autocomplete="current-password">
        </div>
      </div>

      <button type="submit" class="btn btn-btk-primary w-100 py-2 fw-semibold rounded-3">
        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
      </button>
    <?= form_close() ?>

    <div class="text-center mt-3 pt-3 border-top small">
      <a href="<?= site_url() ?>"><i class="bi bi-house me-1"></i>Kembali ke beranda</a>
    </div>

    <div class="text-center mt-3 small text-muted">
      <div><?= e($branding->organization_name) ?></div>
      <div>Versi <?= e($branding->app_version) ?></div>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
