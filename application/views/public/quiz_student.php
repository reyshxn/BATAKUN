<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <?php if (!empty($branding->favicon_path)): ?><link rel="icon" href="<?= base_url($branding->favicon_path) ?>"><?php endif; ?>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <style>body{background:var(--btk-sage-bg,#F1F4EC);min-height:100vh;padding:24px;}</style>
</head>
<body>
<div class="container" style="max-width:960px;">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h4 class="fw-bold mb-0"><i class="bi bi-mortarboard me-1"></i>Kuis Saya</h4>
    <div class="d-flex gap-2">
      <a href="<?= site_url() ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-house me-1"></i>Beranda</a>
      <a href="<?= site_url('quiz/logout') ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
    </div>
  </div>

  <!-- Data siswa -->
  <div class="card border-0 shadow-sm mb-4"><div class="card-body">
    <div class="row g-2 small">
      <div class="col-6 col-md-4"><div class="text-muted">Nama</div><div class="fw-semibold"><?= e($user['name']) ?></div></div>
      <div class="col-6 col-md-4"><div class="text-muted">Kelas / Rombel</div><div class="fw-semibold"><?= e($rombel ? $rombel['nama'] : ($user['kelas'] ?: '-')) ?></div></div>
      <div class="col-6 col-md-4"><div class="text-muted">No. Absen</div><div class="fw-semibold"><?= e($user['no_absen'] ?: '-') ?></div></div>
      <div class="col-6 col-md-4"><div class="text-muted">NISN</div><div class="fw-semibold"><?= e($user['nisn'] ?: '-') ?></div></div>
      <div class="col-6 col-md-4"><div class="text-muted">Nomor Peserta</div><div class="fw-semibold"><?= e($user['nomor_peserta'] ?: '-') ?></div></div>
      <div class="col-6 col-md-4"><div class="text-muted">Username</div><div class="fw-semibold"><?= e($user['username']) ?></div></div>
    </div>
  </div></div>

  <?php if (empty($assigned)): ?>
    <div class="alert alert-info">Belum ada kuis yang ditugaskan untuk rombel &amp; mata pelajaran Anda.</div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($assigned as $q): ?>
      <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= e($q['mata_pelajaran_name'] ?: ($q['subject'] ?: 'Mata Pelajaran')) ?></span>
            <span class="badge bg-light text-dark border"><?= e(isset($q['max_violations']) ? 'Max pelanggaran ' . (int)$q['max_violations'] : '') ?></span>
          </div>
          <h6 class="fw-bold mb-1"><?= e($q['title']) ?></h6>
          <p class="small text-muted mb-2"><?= e($q['description'] ?: '') ?></p>
          <div class="small text-muted mb-3">
            <span class="me-2"><i class="bi bi-clock me-1"></i><?= (int)$q['duration_minutes'] ?> menit</span>
            <span><i class="bi bi-people me-1"></i><?= e($q['rombel_name'] ?: 'Semua rombel') ?></span>
          </div>
          <a href="<?= site_url('ujian/' . $q['slug']) ?>" class="btn btn-btk-primary btn-sm w-100"><i class="bi bi-play-fill me-1"></i>Mulai Kuis</a>
        </div></div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
