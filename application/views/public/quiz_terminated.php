<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title); ?> — BATAKUN</title>
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/font/bootstrap-icons.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css'); ?>">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--sage-bg, #F1F4EC); font-family: system-ui, -apple-system, sans-serif; }
        .terminated-card { max-width: 620px; width: 100%; border-radius: 1rem; border: 1px solid var(--border-color, #E2E8F0); box-shadow: 0 18px 45px rgba(15, 23, 42, .08); }
    </style>
</head>
<body>
    <div class="card terminated-card">
        <div class="card-body p-4 p-md-5 text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger mb-3" style="width:76px;height:76px;">
                <i class="bi bi-shield-x" style="font-size:2.2rem;"></i>
            </div>
            <h4 class="fw-bold mb-2">Ujian Dihentikan</h4>
            <p class="text-muted mb-3"><?= htmlspecialchars($session['quiz_title']); ?></p>
            <div class="alert alert-danger text-start small mb-4">
                <div class="fw-semibold mb-1">Sesi ini tidak dapat dibuka kembali.</div>
                <div><?= e($session['termination_reason'] ?: 'Sesi ujian dihentikan karena pelanggaran aturan ujian.'); ?></div>
                <div class="mt-2">Total pelanggaran tercatat: <strong><?= (int)$session['focus_loss_count']; ?> kali</strong>.</div>
            </div>
            <p class="text-muted small mb-4">Hubungi pengawas atau administrator jika Anda merasa ini sebuah kekeliruan.</p>
            <a href="<?= site_url(); ?>" class="btn btn-primary px-4"><i class="bi bi-house me-1"></i>Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
