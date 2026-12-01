<?php defined('BASEPATH') OR exit('No direct script access allowed');
$app_name = isset($branding->app_name) && $branding->app_name ? $branding->app_name : 'BATAKUN';
$favicon  = isset($branding->favicon_path) && $branding->favicon_path ? $branding->favicon_path : 'assets/img/favicon.png';
$theme    = (isset($branding->default_theme) && $branding->default_theme === 'dark') ? 'dark' : 'light';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= e($theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> — <?= e($app_name) ?></title>
  <link rel="icon" href="<?= base_url($favicon) ?>">
  <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
  <meta name="theme-color" content="#344E41">
  <link rel="apple-touch-icon" href="<?= base_url($favicon) ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <style>
    body { background-color: var(--btk-blue-bg); min-height: 100vh; display: flex; flex-direction: column; }
    .kindai-nav { background: var(--btk-surface, #fff); border-bottom: 1px solid var(--btk-border, #E2E8F0); }
    .kindai-hero {
      background: linear-gradient(135deg, #344E41 0%, #31577D 100%);
      color: #fff;
      border-radius: 1.25rem;
      padding: 2.25rem 2rem;
    }
    .kindai-pillar-card {
      border: 1px solid var(--btk-border, #E2E8F0);
      border-radius: 1rem;
      background: var(--btk-surface, #fff);
      transition: transform .2s ease, box-shadow .2s ease;
    }
    .kindai-pillar-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(49,87,125,.10); }
    [data-bs-theme="dark"] .kindai-nav { background: #1A232D; border-color: #2B3948; }
    [data-bs-theme="dark"] .kindai-pillar-card { background: #1A232D; border-color: #2B3948; color: #E2E8F0; }
    [data-bs-theme="dark"] .kindai-nav .nav-link { color: #CBD5E1; }
    [data-bs-theme="dark"] .kindai-nav .nav-link.active { font-weight: 700; color: #93C5FD !important; }
    [data-bs-theme="dark"] .kindai-hero .btn-light,
    [data-bs-theme="dark"] .btn-light { background: #FFFFFF !important; color: #1E293B !important; border-color: #E2E8F0 !important; }
    [data-bs-theme="dark"] .btn-light *,
    [data-bs-theme="dark"] .btn-light .text-dark { color: #1E293B !important; }
    .kindai-hero .btn-outline-light:hover,
    .kindai-hero .btn-outline-light:focus,
    [data-bs-theme="dark"] .btn-outline-light:hover,
    [data-bs-theme="dark"] .btn-outline-light:focus { background: #FFFFFF !important; color: #1E293B !important; border-color: #FFFFFF !important; }
    .kindai-hero .btn-outline-light:hover *,
    [data-bs-theme="dark"] .btn-outline-light:hover * { color: #1E293B !important; }
    [data-bs-theme="dark"] #btkThemeToggle { color: #F8FAFC !important; border-color: #475569 !important; background: #202B38 !important; }
    [data-bs-theme="dark"] .btn-outline-secondary { color: #E2E8F0; border-color: #475569; }
    [data-bs-theme="dark"] .btn-outline-secondary:hover { background: #2B3948; color: #FFFFFF; }
    .kindai-nav .nav-link.active { font-weight: 700; color: var(--btk-soft-blue) !important; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg kindai-nav sticky-top">
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= site_url('kindai') ?>">
      <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">KINDAI 2.0</span>
      <span class="small text-muted d-none d-sm-inline">× <?= e($app_name) ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#kindaiNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="kindaiNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link <?= $active_tab === 'hub' ? 'active' : '' ?>" href="<?= site_url('kindai') ?>">Beranda KINDAI</a></li>
        <li class="nav-item"><a class="nav-link <?= $active_tab === 'belajar' ? 'active' : '' ?>" href="<?= site_url('kindai/belajar') ?>">Belajar</a></li>
        <li class="nav-item"><a class="nav-link <?= $active_tab === 'mangarti' ? 'active' : '' ?>" href="<?= site_url('kindai/mangarti') ?>">Mangarti</a></li>
        <li class="nav-item"><a class="nav-link <?= $active_tab === 'bubuhan' ? 'active' : '' ?>" href="<?= site_url('kindai/bubuhan') ?>">Bubuhan</a></li>
        <li class="nav-item"><a class="nav-link <?= $active_tab === 'bapadah' ? 'active' : '' ?>" href="<?= site_url('kindai/bapadah') ?>">Bapadah</a></li>
        <li class="nav-item"><a class="nav-link <?= $active_tab === 'bapandir' ? 'active' : '' ?>" href="<?= site_url('kindai/bapandir') ?>">Bapandir</a></li>
        <li class="nav-item"><a class="nav-link <?= $active_tab === 'badamai' ? 'active' : '' ?>" href="<?= site_url('kindai/badamai') ?>">Badamai</a></li>
        <li class="nav-item"><a class="nav-link <?= $active_tab === 'permainan' ? 'active' : '' ?>" href="<?= site_url('kindai/permainan') ?>"><i class="bi bi-controller me-1"></i>Permainan SAHABAT</a></li>
        <li class="nav-item ms-lg-2"><button id="btkThemeToggle" type="button" class="btn btn-outline-secondary btn-sm" title="Mode gelap/terang"><i id="btkThemeIcon" class="bi bi-moon-stars-fill"></i></button></li>
        <li class="nav-item ms-lg-1"><a class="btn btn-sm btn-outline-primary" href="<?= site_url() ?>"><i class="bi bi-arrow-left me-1"></i>Ke <?= e($app_name) ?></a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container-fluid px-3 px-md-4 px-xl-5 py-4 flex-grow-1">
  <?php $this->load->view($kindai_content); ?>
</main>

<footer class="border-top py-3 mt-auto bg-body-tertiary">
  <div class="container-fluid px-3 px-md-4 px-xl-5 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
    <span><strong>KINDAI 2.0</strong> — Hasil Penelitian LKTIR SMAN 1 Martapura (Juara 2 Bidang IPS Se-Kalimantan Selatan 2026)</span>
    <span>Terintegrasi dengan Ekosistem <?= e($app_name) ?></span>
  </div>
</footer>

<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/batakun-core.js') ?>"></script>
</body>
</html>
