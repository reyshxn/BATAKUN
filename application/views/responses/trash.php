<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="card btk-card">
  <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
    <span class="fw-semibold"><i class="bi bi-trash3 me-1"></i>Sampah Respons</span>
    <a href="<?= site_url('responses') ?>" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
  </div>
  <div class="card-body p-0">
    <?php if (empty($responses)): ?>
    <div class="btk-empty-state py-5">
      <i class="bi bi-trash3"></i>
      <h6 class="mt-2">Sampah Kosong</h6>
      <p class="text-muted small">Tidak ada respons yang dihapus.</p>
    </div>
    <?php else: ?>
    <?php if (btk_can('responses.manage')): ?>
      <?php $this->load->view('partials/batch_bar', array(
        'batch_group' => 'responses_trash',
        'batch_action_url' => site_url('responses/batch'),
        'batch_options' => array(
          array('value' => 'restore', 'label' => 'Pulihkan Semua Terpilih'),
          array('value' => 'delete_permanent', 'label' => 'Hapus Permanen', 'danger' => true),
        ),
      )); ?>
    <?php endif; ?>
    <div class="table-responsive">
      <table class="table btk-table table-hover align-middle mb-0">
        <thead>
          <tr>
            <?php if (btk_can('responses.manage')): ?>
              <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="responses_trash" title="Pilih semua"></th>
            <?php endif; ?>
            <th>#</th>
            <th>Responden</th>
            <th>Formulir</th>
            <th>Dihapus</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($responses as $i => $resp): ?>
          <tr>
            <?php if (btk_can('responses.manage')): ?>
              <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $resp['id'] ?>" data-btk-batch-item="responses_trash"></td>
            <?php endif; ?>
            <td class="text-muted small"><?= ($page - 1) * $per_page + $i + 1 ?></td>
            <td>
              <div class="fw-semibold"><?= $resp['respondent_name'] ? e($resp['respondent_name']) : '<span class="text-muted">Anonim</span>' ?></div>
              <code class="small"><?= substr($resp['uuid'], 0, 12) ?>…</code>
            </td>
            <td class="small"><?= e($resp['form_title'] ?? '—') ?></td>
            <td class="small"><?= $resp['deleted_at'] ? btk_format_date($resp['deleted_at'], TRUE) : '—' ?></td>
            <td>
              <a href="<?= site_url('responses/restore/' . $resp['id']) ?>" class="btn btn-xs btn-outline-success" title="Pulihkan">
                <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php $total_pages = ceil($total / $per_page); if ($total_pages > 1): ?>
    <div class="d-flex justify-content-end px-4 py-3 border-top">
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php for ($p = 1; $p <= $total_pages; $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= site_url('responses/trash?page=' . $p) ?>"><?= $p ?></a>
          </li>
          <?php endfor; ?>
        </ul>
      </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
