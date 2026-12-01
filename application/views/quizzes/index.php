<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Filter Bar -->
<div class="card btk-card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="<?= site_url('quizzes') ?>" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Cari Kuis / Ujian</label>
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control" placeholder="Judul kuis, mata pelajaran, slug..." value="<?= e($filters['search']) ?>">
        </div>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Mata Pelajaran</label>
        <select name="subject" class="form-select form-select-sm">
          <option value="">Semua Mata Pelajaran</option>
          <?php foreach ($subjects as $sb): ?>
          <option value="<?= e($sb) ?>" <?= $filters['subject'] === $sb ? 'selected' : '' ?>><?= e($sb) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold mb-1">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>Dipublikasikan</option>
          <option value="draft"     <?= $filters['status'] === 'draft'     ? 'selected' : '' ?>>Draft</option>
          <option value="closed"    <?= $filters['status'] === 'closed'    ? 'selected' : '' ?>>Ditutup</option>
        </select>
      </div>
      <div class="col-auto d-flex gap-1 align-items-end">
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-filter me-1"></i>Filter</button>
        <a href="<?= site_url('quizzes') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        <?php if (btk_can('quizzes.manage')): ?>
        <a href="<?= site_url('quizzes/bank') ?>" class="btn btn-sm btn-outline-info">
          <i class="bi bi-folder2-open me-1"></i>Bank Soal
        </a>
        <a href="<?= site_url('quizzes/create') ?>" class="btn btn-sm btn-success">
          <i class="bi bi-plus-circle me-1"></i>Buat Kuis Baru
        </a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- Quizzes Table -->
<div class="card btk-card">
  <div class="card-body p-0">
    <?php if (empty($quizzes)): ?>
    <div class="btk-empty-state py-5 text-center">
      <i class="bi bi-mortarboard display-4 text-muted"></i>
      <h5 class="mt-3">Belum Ada Kuis atau Ujian</h5>
      <p class="text-muted small">Buat kuis baru untuk menyelenggarakan ujian, ulangan harian, atau sertifikasi kompetensi.</p>
      <?php if (btk_can('quizzes.manage')): ?>
      <a href="<?= site_url('quizzes/create') ?>" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Buat Kuis Pertama
      </a>
      <?php endif; ?>
    </div>
    <?php else: ?>
    <?php if (btk_can('quizzes.manage')): ?>
      <?php $this->load->view('partials/batch_bar', array(
        'batch_group' => 'quizzes',
        'batch_action_url' => site_url('quizzes/batch'),
        'batch_options' => array(
          array('value' => 'publish', 'label' => 'Publikasikan'),
          array('value' => 'draft', 'label' => 'Ubah ke Draft'),
          array('value' => 'closed', 'label' => 'Tutup Ujian'),
          array('value' => 'delete', 'label' => 'Hapus Permanen', 'danger' => true),
        ),
      )); ?>
    <?php endif; ?>
    <div class="table-responsive">
      <table class="table btk-table table-hover align-middle mb-0">
        <thead>
          <tr>
            <?php if (btk_can('quizzes.manage')): ?>
              <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="quizzes" title="Pilih semua"></th>
            <?php endif; ?>
            <th style="width:40px">#</th>
            <th>Judul Kuis &amp; Pelajaran</th>
            <th>Status</th>
            <th>Durasi &amp; KKM</th>
            <th>Butir Soal</th>
            <th>Peserta</th>
            <th>Fitur</th>
            <th class="text-end" style="width:190px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($quizzes as $i => $q): ?>
          <tr>
            <?php if (btk_can('quizzes.manage')): ?>
              <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $q['id'] ?>" data-btk-batch-item="quizzes"></td>
            <?php endif; ?>
            <td class="text-muted small"><?= ($page - 1) * $per_page + $i + 1 ?></td>
            <td>
              <div class="fw-bold" style="color:var(--btk-primary-text)"><?= e($q['title']) ?></div>
              <div class="small text-muted d-flex align-items-center gap-1 font-monospace">
                <span>/ujian/<?= e($q['slug']) ?></span>
                <button type="button" class="btn btn-link btn-xs p-0 text-primary btn-share-quiz" data-slug="<?= e($q['slug']) ?>" data-title="<?= e($q['title']) ?>" title="Bagikan Link Ujian">
                  <i class="bi bi-share"></i>
                </button>
              </div>
              <?php if ($q['subject'] || $q['grade_level']): ?>
              <div class="small text-muted mt-1">
                <span class="badge bg-light text-dark border"><?= e($q['subject'] ?: 'Umum') ?></span>
                <?php if ($q['grade_level']): ?>
                <span class="badge bg-light text-secondary border"><?= e($q['grade_level']) ?></span>
                <?php endif; ?>
              </div>
              <?php endif; ?>
            </td>
            <td><?= btk_status_badge($q['status']) ?></td>
            <td>
              <div class="small fw-semibold"><i class="bi bi-stopwatch text-warning me-1"></i><?= $q['duration_minutes'] ?> Menit</div>
              <div class="small text-muted" style="font-size:.75rem">KKM: <strong><?= $q['passing_grade'] ?></strong></div>
            </td>
            <td>
              <a href="<?= site_url('quizzes/questions/' . $q['id']) ?>" class="badge bg-light text-primary border text-decoration-none">
                <i class="bi bi-question-circle me-1"></i><?= number_format($q['question_count']) ?> Soal
              </a>
            </td>
            <td>
              <a href="<?= site_url('quizzes/results/' . $q['id']) ?>" class="badge bg-light text-success border text-decoration-none">
                <i class="bi bi-people me-1"></i><?= number_format($q['participant_count']) ?> Peserta
              </a>
            </td>
            <td>
              <div class="d-flex gap-1">
                <?php if ($q['shuffle_questions']): ?>
                <span class="badge bg-light text-muted border" title="Soal Diacak"><i class="bi bi-shuffle"></i></span>
                <?php endif; ?>
                <?php if ($q['enable_certificate']): ?>
                <span class="badge bg-light text-success border" title="Sertifikat Aktif"><i class="bi bi-patch-check"></i></span>
                <?php endif; ?>
                <?php if ($q['access_code']): ?>
                <span class="badge bg-light text-warning border" title="Dilindungi Kode Akses"><i class="bi bi-key"></i></span>
                <?php endif; ?>
              </div>
            </td>
            <td class="text-end text-nowrap">
              <a href="<?= site_url('quizzes/questions/' . $q['id']) ?>" class="btn btn-xs btn-primary" title="Kelola Soal">
                <i class="bi bi-list-task"></i> Soal
              </a>
              <a href="<?= site_url('quizzes/results/' . $q['id']) ?>" class="btn btn-xs btn-outline-success" title="Hasil & Nilai Peserta">
                <i class="bi bi-trophy"></i>
              </a>
              <?php if (btk_can('quizzes.manage')): ?>
              <a href="<?= site_url('quizzes/edit/' . $q['id']) ?>" class="btn btn-xs btn-outline-secondary" title="Pengaturan Kuis">
                <i class="bi bi-gear"></i>
              </a>
              <button type="button" class="btn btn-xs btn-outline-danger btn-delete-quiz" data-id="<?= $q['id'] ?>" title="Hapus">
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
      <div class="text-muted small">Menampilkan <?= count($quizzes) ?> dari <?= number_format($total) ?> kuis</div>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php for ($p = 1; $p <= $total_pages; $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= site_url('quizzes?' . http_build_query(array_merge($filters, array('page' => $p)))) ?>"><?= $p ?></a>
          </li>
          <?php endfor; ?>
        </ul>
      </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Share Quiz Link -->
<div class="modal fade" id="modalShareQuiz" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title"><i class="bi bi-share me-1 text-primary"></i>Bagikan Tautan Ujian</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-3" id="shareQuizTitle"></p>

        <div class="mb-3">
          <label class="form-label small fw-bold text-success mb-1">
            <i class="bi bi-lightning-charge-fill me-1"></i>Tautan Langsung Ujian:
          </label>
          <div class="input-group input-group-sm">
            <input type="text" id="shareQuizDirect" class="form-control bg-light font-monospace" readonly>
            <button class="btn btn-outline-success" type="button" onclick="copyInput('shareQuizDirect')">
              <i class="bi bi-clipboard me-1"></i>Salin
            </button>
          </div>
          <div class="form-text small" style="font-size:.78rem">Bagikan tautan ini ke siswa / peserta ujian.</div>
        </div>
        <div class="text-center pt-2 border-top">
          <div class="small text-muted mb-2"><i class="bi bi-qr-code me-1"></i>QR Code Ruang Ujian (Lokal)</div>
          <div id="shareQuizQr" class="d-inline-block p-2 bg-white border rounded-3"></div>
        </div>
      </div>
      <div class="modal-footer py-2">
        <a href="#" id="btnOpenQuiz" target="_blank" class="btn btn-sm btn-primary">
          <i class="bi bi-box-arrow-up-right me-1"></i>Buka Ruang Ujian
        </a>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.btn-share-quiz').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var slug = this.dataset.slug;
    var title = this.dataset.title;
    var baseUrl = '<?= site_url() ?>';
    if (!baseUrl.endsWith('/')) baseUrl += '/';
    var url = baseUrl + 'ujian/' + slug;

    document.getElementById('shareQuizTitle').textContent = title;
    document.getElementById('shareQuizDirect').value = url;
    document.getElementById('btnOpenQuiz').href = url;
    if (window.BtkQR) window.BtkQR.render(document.getElementById('shareQuizQr'), url, 160);

    var modal = new bootstrap.Modal(document.getElementById('modalShareQuiz'));
    modal.show();
  });
});

document.querySelectorAll('.btn-delete-quiz').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var id = this.dataset.id;
    btkConfirm('Hapus kuis ini?', 'Kuis dan bank soal terkait akan dipindahkan ke arsip.', function() {
      window.location = '<?= site_url('quizzes/delete/') ?>' + id;
    }, 'warning');
  });
});

function copyInput(elementId) {
  var input = document.getElementById(elementId);
  input.select();
  input.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(input.value).then(function() {
    btkToast('Tautan berhasil disalin!', 'success');
  }).catch(function() {
    document.execCommand('copy');
    btkToast('Tautan berhasil disalin!', 'success');
  });
}
</script>
