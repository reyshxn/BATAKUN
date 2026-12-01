<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $this->load->view('partials/bapadah_page_header', array(
    'subtitle' => 'Manajemen Pengaduan Masyarakat — kelola tiket, prioritas, SLA, dan tindak lanjut.',
    'badge'    => 'Pengaduan',
)); ?>

<!-- KPI Overview Cards -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl">
    <div class="card btk-card border-start border-4 border-primary">
      <div class="card-body p-3">
        <div class="text-muted small fw-semibold">Total Pengaduan</div>
        <h3 class="fw-bold mb-0 mt-1"><?= number_format($kpis['total']) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl">
    <div class="card btk-card border-start border-4 border-warning">
      <div class="card-body p-3">
        <div class="text-muted small fw-semibold">Belum Ditangani</div>
        <h3 class="fw-bold mb-0 mt-1 text-warning"><?= number_format($kpis['unhandled']) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl">
    <div class="card btk-card border-start border-4 border-info">
      <div class="card-body p-3">
        <div class="text-muted small fw-semibold">Sedang Diproses</div>
        <h3 class="fw-bold mb-0 mt-1 text-info"><?= number_format($kpis['in_progress']) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl">
    <div class="card btk-card border-start border-4 border-success">
      <div class="card-body p-3">
        <div class="text-muted small fw-semibold">Selesai Ditangani</div>
        <h3 class="fw-bold mb-0 mt-1 text-success"><?= number_format($kpis['resolved']) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl">
    <div class="card btk-card border-start border-4 border-danger">
      <div class="card-body p-3">
        <div class="text-muted small fw-semibold">Terlambat SLA</div>
        <h3 class="fw-bold mb-0 mt-1 text-danger"><?= number_format($kpis['overdue']) ?></h3>
      </div>
    </div>
  </div>
</div>

<!-- Filter Bar -->
<div class="card btk-card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="<?= site_url('complaints') ?>" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Cari Tiket / Judul / Pelapor</label>
        <input type="text" name="q" class="form-control form-control-sm" placeholder="No. tiket, judul, pelapor..." value="<?= e($filters['search']) ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <?php foreach (array('submitted'=>'Terkirim','received'=>'Diterima','under_review'=>'Ditinjau','in_progress'=>'Diproses','waiting_for_customer'=>'Menunggu Pelapor','resolved'=>'Selesai','closed'=>'Ditutup','rejected'=>'Ditolak') as $st => $lbl): ?>
          <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= $lbl ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Prioritas</label>
        <select name="priority" class="form-select form-select-sm">
          <option value="">Semua Prioritas</option>
          <option value="urgent" <?= $filters['priority'] === 'urgent' ? 'selected' : '' ?>>Urgent</option>
          <option value="high"   <?= $filters['priority'] === 'high'   ? 'selected' : '' ?>>Tinggi (High)</option>
          <option value="medium" <?= $filters['priority'] === 'medium' ? 'selected' : '' ?>>Sedang (Medium)</option>
          <option value="low"    <?= $filters['priority'] === 'low'    ? 'selected' : '' ?>>Rendah (Low)</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Kategori</label>
        <select name="category_id" class="form-select form-select-sm">
          <option value="">Semua Kategori</option>
          <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= $filters['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Peringatan SLA</label>
        <select name="sla" class="form-select form-select-sm">
          <option value="">Semua SLA</option>
          <option value="overdue" <?= $filters['sla_filter'] === 'overdue' ? 'selected' : '' ?>>Terlambat SLA</option>
          <option value="warning" <?= $filters['sla_filter'] === 'warning' ? 'selected' : '' ?>>Mendekati Batas (&le; 8 jam)</option>
        </select>
      </div>
      <div class="col-auto d-flex gap-1 align-items-end">
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-filter me-1"></i>Filter</button>
        <a href="<?= site_url('complaints') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        <a href="<?= site_url('complaints/export_csv?' . http_build_query($filters)) ?>" class="btn btn-sm btn-outline-success">
          <i class="bi bi-download me-1"></i>CSV
        </a>
        <a href="<?= site_url('complaints/executive_pdf') ?>" target="_blank" class="btn btn-sm btn-outline-danger">
          <i class="bi bi-file-earmark-pdf me-1"></i>PDF Eksekutif
        </a>
        <?php if (btk_can('complaints.manage')): ?>
        <a href="<?= site_url('complaints/form-settings') ?>" class="btn btn-sm btn-outline-primary">
          <i class="bi bi-sliders me-1"></i>Atur Formulir BAPADAH
        </a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- Complaints Table -->
<div class="card btk-card">
  <div class="card-body p-0">
    <?php if (empty($complaints)): ?>
    <div class="btk-empty-state py-5 text-center">
      <i class="bi bi-inbox display-4 text-muted"></i>
      <h5 class="mt-3">Belum Ada Pengaduan</h5>
      <p class="text-muted small">Pengaduan masyarakat atau pengguna yang masuk akan tampil di sini.</p>
    </div>
    <?php else: ?>
    <?php if (btk_can('complaints.manage')): ?>
      <?php $this->load->view('partials/batch_bar', array(
        'batch_group' => 'complaints',
        'batch_action_url' => site_url('complaints/batch'),
        'batch_options' => array(
          array('value' => 'status_under_review', 'label' => 'Tandai: Ditinjau'),
          array('value' => 'status_in_progress', 'label' => 'Tandai: Diproses'),
          array('value' => 'status_resolved', 'label' => 'Tandai: Selesai'),
          array('value' => 'status_closed', 'label' => 'Tandai: Ditutup'),
          array('value' => 'status_rejected', 'label' => 'Tandai: Ditolak', 'danger' => true),
          array('value' => 'delete', 'label' => 'Hapus Permanen', 'danger' => true),
        ),
      )); ?>
    <?php endif; ?>
    <div class="table-responsive">
      <table class="table btk-table table-hover align-middle mb-0">
        <thead>
          <tr>
            <?php if (btk_can('complaints.manage')): ?>
              <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="complaints" title="Pilih semua"></th>
            <?php endif; ?>
            <th>No. Tiket</th>
            <th>Judul &amp; Kategori</th>
            <th>Pelapor</th>
            <th>Prioritas</th>
            <th>Status</th>
            <th>Petugas</th>
            <th>Status SLA</th>
            <th>Dibuat</th>
            <th class="text-end" style="width:110px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($complaints as $c): ?>
          <tr>
            <?php if (btk_can('complaints.manage')): ?>
              <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $c['id'] ?>" data-btk-batch-item="complaints"></td>
            <?php endif; ?>
            <td>
              <a href="<?= site_url('complaints/detail/' . $c['id']) ?>" class="fw-bold font-monospace text-decoration-none">
                <?= e($c['ticket_number']) ?>
              </a>
            </td>
            <td>
              <div class="fw-semibold text-truncate" style="max-width:240px" title="<?= e($c['title']) ?>">
                <?= e($c['title']) ?>
              </div>
              <div class="small text-muted"><?= e($c['category_name'] ?? 'Umum') ?></div>
            </td>
            <td>
              <?php if ($c['is_anonymous']): ?>
                <span class="badge bg-secondary"><i class="bi bi-incognito me-1"></i>Anonim</span>
              <?php else: ?>
                <div class="fw-semibold small"><?= e($c['reporter_name'] ?: '-') ?></div>
                <?php if ($c['reporter_email']): ?>
                  <div class="small text-muted" style="font-size:.75rem"><?= e($c['reporter_email']) ?></div>
                <?php endif; ?>
              <?php endif; ?>
            </td>
            <td>
              <?php
                $p_colors = array('urgent' => 'danger', 'high' => 'warning text-dark', 'medium' => 'primary', 'low' => 'secondary');
                $p_color = $p_colors[$c['priority']] ?? 'secondary';
              ?>
              <span class="badge bg-<?= $p_color ?>"><?= ucfirst($c['priority']) ?></span>
            </td>
            <td><?= btk_status_badge($c['status']) ?></td>
            <td>
              <?php if ($c['officer_name']): ?>
                <span class="small fw-semibold"><i class="bi bi-person-check text-success me-1"></i><?= e($c['officer_name']) ?></span>
              <?php else: ?>
                <span class="badge bg-light text-muted border">Belum Ditugaskan</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge bg-<?= $c['sla_info']['badge'] ?>">
                <?= $c['sla_info']['label'] ?>
              </span>
            </td>
            <td class="small text-muted text-nowrap"><?= btk_format_date($c['created_at'], true) ?></td>
            <td class="text-end text-nowrap">
              <a href="<?= site_url('complaints/detail/' . $c['id']) ?>" class="btn btn-xs btn-primary" title="Detail & Penanganan">
                <i class="bi bi-pencil-square"></i> Tangani
              </a>
              <?php if (btk_can('complaints.manage')): ?>
              <button type="button" class="btn btn-xs btn-outline-danger ms-1 btn-delete-complaint" data-id="<?= $c['id'] ?>" title="Hapus">
                <i class="bi bi-trash"></i>
              </button>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php $total_pages = ceil($total / $per_page); if ($total_pages > 1): ?>
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">
      <div class="text-muted small">Menampilkan <?= count($complaints) ?> dari <?= number_format($total) ?> pengaduan</div>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php for ($p = 1; $p <= $total_pages; $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= site_url('complaints?' . http_build_query(array_merge($filters, array('page' => $p)))) ?>"><?= $p ?></a>
          </li>
          <?php endfor; ?>
        </ul>
      </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<script>
document.querySelectorAll('.btn-delete-complaint').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var id = this.dataset.id;
    btkConfirm('Hapus pengaduan ini?', 'Data pengaduan akan dipindahkan dan tidak muncul di daftar aktif.', function() {
      window.location = '<?= site_url('complaints/delete/') ?>' + id;
    }, 'warning');
  });
});
</script>
