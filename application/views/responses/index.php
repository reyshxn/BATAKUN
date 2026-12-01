<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Filter Bar -->
<div class="card btk-card mb-3">
  <div class="card-body py-3">
    <form method="GET" action="<?= site_url('responses') ?>" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Formulir</label>
        <select name="form_id" class="form-select form-select-sm">
          <option value="">Semua Formulir</option>
          <?php foreach ($forms as $f): ?>
          <option value="<?= $f['id'] ?>" <?= $filters['form_id'] == $f['id'] ? 'selected' : '' ?>>
            <?= e($f['title']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Cari</label>
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama, email, UUID..." value="<?= e($filters['search']) ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
          <option value="partial"   <?= $filters['status'] === 'partial'   ? 'selected' : '' ?>>Parsial</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Dari</label>
        <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($filters['date_from']) ?>">
      </div>
      <div class="col-auto d-flex gap-1 align-items-end">
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
        <a href="<?= site_url('responses') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        <?php if (btk_can('responses.export')): ?>
        <?php $exp_suffix = $filters['form_id'] ? ('/' . (int) $filters['form_id']) : ''; ?>
        <a href="<?= site_url('responses/export_excel' . $exp_suffix) ?>" class="btn btn-sm btn-outline-success">
          <i class="bi bi-file-earmark-excel me-1"></i>Excel
        </a>
        <a href="<?= site_url('responses/export_pdf' . $exp_suffix) ?>" target="_blank" class="btn btn-sm btn-outline-danger">
          <i class="bi bi-file-earmark-pdf me-1"></i>PDF
        </a>
        <a href="<?= site_url('responses/export_csv' . $exp_suffix) ?>" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-filetype-csv me-1"></i>CSV
        </a>
        <?php endif; ?>
        <a href="<?= site_url('responses/trash') ?>" class="btn btn-sm btn-outline-danger">
          <i class="bi bi-trash3 me-1"></i>Sampah
        </a>
      </div>
    </form>
  </div>
</div>

<!-- Table -->
<div class="card btk-card">
  <div class="card-body p-0">
    <?php if (empty($responses)): ?>
    <div class="btk-empty-state py-5">
      <i class="bi bi-inbox"></i>
      <h5 class="mt-3">Belum Ada Respons</h5>
      <p class="text-muted small">Respons formulir yang masuk akan muncul di sini.</p>
    </div>
    <?php else: ?>
    <?php if (btk_can('responses.manage')): ?>
      <?php $this->load->view('partials/batch_bar', array(
        'batch_group' => 'responses',
        'batch_action_url' => site_url('responses/batch'),
        'batch_options' => array(
          array('value' => 'trash', 'label' => 'Pindahkan ke Sampah', 'danger' => true),
        ),
      )); ?>
    <?php endif; ?>
    <div class="table-responsive">
      <table class="table btk-table table-hover align-middle mb-0">
        <thead>
          <tr>
            <?php if (btk_can('responses.manage')): ?>
              <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="responses" title="Pilih semua"></th>
            <?php endif; ?>
            <th style="width:40px">#</th>
            <th>Responden</th>
            <th>Formulir</th>
            <th>Waktu Submit</th>
            <th>Durasi</th>
            <th>Status</th>
            <th style="width:100px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($responses as $i => $resp): ?>
          <tr>
            <?php if (btk_can('responses.manage')): ?>
              <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $resp['id'] ?>" data-btk-batch-item="responses"></td>
            <?php endif; ?>
            <td class="text-muted small"><?= ($page - 1) * $per_page + $i + 1 ?></td>
            <td>
              <div class="fw-semibold">
                <?= $resp['respondent_name'] ? e($resp['respondent_name']) : '<span class="text-muted">Anonim</span>' ?>
              </div>
              <?php if ($resp['respondent_email']): ?>
              <div class="small text-muted"><?= e($resp['respondent_email']) ?></div>
              <?php endif; ?>
              <code class="small" style="font-size:.75rem"><?= substr($resp['uuid'], 0, 12) ?>…</code>
            </td>
            <td>
              <a href="<?= site_url('responses?form_id=' . $resp['form_id']) ?>" class="text-decoration-none small">
                <?= e($resp['form_title'] ?? '—') ?>
              </a>
            </td>
            <td class="small text-nowrap"><?= $resp['submitted_at'] ? btk_format_date($resp['submitted_at'], TRUE) : '—' ?></td>
            <td class="small"><?= $resp['duration_seconds'] ? gmdate('i:s', $resp['duration_seconds']) : '—' ?></td>
            <td><?= btk_status_badge($resp['status']) ?></td>
            <td class="text-nowrap">
              <a href="<?= site_url('responses/detail/' . $resp['id']) ?>" class="btn btn-xs btn-outline-primary" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              <button class="btn btn-xs btn-outline-danger ms-1 btn-delete-resp" data-id="<?= $resp['id'] ?>" title="Hapus">
                <i class="bi bi-trash3"></i>
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php $total_pages = ceil($total / $per_page); if ($total_pages > 1): ?>
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">
      <div class="text-muted small">Menampilkan <?= count($responses) ?> dari <?= number_format($total) ?> respons</div>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php for ($p = 1; $p <= min($total_pages, 10); $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= site_url('responses?' . http_build_query(array_merge($filters, ['page' => $p]))) ?>"><?= $p ?></a>
          </li>
          <?php endfor; ?>
          <?php if ($total_pages > 10): ?>
          <li class="page-item disabled"><span class="page-link">…</span></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<script>
document.querySelectorAll('.btn-delete-resp').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var id = this.dataset.id;
    btkConfirm('Pindahkan ke sampah?', 'Respons dapat dipulihkan dari halaman Sampah.', function() {
      window.location = '<?= site_url('responses/delete/') ?>' + id;
    }, 'warning');
  });
});
</script>
