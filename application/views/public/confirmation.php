<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($form['title'] ?? 'Konfirmasi') ?> — <?= e($branding['app_name'] ?? 'BATAKUN') ?></title>
<?php if (!empty($branding['favicon_path'])): ?><link rel="icon" href="<?= base_url($branding['favicon_path']) ?>"><?php endif; ?>
<link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
<style>
  body { background: var(--btk-sage-bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
  .confirm-card { max-width: 560px; width: 100%; background: #fff; border-radius: 20px; box-shadow: 0 8px 40px rgba(49,87,125,.10); padding: 48px 40px; text-align: center; }
  .confirm-icon { width: 80px; height: 80px; background: linear-gradient(135deg, #A3B18A, #344E41); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
  .confirm-icon i { font-size: 2.4rem; color: #fff; }
  .confirm-title { font-size: 1.6rem; font-weight: 700; color: var(--btk-primary-text); margin-bottom: 12px; }
  .confirm-msg { font-size: 1rem; color: var(--btk-secondary-text); line-height: 1.6; margin-bottom: 32px; }
  .confirm-meta { background: var(--btk-sage-bg); border-radius: 12px; padding: 16px 20px; text-align: left; margin-bottom: 32px; font-size: .88rem; color: var(--btk-secondary-text); }
  .confirm-meta strong { color: var(--btk-primary-text); }
  .btn-back { background: linear-gradient(135deg, #5885B5, #31577D); color: #fff; border: none; border-radius: 10px; padding: 12px 32px; font-size: .95rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: opacity .2s; }
  .btn-back:hover { opacity: .9; color: #fff; }
  .brand-logo { display:block; height:64px; max-width:240px; width:auto; object-fit:contain; margin:0 auto 8px; padding:4px; }
.brand-block { text-align:center; margin:0 auto 32px; }
.brand-name { font-size:1.15rem; font-weight:800; color:var(--btk-deep-sage,#344E41); line-height:1.2; }
.brand-tagline { font-size:.85rem; color:var(--btk-text-secondary,#718096); margin-top:4px; }
</style>
</head>
<body>
<?php
  $appName = isset($branding['app_name']) && $branding['app_name'] ? $branding['app_name'] : 'BATAKUN';
  $appTagline = isset($branding['tagline']) && $branding['tagline'] ? $branding['tagline'] : 'Satu Platform, Beragam Kebutuhan.';
  $logoSrc = '';
  if (!empty($branding['logo_path'])) { $logoSrc = base_url($branding['logo_path']); }
  elseif (!empty($branding['logo_url'])) { $logoSrc = base_url($branding['logo_url']); }
?>
<div class="confirm-card">
  <!-- Brand block: logo + app name + tagline, centered -->
  <div class="brand-block">
    <?php if ($logoSrc !== ''): ?>
      <img src="<?= e($logoSrc) ?>" alt="Logo <?= e($appName) ?>" class="brand-logo">
    <?php endif; ?>
    <div class="brand-name"><?= e($appName) ?></div>
    <div class="brand-tagline"><?= e($appTagline) ?></div>
  </div>

  <div class="confirm-icon"><i class="bi bi-check-lg"></i></div>

  <h1 class="confirm-title">
    <?= e($settings['confirmation_title'] ?? 'Terima kasih atas respons Anda!') ?>
  </h1>
  <p class="confirm-msg">
    <?= nl2br(e($settings['confirmation_message'] ?? 'Respons Anda telah berhasil disimpan. Kami menghargai partisipasi Anda.')) ?>
  </p>

  <div class="confirm-meta">
    <div class="d-flex justify-content-between mb-1">
      <span>Formulir</span>
      <strong><?= e($form['title']) ?></strong>
    </div>
    <div class="d-flex justify-content-between mb-1">
      <span>Nomor Respons</span>
      <strong>#<?= $response['id'] ?></strong>
    </div>
    <div class="d-flex justify-content-between">
      <span>Waktu Submit</span>
      <strong><?= btk_format_date($response['submitted_at'], TRUE) ?></strong>
    </div>
  </div>

  <?php if (!empty($settings['allow_multiple_responses'])): ?>
  <a href="<?= site_url('f/' . $form['slug']) ?>" class="btn-back">
    <i class="bi bi-arrow-repeat me-2"></i>Isi Lagi
  </a>
  <?php else: ?>
  <a href="<?= site_url() ?>" class="btn-back">
    <i class="bi bi-house me-2"></i>Kembali ke Beranda
  </a>
  <?php endif; ?>
</div>
</body>
</html>
