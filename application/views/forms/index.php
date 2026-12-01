<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="card btk-card">
  <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <form method="get" action="<?= site_url('forms') ?>" class="d-flex flex-wrap gap-2">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Cari judul atau slug..." style="width:220px;">
      <select name="type" class="form-select form-select-sm" style="width:150px;">
        <option value="">Semua Jenis</option>
        <?php foreach (array('general' => 'Umum', 'survey' => 'Survei', 'quiz' => 'Kuis', 'complaint' => 'Pengaduan', 'report' => 'Laporan', 'registration' => 'Pendaftaran', 'attendance' => 'Absensi', 'evaluation' => 'Evaluasi') as $k => $lbl): ?>
          <option value="<?= $k ?>" <?= $type === $k ? 'selected' : '' ?>><?= $lbl ?></option>
        <?php endforeach; ?>
      </select>
      <select name="status" class="form-select form-select-sm" style="width:140px;">
        <option value="">Semua Status</option>
        <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
        <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Dipublikasikan</option>
        <option value="closed" <?= $status === 'closed' ? 'selected' : '' ?>>Ditutup</option>
      </select>
      <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i> Filter</button>
    </form>

    <?php if (btk_can('forms.create')): ?>
      <a href="<?= site_url('forms/create') ?>" class="btn btn-sm btn-btk-primary">
        <i class="bi bi-plus-circle me-1"></i> Buat Formulir
      </a>
    <?php endif; ?>
  </div>

  <?php
    $form_batch_opts = array();
    if (btk_can('forms.publish')) {
      $form_batch_opts[] = array('value' => 'publish', 'label' => 'Publikasikan');
      $form_batch_opts[] = array('value' => 'draft', 'label' => 'Ubah ke Draft');
      $form_batch_opts[] = array('value' => 'closed', 'label' => 'Tutup Formulir');
    }
    if (btk_can('forms.delete')) {
      $form_batch_opts[] = array('value' => 'delete', 'label' => 'Hapus Permanen', 'danger' => true);
    }
    if (!empty($form_batch_opts)) {
      $this->load->view('partials/batch_bar', array(
        'batch_group' => 'forms',
        'batch_action_url' => site_url('forms/batch'),
        'batch_options' => $form_batch_opts,
      ));
    }
  ?>

  <div class="table-responsive">
    <table class="table table-hover align-middle btk-table mb-0">
      <thead>
        <tr>
          <?php if (!empty($form_batch_opts)): ?>
            <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="forms" title="Pilih semua"></th>
          <?php endif; ?>
          <th>Judul Formulir</th>
          <th>Jenis</th>
          <th>Status</th>
          <th>Respons</th>
          <th>Kunjungan</th>
          <th>Pembuat</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($forms)): ?>
          <tr>
            <td colspan="<?= !empty($form_batch_opts) ? 8 : 7 ?>">
              <div class="btk-empty-state">
                <i class="bi bi-ui-checks-grid"></i>
                <div>Belum ada formulir. Klik <strong>Buat Formulir</strong> untuk memulai.</div>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($forms as $f): ?>
            <tr>
              <?php if (!empty($form_batch_opts)): ?>
                <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $f->id ?>" data-btk-batch-item="forms"></td>
              <?php endif; ?>
              <td>
                <div class="fw-semibold"><?= e($f->title) ?></div>
                <div class="small text-muted">
                  <a href="<?= site_url('f/' . $f->slug . (!empty($f->access_token) && $f->visibility === 'token_only' ? '?token=' . urlencode($f->access_token) : '')) ?>" target="_blank" class="text-decoration-none">/f/<?= e($f->slug) ?> <i class="bi bi-box-arrow-up-right"></i></a>
                  <?php if ($f->visibility === 'token_only' && !empty($f->access_token)): ?>
                    <span class="badge bg-warning-subtle text-warning-emphasis border ms-1 font-monospace" title="Token Khusus"><i class="bi bi-key me-1"></i><?= e($f->access_token) ?></span>
                  <?php endif; ?>
                </div>
              </td>
              <td><span class="badge btk-bg-sage-soft"><?= e(ucfirst($f->form_type)) ?></span></td>
              <td><?= btk_status_badge($f->status) ?></td>
              <td>
                <a href="<?= site_url('responses?form_id=' . $f->id) ?>" class="fw-bold text-decoration-none"><?= (int) $f->response_count ?></a>
              </td>
              <td><?= (int) $f->view_count ?></td>
              <td class="small text-muted"><?= e($f->creator_name ?: '-') ?></td>
              <td class="text-end">
                <div class="btn-group btn-group-sm">
                  <?php if (btk_can('forms.edit')): ?>
                    <a href="<?= site_url('forms/builder/' . $f->id) ?>" class="btn btn-outline-primary" title="Form Builder"><i class="bi bi-tools"></i> Builder</a>
                  <?php endif; ?>
                  <a href="<?= site_url('forms/preview/' . $f->id) ?>" target="_blank" class="btn btn-outline-secondary" title="Preview"><i class="bi bi-eye"></i></a>
                  <?php if (btk_can('forms.publish')): ?>
                    <a href="<?= site_url('forms/publish/' . $f->id) ?>" class="btn btn-outline-success" title="<?= $f->status === 'published' ? 'Unpublish' : 'Publish' ?>">
                      <i class="bi <?= $f->status === 'published' ? 'bi-pause-circle' : 'bi-send' ?>"></i>
                    </a>
                  <?php endif; ?>
                  <button type="button" class="btn btn-outline-info btn-share-link" data-slug="<?= e($f->slug) ?>" data-title="<?= e($f->title) ?>" data-token="<?= ($f->visibility === 'token_only' && !empty($f->access_token)) ? e($f->access_token) : '' ?>" title="Bagikan Tautan Kustom">
                    <i class="bi bi-share"></i>
                  </button>
                  <a href="<?= site_url('forms/export_pdf/' . $f->id) ?>" class="btn btn-outline-secondary" title="Ekspor PDF (Dompdf)"><i class="bi bi-file-earmark-pdf"></i></a>
                  <?php if (btk_can('forms.duplicate')): ?>
                    <a href="<?= site_url('forms/duplicate/' . $f->id) ?>" class="btn btn-outline-secondary" title="Gandakan"><i class="bi bi-copy"></i></a>
                  <?php endif; ?>
                  <?php if (btk_can('forms.delete')): ?>
                    <a href="<?= site_url('forms/delete/' . $f->id) ?>" class="btn btn-outline-danger" onclick="return btkConfirmNav(event, 'Hapus formulir ini?', '<?= site_url('forms/delete/' . $f->id) ?>');" title="Hapus"><i class="bi bi-trash"></i></a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($total_pages > 1): ?>
    <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
      <div class="small text-muted">Total <?= (int) $total ?> formulir</div>
      <ul class="pagination pagination-sm mb-0">
        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= site_url('forms?page=' . $p . '&q=' . urlencode($search) . '&type=' . urlencode($type) . '&status=' . urlencode($status)) ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </div>
  <?php endif; ?>
</div>

<!-- Modal Custom Link Sharing -->
<div class="modal fade" id="modalShareLink" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title"><i class="bi bi-share me-1 text-primary"></i>Bagikan Tautan Formulir</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-3" id="shareFormTitle"></p>

        <!-- Direct Custom Link -->
        <div class="mb-3">
          <label class="form-label small fw-bold text-success mb-1">
            <i class="bi bi-lightning-charge-fill me-1"></i>Tautan Langsung Kustom (Direct Custom Link)
          </label>
          <div class="input-group input-group-sm">
            <input type="text" id="shareDirectLink" class="form-control bg-light font-monospace" readonly>
            <button class="btn btn-outline-success" type="button" onclick="copyShareInput('shareDirectLink')">
              <i class="bi bi-clipboard me-1"></i>Salin
            </button>
          </div>
          <div class="form-text small" style="font-size:.78rem">Format singkat: langsung membuka form tanpa prefix /f/</div>
        </div>

        <!-- Standard Link -->
        <div class="mb-3">
          <label class="form-label small fw-semibold text-muted mb-1">
            <i class="bi bi-link-45deg me-1"></i>Tautan Standar
          </label>
          <div class="input-group input-group-sm">
            <input type="text" id="shareStandardLink" class="form-control bg-light font-monospace" readonly>
            <button class="btn btn-outline-primary" type="button" onclick="copyShareInput('shareStandardLink')">
              <i class="bi bi-clipboard me-1"></i>Salin
            </button>
          </div>
        </div>
        <div class="text-center pt-2 border-top">
          <div class="small text-muted mb-2"><i class="bi bi-qr-code me-1"></i>QR Code Tautan Formulir (Lokal)</div>
          <div id="shareFormQr" class="d-inline-block p-2 bg-white border rounded-3"></div>
        </div>
      </div>
      <div class="modal-footer py-2">
        <a href="#" id="btnOpenDirect" target="_blank" class="btn btn-sm btn-primary">
          <i class="bi bi-box-arrow-up-right me-1"></i>Buka Formulir
        </a>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.btn-share-link').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var slug = this.dataset.slug;
    var title = this.dataset.title;
    var token = this.dataset.token || '';
    var baseUrl = '<?= site_url() ?>';
    if (!baseUrl.endsWith('/')) baseUrl += '/';

    var q = token ? ('?token=' + encodeURIComponent(token)) : '';
    var directUrl   = baseUrl + slug + q;
    var standardUrl = baseUrl + 'f/' + slug + q;

    document.getElementById('shareFormTitle').textContent = title;
    document.getElementById('shareDirectLink').value   = directUrl;
    document.getElementById('shareStandardLink').value = standardUrl;
    document.getElementById('btnOpenDirect').href      = directUrl;
    if (window.BtkQR) window.BtkQR.render(document.getElementById('shareFormQr'), directUrl, 160);

    var modal = new bootstrap.Modal(document.getElementById('modalShareLink'));
    modal.show();
  });
});

function copyShareInput(elementId) {
  var input = document.getElementById(elementId);
  input.select();
  input.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(input.value).then(function() {
    if (window.BATAKUN && window.BATAKUN.toast) {
      window.BATAKUN.toast('Tautan berhasil disalin!', 'success');
    } else {
      window.alert('Tautan berhasil disalin!');
    }
  }).catch(function() {
    document.execCommand('copy');
    if (window.BATAKUN && window.BATAKUN.toast) {
      window.BATAKUN.toast('Tautan berhasil disalin!', 'success');
    } else {
      window.alert('Tautan berhasil disalin!');
    }
  });
}
</script>
