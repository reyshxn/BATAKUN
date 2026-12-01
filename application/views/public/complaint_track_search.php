<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> — <?= e($branding['app_name'] ?? 'BATAKUN') ?></title>
  <?php if (!empty($branding['favicon_path'])): ?><link rel="icon" href="<?= base_url($branding['favicon_path']) ?>"><?php endif; ?>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <style>
    body { background-color: var(--btk-sage-bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
    .search-card { max-width: 540px; width: 100%; background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(49,87,125,.10); padding: 44px 36px; text-align: center; }
  </style>
</head>
<body>

<div class="search-card">
  <div class="mb-3 d-flex justify-content-center">
    <?php $this->load->view('partials/bapadah_brand', array('size' => 'sm')); ?>
  </div>
  <div class="mb-3">
    <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex mb-2">
      <i class="bi bi-search fs-2"></i>
    </div>
    <h3 class="fw-bold mb-1">Lacak Status Pengaduan</h3>
    <p class="text-muted small">Masukkan Nomor Tiket resmi (contoh: <code>TKT-20261130-XXXX</code>) atau Token Rahasia Pelacakan Anda.</p>
  </div>

  <?php if ($err = $this->session->flashdata('track_error')): ?>
  <div class="alert alert-danger py-2 small mb-3">
    <i class="bi bi-exclamation-triangle me-1"></i><?= e($err) ?>
  </div>
  <?php endif; ?>

  <form method="GET" action="<?= site_url('track') ?>">
    <div class="mb-3">
      <input type="text" name="q" class="form-control form-control-lg text-center font-monospace" placeholder="TKT-YYYYMMDD-XXXX" value="<?= e($query) ?>" required autofocus>
    </div>
    <div class="d-grid mb-3">
      <button type="submit" class="btn btn-primary btn-lg">
        <i class="bi bi-search me-1"></i>Lacak Tiket Pengaduan
      </button>
    </div>
  </form>

  <div class="d-flex justify-content-between align-items-center pt-3 border-top small">
    <a href="<?= site_url('pengaduan') ?>" class="text-decoration-none">
      <i class="bi bi-plus-circle me-1"></i>Buat Pengaduan Baru
    </a>
    <a href="<?= site_url('pengaduan/bapadah') ?>" class="text-decoration-none">
      <i class="bi bi-info-circle me-1"></i>Filosofi BAPADAH
    </a>
    <a href="<?= site_url() ?>" class="text-muted text-decoration-none">
      Beranda
    </a>
  </div>
</div>

</body>
</html>
