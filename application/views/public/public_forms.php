<?php defined('BASEPATH') OR exit('No direct script access allowed');
$app_name = isset($branding->app_name) && $branding->app_name ? $branding->app_name : 'BATAKUN';
$favicon = isset($branding->favicon) && $branding->favicon ? $branding->favicon : 'assets/img/favicon.png';
$forms = isset($forms) && is_array($forms) ? $forms : array();
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Publik — <?= e($app_name) ?></title>
  <link rel="icon" href="<?= base_url($favicon) ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <style>
    :root{--sage:#A3B18A;--deep-sage:#344E41;--soft-blue:#5885B5;--deep-blue:#31577D;--light-blue:#DCE8F2;--sage-bg:#F1F4EC;--blue-bg:#F7F9FC;--text:#263238;--muted:#718096;--border:#E2E8F0;}
    body{color:var(--text);background:linear-gradient(180deg,var(--blue-bg) 0%,#fff 45%,var(--sage-bg) 100%);min-height:100vh;}
    .btk-pf-card{border:1px solid var(--border);border-radius:1.1rem;box-shadow:0 8px 24px rgba(49,87,125,.06);transition:transform .18s ease,box-shadow .18s ease;background:#fff;}
    .btk-pf-card:hover{transform:translateY(-3px);box-shadow:0 14px 34px rgba(49,87,125,.12);}
    .btk-pf-icon{width:48px;height:48px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--sage),var(--soft-blue));color:#fff;font-size:1.2rem;}
    .btn-btk-primary{background:var(--deep-blue);border-color:var(--deep-blue);color:#fff;border-radius:.7rem;font-weight:600;}
    .btn-btk-primary:hover{background:var(--soft-blue);border-color:var(--soft-blue);color:#fff;}
    .btk-pf-empty{border:1px dashed var(--border);border-radius:1.1rem;background:#fff;padding:3rem 1rem;text-align:center;color:var(--muted);}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= site_url() ?>" style="color:var(--deep-sage)"><i class="bi bi-collection me-1"></i><?= e($app_name) ?></a>
    <a class="btn btn-sm btn-outline-secondary ms-auto" href="<?= site_url() ?>"><i class="bi bi-house me-1"></i>Beranda</a>
  </div>
</nav>

<div class="container py-4 py-md-5">
  <div class="mb-4">
    <span class="badge mb-2" style="background:var(--light-blue);color:var(--deep-blue)"><i class="bi bi-globe me-1"></i>Form Publik</span>
    <h1 class="fw-bold" style="color:var(--deep-sage)">Formulir Publik</h1>
    <p class="text-muted mb-0">Daftar formulir yang dapat Anda isi tanpa perlu mengetahui tautan. Klik <strong>Isi Formulir</strong> untuk membuka.</p>
  </div>

  <?php if (empty($forms)): ?>
    <div class="btk-pf-empty">
      <i class="bi bi-inbox fs-1 d-block mb-2"></i>
      <h5 class="fw-bold">Belum ada formulir publik</h5>
      <p class="mb-0 small">Formulir yang ditampilkan di halaman ini dipilih oleh pembuatnya di Form Builder. Hubungi admin untuk menampilkan formulir.</p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($forms as $f): ?>
        <div class="col-md-6 col-lg-4">
          <div class="btk-pf-card p-4 h-100 d-flex flex-column">
            <div class="d-flex align-items-start gap-3 mb-2">
              <span class="btk-pf-icon"><i class="bi bi-ui-checks"></i></span>
              <div class="flex-grow-1">
                <h5 class="fw-bold mb-1" style="color:var(--text)"><?= e($f['title']) ?></h5>
                <span class="badge bg-light text-dark border"><?= e($f['form_type']) ?></span>
              </div>
            </div>
            <p class="text-muted small flex-grow-1"><?= e(!empty($f['description']) ? substr($f['description'],0,160) : 'Tidak ada deskripsi.') ?></p>
            <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
              <span><i class="bi bi-people me-1"></i><?= (int)$f['response_count'] ?> respons</span>
              <span><?= e($f['slug']) ?></span>
            </div>
            <a class="btn btn-btk-primary" href="<?= site_url('f/' . $f['slug']) ?>"><i class="bi bi-pencil-square me-1"></i>Isi Formulir</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="text-center mt-4 small text-muted">
    <a href="<?= site_url() ?>">Kembali ke beranda</a>
  </div>
</div>
</body>
</html>
