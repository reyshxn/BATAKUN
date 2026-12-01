<?php defined('BASEPATH') OR exit('No direct script access allowed');
$form = $bundle['form'];
$settings = $bundle['settings'];
$sections = $bundle['sections'];
$questions = $bundle['questions'];
$q_by_sec = array();
foreach ($questions as $q) {
    $q_by_sec[(int) $q->section_id][] = $q;
}
?>
<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <?php if (!empty($branding->favicon_path)): ?>
    <link rel="icon" href="<?= base_url($branding->favicon_path) ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('application/third_party/summernote/summernote-bs5.min.css') ?>">
</head>
<body style="background-color: var(--btk-sage-bg);">
<div class="container py-4 py-md-5" style="max-width: 780px;">
  <?php if (!empty($is_preview)): ?>
    <div class="alert alert-warning d-flex justify-content-between align-items-center rounded-3 mb-3">
      <span><i class="bi bi-eye me-1"></i> <strong>Mode Preview</strong> — Pengiriman formulir dinonaktifkan.</span>
      <a href="<?= site_url('forms/builder/' . $form->id) ?>" class="btn btn-sm btn-outline-dark">Kembali ke Builder</a>
    </div>
  <?php endif; ?>

  <div class="card btk-card overflow-hidden mb-3" style="border-top: 6px solid <?= e($form->theme_color ?: '#344E41') ?>;">
    <?php if (!empty($form->header_image)): ?>
      <?php
        $hw = !empty($form->header_image_width) ? (int) $form->header_image_width : null;
        $hh = !empty($form->header_image_height) ? (int) $form->header_image_height : null;
        $hpos = !empty($form->header_image_position) ? $form->header_image_position : 'center';
        if ($hpos === 'top') {
          // Kop surat: lebar penuh di atas formulir.
          $imgStyle = 'width:100%;height:' . ($hh ? $hh . 'px' : 'auto') . ';object-fit:cover;display:block;';
          $wrapStyle = 'width:100%;';
        } else {
          $imgStyle = 'width:' . ($hw ? $hw . 'px' : '100%') . ';height:' . ($hh ? $hh . 'px' : 'auto') . ';max-width:100%;object-fit:cover;display:block;';
          if ($hpos === 'left')      { $wrapStyle = 'width:100%;margin-right:auto;margin-left:0;'; }
          elseif ($hpos === 'right') { $wrapStyle = 'width:100%;margin-left:auto;margin-right:0;'; }
          else                       { $wrapStyle = 'width:100%;margin-left:auto;margin-right:auto;text-align:center;'; }
          if ($hw) { $wrapStyle .= 'width:' . $hw . 'px;max-width:100%;'; }
        }
      ?>
      <div class="form-header-img-wrap" style="<?= e($wrapStyle) ?>">
        <img src="<?= base_url($form->header_image) ?>" alt="Header / Kop Surat" class="form-header-image" style="<?= e($imgStyle) ?>">
      </div>
    <?php endif; ?>
    <div class="card-body p-4">
      <h3 class="fw-bold mb-2"><?= e($form->title) ?></h3>
      <?php if (!empty($form->description)): ?>
        <p class="text-muted mb-0"><?= nl2br(e($form->description)) ?></p>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($settings && $settings->show_progress_bar && count($sections) > 1): ?>
    <div class="progress mb-3 rounded-pill" style="height: 18px;">
      <div id="btkProgressBar" class="progress-bar" style="background-color: <?= e($form->accent_color ?: '#5885B5') ?>; width: 0%;">0%</div>
    </div>
  <?php endif; ?>

  <div id="btkLogicAlert" class="alert alert-info d-none rounded-3"></div>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger rounded-3"><?= e($this->session->flashdata('error')) ?></div>
  <?php endif; ?>

  <?php $form_errors = $this->session->flashdata('form_errors'); if (!empty($form_errors)): ?>
    <div class="alert alert-danger rounded-3 mb-3" role="alert" id="btkFormErrors">
      <strong><i class="bi bi-exclamation-triangle me-1"></i>Formulir belum dapat dikirim:</strong>
      <ul class="mb-0 mt-2 ps-3">
        <?php foreach ($form_errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <?php $form_post = $this->session->flashdata('form_post'); ?>
  <?php $old_answers = (is_array($form_post) && isset($form_post['answers']) && is_array($form_post['answers'])) ? $form_post['answers'] : array(); ?>

  <form method="post" action="<?= e($submit_url) ?>" enctype="multipart/form-data" id="btkPublicForm">
    <input type="hidden" name="<?= e($this->security->get_csrf_token_name()) ?>" value="<?= e($this->security->get_csrf_hash()) ?>">
    <input type="hidden" name="version_id" value="<?= (int) $bundle['version_id'] ?>">
    <input type="hidden" name="started_at" value="<?= date('Y-m-d H:i:s') ?>">
    <input type="hidden" name="_device_id" id="btkDeviceId" value="">
    <?php if (!empty($draft_token)): ?>
      <input type="hidden" name="draft_token" value="<?= e($draft_token) ?>">
    <?php endif; ?>

    <?php if ($settings && $settings->collect_email): ?>
      <div class="card btk-card mb-3">
        <div class="card-body p-4">
          <label class="form-label fw-semibold">Email Responden <span class="text-danger">*</span></label>
          <input type="email" name="respondent_email" class="form-control" required placeholder="nama@email.com">
        </div>
      </div>
    <?php endif; ?>

    <?php foreach ($sections as $sidx => $sec): ?>
      <div class="btk-public-section <?= $sidx > 0 ? 'd-none' : '' ?>">
        <?php if (count($sections) > 1 || !empty($sec->description)): ?>
          <div class="card btk-card mb-3">
            <div class="card-body px-4 py-3" style="border-left: 4px solid <?= e($form->accent_color ?: '#5885B5') ?>;">
              <h5 class="fw-bold mb-1"><?= e($sec->title) ?></h5>
              <?php if (!empty($sec->description)): ?>
                <div class="small text-muted"><?= e($sec->description) ?></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php
        $sec_questions = isset($q_by_sec[(int) $sec->id]) ? $q_by_sec[(int) $sec->id] : array();
        foreach ($sec_questions as $q):
          $name = 'answers[' . (int) $q->id . ']';
          $req = $q->is_required ? 'data-req="1" required' : '';
          $saved = isset($draft_data[$q->id]) ? $draft_data[$q->id] : (isset($old_answers[$q->id]) ? $old_answers[$q->id] : $q->default_value);
        ?>
          <div class="card btk-card mb-3 btk-q-item" data-q-id="<?= (int) $q->id ?>">
            <div class="card-body p-4">
              <?php if ($q->question_type === 'heading'): ?>
                <h5 class="fw-bold mb-1"><?= btk_rich_html($q->label) ?></h5>
                <?php if ($q->description): ?><p class="text-muted small mb-0"><?= e($q->description) ?></p><?php endif; ?>
              <?php elseif ($q->question_type === 'description'): ?>
                <p class="mb-0 text-muted"><?= btk_rich_html($q->label) ?></p>
              <?php elseif ($q->question_type === 'section_break'): ?>
                <hr class="my-2">
              <?php elseif ($q->question_type === 'hidden'): ?>
                <input type="hidden" name="<?= $name ?>" value="<?= e($saved) ?>">
              <?php else: ?>
                <label class="form-label fw-semibold mb-1">
                  <?= btk_rich_html($q->label) ?>
                  <?php if ($q->is_required): ?><span class="text-danger">*</span><?php endif; ?>
                </label>
                <?php if (!empty($q->description)): ?>
                  <div class="small text-muted mb-2"><?= e($q->description) ?></div>
                <?php endif; ?>

                <?php switch ($q->question_type):
                  case 'short_answer':
                  case 'paragraph': ?>
                    <textarea name="<?= $name ?>" rows="<?= $q->question_type === 'paragraph' ? 4 : 2 ?>" class="form-control btk-answer-sn" data-sn-height="<?= $q->question_type === 'paragraph' ? 140 : 85 ?>" placeholder="<?= e($q->placeholder ?: 'Tulis jawaban Anda...') ?>" <?= $req ? 'data-sn-required="1"' : '' ?>><?= e($saved) ?></textarea>
                    <?php break;
                  case 'multiple_choice':
                  case 'image_choice':
                    foreach ($q->options as $o): ?>
                      <div class="form-check mb-1">
                        <input class="form-check-input" type="radio" name="<?= $name ?>" value="<?= e($o->option_value) ?>" <?= $saved === $o->option_value ? 'checked' : '' ?> <?= $req ?>>
                        <label class="form-check-label"><?= e($o->option_label) ?></label>
                      </div>
                    <?php endforeach;
                    break;
                  case 'checkboxes':
                  case 'ranking':
                    $saved_arr = is_array($saved) ? $saved : array();
                    foreach ($q->options as $o): ?>
                      <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="<?= $name ?>[]" value="<?= e($o->option_value) ?>" <?= in_array($o->option_value, $saved_arr, true) ? 'checked' : '' ?>>
                        <label class="form-check-label"><?= e($o->option_label) ?></label>
                      </div>
                    <?php endforeach;
                    break;
                  case 'dropdown': ?>
                    <select name="<?= $name ?>" class="form-select" <?= $req ?>>
                      <option value="">-- Pilih --</option>
                      <?php foreach ($q->options as $o): ?>
                        <option value="<?= e($o->option_value) ?>" <?= $saved === $o->option_value ? 'selected' : '' ?>><?= e($o->option_label) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <?php break;
                  case 'yes_no': ?>
                    <div class="d-flex gap-3">
                      <div class="form-check"><input class="form-check-input" type="radio" name="<?= $name ?>" value="Ya" <?= $req ?>><label class="form-check-label">Ya</label></div>
                      <div class="form-check"><input class="form-check-input" type="radio" name="<?= $name ?>" value="Tidak" <?= $req ?>><label class="form-check-label">Tidak</label></div>
                    </div>
                    <?php break;
                  case 'linear_scale':
                  case 'rating': ?>
                    <div class="d-flex flex-wrap gap-2">
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <label class="btn btn-outline-secondary btn-sm">
                          <input type="radio" name="<?= $name ?>" value="<?= $i ?>" <?= $req ?>> <?= $i ?>
                        </label>
                      <?php endfor; ?>
                    </div>
                    <?php break;
                  case 'nps': ?>
                    <div class="d-flex flex-wrap gap-1">
                      <?php for ($i = 0; $i <= 10; $i++): ?>
                        <label class="btn btn-outline-primary btn-sm">
                          <input type="radio" name="<?= $name ?>" value="<?= $i ?>" <?= $req ?>> <?= $i ?>
                        </label>
                      <?php endfor; ?>
                    </div>
                    <?php break;
                  case 'signature': ?>
                    <div class="border rounded-3 p-2 bg-white">
                      <canvas class="btk-sig-canvas w-100" height="140" style="border:1px dashed #cbd5e1;"></canvas>
                      <input type="hidden" name="<?= $name ?>" class="btk-sig-input" <?= $req ?>>
                      <button type="button" class="btn btn-sm btn-outline-secondary mt-1 btn-clear-sig">Bersihkan Tanda Tangan</button>
                    </div>
                    <?php break;
                  case 'file_upload':
                  case 'image_upload': ?>
                    <input type="file" name="file_q_<?= (int) $q->id ?>" class="form-control" <?= $q->question_type === 'image_upload' ? 'accept="image/*"' : '' ?> <?= $req ?>>
                    <?php break;
                  default:
                    $type_map = array('number' => 'number', 'email' => 'email', 'phone' => 'tel', 'url' => 'url', 'date' => 'date', 'time' => 'time', 'datetime' => 'datetime-local');
                    $html_type = isset($type_map[$q->question_type]) ? $type_map[$q->question_type] : 'text';
                    ?>
                    <input type="<?= $html_type ?>" name="<?= $name ?>" value="<?= e($saved) ?>" class="form-control" placeholder="<?= e($q->placeholder) ?>" <?= $req ?>>
                <?php endswitch; ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <div class="d-flex justify-content-between align-items-center mt-3">
      <div>
        <button type="button" id="btnPrevSec" class="btn btn-outline-secondary d-none"><i class="bi bi-arrow-left"></i> Sebelumnya</button>
      </div>
      <div class="d-flex gap-2">
        <button type="button" id="btnNextSec" class="btn btn-btk-primary d-none">Berikutnya <i class="bi bi-arrow-right"></i></button>
        <?php if (empty($is_preview)): ?>
          <button type="submit" id="btnSubmitForm" class="btn btn-btk-sage px-4 fw-semibold">
            <i class="bi bi-send me-1"></i> Kirim Jawaban
          </button>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <?php if ($branding->public_form_branding): ?>
    <div class="text-center small text-muted mt-4">
      Didukung oleh <strong><?= e($branding->app_name) ?></strong> &bull; <?= e($branding->tagline) ?>
    </div>
  <?php endif; ?>
</div>

<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script>
window.BTK_PUBLIC_FORM = {
  conditions: <?= json_encode($bundle['conditions']) ?>
};
</script>
<script src="<?= base_url('assets/js/logic-engine.js?v=' . @filemtime(FCPATH . 'assets/js/logic-engine.js')) ?>"></script>
<script>
// 1 device = 1 submission: stable localStorage id + server IP check.
(function(){
  function deviceId(){
    try {
      var id = window.localStorage.getItem('btk-device-id');
      if (!id) { id = 'dev-' + (Date.now().toString(36)) + '-' + Math.random().toString(36).slice(2, 10); window.localStorage.setItem('btk-device-id', id); }
      return id;
    } catch (e) { return ''; }
  }
  var el = document.getElementById('btkDeviceId');
  if (el) el.value = deviceId();
})();
</script>
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('application/third_party/summernote/summernote-bs5.min.js') ?>"></script>
<script>
(function ($) {
  if (!$ || !$.fn || !$.fn.summernote) return;
  $(function () {
    $('.btk-answer-sn').each(function () {
      var $el = $(this);
      var h = parseInt($el.attr('data-sn-height') || '110', 10);
      $el.summernote({
        height: h,
        minHeight: 70,
        maxHeight: 350,
        dialogsInBody: true,
        placeholder: $el.attr('placeholder') || 'Tulis jawaban Anda...',
        toolbar: [
          ['font', ['bold', 'italic', 'underline', 'clear']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['insert', ['link', 'picture']],
          ['view', ['codeview']]
        ]
      });
    });

    $('#btkPublicForm').on('submit', function (e) {
      var invalid = null;
      $('.btk-answer-sn[data-sn-required="1"]').each(function () {
        var $el = $(this);
        if ($el.closest('.btk-q-item').hasClass('d-none')) return;
        var html = $el.summernote('code') || '';
        var plain = $('<div>').html(html).text().replace(/\u00a0/g, ' ').trim();
        var hasImg = /<img\b/i.test(html);
        if (!plain && !hasImg) {
          invalid = $el;
          return false;
        }
      });
      if (invalid) {
        e.preventDefault();
        if (window.btkToast) btkToast('Mohon lengkapi isian wajib terlebih dahulu.', 'warning');
        invalid.summernote('focus');
      }
    });
  });
})(window.jQuery);
</script>
<script src="<?= base_url('assets/js/batakun-core.js') ?>"></script>
</body>
</html>
