<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row g-4">
  <!-- Left: Answer Sections -->
  <div class="col-lg-8">

    <!-- Response Meta -->
    <div class="card btk-card mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap gap-3 align-items-start">
          <div class="flex-grow-1">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge bg-primary">#<?= $response['id'] ?></span>
              <?= btk_status_badge($response['status']) ?>
              <?php if (!empty($response['is_anonymous'])): ?>
              <span class="badge bg-secondary"><i class="bi bi-incognito me-1"></i>Anonim</span>
              <?php endif; ?>
            </div>
            <div class="row g-2 text-sm">
              <div class="col-sm-6">
                <span class="text-muted">Formulir:</span>
                <strong class="ms-1"><?= e($response['form_title'] ?? '—') ?></strong>
              </div>
              <div class="col-sm-6">
                <span class="text-muted">Waktu Submit:</span>
                <strong class="ms-1"><?= btk_format_date($response['submitted_at'], TRUE) ?></strong>
              </div>
              <?php if ($response['respondent_name']): ?>
              <div class="col-sm-6">
                <span class="text-muted">Nama:</span>
                <strong class="ms-1"><?= e($response['respondent_name']) ?></strong>
              </div>
              <?php endif; ?>
              <?php if ($response['respondent_email']): ?>
              <div class="col-sm-6">
                <span class="text-muted">Email:</span>
                <strong class="ms-1"><?= e($response['respondent_email']) ?></strong>
              </div>
              <?php endif; ?>
              <div class="col-sm-6">
                <span class="text-muted">IP:</span>
                <code class="ms-1 small"><?= e($response['ip_address']) ?></code>
              </div>
              <div class="col-sm-6">
                <span class="text-muted">Durasi:</span>
                <strong class="ms-1"><?= $response['duration_seconds'] ? gmdate('i:s', $response['duration_seconds']) . ' menit' : '—' ?></strong>
              </div>
              <div class="col-12">
                <span class="text-muted">UUID:</span>
                <code class="ms-1 small"><?= $response['uuid'] ?></code>
              </div>
            </div>
          </div>
          <div class="d-flex flex-column gap-2">
            <a href="<?= site_url('responses') ?>" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
            <button class="btn btn-sm btn-outline-danger btn-delete-resp" data-id="<?= $response['id'] ?>">
              <i class="bi bi-trash3 me-1"></i>Hapus
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Tags -->
    <div class="card btk-card mb-3">
      <div class="card-header bg-transparent py-2 d-flex justify-content-between align-items-center">
        <span class="fw-semibold small"><i class="bi bi-tags me-1"></i>Tag</span>
        <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAddTag">
          <i class="bi bi-plus"></i> Tambah
        </button>
      </div>
      <div class="card-body py-2" id="tagContainer">
        <?php if (empty($tags)): ?>
        <span class="text-muted small">Belum ada tag.</span>
        <?php else: ?>
        <?php foreach ($tags as $tag): ?>
        <span class="badge me-1 mb-1 tag-badge" style="background:<?= e($tag['tag_color'] ?? $tag['color'] ?? '#5885B5') ?>;cursor:pointer" data-tag="<?= e($tag['tag_name']) ?>">
          <?= e($tag['tag_name']) ?> <i class="bi bi-x ms-1 btn-remove-tag"></i>
        </span>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Answer Sections -->
    <?php if (empty($sections)): ?>
    <div class="card btk-card">
      <div class="card-body btk-empty-state py-5">
        <i class="bi bi-chat-square-text"></i>
        <h6 class="mt-2">Tidak ada jawaban</h6>
      </div>
    </div>
    <?php else: ?>
    <?php foreach ($sections as $sec_title => $answers): ?>
    <div class="card btk-card mb-3">
      <div class="card-header bg-transparent py-2">
        <span class="fw-semibold small"><i class="bi bi-layers me-1"></i><?= e($sec_title) ?></span>
      </div>
      <div class="card-body">
        <?php foreach ($answers as $ans): ?>
        <div class="mb-4 pb-3 border-bottom">
          <div class="text-muted small mb-1 fw-semibold"><?= e($ans['label'] ?? 'Pertanyaan') ?></div>
          <?php
            $q_type = $ans['question_type'] ?? '';
            $file   = isset($file_map[$ans['question_id']]) ? $file_map[$ans['question_id']] : NULL;
            $raw_json = isset($ans['answer_json']) ? $ans['answer_json'] : (isset($ans['json_value']) ? $ans['json_value'] : NULL);
            $raw_text = isset($ans['answer_text']) ? $ans['answer_text'] : (isset($ans['text_value']) ? $ans['text_value'] : NULL);

            if ($file && in_array($q_type, array('file_upload', 'image_upload', 'signature'), true)):
          ?>
          <?php if ($q_type === 'image_upload' || $q_type === 'signature'): ?>
          <img src="<?= base_url($file['file_path']) ?>" alt="<?= e($file['original_name']) ?>" class="img-fluid rounded" style="max-height:200px; max-width:100%;">
          <?php else: ?>
          <a href="<?= base_url($file['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-paperclip me-1"></i><?= e($file['original_name']) ?>
            <span class="ms-1 text-muted">(<?= round($file['file_size'] / 1024, 1) ?> KB)</span>
          </a>
          <?php endif; ?>
          <?php elseif (!is_null($raw_json)): ?>
          <?php $arr = json_decode($raw_json, TRUE); if (!is_array($arr)) { $arr = array(); } ?>
          <ul class="mb-0 ps-3">
            <?php foreach ($arr as $item): ?><li><?= e(is_array($item) ? json_encode($item) : $item) ?></li><?php endforeach; ?>
          </ul>
          <?php elseif ($q_type === 'rating' || $q_type === 'linear_scale'): ?>
          <div class="d-flex align-items-center gap-1">
            <?php for ($s = 1; $s <= 5; $s++): ?>
            <i class="bi bi-star<?= (int)$raw_text >= $s ? '-fill text-warning' : '' ?>"></i>
            <?php endfor; ?>
            <span class="ms-2 fw-bold"><?= e($raw_text) ?></span>
          </div>
          <?php elseif ($q_type === 'paragraph' || $q_type === 'short_answer'): ?>
          <div class="text-break btk-rich-answer"><?= !empty($raw_text) ? btk_safe_html($raw_text) : '—' ?></div>
          <?php else: ?>
          <div class="fw-semibold"><?= e($raw_text ?? '—') ?></div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

  </div>

  <!-- Right: Notes & Meta -->
  <div class="col-lg-4">

    <!-- Internal Notes -->
    <div class="card btk-card mb-3">
      <div class="card-header bg-transparent py-2">
        <span class="fw-semibold small"><i class="bi bi-sticky me-1"></i>Catatan Internal</span>
        <span class="badge bg-warning text-dark ms-1 small">Tidak terlihat responden</span>
      </div>
      <div class="card-body">
        <div id="notesList" style="max-height:300px;overflow-y:auto">
          <?php if (empty($notes)): ?>
          <p class="text-muted small" id="notesEmptyMsg">Belum ada catatan.</p>
          <?php else: ?>
          <?php foreach ($notes as $note): ?>
          <div class="note-item mb-3 pb-2 border-bottom" id="note-<?= $note['id'] ?>">
            <div class="d-flex justify-content-between align-items-start">
              <strong class="small"><?= e($note['author_name'] ?? 'Anda') ?></strong>
              <div class="d-flex align-items-center gap-1">
                <span class="text-muted" style="font-size:.75rem"><?= btk_format_date($note['created_at']) ?></span>
                <button class="btn btn-xs text-danger p-0 ms-1 btn-delete-note" data-note-id="<?= $note['id'] ?>">
                  <i class="bi bi-x"></i>
                </button>
              </div>
            </div>
            <p class="mb-0 small mt-1" style="white-space:pre-line"><?= e($note['note']) ?></p>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- Add note form -->
        <div class="mt-3">
          <textarea id="noteInput" class="form-control form-control-sm" rows="3" placeholder="Tulis catatan internal…"></textarea>
          <button class="btn btn-sm btn-primary mt-2 w-100" id="btnAddNote">
            <i class="bi bi-plus-circle me-1"></i>Tambah Catatan
          </button>
        </div>
      </div>
    </div>

    <!-- Response Metadata -->
    <div class="card btk-card">
      <div class="card-header bg-transparent py-2">
        <span class="fw-semibold small"><i class="bi bi-info-circle me-1"></i>Metadata</span>
      </div>
      <ul class="list-group list-group-flush small">
        <li class="list-group-item d-flex justify-content-between">
          <span class="text-muted">Form Version</span>
          <span>v<?= e($response['version_id'] ?? $response['form_version_id'] ?? '1') ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          <span class="text-muted">User Agent</span>
          <span class="text-truncate ms-2" style="max-width:160px" title="<?= e($response['user_agent']) ?>"><?= e(substr($response['user_agent'] ?? '', 0, 30)) ?>…</span>
        </li>
        <?php if (!empty($response['referrer'])): ?>
        <li class="list-group-item d-flex justify-content-between">
          <span class="text-muted">Referrer</span>
          <a href="<?= e($response['referrer']) ?>" target="_blank" class="text-truncate ms-2" style="max-width:160px"><?= e(parse_url($response['referrer'], PHP_URL_HOST)) ?></a>
        </li>
        <?php endif; ?>
      </ul>
    </div>

  </div>
</div>

<!-- Modal Add Tag -->
<div class="modal fade" id="modalAddTag" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title">Tambah Tag</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label small">Nama Tag</label>
          <input type="text" id="tagInput" class="form-control form-control-sm" placeholder="Contoh: Penting" maxlength="50">
        </div>
        <div class="mb-2">
          <label class="form-label small">Warna</label>
          <input type="color" id="tagColor" class="form-control form-control-color form-control-sm" value="#5885B5">
        </div>
      </div>
      <div class="modal-footer py-2">
        <button class="btn btn-sm btn-primary" id="btnSaveTag">Simpan</button>
      </div>
    </div>
  </div>
</div>

<script>
var RESP_ID = <?= $response['id'] ?>;
var CSRF_NAME = '<?= $this->security->get_csrf_token_name() ?>';
var CSRF_HASH = '<?= $this->security->get_csrf_hash() ?>';

function updateCsrf(hash) { CSRF_HASH = hash; }

// ── Add Tag ──
document.getElementById('btnSaveTag').addEventListener('click', function() {
  var tag   = document.getElementById('tagInput').value.trim();
  var color = document.getElementById('tagColor').value;
  if (!tag) return btkToast('Nama tag wajib diisi.', 'warning');

  btkAjax('<?= site_url('responses/add_tag/') ?>' + RESP_ID, {tag_name: tag, color: color}, function(res) {
    if (res.status) {
      var span = document.createElement('span');
      span.className = 'badge me-1 mb-1 tag-badge';
      span.style.background = color;
      span.style.cursor = 'pointer';
      span.dataset.tag = tag;
      span.innerHTML = tag + ' <i class="bi bi-x ms-1 btn-remove-tag"></i>';
      span.querySelector('.btn-remove-tag').addEventListener('click', function() { removeTag(RESP_ID, tag, span); });
      document.getElementById('tagContainer').appendChild(span);
      bootstrap.Modal.getInstance(document.getElementById('modalAddTag')).hide();
      document.getElementById('tagInput').value = '';
      btkToast('Tag ditambahkan.', 'success');
    } else {
      btkToast(res.message, 'error');
    }
    if (res.csrf_hash) updateCsrf(res.csrf_hash);
  });
});

// ── Remove Tag ──
document.querySelectorAll('.btn-remove-tag').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var badge = this.closest('.tag-badge');
    removeTag(RESP_ID, badge.dataset.tag, badge);
  });
});

function removeTag(resp_id, tag_name, el) {
  btkAjax('<?= site_url('responses/remove_tag/') ?>' + resp_id, {tag_name: tag_name}, function(res) {
    if (res.status) { el.remove(); btkToast('Tag dihapus.', 'success'); }
    else btkToast(res.message, 'error');
    if (res.csrf_hash) updateCsrf(res.csrf_hash);
  });
}

// ── Add Note ──
document.getElementById('btnAddNote').addEventListener('click', function() {
  var note = document.getElementById('noteInput').value.trim();
  if (!note) return btkToast('Catatan tidak boleh kosong.', 'warning');

  btkAjax('<?= site_url('responses/add_note/') ?>' + RESP_ID, {note: note}, function(res) {
    if (res.status) {
      var d = res.data;
      var html = '<div class="note-item mb-3 pb-2 border-bottom" id="note-' + d.note_id + '">' +
        '<div class="d-flex justify-content-between align-items-start">' +
        '<strong class="small">' + d.author_name + '</strong>' +
        '<div class="d-flex align-items-center gap-1">' +
        '<span class="text-muted" style="font-size:.75rem">' + d.created_at + '</span>' +
        '<button class="btn btn-xs text-danger p-0 ms-1 btn-delete-note" data-note-id="' + d.note_id + '"><i class="bi bi-x"></i></button>' +
        '</div></div>' +
        '<p class="mb-0 small mt-1" style="white-space:pre-line">' + d.note + '</p></div>';
      document.getElementById('notesList').insertAdjacentHTML('beforeend', html);
      var empty = document.getElementById('notesEmptyMsg');
      if (empty) empty.remove();
      document.getElementById('noteInput').value = '';
      btkToast('Catatan disimpan.', 'success');
      // Rebind delete on new note
      document.getElementById('note-' + d.note_id).querySelector('.btn-delete-note').addEventListener('click', deleteNoteHandler);
    } else {
      btkToast(res.message, 'error');
    }
    if (res.csrf_hash) updateCsrf(res.csrf_hash);
  });
});

// ── Delete Note ──
function deleteNoteHandler() {
  var noteId = this.dataset.noteId;
  var el = document.getElementById('note-' + noteId);
  btkAjax('<?= site_url('responses/delete_note/') ?>' + noteId, {}, function(res) {
    if (res.status) { el.remove(); btkToast('Catatan dihapus.', 'success'); }
    else btkToast(res.message, 'error');
  });
}
document.querySelectorAll('.btn-delete-note').forEach(function(btn) {
  btn.addEventListener('click', deleteNoteHandler);
});

// ── Delete Response ──
document.querySelectorAll('.btn-delete-resp').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var id = this.dataset.id;
    btkConfirm('Pindahkan ke sampah?', 'Respons dapat dipulihkan dari halaman Sampah.', function() {
      window.location = '<?= site_url('responses/delete/') ?>' + id;
    }, 'warning');
  });
});

// Generic AJAX helper using batakun-core.js CSRF
function btkAjax(url, postData, callback) {
  postData[CSRF_NAME] = CSRF_HASH;
  fetch(url, {
    method: 'POST',
    headers: {'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded'},
    body: new URLSearchParams(postData)
  }).then(function(r) { return r.json(); }).then(callback).catch(function() { btkToast('Terjadi kesalahan jaringan.', 'error'); });
}
</script>
