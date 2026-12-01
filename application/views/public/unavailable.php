<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
</head>
<body class="btk-login-wrapper">
  <div class="btk-login-card p-5 text-center">
    <i class="bi bi-lock-fill fs-1 text-secondary mb-3 d-block"></i>
    <h4 class="fw-bold mb-2"><?= e($form->title) ?></h4>
    <p class="text-muted mb-3"><?= e($message) ?></p>
    <?php if (!empty($token_error)): ?>
      <div class="alert alert-danger py-2 small rounded-3 text-start mb-3">
        <i class="bi bi-exclamation-circle me-1"></i> <?= e($token_error) ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($needs_token)): ?>
      <form method="get" action="<?= site_url('f/' . $form->slug) ?>" class="mb-4">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-key"></i></span>
          <input type="text" name="token" class="form-control font-monospace" placeholder="Masukkan token undangan..." autofocus required>
          <button type="submit" class="btn btn-btk-primary">Buka</button>
        </div>
      </form>
    <?php endif; ?>
    <div class="small text-muted"><?= e($branding->app_name) ?> &bull; <?= e($branding->tagline) ?></div>
  </div>
</body>
</html>
