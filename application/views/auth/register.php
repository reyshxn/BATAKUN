<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id" data-bs-theme="<?= e(isset($branding->default_theme) ? $branding->default_theme : 'light') ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <?php if (!empty($branding->favicon_path)): ?><link rel="icon" href="<?= base_url($branding->favicon_path) ?>"><?php endif; ?>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.css') ?>">
</head>
<body>
<?php
  $appName = isset($branding->app_name) ? $branding->app_name : 'BATAKUN';
  $logo = !empty($branding->logo_path) ? $branding->logo_path : null;
  $flashError = $this->session->flashdata('error');
  $flashSuccess = $this->session->flashdata('success');
?>
<div class="btk-login-wrapper" <?php if (!empty($branding->login_bg_path)): ?>style="background-image:url('<?= base_url($branding->login_bg_path) ?>');background-size:cover;background-position:center;"<?php endif; ?>>
  <div class="btk-login-card p-4 p-md-5">
    <!-- Header / branding -->
    <div class="text-center mb-4">
      <?php if ($logo): ?>
        <img src="<?= base_url($logo) ?>" alt="Logo <?= e($appName) ?>" style="max-height:56px;" class="mb-3">
      <?php else: ?>
        <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3 text-white fw-bold fs-3" style="width:56px;height:56px;background:linear-gradient(135deg,#344E41,#5885B5);"><?= e(strtoupper(substr($appName, 0, 1))) ?></div>
      <?php endif; ?>
      <h3 class="fw-bold mb-1">Daftar Akun</h3>
      <p class="text-muted small mb-0"><?= e($appName) ?> — pendaftaran memerlukan persetujuan administrator.</p>
    </div>

    <!-- Notices (SweetAlert2-friendly; rendered as accessible alerts) -->
    <?php if ($flashError): ?>
      <div class="alert alert-danger py-2 small rounded-3 mb-3" role="alert"><i class="bi bi-exclamation-circle me-1"></i> <?= e($flashError) ?></div>
    <?php endif; ?>
    <?php if ($flashSuccess): ?>
      <div class="alert alert-success py-2 small rounded-3 mb-3" role="alert"><i class="bi bi-check-circle me-1"></i> <?= e($flashSuccess) ?></div>
    <?php endif; ?>

    <?= form_open('register') ?>
      <!-- Nama Lengkap -->
      <div class="mb-3">
        <label class="form-label small fw-semibold">Nama Lengkap</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="name" class="form-control" value="<?= e(set_value('name')) ?>" placeholder="Nama Anda" required maxlength="150" autocomplete="name">
        </div>
      </div>

      <!-- Username -->
      <div class="mb-3">
        <label class="form-label small fw-semibold">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-at"></i></span>
          <input type="text" name="username" class="form-control" value="<?= e(set_value('username')) ?>" placeholder="username" required maxlength="80" autocomplete="username">
        </div>
        <div class="form-text">Huruf, angka, tanda hubung/underscore. Unik.</div>
      </div>

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label small fw-semibold">Email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" name="email" class="form-control" value="<?= e(set_value('email')) ?>" placeholder="nama@email.com" required maxlength="150" autocomplete="email">
        </div>
      </div>

      <!-- Kata Sandi -->
      <div class="mb-3">
        <label class="form-label small fw-semibold">Kata Sandi</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required minlength="8" maxlength="255" autocomplete="new-password">
        </div>
        <div class="form-text">Minimal 8 karakter.</div>
      </div>

      <!-- Konfirmasi Kata Sandi -->
      <div class="mb-4">
        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi kata sandi" required minlength="8" maxlength="255" autocomplete="new-password">
        </div>
      </div>

      <button type="submit" class="btn btn-btk-primary w-100 py-2 fw-semibold rounded-3"><i class="bi bi-person-plus me-1"></i> Daftar Akun</button>
    <?= form_close() ?>

    <div class="text-center mt-4 pt-3 border-top small text-muted">
      <div class="mb-1"><i class="bi bi-shield-lock me-1"></i>Akun aktif setelah disetujui admin.</div>
      <a href="<?= site_url('login') ?>">Sudah punya akun? Masuk</a>
      <div class="mt-1"><a href="<?= site_url() ?>"><i class="bi bi-house me-1"></i>Kembali ke beranda</a></div>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/batakun-core.js') ?>"></script>
</body>
</html>
