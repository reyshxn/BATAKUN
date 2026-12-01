<div class="container-fluid">
    <?php $this->load->view('partials/bapadah_page_header', array(
        'subtitle' => 'Detail Laporan — verifikasi, tindak lanjut, dan dokumen resmi.',
        'badge'    => 'Detail Laporan',
    )); ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url('reports'); ?>">Laporan</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('reports/list_reports'); ?>">Daftar</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($report['report_number']); ?></li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">Detail Laporan: <?= htmlspecialchars($report['report_number']); ?> <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2 align-middle" style="font-size:.5rem;vertical-align:middle;">BAPADAH</span></h1>
        </div>
        <div>
            <a href="<?= site_url('reports/export_pdf/' . $report['id']); ?>" class="btn btn-outline-danger me-2" target="_blank">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak Dokumen PDF
            </a>
            <a href="<?= site_url('reports/list_reports'); ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- BAPADAH ticket number -->
    <div class="alert alert-light border shadow-sm mb-4 d-flex flex-wrap align-items-center gap-3" style="border-left:4px solid var(--btk-soft-blue,#5885B5);">
        <i class="bi bi-ticket-perforated fs-4 text-primary"></i>
        <div class="flex-grow-1">
            <div class="small text-muted fw-semibold">NOMOR TIKET LAPORAN (BAPADAH)</div>
            <div class="fs-5 fw-bold font-monospace text-primary"><?= e($report['report_number']); ?></div>
            <div class="small text-muted">Simpan nomor ini untuk memeriksa status. Kategori: <strong><?= e($report['category_name']); ?></strong>.</div>
        </div>
        <a href="<?= site_url('reports/track'); ?>?q=<?= e($report['report_number']); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-search me-1"></i>Cek Nomor Tiket</a>
    </div>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="badge bg-light text-secondary border fs-6"><?= htmlspecialchars($report['category_name']); ?></span>
                    <div>
                        <?php if ($report['status'] === 'completed' || $report['status'] === 'verified'): ?>
                            <span class="badge bg-success fs-6"><?= strtoupper(str_replace('_', ' ', $report['status'])); ?></span>
                        <?php elseif ($report['status'] === 'rejected'): ?>
                            <span class="badge bg-danger fs-6">REJECTED</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark fs-6"><?= strtoupper(str_replace('_', ' ', $report['status'])); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h4 class="fw-bold text-dark mb-3"><?= htmlspecialchars($report['title']); ?></h4>
                    <div class="row g-3 mb-4 text-muted small bg-light p-3 rounded">
                        <div class="col-sm-4">
                            <strong>Tanggal Kejadian:</strong><br>
                            <?= date('d F Y', strtotime($report['report_date'])); ?>
                        </div>
                        <div class="col-sm-4">
                            <strong>Lokasi:</strong><br>
                            <?= htmlspecialchars($report['location'] ? $report['location'] : '-'); ?>
                        </div>
                        <div class="col-sm-4">
                            <strong>Pelapor:</strong><br>
                            <?= htmlspecialchars($report['reporter_name']); ?>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-2">Deskripsi / Uraian Kejadian:</h6>
                    <div class="p-3 bg-white rounded border mb-4" style="white-space: pre-wrap; line-height: 1.6;">
                        <?= htmlspecialchars($report['description']); ?>
                    </div>

                    <?php if (!empty($report['follow_up_notes'])): ?>
                        <h6 class="fw-bold text-dark mb-2">Catatan Tindak Lanjut Terakhir:</h6>
                        <div class="p-3 bg-info-subtle rounded border border-info-subtle mb-4" style="white-space: pre-wrap;">
                            <?= htmlspecialchars($report['follow_up_notes']); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Attachments -->
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-paperclip me-1"></i>Lampiran Berkas / Bukti:</h6>
                    <?php if (empty($attachments)): ?>
                        <p class="text-muted small">Tidak ada lampiran berkas untuk laporan ini.</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush border rounded mb-4">
                            <?php foreach ($attachments as $att): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-file-earmark-arrow-down text-primary me-2"></i>
                                        <a href="<?= base_url($att['file_path']); ?>" target="_blank" class="fw-semibold text-decoration-none">
                                            <?= htmlspecialchars($att['original_name']); ?>
                                        </a>
                                        <span class="text-muted small ms-2">(<?= round($att['file_size'] / 1024, 1); ?> KB)</span>
                                    </div>
                                    <a href="<?= base_url($att['file_path']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-download"></i> Unduh
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Verification History -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2"></i>Riwayat Verifikasi & Keputusan</h6>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($verifications)): ?>
                        <div class="p-4 text-center text-muted small">Belum ada catatan verifikasi.</div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($verifications as $v): ?>
                                <div class="list-group-item p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div>
                                            <span class="fw-bold text-dark"><?= htmlspecialchars($v['verifier_name']); ?></span>
                                            <span class="text-muted small ms-2">&bull; <?= date('d M Y H:i', strtotime($v['verified_at'])); ?></span>
                                        </div>
                                        <div>
                                            <span class="badge bg-secondary"><?= strtoupper($v['decision']); ?></span>
                                        </div>
                                    </div>
                                    <div class="small text-secondary"><?= nl2br(htmlspecialchars($v['notes'] ? $v['notes'] : '-')); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar / Action Panel -->
        <div class="col-lg-4">
            <!-- Assignment Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-person-badge me-2"></i>Petugas PIC</h6>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('reports/assign_pic/' . $report['id']); ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label small text-muted">Penanggung Jawab (PIC)</label>
                            <select name="pic_id" class="form-select">
                                <option value="">-- Belum Ditugaskan --</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= $u['id']; ?>" <?= ($report['pic_id'] == $u['id']) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($u['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-check-lg me-1"></i> Perbarui PIC
                        </button>
                    </form>
                </div>
            </div>

            <!-- Verification Action Box -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check2-square me-2"></i>Tindak Lanjut & Verifikasi</h6>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('reports/verify/' . $report['id']); ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label small text-muted">Keputusan Verifikasi</label>
                            <select name="decision" class="form-select" required>
                                <option value="verified" <?= $report['status'] === 'verified' ? 'selected' : ''; ?>>Verified (Terverifikasi)</option>
                                <option value="follow_up" <?= $report['status'] === 'follow_up' ? 'selected' : ''; ?>>Follow Up (Tindak Lanjut)</option>
                                <option value="completed" <?= $report['status'] === 'completed' ? 'selected' : ''; ?>>Completed (Selesai)</option>
                                <option value="rejected" <?= $report['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected (Ditolak)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Catatan Verifikasi / Instruksi</label>
                            <textarea name="notes" class="form-control" rows="4" placeholder="Tuliskan catatan arahan, catatan investigasi, atau alasan keputusan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i> Simpan Keputusan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
