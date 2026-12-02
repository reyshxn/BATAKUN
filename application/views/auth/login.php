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
  <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
  <meta name="theme-color" content="#344E41">
  <link rel="apple-touch-icon" href="<?= base_url(!empty($branding->favicon_path) ? $branding->favicon_path : 'uploads/branding/79edf9af93e10e14caa0ded620fe74d2.ico') ?>">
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
      <p class="text-muted small mb-0"><?= e($branding->tagline) ?></p>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success py-2 small rounded-3">
        <i class="bi bi-check-circle me-1"></i> <?= e($this->session->flashdata('success')) ?>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger py-2 small rounded-3">
        <i class="bi bi-exclamation-circle me-1"></i> <?= e($this->session->flashdata('error')) ?>
      </div>
    <?php endif; ?>

    <form action="" method="post" accept-charset="utf-8">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      <div class="mb-3">
        <label class="form-label small fw-semibold">Username atau Email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="identifier" class="form-control" placeholder="Masukkan username atau email" required autofocus>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label small fw-semibold">Kata Sandi</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
        </div>
      </div>

      <button type="submit" class="btn btn-btk-primary w-100 py-2 fw-semibold rounded-3">
        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Platform
      </button>
    </form>

    <div class="text-center mt-3 small">
      Belum punya akun? <a href="<?= site_url('register') ?>">Daftar akun</a>
      <div class="text-muted mt-1">Pendaftaran akan diperiksa dan disetujui administrator.</div>
    </div>

    <div class="text-center mt-4 pt-3 border-top small text-muted">
      <div><?= e($branding->organization_name) ?> &bull; Versi <?= e($branding->app_version) ?></div>
      <div class="mt-2"><?php $this->load->view('partials/footer_netinfo'); ?></div>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
