<?php defined('BASEPATH') OR exit('No direct script access allowed');
$form = $bundle['form'];
$settings = $bundle['settings'];
?>

<!-- Builder Top Bar -->
<div class="card btk-card mb-3">
  <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex align-items-center gap-2">
      <a href="<?= site_url('forms') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
      <div>
        <div class="fw-bold"><?= e($form->title) ?></div>
        <div class="small text-muted">
          Status: <?= btk_status_badge($form->status) ?> &bull;
          <span id="btkSaveStatus" class="text-success"><i class="bi bi-cloud-check"></i> Tersimpan</span>
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <button type="button" id="btnUndo" class="btn btn-sm btn-outline-secondary" title="Undo" disabled><i class="bi bi-arrow-counterclockwise"></i></button>
      <button type="button" id="btnRedo" class="btn btn-sm btn-outline-secondary" title="Redo" disabled><i class="bi bi-arrow-clockwise"></i></button>
      <button type="button" id="btnSaveBuilder" class="btn btn-sm btn-btk-primary"><i class="bi bi-save me-1"></i> Simpan</button>
      <button type="button" class="btn btn-sm btn-outline-primary" title="Impor Pertanyaan dari Word" data-bs-toggle="modal" data-bs-target="#modalImportWordForm">
        <i class="bi bi-file-earmark-word me-1"></i> Impor Word
      </button>
      <button type="button" id="btnShareForm" class="btn btn-sm btn-outline-success" title="Bagikan Tautan Kustom" data-bs-toggle="modal" data-bs-target="#modalShareBuilder">
        <i class="bi bi-share me-1"></i> Bagikan Link
      </button>
      <a href="<?= site_url('forms/preview/' . $form->id) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="bi bi-eye me-1"></i> Preview</a>
      <a href="<?= site_url('forms/export_pdf/' . $form->id) ?>" class="btn btn-sm btn-outline-secondary" title="Ekspor PDF (Dompdf)"><i class="bi bi-file-earmark-pdf me-1"></i> PDF</a>
      <a href="<?= site_url('forms/publish/' . $form->id . '?back=builder') ?>" class="btn btn-sm <?= $form->status === 'published' ? 'btn-warning' : 'btn-btk-sage' ?>">
        <i class="bi <?= $form->status === 'published' ? 'bi-pause-circle' : 'bi-send' ?> me-1"></i>
        <?= $form->status === 'published' ? 'Unpublish' : 'Publish' ?>
      </a>
    </div>
  </div>
</div>

<!-- Builder Tabs -->
<ul class="nav nav-pills mb-3 gap-2" id="builderTabs" role="tablist">
  <li class="nav-item">
    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabQuestions" type="button"><i class="bi bi-ui-checks me-1"></i> Pertanyaan &amp; Bagian</button>
  </li>
  <li class="nav-item">
    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabLogic" type="button"><i class="bi bi-diagram-3 me-1"></i> Conditional Logic</button>
  </li>
  <li class="nav-item">
    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabSettings" type="button"><i class="bi bi-sliders me-1"></i> Pengaturan &amp; Tema</button>
  </li>
  <li class="nav-item">
    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabShare" type="button"><i class="bi bi-link-45deg me-1"></i> Tautan Kustom &amp; Sharing</button>
  </li>
</ul>

<div class="tab-content">
  <!-- TAB 1: Pertanyaan & Section -->
  <div class="tab-pane fade show active" id="tabQuestions">
    <div class="row g-3">
      <!-- Palet 27 Jenis Pertanyaan -->
      <div class="col-lg-3">
        <div class="card btk-card sticky-top" style="top: 76px; max-height: calc(100vh - 96px); overflow-y: auto;">
          <div class="card-header bg-transparent fw-bold small py-2">
            <i class="bi bi-plus-square me-1"></i> Tambah Pertanyaan (27 Tipe)
          </div>
          <div class="card-body p-2">
            <div class="row g-1">
              <?php foreach ($question_types as $tkey => $tinfo): ?>
                <div class="col-6">
                  <div class="btn btn-sm btn-outline-secondary w-100 text-start text-truncate btn-add-q pal-draggable-q"
                       draggable="true"
                       data-type="<?= e($tkey) ?>" title="Klik atau Seret ke Kanvas: <?= e($tinfo['label']) ?>" style="font-size:0.76rem; cursor: grab;">
                    <i class="bi <?= e($tinfo['icon']) ?> me-1"></i><?= e($tinfo['label']) ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Kanvas Builder -->
      <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="small text-muted">Seret ikon <i class="bi bi-grip-vertical"></i> untuk mengurutkan pertanyaan.</div>
          <button type="button" id="btnAddSection" class="btn btn-sm btn-outline-primary"><i class="bi bi-folder-plus me-1"></i> Tambah Bagian (Section)</button>
        </div>
        <div id="builderSectionsContainer"></div>
      </div>
    </div>
  </div>

  <!-- TAB 2: Conditional Logic -->
  <div class="tab-pane fade" id="tabLogic">
    <div class="card btk-card">
      <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <div>
          <h6 class="fw-bold mb-0">Aturan Conditional Logic</h6>
          <div class="small text-muted">Atur tampilan pertanyaan, lompat bagian, nilai otomatis, atau pesan berdasarkan jawaban.</div>
        </div>
        <button type="button" id="btnAddCondition" class="btn btn-sm btn-btk-primary"><i class="bi bi-plus-circle me-1"></i> Tambah Aturan</button>
      </div>
      <div class="card-body" id="builderConditionsContainer"></div>
    </div>
  </div>

  <!-- TAB 3: Pengaturan & Tema -->
  <div class="tab-pane fade" id="tabSettings">
    <div class="card btk-card">
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Judul Formulir</label>
          <input type="text" id="setFormTitle" class="form-control builder-meta" value="<?= e($form->title) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Jenis Formulir</label>
          <select id="setFormType" class="form-select builder-meta">
            <?php foreach (array('general' => 'Umum', 'survey' => 'Survei', 'quiz' => 'Kuis', 'complaint' => 'Pengaduan', 'report' => 'Laporan', 'registration' => 'Pendaftaran', 'attendance' => 'Absensi', 'evaluation' => 'Evaluasi') as $k => $lbl): ?>
              <option value="<?= $k ?>" <?= $form->form_type === $k ? 'selected' : '' ?>><?= $lbl ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Deskripsi</label>
          <textarea id="setFormDesc" rows="2" class="form-control builder-meta"><?= e($form->description) ?></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Privasi</label>
          <select id="setVisibility" class="form-select builder-meta">
            <option value="public" <?= $form->visibility === 'public' ? 'selected' : '' ?>>Publik</option>
            <option value="private" <?= $form->visibility === 'private' ? 'selected' : '' ?>>Privat (Wajib Login)</option>
            <option value="token_only" <?= $form->visibility === 'token_only' ? 'selected' : '' ?>>Token Khusus</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Jadwal Mulai</label>
          <input type="datetime-local" id="setPublishStart" class="form-control builder-meta" value="<?= $form->publish_start_at ? date('Y-m-d\TH:i', strtotime($form->publish_start_at)) : '' ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Jadwal Selesai</label>
          <input type="datetime-local" id="setPublishEnd" class="form-control builder-meta" value="<?= $form->publish_end_at ? date('Y-m-d\TH:i', strtotime($form->publish_end_at)) : '' ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Batas Maksimal Respons</label>
          <input type="number" id="setMaxResponses" class="form-control builder-meta" value="<?= e($form->max_responses) ?>" placeholder="Tak terbatas">
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Warna Tema</label>
          <input type="color" id="setThemeColor" class="form-control form-control-color w-100 builder-meta" value="<?= e($form->theme_color ?: '#344E41') ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Warna Aksen</label>
          <input type="color" id="setAccentColor" class="form-control form-control-color w-100 builder-meta" value="<?= e($form->accent_color ?: '#5885B5') ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Gambar Header / Kop Surat</label>
          <input type="file" id="inputHeaderImage" class="form-control form-control-sm" accept="image/*">
        </div>
        <div class="col-12">
          <div class="row g-2 align-items-end border rounded p-2 bg-light">
            <div class="col-12"><div class="small text-muted"><i class="bi bi-aspect-ratio me-1"></i>Ukuran &amp; posisi gambar header/kop surat (kosong = lebar penuh 100% / tinggi otomatis)</div></div>
            <div class="col-6 col-md-2">
              <label class="form-label small">Lebar (px)</label>
              <input type="number" id="setHeaderImageWidth" class="form-control form-control-sm builder-meta" min="1" max="4000" placeholder="100%" value="<?= e(isset($form->header_image_width) && $form->header_image_width ? $form->header_image_width : '') ?>">
            </div>
            <div class="col-6 col-md-2">
              <label class="form-label small">Tinggi (px)</label>
              <input type="number" id="setHeaderImageHeight" class="form-control form-control-sm builder-meta" min="1" max="4000" placeholder="otomatis" value="<?= e(isset($form->header_image_height) && $form->header_image_height ? $form->header_image_height : '') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label small">Posisi</label>
              <select id="setHeaderImagePosition" class="form-select form-select-sm builder-meta">
                <?php $hpos = isset($form->header_image_position) ? $form->header_image_position : 'center'; ?>
                <option value="left" <?= $hpos==='left'?'selected':'' ?>>Kiri</option>
                <option value="center" <?= $hpos==='center'?'selected':'' ?>>Tengah</option>
                <option value="right" <?= $hpos==='right'?'selected':'' ?>>Kanan</option>
                <option value="top" <?= $hpos==='top'?'selected':'' ?>>Atas / Kop Surat (lebar penuh)</option>
              </select>
            </div>
            <div class="col-md-4"><div class="form-text small">Lebar/tenggi kustom + posisi kiri/tengah/kanan, atau kop surat atas lebar penuh.</div></div>
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Judul Konfirmasi</label>
          <input type="text" id="setConfTitle" class="form-control builder-meta" value="<?= e($settings ? $settings->confirmation_title : 'Terima Kasih!') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">URL Redirect Setelah Submit (opsional)</label>
          <input type="url" id="setRedirectUrl" class="form-control builder-meta" value="<?= e($settings ? $settings->redirect_url : '') ?>">
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Pesan Konfirmasi</label>
          <textarea id="setConfMsg" rows="2" class="form-control builder-meta"><?= e($settings ? $settings->confirmation_message : '') ?></textarea>
        </div>
        <div class="col-12 d-flex flex-wrap gap-4 pt-2">
          <div class="form-check form-switch">
            <input class="form-check-input builder-meta" type="checkbox" id="setProgressBar" <?= ($settings && $settings->show_progress_bar) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="setProgressBar">Tampilkan Progress Bar</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input builder-meta" type="checkbox" id="setAllowDraft" <?= ($settings && $settings->allow_draft) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="setAllowDraft">Izinkan Simpan Draft</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input builder-meta" type="checkbox" id="setLimitOneResponse" <?= ($settings && $settings->limit_one_response) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="setLimitOneResponse">1 perangkat hanya bisa mengisi 1 kali</label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input builder-meta" type="checkbox" id="setCollectEmail" <?= ($settings && $settings->collect_email) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="setCollectEmail">Kumpulkan Email Responden</label>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- TAB 4: Tautan Kustom & Sharing -->
  <div class="tab-pane fade" id="tabShare">
    <div class="card btk-card">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-1"><i class="bi bi-link-45deg text-primary me-2"></i>Pengaturan Tautan Kustom (Custom URL Sharing)</h5>
        <p class="text-muted small mb-4">Ubah slug tautan untuk membuat alamat URL formulir yang ramah pengguna, mudah diingat, dan dapat diakses langsung.</p>

        <div class="row g-4">
          <div class="col-md-7">
            <div class="mb-4">
              <label class="form-label fw-bold text-success">
                <i class="bi bi-lightning-charge-fill me-1"></i>Tautan Langsung Kustom (Direct Custom Link)
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light text-muted font-monospace"><?= site_url() ?></span>
                <input type="text" id="setCustomSlug" class="form-control font-monospace builder-meta fw-bold text-primary" value="<?= e($form->slug) ?>" placeholder="slug-kustom-anda">
                <button type="button" class="btn btn-outline-success" onclick="copySlugLink('setCustomSlug', '<?= site_url() ?>')">
                  <i class="bi bi-clipboard me-1"></i>Salin
                </button>
              </div>
              <div class="form-text small">
                Responden dapat langsung mengakses formulir di <code><?= site_url() ?><span id="slugLivePreview"><?= e($form->slug) ?></span></code> tanpa perlu mengetik <code>/f/</code>.
              </div>
            </div>

            <div class="mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input builder-meta" type="checkbox" id="setListedPublic" <?= !empty($form->is_listed_public) ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="setListedPublic">
                  <i class="bi bi-globe me-1"></i>Tampilkan di halaman Form Publik
                </label>
              </div>
              <div class="form-text small">
                Jika aktif (dan Privasi = Publik + status Dipublikasikan), formulir muncul di <a href="<?= site_url('form-publik') ?>" target="_blank"><?= site_url('form-publik') ?></a> agar publik bisa melihatnya tanpa perlu tahu link. Tetap dapat diakses via link saat ini.
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold text-muted">
                <i class="bi bi-link me-1"></i>Tautan Standar Sistem
              </label>
              <div class="input-group input-group-sm">
                <input type="text" id="setStandardUrl" class="form-control bg-light font-monospace" value="<?= site_url('f/' . $form->slug) ?>" readonly>
                <button type="button" class="btn btn-outline-secondary" onclick="copyStandardUrl('setStandardUrl')">
                  <i class="bi bi-clipboard me-1"></i>Salin
                </button>
              </div>
            </div>

            <div class="alert alert-info border-0 bg-info-subtle small mt-4">
              <i class="bi bi-info-circle me-1"></i> <strong>Tips:</strong> Gunakan kata yang singkat, huruf kecil, dan gunakan tanda minus (-) sebagai pemisah kata. Contoh: <code>formaduan</code>, <code>survei-kepuasan-2026</code>.
            </div>
          </div>

          <div class="col-md-5">
            <div class="card bg-light border-0 p-3 rounded-3 text-center">
              <h6 class="fw-bold mb-2">Akses Cepat</h6>
              <p class="text-muted small mb-3">Buka formulir di tab baru untuk mencoba tampilan publik.</p>
              <a href="<?= site_url($form->slug) ?>" id="btnPreviewDirect" target="_blank" class="btn btn-primary mb-2">
                <i class="bi bi-box-arrow-up-right me-1"></i> Buka Tautan Langsung
              </a>
              <a href="<?= site_url('f/' . $form->slug) ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                Buka Tautan Standar (/f/<?= e($form->slug) ?>)
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Quick Share (From Topbar Button) -->
<div class="modal fade" id="modalShareBuilder" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title"><i class="bi bi-share me-1 text-primary"></i>Bagikan Tautan Formulir</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-3 fw-bold"><?= e($form->title) ?></p>

        <!-- Direct Custom Link -->
        <div class="mb-3">
          <label class="form-label small fw-bold text-success mb-1">
            <i class="bi bi-lightning-charge-fill me-1"></i>Tautan Langsung Kustom (Direct Custom Link)
          </label>
          <div class="input-group input-group-sm">
            <input type="text" id="shareBuilderDirect" class="form-control bg-light font-monospace" value="<?= site_url($form->slug) ?>" readonly>
            <button class="btn btn-outline-success" type="button" onclick="copyStandardUrl('shareBuilderDirect')">
              <i class="bi bi-clipboard me-1"></i>Salin
            </button>
          </div>
          <div class="form-text small" style="font-size:.78rem">Format singkat: langsung membuka form tanpa /f/</div>
        </div>

        <!-- Standard Link -->
        <div class="mb-3">
          <label class="form-label small fw-semibold text-muted mb-1">
            <i class="bi bi-link-45deg me-1"></i>Tautan Standar
          </label>
          <div class="input-group input-group-sm">
            <input type="text" id="shareBuilderStd" class="form-control bg-light font-monospace" value="<?= site_url('f/' . $form->slug) ?>" readonly>
            <button class="btn btn-outline-primary" type="button" onclick="copyStandardUrl('shareBuilderStd')">
              <i class="bi bi-clipboard me-1"></i>Salin
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer py-2">
        <a href="<?= site_url($form->slug) ?>" target="_blank" class="btn btn-sm btn-primary">
          <i class="bi bi-box-arrow-up-right me-1"></i>Buka Formulir
        </a>
      </div>
    </div>
  </div>
</div>

<script>
function copySlugLink(inputId, baseUrl) {
  var slug = document.getElementById(inputId).value.trim();
  if (!baseUrl.endsWith('/')) baseUrl += '/';
  var fullUrl = baseUrl + slug;
  navigator.clipboard.writeText(fullUrl).then(function() {
    if (window.BATAKUN && window.BATAKUN.toast) {
      window.BATAKUN.toast('Tautan kustom berhasil disalin!', 'success');
    } else {
      window.alert('Tautan kustom berhasil disalin!');
    }
  }).catch(function() {
    document.execCommand('copy');
    window.alert('Tautan kustom berhasil disalin!');
  });
}

function copyStandardUrl(inputId) {
  var val = document.getElementById(inputId).value;
  navigator.clipboard.writeText(val).then(function() {
    if (window.BATAKUN && window.BATAKUN.toast) {
      window.BATAKUN.toast('Tautan berhasil disalin!', 'success');
    } else {
      window.alert('Tautan berhasil disalin!');
    }
  }).catch(function() {
    document.execCommand('copy');
    window.alert('Tautan berhasil disalin!');
  });
}

document.addEventListener('DOMContentLoaded', function() {
  var slugInput = document.getElementById('setCustomSlug');
  if (slugInput) {
    slugInput.addEventListener('input', function() {
      var val = this.value.trim().toLowerCase().replace(/[^a-z0-9-_]/g, '-');
      document.getElementById('slugLivePreview').textContent = val;
      var baseUrl = '<?= site_url() ?>';
      if (!baseUrl.endsWith('/')) baseUrl += '/';
      var direct = baseUrl + val;
      var std = baseUrl + 'f/' + val;
      document.getElementById('setStandardUrl').value = std;
      document.getElementById('btnPreviewDirect').href = direct;
      var sbDirect = document.getElementById('shareBuilderDirect');
      if (sbDirect) sbDirect.value = direct;
      var sbStd = document.getElementById('shareBuilderStd');
      if (sbStd) sbStd.value = std;
    });
  }
});
</script>

<script>
window.BTK_BUILDER_INIT = {
  formId: <?= (int) $form->id ?>,
  saveUrl: '<?= site_url('forms/save_builder/' . $form->id) ?>',
  uploadHeaderUrl: '<?= site_url('forms/upload_header/' . $form->id) ?>',
  questionTypes: <?= json_encode($question_types) ?>,
  sections: <?= json_encode(array_map(function ($s) {
    return array('client_id' => (string) $s->id, 'title' => $s->title, 'description' => $s->description);
  }, $bundle['sections'])) ?>,
  questions: <?= json_encode(array_map(function ($q) {
    return array(
      'client_id' => (string) $q->id,
      'section_client_id' => (string) $q->section_id,
      'question_key' => $q->question_key,
      'question_type' => $q->question_type,
      'label' => $q->label,
      'description' => (string) $q->description,
      'placeholder' => (string) $q->placeholder,
      'is_required' => (int) $q->is_required,
      'points' => (float) $q->points,
      'correct_answer' => (string) $q->correct_answer,
      'validation' => $q->validation ?: array(),
      'settings' => $q->settings ?: array(),
      'options' => array_map(function ($o) {
        return array('option_label' => $o->option_label, 'option_value' => $o->option_value, 'is_correct' => (int) $o->is_correct);
      }, $q->options),
    );
  }, $bundle['questions'])) ?>,
  conditions: <?= json_encode(array_map(function ($c) {
    return array(
      'rule_group' => $c->rule_group,
      'logic_operator' => $c->logic_operator,
      'source_client_id' => (string) $c->source_question_id,
      'operator' => $c->operator,
      'compare_value' => (string) $c->compare_value,
      'action_type' => $c->action_type,
      'target_q_client_id' => $c->target_question_id ? (string) $c->target_question_id : '',
      'target_s_client_id' => $c->target_section_id ? (string) $c->target_section_id : '',
      'action_value' => (string) $c->action_value,
    );
  }, $bundle['conditions'])) ?>
};
</script>
<!-- Modal Import Word Formulir -->
<div class="modal fade" id="modalImportWordForm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="<?= site_url('forms/import_word/' . $form->id) ?>" enctype="multipart/form-data" class="modal-content">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      <div class="modal-header">
        <h6 class="modal-title fw-bold"><i class="bi bi-file-earmark-word me-1 text-primary"></i>Impor Pertanyaan dari Word (.docx)</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-light border small d-flex justify-content-between align-items-center gap-2 mb-3">
          <div>
            <div class="fw-semibold">Gunakan template Word resmi BATAKUN.</div>
            <div class="text-muted">Pertanyaan akan ditambahkan ke bagian pertama formulir ini.</div>
          </div>
          <a href="<?= site_url('forms/word_template') ?>" class="btn btn-sm btn-success text-nowrap">
            <i class="bi bi-download me-1"></i>Template
          </a>
        </div>
        <label class="form-label small fw-semibold">Pilih Berkas Word <span class="text-danger">*</span></label>
        <input type="file" name="word_file" class="form-control form-control-sm" accept=".docx,.doc" required>
        <div class="form-text small">Format: <code>.docx</code> atau <code>.doc</code> (maksimal 10 MB).</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm btn-btk-primary"><i class="bi bi-upload me-1"></i>Impor Sekarang</button>
      </div>
    </form>
  </div>
</div>

<link rel="stylesheet" href="<?= base_url('application/third_party/summernote/summernote-bs5.min.css') ?>">
<script src="<?= base_url('assets/plugins/sortablejs/Sortable.min.js') ?>"></script>
<script src="<?= base_url('assets/js/form-builder.js') ?>"></script>
