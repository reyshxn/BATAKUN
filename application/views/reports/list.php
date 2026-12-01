<div class="container-fluid">
    <?php $this->load->view('partials/bapadah_page_header', array(
        'subtitle' => 'Daftar Laporan Terpadu — kegiatan, insiden, kerusakan, dan operasional.',
        'badge'    => 'Data Laporan',
    )); ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Daftar Laporan Terpadu <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2 align-middle" style="font-size:.5rem;vertical-align:middle;">BAPADAH</span></h1>
            <p class="text-muted mb-0">Kelola dan pantau seluruh laporan kegiatan, insiden, kerusakan, dan operasional.</p>
        </div>
        <div>
            <a href="<?= site_url('reports/track'); ?>" class="btn btn-outline-primary me-2"><i class="bi bi-ticket-perforated me-1"></i> Cek Nomor Tiket</a>
            <a href="<?= site_url('reports/export_csv?' . http_build_query($filters)); ?>" class="btn btn-outline-success me-2">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV/Excel
            </a>
            <a href="<?= site_url('reports/create'); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Buat Laporan Baru
            </a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= site_url('reports/list_reports'); ?>" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Kata Kunci</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="No. Laporan, Judul, Lokasi..." value="<?= htmlspecialchars($filters['search'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Kategori</label>
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>" <?= ($filters['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="submitted" <?= ($filters['status'] === 'submitted') ? 'selected' : ''; ?>>Submitted</option>
                        <option value="pending_verification" <?= ($filters['status'] === 'pending_verification') ? 'selected' : ''; ?>>Pending Verification</option>
                        <option value="verified" <?= ($filters['status'] === 'verified') ? 'selected' : ''; ?>>Verified</option>
                        <option value="follow_up" <?= ($filters['status'] === 'follow_up') ? 'selected' : ''; ?>>Follow Up</option>
                        <option value="completed" <?= ($filters['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                        <option value="rejected" <?= ($filters['status'] === 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Mulai Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="<?= htmlspecialchars($filters['start_date'] ?? ''); ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-filter"></i> Saring</button>
                    <a href="<?= site_url('reports/list_reports'); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if (!empty($reports) && btk_can('reports.manage')): ?>
                <?php $this->load->view('partials/batch_bar', array(
                    'batch_group' => 'reports',
                    'batch_action_url' => site_url('reports/batch'),
                    'batch_options' => array(
                        array('value' => 'status_verified', 'label' => 'Tandai: Verified'),
                        array('value' => 'status_follow_up', 'label' => 'Tandai: Follow Up'),
                        array('value' => 'status_completed', 'label' => 'Tandai: Completed'),
                        array('value' => 'status_rejected', 'label' => 'Tandai: Rejected', 'danger' => true),
                        array('value' => 'delete', 'label' => 'Hapus Permanen', 'danger' => true),
                    ),
                )); ?>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <?php if (btk_can('reports.manage')): ?>
                                <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="reports" title="Pilih semua"></th>
                            <?php endif; ?>
                            <th style="width: 50px;" class="text-center">#</th>
                            <th>No. Laporan</th>
                            <th>Judul & Lokasi</th>
                            <th>Kategori</th>
                            <th>Tanggal Laporan</th>
                            <th>Pelapor & PIC</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reports)): ?>
                            <tr>
                                <td colspan="<?= btk_can('reports.manage') ? 9 : 8; ?>" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Tidak ada data laporan yang sesuai filter.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reports as $idx => $r): ?>
                                <tr>
                                    <?php if (btk_can('reports.manage')): ?>
                                        <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $r['id']; ?>" data-btk-batch-item="reports"></td>
                                    <?php endif; ?>
                                    <td class="text-center text-muted"><?= $idx + 1; ?></td>
                                    <td class="fw-bold text-primary"><?= htmlspecialchars($r['report_number']); ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($r['title']); ?></div>
                                        <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($r['location'] ? $r['location'] : '-'); ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-secondary border"><?= htmlspecialchars($r['category_name']); ?></span>
                                    </td>
                                    <td class="small"><?= date('d M Y', strtotime($r['report_date'])); ?></td>
                                    <td>
                                        <div class="small fw-semibold"><?= htmlspecialchars($r['reporter_name']); ?></div>
                                        <div class="small text-muted">PIC: <?= htmlspecialchars($r['pic_name'] ? $r['pic_name'] : '-'); ?></div>
                                    </td>
                                    <td>
                                        <?php if ($r['status'] === 'completed' || $r['status'] === 'verified'): ?>
                                            <span class="badge bg-success"><?= strtoupper(str_replace('_', ' ', $r['status'])); ?></span>
                                        <?php elseif ($r['status'] === 'rejected'): ?>
                                            <span class="badge bg-danger">REJECTED</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><?= strtoupper(str_replace('_', ' ', $r['status'])); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= site_url('reports/detail/' . $r['id']); ?>" class="btn btn-sm btn-outline-primary" title="Buka Detail">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= site_url('reports/export_pdf/' . $r['id']); ?>" class="btn btn-sm btn-outline-danger" title="Cetak PDF" target="_blank">
                                            <i class="bi bi-file-pdf"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if ($total_pages > 1): ?>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                <div class="small text-muted">Total: <?= $total_rows; ?> laporan</div>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                            <li class="page-item <?= ($p === $current_page) ? 'active' : ''; ?>">
                                <a class="page-link" href="<?= site_url('reports/list_reports?' . http_build_query(array_merge($filters, array('page' => $p)))); ?>">
                                    <?= $p; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>
