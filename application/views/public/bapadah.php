<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang BAPADAH — Filosofi BAPADAH — <?= e($branding['app_name'] ?? 'BATAKUN') ?></title>
  <?php if (!empty($branding['favicon_path'])): ?><link rel="icon" href="<?= base_url($branding['favicon_path']) ?>"><?php endif; ?>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <style>
    body { background-color: var(--btk-sage-bg); min-height: 100vh; padding: 32px 15px; }
    .bapadah-page { max-width: 880px; margin: 0 auto; }
    .bapadah-hero {
      background: linear-gradient(135deg, var(--btk-deep-sage), var(--btk-deep-blue));
      color: #fff; border-radius: 18px 18px 0 0; padding: 36px 32px;
    }
    .bapadah-page .card-body { background: var(--btk-surface,#fff); border-radius: 0 0 18px 18px; padding: 32px; }
  </style>
</head>
<body>
  <div class="bapadah-page">
    <div class="d-flex justify-content-between align-items-center mb-3 px-2">
      <a href="<?= site_url() ?>" class="text-decoration-none fw-bold btk-app-name" style="color:var(--btk-deep-sage);">
        <i class="bi bi-arrow-left me-1"></i><?= e($branding['app_name'] ?? 'BATAKUN') ?>
      </a>
      <span class="badge bg-primary-subtle text-primary border border-primary-subtle">BAPADAH</span>
    </div>

    <div class="bapadah-hero">
      <div class="badge bg-light text-dark mb-2 px-3 py-1">BAPADAH</div>
      <h2 class="fw-bold mb-1">Suara Disampaikan, Perubahan Dihadirkan.</h2>
      <p class="mb-0 text-white-50 small">Reporting &amp; Public Feedback — fitur pelaporan digital dalam ekosistem BATAKUN.</p>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:0 0 18px 18px;">
      <div class="card-body">
        <?php $this->load->view('partials/bapadah_philosophy'); ?>
      </div>
    </div>
  </div>
</body>
</html>
