<?php defined('BASEPATH') OR exit('No direct script access allowed');
$app_name = isset($branding->app_name) && $branding->app_name ? $branding->app_name : 'BATAKUN';
$tagline = isset($branding->tagline) && $branding->tagline ? $branding->tagline : 'Satu Platform, Beragam Kebutuhan.';
$desc = isset($branding->description) && $branding->description ? $branding->description : 'Platform digital terpadu untuk membuat formulir, mengumpulkan data, melakukan survei, menyelenggarakan kuis, mengelola laporan, dan menangani pengaduan.';
$logo = isset($branding->logo_path) && $branding->logo_path ? $branding->logo_path : (isset($branding->logo) && $branding->logo ? $branding->logo : '');
$hero = isset($branding->hero_image_path) && $branding->hero_image_path ? $branding->hero_image_path : '';
$favicon = isset($branding->favicon_path) && $branding->favicon_path ? $branding->favicon_path : (isset($branding->favicon) && $branding->favicon ? $branding->favicon : 'assets/img/favicon.png');
$year = date('Y');
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= e(isset($branding->default_theme) && $branding->default_theme === 'dark' ? 'dark' : 'light') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($app_name) ?> — <?= e($tagline) ?></title>
  <meta name="description" content="<?= e($desc) ?>">
  <link rel="icon" href="<?= base_url($favicon) ?>">
  <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
  <meta name="theme-color" content="#344E41">
  <link rel="apple-touch-icon" href="<?= base_url($favicon) ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css?v=' . @filemtime(FCPATH . 'assets/css/batakun.css')) ?>">
  <style>
    :root{ --sage:#A3B18A; --deep-sage:#344E41; --soft-blue:#5885B5; --deep-blue:#31577D; --light-blue:#DCE8F2; --sage-bg:#F1F4EC; --blue-bg:#F7F9FC; --text:#263238; --muted:#718096; --border:#E2E8F0; }
    html{ scroll-behavior:smooth; }
    body{ color:var(--text); background:linear-gradient(180deg,var(--blue-bg) 0%, #fff 45%, var(--sage-bg) 100%); overflow-x:hidden; padding-bottom:64px; }
    .btk-landing-nav{ background:rgba(255,255,255,.86); backdrop-filter:blur(10px); border-bottom:1px solid var(--border); }
    .btk-hero{ padding:4.5rem 0 3.75rem; }
    .btk-hero-title{ font-weight:800; letter-spacing:-.02em; line-height:1.1; color:var(--deep-sage); }
    .btk-accent{ color:var(--soft-blue); }
    .btk-badge{ background:var(--light-blue); color:var(--deep-blue); border:1px solid var(--border); }
    .btk-card{ border:1px solid var(--border); border-radius:1.25rem; box-shadow:0 10px 30px rgba(49,87,125,.06); transition:transform .25s ease, box-shadow .25s ease; background:#fff; }
    .btk-card:hover{ transform:translateY(-4px); box-shadow:0 16px 40px rgba(49,87,125,.12); }
    .btk-icon{ width:54px;height:54px;border-radius:14px; display:inline-flex;align-items:center;justify-content:center; background:linear-gradient(135deg,var(--sage) 0%, var(--soft-blue) 100%); color:#fff; font-size:1.4rem; }
    .btn-btk-primary, .btn-btk-sage, .btn-outline-btk{ display:inline-flex; align-items:center; justify-content:center; gap:.45rem; white-space:nowrap; border-radius:.75rem; font-weight:600; transition:all .18s ease; }
    .btn-btk-primary.btn-lg, .btn-btk-sage.btn-lg, .btn-outline-btk.btn-lg{ padding:.65rem 1.3rem; font-size:.98rem; }
    .btn-btk-primary.btn-sm, .btn-btk-sage.btn-sm, .btn-outline-btk.btn-sm{ height:36px; padding:.35rem .95rem; font-size:.875rem; border-radius:.6rem; }
    .btn-btk-primary{ background:var(--deep-blue); border-color:var(--deep-blue); color:#FFFFFF !important; }
    .btn-btk-primary:hover{ background:var(--soft-blue); border-color:var(--soft-blue); color:#FFFFFF !important; transform:translateY(-1px); }
    .btn-btk-sage{ background:var(--deep-sage); border-color:var(--deep-sage); color:#FFFFFF !important; }
    .btn-btk-sage:hover{ background:#446655; border-color:#446655; color:#FFFFFF !important; transform:translateY(-1px); }
    .btn-outline-btk{ border:1px solid var(--border); color:var(--deep-blue); background:#fff; }
    .btn-outline-btk:hover{ border-color:var(--soft-blue); background:var(--light-blue); color:var(--deep-blue); transform:translateY(-1px); }
    .btk-shortcut-panel{ background:rgba(255,255,255,.78); backdrop-filter:blur(8px); border:1px solid var(--border); border-radius:1rem; padding:.85rem 1rem; margin-top:1.15rem; box-shadow:0 6px 20px rgba(49,87,125,.04); }
    .btk-shortcut-row{ display:flex; align-items:flex-start; gap:.75rem; }
    .btk-shortcut-row + .btk-shortcut-row{ margin-top:.65rem; padding-top:.65rem; border-top:1px dashed var(--border); }
    .btk-shortcut-label{ flex:0 0 96px; font-size:.73rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); padding-top:.42rem; }
    .btk-shortcut-items{ display:flex; flex-wrap:wrap; gap:.45rem; flex:1; }
    .btk-shortcut-items .btn-outline-btk.btn-sm{ height:32px; padding:.25rem .75rem; font-size:.82rem; border-radius:.55rem; }
    @media (max-width:576px){
      .btk-shortcut-row{ flex-direction:column; gap:.4rem; }
      .btk-shortcut-label{ flex:none; padding-top:0; }
    }
    .btk-section{ padding:3.75rem 0; }
    .btk-footer{ position:fixed; left:0; right:0; bottom:0; z-index:1020; border-top:1px solid var(--border); color:var(--muted); padding:.85rem 0; background:rgba(255,255,255,.92); backdrop-filter:blur(10px); }
    .btk-hero-img{ background:linear-gradient(135deg, rgba(163,177,138,.18), rgba(88,133,181,.18)); border:1px solid var(--border); border-radius:1.5rem; padding:2rem; }
    /* Hero image (diatur dari Pengaturan > Branding) */
    .btk-hero--image{ position:relative; background-size:cover; background-position:center; background-repeat:no-repeat; }
    .btk-hero--image::before{ content:""; position:absolute; inset:0; background:linear-gradient(90deg, rgba(247,249,252,.95) 0%, rgba(247,249,252,.75) 55%, rgba(247,249,252,.35) 100%); }
    .btk-hero--image > .container,
    .btk-hero--image > .container-fluid{ position:relative; z-index:1; }
    /* Scroll reveal animation */
    .btk-reveal{ opacity:0; transform:translateY(26px); transition:opacity .65s cubic-bezier(.22,1,.36,1), transform .65s cubic-bezier(.22,1,.36,1); will-change:opacity,transform; }
    .btk-reveal.is-visible{ opacity:1; transform:translateY(0); }
    .btk-reveal-delay-1{ transition-delay:.08s; }
    .btk-reveal-delay-2{ transition-delay:.16s; }
    .btk-reveal-delay-3{ transition-delay:.24s; }
    @media (prefers-reduced-motion: reduce){
      .btk-reveal{ opacity:1; transform:none; transition:none; }
    }
    /* Logo aplikasi — jelas di navbar & hero */
    .btk-navbar-logo{ height:46px; width:auto; max-width:180px; object-fit:contain; background:#fff; border:1px solid var(--border); border-radius:.7rem; padding:3px 7px; }
    .btk-brand-mark{ width:46px; height:46px; border-radius:.75rem; display:inline-flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#344E41,#5885B5); color:#fff!important; font-weight:800; font-size:1.45rem; line-height:1; }
    .btk-brand-name{ font-size:1.2rem; letter-spacing:-.01em; }
    .btk-hero-logo{ display:inline-flex; align-items:center; }
    .btk-hero-logo img{ max-height:96px; max-width:300px; width:auto; object-fit:contain; background:#fff; border:1px solid var(--border); border-radius:1rem; padding:.5rem 1rem; box-shadow:0 10px 30px rgba(49,87,125,.12); }
    .btk-hero-mark{ width:84px; height:84px; border-radius:1.25rem; display:inline-flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#344E41,#5885B5); color:#fff; font-weight:800; font-size:2.1rem; line-height:1; box-shadow:0 10px 30px rgba(49,87,125,.18); }
    [data-bs-theme="dark"] .btk-navbar-logo,
    [data-bs-theme="dark"] .btk-hero-logo img{ background:#F8FAFC; border-color:#2B3948; }
    /* Dark mode (rapi & kontras tinggi) */
    [data-bs-theme="dark"] { color:#E2E8F0; }
    [data-bs-theme="dark"] body { color:#E2E8F0 !important; background:#0F172A !important; }
    [data-bs-theme="dark"] .btk-landing-nav { background:rgba(15,23,42,.95) !important; border-color:#2B3948 !important; }
    [data-bs-theme="dark"] .navbar-brand span { color:#F8FAFC !important; }
    [data-bs-theme="dark"] .nav-link { color:#CBD5E1 !important; }
    [data-bs-theme="dark"] .nav-link.active { color:#F8FAFC !important; }
    [data-bs-theme="dark"] .navbar-toggler { border-color:#2B3948; }
    [data-bs-theme="dark"] .navbar-toggler-icon { filter:invert(1); }
    [data-bs-theme="dark"] h1, [data-bs-theme="dark"] h2, [data-bs-theme="dark"] h3, [data-bs-theme="dark"] h4, [data-bs-theme="dark"] h5, [data-bs-theme="dark"] h6,
    [data-bs-theme="dark"] .fw-bold, [data-bs-theme="dark"] .fw-semibold { color:#F8FAFC !important; }
    [data-bs-theme="dark"] .btk-hero-title { color:#F8FAFC !important; }
    [data-bs-theme="dark"] .btk-accent { color:#93C5FD !important; }
    [data-bs-theme="dark"] .text-muted, [data-bs-theme="dark"] .small.text-muted, [data-bs-theme="dark"] .form-text { color:#CBD5E1 !important; }
    [data-bs-theme="dark"] .btk-card { background:#1A232D !important; color:#E2E8F0 !important; border-color:#2B3948 !important; }
    [data-bs-theme="dark"] .btk-card .text-muted { color:#CBD5E1 !important; }
    [data-bs-theme="dark"] .btk-badge, [data-bs-theme="dark"] .badge.btk-badge { background:#1E2E3E !important; color:#93C5FD !important; border-color:#2B3948 !important; }
    [data-bs-theme="dark"] .btn-outline-btk { background:#1A232D !important; color:#FFFFFF !important; border-color:#475569 !important; }
    [data-bs-theme="dark"] .btn-outline-btk:hover { background:#2B3948 !important; color:#FFFFFF !important; }
    [data-bs-theme="dark"] .btk-shortcut-panel { background:rgba(26,35,45,.82) !important; border-color:#2B3948 !important; }
    [data-bs-theme="dark"] .btk-shortcut-row + .btk-shortcut-row { border-top-color:#2B3948 !important; }
    [data-bs-theme="dark"] .btk-shortcut-label { color:#94A3B8 !important; }
    [data-bs-theme="dark"] .btn-btk-primary,
    [data-bs-theme="dark"] .btn-btk-sage { color:#FFFFFF !important; }
    [data-bs-theme="dark"] .btk-hero-img { border-color:#2B3948; }
    [data-bs-theme="dark"] .btk-footer { background:rgba(26,35,45,.94) !important; border-color:#2B3948 !important; color:#CBD5E1 !important; }
    [data-bs-theme="dark"] .btk-footer span { color:#CBD5E1 !important; }
    [data-bs-theme="dark"] a { color:#93C5FD; }
    [data-bs-theme="dark"] .table { color:#E2E8F0 !important; }
    [data-bs-theme="dark"] .table th, [data-bs-theme="dark"] .table td { color:#E2E8F0 !important; border-color:#2B3948 !important; }
    [data-bs-theme="dark"] .btk-section { background:#0F172A !important; }
    [data-bs-theme="dark"] #filosofi.btk-section, [data-bs-theme="dark"] #bapadah.btk-section { background:#111C2A !important; }
    [data-bs-theme="dark"] #modul.btk-section, [data-bs-theme="dark"] #batakun-bapadah.btk-section { background:#0B1320 !important; }
    [data-bs-theme="dark"] .btk-section p, [data-bs-theme="dark"] .btk-section li,
    [data-bs-theme="dark"] .btk-section span:not(.badge):not(.btk-icon) { color:#CBD5E1 !important; }
    [data-bs-theme="dark"] .btk-section strong, [data-bs-theme="dark"] .btk-section em { color:#E2E8F0 !important; }
    [data-bs-theme="dark"] .btk-section [style*="color:var(--deep-blue)"],
    [data-bs-theme="dark"] .btk-section [style*="color:var(--deep-sage)"],
    [data-bs-theme="dark"] .btk-section [style*="color:var(--muted)"] { color:#CBD5E1 !important; }
    [data-bs-theme="dark"] .btk-hero--image::before { background:linear-gradient(90deg, rgba(15,23,42,.95) 0%, rgba(15,23,42,.72) 60%, rgba(15,23,42,.35) 100%); }
    [data-bs-theme="dark"] .btk-icon { color:#fff !important; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg btk-landing-nav sticky-top">
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= site_url() ?>">
      <?php if ($logo): ?>
        <img src="<?= base_url($logo) ?>" alt="Logo <?= e($app_name) ?>" class="btk-navbar-logo">
      <?php else: ?>
        <span class="btk-brand-mark" aria-hidden="true"><?= e(strtoupper(substr($app_name, 0, 1))) ?></span>
      <?php endif; ?>
      <span class="btk-brand-name" style="color:var(--deep-sage)"><?= e($app_name) ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="landingNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
        <li class="nav-item"><a class="nav-link" href="#filosofi">Filosofi</a></li>
        <li class="nav-item"><a class="nav-link" href="#bapadah">Bapadah</a></li>
        <?php if (btk_kindai_enabled()): ?>
        <li class="nav-item"><a class="nav-link" href="#kindai">KINDAI</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
        <li class="nav-item"><a class="nav-link" href="#modul">Modul</a></li>
        <?php if (btk_landing_shortcut('forms')): ?>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('form-publik') ?>">Form Publik</a></li>
        <?php endif; ?>
        <?php if (btk_landing_shortcut('bapadah')): ?>
        <li class="nav-item"><a class="nav-link fw-semibold" href="<?= site_url('pengaduan') ?>">BAPADAH</a></li>
        <?php endif; ?>
        <?php if (btk_cbt_enabled() && btk_landing_shortcut('cbt')): ?>
        <li class="nav-item"><a class="nav-link fw-semibold" href="<?= site_url('quiz') ?>">CBT</a></li>
        <?php endif; ?>
        <li class="nav-item"><button id="btkThemeToggle" type="button" class="btn btn-outline-btk btn-sm" title="Mode gelap/terang" aria-label="Mode gelap/terang"><i id="btkThemeIcon" class="bi bi-moon-stars-fill"></i></button></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-btk-sage btn-sm" href="<?= site_url('register') ?>">Daftar</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-outline-btk btn-sm" href="<?= site_url('login') ?>">Masuk</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="btk-hero <?= $hero ? 'btk-hero--image' : '' ?>"<?= $hero ? ' style="background-image:url(\'' . base_url($hero) . '\')"' : '' ?>>
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <div class="btk-hero-logo mb-4">
          <?php if ($logo): ?>
            <img src="<?= base_url($logo) ?>" alt="Logo <?= e($app_name) ?>">
          <?php else: ?>
            <span class="btk-hero-mark" aria-hidden="true"><?= e(strtoupper(substr($app_name, 0, 1))) ?></span>
          <?php endif; ?>
        </div>
        <h1 class="btk-hero-title display-4 mb-3"><?= e($app_name) ?><br><span class="btk-accent"><?= e($tagline) ?></span></h1>
        <p class="lead text-muted mb-4" style="color:var(--muted)"><?= e($desc) ?></p>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-btk-primary btn-lg" href="<?= site_url('login') ?>"><i class="bi bi-box-arrow-in-right"></i> Masuk ke Platform</a>
          <a class="btn btn-btk-sage btn-lg" href="<?= site_url('register') ?>"><i class="bi bi-person-plus"></i> Daftar Akun</a>
        </div>
        <?php
          $has_main_shortcuts = btk_landing_shortcut('bapadah') || (btk_cbt_enabled() && btk_landing_shortcut('cbt')) || btk_landing_shortcut('track') || btk_landing_shortcut('forms');
          $has_kindai_shortcuts = btk_kindai_enabled();
        ?>
        <?php if ($has_main_shortcuts || $has_kindai_shortcuts): ?>
        <div class="btk-shortcut-panel">
          <?php if ($has_main_shortcuts): ?>
          <div class="btk-shortcut-row">
            <span class="btk-shortcut-label">Akses Cepat</span>
            <div class="btk-shortcut-items">
              <?php if (btk_landing_shortcut('bapadah')): ?>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('pengaduan') ?>" title="Ajukan Pengaduan melalui BAPADAH"><i class="bi bi-megaphone"></i> BAPADAH</a>
              <?php endif; ?>
              <?php if (btk_cbt_enabled() && btk_landing_shortcut('cbt')): ?>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('quiz') ?>" title="Masuk ke Portal Ujian / CBT"><i class="bi bi-mortarboard"></i> Portal CBT</a>
              <?php endif; ?>
              <?php if (btk_landing_shortcut('track')): ?>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('track') ?>"><i class="bi bi-search"></i> Lacak Tiket</a>
              <?php endif; ?>
              <?php if (btk_landing_shortcut('forms')): ?>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('form-publik') ?>"><i class="bi bi-ui-checks-grid"></i> Form Publik</a>
              <?php endif; ?>
            </div>
          </div>
          <?php endif; ?>
          <?php if ($has_kindai_shortcuts): ?>
          <div class="btk-shortcut-row">
            <span class="btk-shortcut-label">KINDAI 2.0</span>
            <div class="btk-shortcut-items">
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('kindai/belajar') ?>"><i class="bi bi-journal-bookmark"></i> Belajar</a>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('kindai/mangarti') ?>"><i class="bi bi-book"></i> Mangarti</a>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('kindai/bubuhan') ?>"><i class="bi bi-people"></i> Bubuhan</a>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('kindai/bapadah') ?>"><i class="bi bi-shield-exclamation"></i> Bapadah</a>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('kindai/bapandir') ?>"><i class="bi bi-chat-heart"></i> Bapandir</a>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('kindai/badamai') ?>"><i class="bi bi-peace"></i> Badamai</a>
              <a class="btn btn-outline-btk btn-sm" href="<?= site_url('kindai/permainan') ?>"><i class="bi bi-controller"></i> SAHABAT</a>
            </div>
          </div>
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="d-flex flex-wrap gap-3 mt-4 small text-muted">
          <span><i class="bi bi-shield-check me-1"></i>RBAC &amp; CSRF</span>
          <span><i class="bi bi-grid me-1"></i>27 tipe pertanyaan</span>
          <span><i class="bi bi-phone me-1"></i>Responsif</span>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="btk-hero-img">
          <div class="row g-3">
            <div class="col-6"><div class="btk-card p-3"><div class="btk-icon mb-2"><i class="bi bi-ui-checks"></i></div><div class="fw-semibold small">Form Builder</div><div class="text-muted" style="font-size:.8rem">Drag &amp; drop, 27 tipe</div></div></div>
            <div class="col-6"><div class="btk-card p-3"><div class="btk-icon mb-2"><i class="bi bi-graph-up"></i></div><div class="fw-semibold small">Survei</div><div class="text-muted" style="font-size:.8rem">Analitik &amp; NPS</div></div></div>
            <?php if (btk_cbt_enabled()): ?>
            <div class="col-6"><div class="btk-card p-3"><div class="btk-icon mb-2"><i class="bi bi-trophy"></i></div><div class="fw-semibold small">Kuis &amp; Ujian</div><div class="text-muted" style="font-size:.8rem">Timer &amp; sertifikat</div></div></div>
            <?php endif; ?>
            <div class="col-6"><div class="btk-card p-3"><div class="btk-icon mb-2"><i class="bi bi-life-preserver"></i></div><div class="fw-semibold small">Pengaduan</div><div class="text-muted" style="font-size:.8rem">SLA &amp; tracking</div></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<section id="fitur" class="btk-section">
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <div class="text-center mb-5 btk-reveal">
      <h2 class="fw-bold" style="color:var(--deep-sage)">Satu platform untuk semua kebutuhan data</h2>
      <p class="text-muted">Modern, aman, dan siap dipakai tim nyata.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4 btk-reveal btk-reveal-delay-1"><div class="btk-card p-4 h-100"><div class="btk-icon mb-3"><i class="bi bi-kanban"></i></div><h5 class="fw-bold">Form Builder universal</h5><p class="text-muted small mb-0">Buat, edit, duplikasi, drag &amp; drop, bagian, conditional logic, preview, publish, tema, tautan kustom.</p></div></div>
      <div class="col-md-4 btk-reveal btk-reveal-delay-2"><div class="btk-card p-4 h-100"><div class="btk-icon mb-3"><i class="bi bi-bar-chart"></i></div><h5 class="fw-bold">Survei &amp; analitik</h5><p class="text-muted small mb-0">Frekuensi, persen, rata-rata, median, modus, Likert, NPS, cross-tabulation, grafik, filter periode.</p></div></div>
      <?php if (btk_cbt_enabled()): ?>
      <div class="col-md-4 btk-reveal btk-reveal-delay-3"><div class="btk-card p-4 h-100"><div class="btk-icon mb-3"><i class="bi bi-trophy"></i></div><h5 class="fw-bold">Kuis &amp; ujian</h5><p class="text-muted small mb-0">Bank soal, penilaian, passing grade, timer server, autosave, pembahasan, sertifikat PDF.</p></div></div>
      <?php endif; ?>
      <div class="col-md-4 btk-reveal btk-reveal-delay-1"><div class="btk-card p-4 h-100"><div class="btk-icon mb-3"><i class="bi bi-megaphone"></i></div><h5 class="fw-bold">Pengaduan</h5><p class="text-muted small mb-0">Tiket otomatis, SLA, penugasan, timeline, tracking token, catatan internal terpisah.</p></div></div>
      <div class="col-md-4 btk-reveal btk-reveal-delay-2"><div class="btk-card p-4 h-100"><div class="btk-icon mb-3"><i class="bi bi-file-earmark-text"></i></div><h5 class="fw-bold">Laporan</h5><p class="text-muted small mb-0">Kategori, status, verifikasi, lampiran, PIC, tindak lanjut, riwayat, ekspor PDF.</p></div></div>
      <div class="col-md-4 btk-reveal btk-reveal-delay-3"><div class="btk-card p-4 h-100"><div class="btk-icon mb-3"><i class="bi bi-qr-code"></i></div><h5 class="fw-bold">QR &amp; Import/Export</h5><p class="text-muted small mb-0">QR lokal, PNG, PHPExcel, Dompdf, riwayat, template, mapping, validasi.</p></div></div>
    </div>
  </div>
</section>

<section id="filosofi" class="btk-section" style="background:var(--blue-bg)">
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <div class="btk-card p-4 p-md-5 btk-reveal">
          <div class="text-center mb-4">
            <span class="badge btk-badge px-3 py-2 mb-3"><i class="bi bi-stars me-1"></i> Filosofi Nama Aplikasi</span>
            <h2 class="fw-bold" style="color:var(--deep-sage)"><?= e($app_name) ?></h2>
            <p class="lead mb-1" style="color:var(--deep-blue)"><em>"Setiap Pertanyaan, Punya Jawaban."</em></p>
            <p class="small text-muted mb-0">Digital Form &amp; Survey Platform</p>
          </div>

          <h5 class="fw-bold" style="color:var(--deep-sage)">1. Asal-usul nama</h5>
          <p class="text-muted">Nama <strong><?= e($app_name) ?></strong> terinspirasi dari bahasa Banjar, yaitu kata <em>batakun</em> yang berarti <strong>bertanya</strong>. Kata ini dipilih karena memiliki makna sederhana tetapi mendalam. Pada dasarnya, setiap proses pengumpulan informasi selalu dimulai dari sebuah pertanyaan. Melalui pertanyaan, seseorang dapat memperoleh pengetahuan, menyampaikan pendapat, mengumpulkan aspirasi, hingga menemukan solusi.</p>
          <p class="text-muted">Dengan mengangkat kosakata lokal Banjar menjadi identitas platform digital, <?= e($app_name) ?> menjadi bentuk pengenalan dan pelestarian bahasa daerah melalui perkembangan teknologi.</p>

          <h5 class="fw-bold mt-4" style="color:var(--deep-sage)">2. Filosofi nama</h5>
          <p class="text-muted"><?= e($app_name) ?> bukan sekadar aplikasi untuk membuat formulir digital, melainkan sebuah ruang untuk menghubungkan orang melalui pertanyaan dan jawaban. Setiap formulir yang dibuat menjadi sarana komunikasi antara pembuat dan responden. Setiap jawaban yang terkumpul menjadi informasi yang dapat dimanfaatkan untuk memahami kebutuhan, mengambil keputusan, dan menciptakan perubahan yang lebih baik.</p>
          <p class="text-muted">Nama ini membawa semangat bahwa teknologi tidak harus meninggalkan identitas budaya. Justru, budaya lokal dapat menjadi inspirasi dalam menciptakan inovasi digital yang modern dan bermanfaat.</p>

          <h5 class="fw-bold mt-4" style="color:var(--deep-sage)">3. Nilai yang dibawa <?= e($app_name) ?></h5>
          <ul class="row g-2 list-unstyled small mb-4">
            <li class="col-md-6"><span class="badge btk-badge me-1">Lokalitas</span> Mengangkat bahasa Banjar sebagai identitas produk digital.</li>
            <li class="col-md-6"><span class="badge btk-badge me-1">Inovasi</span> Cara modern membuat &amp; mengelola formulir.</li>
            <li class="col-md-6"><span class="badge btk-badge me-1">Keterhubungan</span> Menghubungkan pembuat formulir dengan responden.</li>
            <li class="col-md-6"><span class="badge btk-badge me-1">Keterbukaan</span> Ruang siapa saja menyampaikan pendapat &amp; informasi.</li>
            <li class="col-md-12"><span class="badge btk-badge me-1">Kemudahan</span> Pengumpulan data lebih praktis &amp; efisien.</li>
          </ul>
        </div>
  </div>
</section>

<section id="bapadah" class="btk-section" style="background:var(--sage-bg)">
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <div class="btk-card p-4 p-md-5 btk-reveal">
          <div class="text-center mb-4">
            <span class="badge btk-badge px-3 py-2 mb-3"><i class="bi bi-megaphone me-1"></i> Sistem BAPADAH</span>
            <h2 class="fw-bold" style="color:var(--deep-sage)">BAPADAH — Suara Disampaikan, Perubahan Dihadirkan.</h2>
            <p class="small text-muted mb-0">Reporting &amp; Public Feedback · sistem pelaporan digital dalam ekosistem BATAKUN</p>
          </div>

          <?php $this->load->view('partials/bapadah_philosophy'); ?>

          <div class="text-end mt-3">
            <a href="<?= site_url('pengaduan/bapadah') ?>" class="btn btn-outline-btk btn-sm"><i class="bi bi-info-circle me-1"></i> Tentang Bapadah</a>
            <?php if (btk_landing_shortcut('bapadah')): ?>
            <a href="<?= site_url('pengaduan') ?>" class="btn btn-btk-primary btn-sm ms-1"><i class="bi bi-megaphone me-1"></i> BAPADAH</a>
            <?php endif; ?>
          </div>
        </div>
  </div>
</section>

<section id="batakun-bapadah" class="btk-section" style="background:var(--blue-bg)">
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <div class="btk-card p-4 p-md-5 btk-reveal">
      <?php $this->load->view('partials/batakun_bapadah_relationship'); ?>
    </div>
  </div>
</section>

<?php if (btk_kindai_enabled()): ?>
<section id="kindai" class="btk-section" style="background:var(--sage-bg)">
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <div class="btk-card p-4 p-md-5 btk-reveal">
      <div class="text-center mb-4">
        <span class="badge btk-badge px-3 py-2 mb-2"><i class="bi bi-shield-check me-1"></i> Model KINDAI 2.0 • SMAN 1 Martapura</span>
        <h2 class="fw-bold" style="color:var(--deep-sage)">KINDAI — Kindness Inspiring Nurturing Digital Anti-Bullying Initiative</h2>
        <p class="small text-muted mb-0">
          <strong>KINDAI</strong> merupakan hasil penelitian LKTIR (Lomba Karya Tulis Ilmiah Remaja) <strong>SMAN 1 Martapura</strong> yang memperoleh predikat <strong>Juara 2 pada Bidang IPS</strong> pada Lomba Karya Tulis Ilmiah IPA dan IPS se-Kalimantan Selatan Tahun 2026 (Kode Naskah: <code>04IPS</code>).
        </p>
      </div>

      <p class="text-muted small mb-4">
        Mengadaptasi filosofi <em>kindai</em> (lumbung padi masyarakat Banjar) sebagai simbol perlindungan, kepedulian, dan keamanan siswa, model KINDAI memadukan partisipasi siswa dan kearifan lokal Urang Banjar ke dalam lima komponen terpadu yang terbagi dalam <strong>Jalur Edukasi</strong> dan <strong>Jalur Bantuan &amp; Pelaporan (BAPADAH)</strong>, selaras dengan Permendikdasmen No. 6 Tahun 2026 dan UU No. 27 Tahun 2022.
      </p>

      <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl">
          <div class="bapadah-pillar h-100">
            <div class="fw-bold mb-1">1. KINDAI Mangarti</div>
            <div class="small text-muted mb-2">Sosialisasi &amp; edukasi pengenalan 4 bentuk perundungan (fisik, verbal, sosial, siber) serta kuis pemahaman.</div>
            <a href="<?= site_url('kindai/mangarti') ?>" class="btn btn-outline-btk btn-sm">Buka Mangarti</a>
          </div>
        </div>
        <div class="col-md-6 col-xl">
          <div class="bapadah-pillar h-100">
            <div class="fw-bold mb-1">2. KINDAI Bubuhan</div>
            <div class="small text-muted mb-2">Dukungan awal teman sebaya melalui OSIS / Duta KINDAI &amp; Permainan interaktif <strong>SAHABAT</strong>.</div>
            <a href="<?= site_url('kindai/bubuhan') ?>" class="btn btn-outline-btk btn-sm">Buka Bubuhan</a>
          </div>
        </div>
        <div class="col-md-6 col-xl">
          <div class="bapadah-pillar h-100">
            <div class="fw-bold mb-1">3. KINDAI Bapadah</div>
            <div class="small text-muted mb-2">Akses bantuan &amp; pelaporan aman dengan penelaahan risiko mendesak vs non-mendesak.</div>
            <a href="<?= site_url('kindai/bapadah') ?>" class="btn btn-btk-primary btn-sm">Buka Bapadah</a>
          </div>
        </div>
        <div class="col-md-6 col-xl">
          <div class="bapadah-pillar h-100">
            <div class="fw-bold mb-1">4. KINDAI Bapandir</div>
            <div class="small text-muted mb-2">Literasi &amp; etika digital untuk mencegah perundungan siber di grup kelas &amp; media sosial.</div>
            <a href="<?= site_url('kindai/bapandir') ?>" class="btn btn-outline-btk btn-sm">Buka Bapandir</a>
          </div>
        </div>
        <div class="col-md-6 col-xl">
          <div class="bapadah-pillar h-100">
            <div class="fw-bold mb-1">5. KINDAI Badamai</div>
            <div class="small text-muted mb-2">Penanganan kolaboratif (Wakasek, BK, Wali Kelas, Orang Tua) tanpa memaksa korban berdamai.</div>
            <a href="<?= site_url('kindai/badamai') ?>" class="btn btn-outline-btk btn-sm">Buka Badamai</a>
          </div>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-end gap-2">
        <a href="<?= site_url('kindai') ?>" class="btn btn-btk-sage btn-sm"><i class="bi bi-compass me-1"></i> Ruang Belajar KINDAI 2.0</a>
        <a href="<?= site_url('kindai/permainan') ?>" class="btn btn-btk-primary btn-sm"><i class="bi bi-controller me-1"></i> Permainan SAHABAT</a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section id="modul" class="btk-section" style="background:var(--sage-bg)">
  <div class="container-fluid px-3 px-md-4 px-xl-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 btk-reveal">
        <h2 class="fw-bold" style="color:var(--deep-sage)">Dikelola dengan keamanan &amp; kontrol</h2>
        <p class="text-muted">RBAC 7 role, permission backend, IDOR prevention, CSRF, XSS, SQL injection, rate limiting, secure session, audit log, visitor log.</p>
        <ul class="list-unstyled small text-muted">
          <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Light &amp; dark mode, Sage Green + Blue</li>
          <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Responsif, pagination, indexing, transaksi</li>
        </ul>
      </div>
      <div class="col-lg-6 btk-reveal btk-reveal-delay-1">
        <div class="btk-card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3"><span class="fw-semibold">Aksi cepat</span><span class="badge btk-badge">BATAKUN</span></div>
          <div class="d-grid gap-2">
            <a class="btn btn-btk-primary" href="<?= site_url('login') ?>"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a>
            <a class="btn btn-outline-btk" href="<?= site_url('pengaduan/bapadah') ?>"><i class="bi bi-info-circle me-1"></i> Tentang Bapadah</a>
            <a class="btn btn-outline-btk" href="<?= site_url('track') ?>"><i class="bi bi-search me-1"></i> Lacak Tiket</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="btk-footer">
  <div class="container-fluid px-3 px-md-4 px-xl-5 d-flex flex-wrap flex-md-nowrap justify-content-between align-items-center gap-2 small">
    <span class="text-truncate">&copy; <?= e($year) ?> <?= e($app_name) ?>. <?= e(isset($branding->copyright) ? $branding->copyright : '') ?></span>
    <div class="d-flex align-items-center gap-2 flex-shrink-0">
      <?php $this->load->view('partials/footer_netinfo'); ?>
      <span class="d-none d-lg-inline text-nowrap">v1.0.0</span>
    </div>
  </div>
</footer>

<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/batakun-core.js?v=' . @filemtime(FCPATH . 'assets/js/batakun-core.js')) ?>"></script>
<script>
(function () {
  var items = document.querySelectorAll('.btk-reveal');
  if (!items.length) return;
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    items.forEach(function (el) { el.classList.add('is-visible'); });
    return;
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  items.forEach(function (el) { io.observe(el); });
})();
</script>
</body>
</html>
