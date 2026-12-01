<div class="container-fluid">
    <?php $this->load->view('partials/bapadah_page_header', array(
        'subtitle' => 'Pelacakan Laporan — cek status dan riwayat penanganan melalui nomor tiket.',
        'badge'    => 'Lacak Tiket',
    )); ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url('reports'); ?>">Laporan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Cek Nomor Tiket</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">Cek Nomor Tiket Laporan <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2 align-middle" style="font-size:.5rem;vertical-align:middle;">BAPADAH</span></h1>
        </div>
        <a href="<?= site_url('reports/list_reports'); ?>" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?= site_url('reports/track'); ?>" class="row g-2 align-items-end">
                <div class="col-md-9">
                    <label class="form-label small fw-semibold">Nomor Tiket Laporan (mis. LAP-YYYYMMDD-XXXX)</label>
                    <input type="text" name="q" class="form-control font-monospace" placeholder="LAP-20261201-0001" value="<?= e($query); ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Cek Status</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($not_found): ?>
        <div class="alert alert-warning">Nomor tiket <strong><?= e($query); ?></strong> tidak ditemukan.</div>
    <?php endif; ?>

    <?php if ($report): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <div class="small text-muted">NOMOR TIKET</div>
                    <div class="fs-5 fw-bold font-monospace text-primary"><?= e($report['report_number']); ?></div>
                </div>
                <span class="badge <?= $report['status']==='completed'||$report['status']==='verified' ? 'bg-success' : ($report['status']==='rejected' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                    <?= e(strtoupper(str_replace('_',' ',$report['status']))); ?>
                </span>
            </div>
            <h5 class="fw-bold"><?= e($report['title']); ?></h5>
            <div class="row g-2 text-muted small mt-2">
                <div class="col-md-4"><strong>Kategori:</strong> <?= e($report['category_name']); ?></div>
                <div class="col-md-4"><strong>Tanggal:</strong> <?= e($report['report_date']); ?></div>
                <div class="col-md-4"><strong>Pelapor:</strong> <?= e($report['reporter_name']); ?></div>
            </div>
            <p class="small mt-3 mb-3"><?= nl2br(e($report['description'])); ?></p>
            <a href="<?= site_url('reports/detail/' . $report['id']); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye me-1"></i>Buka Detail Laporan</a>
        </div>
    </div>
    <?php endif; ?>
</div>
