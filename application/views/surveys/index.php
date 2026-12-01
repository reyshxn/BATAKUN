<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Filter & Search Bar -->
<div class="card btk-card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="<?= site_url('surveys') ?>" class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label small fw-semibold mb-1">Cari Survei</label>
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control" placeholder="Judul, slug, atau deskripsi..." value="<?= e($search) ?>">
        </div>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Status Publikasi</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Dipublikasikan</option>
          <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
          <option value="closed" <?= $status === 'closed' ? 'selected' : '' ?>>Ditutup</option>
        </select>
      </div>
      <div class="col-auto d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-filter me-1"></i>Filter</button>
        <a href="<?= site_url('surveys') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        <a href="<?= site_url('forms/create?type=survey') ?>" class="btn btn-sm btn-success">
          <i class="bi bi-plus-circle me-1"></i>Survei Baru
        </a>
      </div>
    </form>
  </div>
</div>

<!-- Survey Table -->
<div class="card btk-card">
  <div class="card-body p-0">
    <?php if (empty($surveys)): ?>
    <div class="btk-empty-state py-5 text-center">
      <i class="bi bi-bar-chart-line display-4 text-muted"></i>
      <h5 class="mt-3">Belum Ada Formulir Survei</h5>
      <p class="text-muted small">Buat formulir survei untuk mulai mengumpulkan data kepuasan, evaluasi, atau penelitian.</p>
      <a href="<?= site_url('forms/create?type=survey') ?>" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Buat Survei Pertama
      </a>
    </div>
    <?php else: ?>
    <?php
      $survey_batch_opts = array();
      if (btk_can('forms.publish')) {
        $survey_batch_opts[] = array('value' => 'publish', 'label' => 'Publikasikan');
        $survey_batch_opts[] = array('value' => 'draft', 'label' => 'Ubah ke Draft');
        $survey_batch_opts[] = array('value' => 'closed', 'label' => 'Tutup Survei');
      }
      if (btk_can('forms.delete')) {
        $survey_batch_opts[] = array('value' => 'delete', 'label' => 'Hapus Permanen', 'danger' => true);
      }
      if (!empty($survey_batch_opts)) {
        $this->load->view('partials/batch_bar', array(
          'batch_group' => 'surveys',
          'batch_action_url' => site_url('surveys/batch'),
          'batch_options' => $survey_batch_opts,
        ));
      }
    ?>
    <div class="table-responsive">
      <table class="table btk-table table-hover align-middle mb-0">
        <thead>
          <tr>
            <?php if (!empty($survey_batch_opts)): ?>
              <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="surveys" title="Pilih semua"></th>
            <?php endif; ?>
            <th style="width:50px">#</th>
            <th>Judul Survei</th>
            <th>Status</th>
            <th>Respons</th>
            <th>Kunjungan</th>
            <th>Tingkat Selesai</th>
            <th>Pembuat</th>
            <th style="width:190px" class="text-end">Aksi Analisis</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($surveys as $i => $s): ?>
          <tr>
            <?php if (!empty($survey_batch_opts)): ?>
              <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $s['id'] ?>" data-btk-batch-item="surveys"></td>
            <?php endif; ?>
            <td class="text-muted small"><?= ($page - 1) * $per_page + $i + 1 ?></td>
            <td>
              <div class="fw-bold" style="color:var(--btk-primary-text)"><?= e($s['title']) ?></div>
              <div class="small text-muted font-monospace d-flex align-items-center gap-1">
                <span>/<?= e($s['slug']) ?></span>
                <button type="button" class="btn btn-link btn-xs p-0 text-primary btn-copy-link" 
                        data-slug="<?= e($s['slug']) ?>" 
                        title="Bagikan Tautan Kustom">
                  <i class="bi bi-share"></i>
                </button>
              </div>
            </td>
            <td><?= btk_status_badge($s['status']) ?></td>
            <td>
              <span class="badge bg-light text-dark border px-2 py-1">
                <i class="bi bi-chat-left-text me-1 text-primary"></i><?= number_format($s['response_count']) ?>
              </span>
            </td>
            <td>
              <span class="badge bg-light text-dark border px-2 py-1">
                <i class="bi bi-eye me-1 text-secondary"></i><?= number_format($s['view_count']) ?>
              </span>
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="progress flex-grow-1" style="height:6px; min-width:60px;">
                  <div class="progress-bar bg-success" style="width:<?= min(100, $s['completion_rate']) ?>%"></div>
                </div>
                <span class="small text-muted fw-semibold"><?= $s['completion_rate'] ?>%</span>
              </div>
            </td>
            <td class="small text-muted"><?= e($s['creator_name'] ?? 'Admin') ?></td>
            <td class="text-end">
              <a href="<?= site_url('surveys/analytics/' . $s['id']) ?>" class="btn btn-xs btn-primary" title="Lihat Analitik & Statistik">
                <i class="bi bi-graph-up me-1"></i>Analisis
              </a>
              <a href="<?= site_url('responses?form_id=' . $s['id']) ?>" class="btn btn-xs btn-outline-secondary" title="Daftar Respons">
                <i class="bi bi-inbox"></i>
              </a>
              <button type="button" class="btn btn-xs btn-outline-info btn-copy-link" data-slug="<?= e($s['slug']) ?>" title="Bagikan Tautan">
                <i class="bi bi-share"></i>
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
      <div class="text-muted small">Menampilkan <?= count($surveys) ?> dari <?= number_format($total) ?> survei</div>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php for ($p = 1; $p <= $total_pages; $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= site_url('surveys?q=' . urlencode($search) . '&status=' . urlencode($status) . '&page=' . $p) ?>"><?= $p ?></a>
          </li>
          <?php endfor; ?>
        </ul>
      </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Custom Link Sharing -->
<div class="modal fade" id="modalShareLink" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title"><i class="bi bi-share me-1 text-primary"></i>Bagikan Tautan Survei</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-3">Tautan survei dapat dibagikan langsung kepada responden via WhatsApp, email, media sosial, atau website.</p>

        <!-- Direct Custom Link -->
        <div class="mb-3">
          <label class="form-label small fw-bold text-success mb-1">
            <i class="bi bi-lightning-charge-fill me-1"></i>Tautan Langsung Kustom (Direct Custom Link)
          </label>
          <div class="input-group input-group-sm">
            <input type="text" id="shareDirectLink" class="form-control bg-light font-monospace" readonly>
            <button class="btn btn-outline-success" type="button" onclick="copyInput('shareDirectLink')">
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
            <button class="btn btn-outline-primary" type="button" onclick="copyInput('shareStandardLink')">
              <i class="bi bi-clipboard me-1"></i>Salin
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer py-2">
        <a href="#" id="btnOpenPublic" target="_blank" class="btn btn-sm btn-primary">
          <i class="bi bi-box-arrow-up-right me-1"></i>Buka Formulir
        </a>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.btn-copy-link').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var slug = this.dataset.slug;
    var baseUrl = '<?= site_url() ?>';
    if (!baseUrl.endsWith('/')) baseUrl += '/';

    var directUrl   = baseUrl + slug;
    var standardUrl = baseUrl + 'f/' + slug;

    document.getElementById('shareDirectLink').value   = directUrl;
    document.getElementById('shareStandardLink').value = standardUrl;
    document.getElementById('btnOpenPublic').href      = directUrl;

    var modal = new bootstrap.Modal(document.getElementById('modalShareLink'));
    modal.show();
  });
});

function copyInput(elementId) {
  var input = document.getElementById(elementId);
  input.select();
  input.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(input.value).then(function() {
    btkToast('Tautan berhasil disalin ke clipboard!', 'success');
  }).catch(function() {
    document.execCommand('copy');
    btkToast('Tautan berhasil disalin!', 'success');
  });
}
</script>
