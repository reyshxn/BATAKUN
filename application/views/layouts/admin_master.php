<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id" data-bs-theme="<?= e($branding->default_theme) ?>" data-lte-color-mode="off">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="btk-csrf-name" content="<?= e($this->security->get_csrf_token_name()) ?>">
  <meta name="btk-csrf-hash" content="<?= e($this->security->get_csrf_hash()) ?>">
  <title><?= e(isset($page_title) ? $page_title . ' — ' . $branding->app_name : $branding->app_name) ?></title>
  <?php if (!empty($branding->favicon_path)): ?>
    <link rel="icon" href="<?= base_url($branding->favicon_path) ?>">
  <?php endif; ?>
  <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
  <meta name="theme-color" content="#344E41">
  <link rel="apple-touch-icon" href="<?= base_url(!empty($branding->favicon_path) ? $branding->favicon_path : 'uploads/branding/79edf9af93e10e14caa0ded620fe74d2.ico') ?>">

  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css?v=' . @filemtime(FCPATH . 'assets/css/batakun.css')) ?>">

  <script>
    (function () {
      try {
        var t = localStorage.getItem('btk-theme');
        if (t === 'dark' || t === 'light') {
          document.documentElement.setAttribute('data-bs-theme', t);
        }
      } catch (e) {}
    })();
  </script>
</head>
<body class="layout-fixed layout-footer-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
  <!-- Navbar -->
  <nav class="app-header navbar navbar-expand btk-navbar sticky-top">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
            <i class="bi bi-list fs-5"></i>
          </a>
        </li>
        <li class="nav-item d-none d-md-flex align-items-center ms-2">
          <span class="badge rounded-pill btk-bg-sage-soft px-3 py-2 fw-normal">
            <i class="bi bi-stars me-1"></i> <?= e($branding->tagline) ?>
          </span>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto align-items-center gap-2">
        <!-- Theme Toggle -->
        <li class="nav-item">
          <button type="button" id="btkThemeToggle" class="btn btn-sm btn-outline-secondary rounded-circle" title="Ubah Tema Terang/Gelap">
            <i id="btkThemeIcon" class="bi bi-moon-stars-fill"></i>
          </button>
        </li>

        <!-- Notifications -->
        <li class="nav-item dropdown">
          <a class="nav-link position-relative" data-bs-toggle="dropdown" href="#">
            <i class="bi bi-bell fs-5"></i>
            <?php if (!empty($unread_notifications)): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= count($unread_notifications) ?>
              </span>
            <?php endif; ?>
          </a>
          <div class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 300px;">
            <span class="dropdown-header fw-semibold">Notifikasi Terbaru</span>
            <div class="dropdown-divider"></div>
            <?php if (empty($unread_notifications)): ?>
              <div class="px-3 py-3 text-center text-muted small">Belum ada notifikasi baru.</div>
            <?php else: ?>
              <?php foreach ($unread_notifications as $notif): ?>
                <a href="<?= $notif->link_url ? e($notif->link_url) : '#' ?>" class="dropdown-item py-2">
                  <div class="fw-semibold small"><?= e($notif->title) ?></div>
                  <div class="text-muted small text-truncate"><?= e($notif->message) ?></div>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </li>

        <!-- User Dropdown -->
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
            <span class="rounded-circle d-inline-flex align-items-center justify-content-center btk-bg-blue-soft fw-bold" style="width:32px;height:32px;">
              <?= e(strtoupper(substr($current_user['name'], 0, 1))) ?>
            </span>
            <span class="d-none d-md-inline fw-medium"><?= e($current_user['name']) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li class="px-3 py-2 border-bottom">
              <div class="fw-semibold"><?= e($current_user['name']) ?></div>
              <div class="small text-muted"><?= e(implode(', ', $current_user['role_names'])) ?></div>
            </li>
            <li><a class="dropdown-item py-2" href="<?= site_url('users/profile') ?>"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
            <?php if (btk_can('settings.manage')): ?>
              <li><a class="dropdown-item py-2" href="<?= site_url('settings') ?>"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger py-2" href="<?= site_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside class="app-sidebar btk-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="<?= site_url('dashboard') ?>" class="brand-link text-decoration-none d-flex align-items-center gap-2">
        <?php if (!empty($branding->logo_path)): ?>
          <img src="<?= base_url($branding->logo_path) ?>" alt="Logo" style="max-height:32px;border-radius:6px;">
        <?php else: ?>
          <span class="rounded-3 d-inline-flex align-items-center justify-content-center bg-white text-dark fw-bold" style="width:32px;height:32px;">B</span>
        <?php endif; ?>
        <span class="brand-text fw-bold text-white tracking-wide"><?= e($branding->app_name) ?></span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
          <?php if (btk_can('dashboard.view')): ?>
            <li class="nav-item">
              <a href="<?= site_url('dashboard') ?>" class="nav-link <?= btk_is_active_menu('dashboard') ?>">
                <i class="nav-icon bi bi-speedometer2"></i>
                <p>Dashboard</p>
              </a>
            </li>
          <?php endif; ?>

          <li class="nav-header">LAYANAN & DATA</li>
          <?php if (btk_can('forms.view')): ?>
            <li class="nav-item">
              <a href="<?= site_url('forms') ?>" class="nav-link <?= btk_is_active_menu('forms') ?>">
                <i class="nav-icon bi bi-ui-checks-grid"></i>
                <p>Formulir</p>
              </a>
            </li>
          <?php endif; ?>
          <?php if (btk_can('responses.view')): ?>
            <li class="nav-item">
              <a href="<?= site_url('responses') ?>" class="nav-link <?= btk_is_active_menu('responses') ?>">
                <i class="nav-icon bi bi-inbox"></i>
                <p>Respons</p>
              </a>
            </li>
          <?php endif; ?>
          <?php if (btk_can('surveys.view')): ?>
            <li class="nav-item">
              <a href="<?= site_url('surveys') ?>" class="nav-link <?= btk_is_active_menu('surveys') ?>">
                <i class="nav-icon bi bi-bar-chart-line"></i>
                <p>Survei</p>
              </a>
            </li>
          <?php endif; ?>
          <?php if (btk_can('quizzes.view') && btk_cbt_enabled()): ?>
            <li class="nav-item">
              <a href="<?= site_url('quizzes') ?>" class="nav-link <?= btk_is_active_menu('quizzes') ?>">
                <i class="nav-icon bi bi-mortarboard"></i>
                <p>Kuis &amp; Ujian</p>
              </a>
            </li>
          <?php endif; ?>
          <?php if (btk_can('complaints.view')): ?>
            <li class="nav-item">
              <a href="<?= site_url('complaints') ?>" class="nav-link <?= btk_is_active_menu('complaints') ?>">
                <i class="nav-icon bi bi-megaphone"></i>
                <p>Pengaduan <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size:.6rem;">BAPADAH</span></p>
              </a>
            </li>
          <?php endif; ?>
          <?php if (btk_can('reports.view')): ?>
            <li class="nav-item">
              <a href="<?= site_url('reports') ?>" class="nav-link <?= btk_is_active_menu('reports') ?>">
                <i class="nav-icon bi bi-file-earmark-text"></i>
                <p>Laporan <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size:.6rem;">BAPADAH</span></p>
              </a>
            </li>
          <?php endif; ?>
          <?php if (btk_kindai_enabled() && !btk_has_role('student')): ?>
            <li class="nav-header">KINDAI 2.0 (ANTI-PERUNDUNGAN)</li>
            <li class="nav-item">
              <a href="<?= site_url('kindai') ?>" target="_blank" class="nav-link">
                <i class="nav-icon bi bi-shield-check"></i>
                <p>Hub KINDAI 2.0</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= site_url('kindai/permainan') ?>" target="_blank" class="nav-link">
                <i class="nav-icon bi bi-controller"></i>
                <p>Permainan SAHABAT</p>
              </a>
            </li>
          <?php endif; ?>

          <?php if (btk_can('users.view') || btk_can('logs.view') || btk_can('settings.manage') || btk_can('branding.manage')): ?>
            <li class="nav-header">ADMINISTRASI</li>
            <?php if (btk_can('users.view')): ?>
              <li class="nav-item">
                <a href="<?= site_url('users') ?>" class="nav-link <?= btk_is_active_menu('users') ?>">
                  <i class="nav-icon bi bi-people"></i>
                  <p>Pengguna &amp; Role</p>
                </a>
              </li>
              <?php if (btk_can('users.manage')): ?>
              <li class="nav-item">
                <a href="<?= site_url('users/pending') ?>" class="nav-link <?= btk_is_active_menu('users/pending') ?>">
                  <i class="nav-icon bi bi-person-check"></i>
                  <p>Persetujuan Pendaftaran</p>
                </a>
              </li>
              <?php endif; ?>
              <?php if (btk_cbt_enabled()): ?>
              <li class="nav-item">
                <a href="<?= site_url('academic/rombels') ?>" class="nav-link <?= btk_is_active_menu('academic/rombels') ?>">
                  <i class="nav-icon bi bi-diagram-3"></i>
                  <p>Data Rombel</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= site_url('academic/subjects') ?>" class="nav-link <?= btk_is_active_menu('academic/subjects') ?>">
                  <i class="nav-icon bi bi-book"></i>
                  <p>Mata Pelajaran</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= site_url('academic/students') ?>" class="nav-link <?= btk_is_active_menu('academic/students') ?>">
                  <i class="nav-icon bi bi-mortarboard"></i>
                  <p>Data Siswa</p>
                </a>
              </li>
              <?php endif; ?>
            <?php endif; ?>
            <?php if (btk_can('logs.view')): ?>
              <li class="nav-item">
                <a href="<?= site_url('logs') ?>" class="nav-link <?= btk_is_active_menu('logs') ?>">
                  <i class="nav-icon bi bi-journal-text"></i>
                  <p>Activity &amp; Visitor Log</p>
                </a>
              </li>
            <?php endif; ?>
            <?php if (btk_can('settings.manage')): ?>
              <li class="nav-item">
                <a href="<?= site_url('settings') ?>" class="nav-link <?= btk_is_active_menu('settings') ?>">
                  <i class="nav-icon bi bi-sliders"></i>
                  <p>Pengaturan</p>
                </a>
              </li>
            <?php endif; ?>
            <?php if (btk_can('branding.manage')): ?>
              <li class="nav-item">
                <a href="<?= site_url('branding') ?>" class="nav-link <?= btk_is_active_menu('branding') ?>">
                  <i class="nav-icon bi bi-palette"></i>
                  <p>Branding &amp; Identitas</p>
                </a>
              </li>
            <?php endif; ?>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="app-main">
    <div class="app-content-header py-3">
      <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <h4 class="mb-0 fw-bold"><?= e(isset($page_title) ? $page_title : 'Dashboard') ?></h4>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
              <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none">Beranda</a></li>
              <li class="breadcrumb-item active"><?= e(isset($page_title) ? $page_title : '') ?></li>
            </ol>
          </nav>
        </div>
      </div>
    </div>

    <div class="app-content pb-4">
      <div class="container-fluid">
        <?php if ($this->session->flashdata('success')): ?>
          <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= e($this->session->flashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
          <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?= e($this->session->flashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <?php $this->load->view($content_view); ?>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="app-footer small text-muted d-flex flex-wrap flex-lg-nowrap justify-content-between align-items-center gap-2">
    <div class="text-truncate"><?= e($branding->footer_text) ?> &bull; <?= e($branding->copyright_text) ?></div>
    <div class="d-flex align-items-center gap-2 flex-shrink-0">
      <?php $this->load->view('partials/footer_netinfo'); ?>
      <span class="d-none d-xl-inline text-nowrap">v<?= e($branding->app_version) ?></span>
    </div>
  </footer>
</div>

<!-- Toast Container -->
<div id="btkToastContainer" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;"></div>

<!-- Confirm Modal -->
<div class="modal fade" id="btkConfirmModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Konfirmasi Aksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="btkConfirmMessage">Apakah Anda yakin ingin melanjutkan?</div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-btk-primary" id="btkConfirmBtn">Ya, Lanjutkan</button>
      </div>
    </div>
  </div>
</div>

<!-- Local Scripts (100% bebas CDN) -->
<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/chartjs/chart.umd.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/btk-qrcode.js?v=' . @filemtime(FCPATH . 'assets/js/btk-qrcode.js')) ?>"></script>
<script src="<?= base_url('assets/js/batakun-core.js?v=' . @filemtime(FCPATH . 'assets/js/batakun-core.js')) ?>"></script>
<script src="<?= base_url('application/third_party/summernote/summernote-bs5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/btk-summernote.js') ?>"></script>
</body>
</html>
