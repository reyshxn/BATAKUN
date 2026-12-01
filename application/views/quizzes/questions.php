<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Header -->
<div class="card btk-card mb-4">
  <div class="card-body py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="d-flex align-items-center gap-2 mb-1">
          <a href="<?= site_url('quizzes') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
          <h4 class="mb-0 fw-bold"><?= e($quiz['title']) ?></h4>
          <?= btk_status_badge($quiz['status']) ?>
        </div>
        <div class="small text-muted">
          <span><?= count($questions) ?> Butir Soal</span> &bull; 
          <span>Total Bobot: <strong><?= $total_points ?> Poin</strong></span> &bull;
          <span>Durasi: <strong><?= $quiz['duration_minutes'] ?> Menit</strong></span>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('quizzes/word_template') ?>" class="btn btn-sm btn-outline-success">
          <i class="bi bi-file-earmark-word me-1"></i>Template Word
        </a>
        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalImportWord">
          <i class="bi bi-file-earmark-arrow-up me-1"></i>Impor Word
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalImportBank">
          <i class="bi bi-box-arrow-in-down me-1"></i>Impor Bank Soal
        </button>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddQuestion">
          <i class="bi bi-plus-circle me-1"></i>Tambah Soal Baru
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Question List -->
<?php if (empty($questions)): ?>
<div class="card btk-card py-5 text-center">
  <i class="bi bi-file-earmark-plus display-4 text-muted"></i>
  <h5 class="mt-3">Belum Ada Soal pada Kuis Ini</h5>
  <p class="text-muted small">Klik tombol di atas untuk menambah soal baru atau mengimpor dari Bank Soal.</p>
</div>
<?php else: ?>
<?php foreach ($questions as $idx => $q): ?>
<div class="card btk-card mb-3">
  <div class="card-header bg-transparent py-2 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-secondary">Nomor <?= $idx + 1 ?></span>
      <span class="badge bg-light text-dark border"><?= e(strtoupper(str_replace('_', ' ', $q['question_type']))) ?></span>
      <span class="badge bg-success bg-opacity-10 text-success border border-success"><?= $q['points'] ?> Poin</span>
    </div>
    <form method="POST" action="<?= site_url('quizzes/delete_question/' . $q['id']) ?>" onsubmit="return btkConfirmSubmitForm(this, event, 'Hapus butir soal ini?');">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      <button type="submit" class="btn btn-xs btn-outline-danger" title="Hapus Soal">
        <i class="bi bi-trash"></i>
      </button>
    </form>
  </div>
  <div class="card-body">
    <div class="fw-semibold mb-3 fs-6" style="white-space:pre-line;"><?= e($q['question_text']) ?></div>

    <?php
      $opts = !empty($q['options_json']) ? json_decode($q['options_json'], true) : array();
    if (!is_array($opts)) { $opts = array(); }
      $corr = !empty($q['correct_answer_json']) ? json_decode($q['correct_answer_json'], true) : null;
    ?>

    <!-- Option Display based on type -->
    <?php if (in_array($q['question_type'], array('multiple_choice', 'dropdown', 'true_false'), true)): ?>
    <div class="row g-2 mb-2">
      <?php foreach ($opts as $opt): ?>
      <?php
        $opt_str = is_array($opt) ? json_encode($opt) : strval($opt);
        if (is_array($corr)) {
          $corr_list = array();
          foreach ($corr as $__c) { $corr_list[] = is_array($__c) ? json_encode($__c) : strval($__c); }
          $is_ans = in_array($opt_str, $corr_list, true);
        } else {
          $is_ans = ($opt_str === strval($corr));
        }
      ?>
      <div class="col-md-6">
        <div class="p-2 border rounded small d-flex align-items-center gap-2 <?= $is_ans ? 'bg-success bg-opacity-10 border-success text-success fw-bold' : 'bg-light' ?>">
          <i class="bi <?= $is_ans ? 'bi-check-circle-fill text-success' : 'bi-circle' ?>"></i>
          <span><?= e($opt) ?></span>
          <?php if ($is_ans): ?><span class="badge bg-success ms-auto">Kunci Jawaban</span><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php elseif ($q['question_type'] === 'complex_choice'): ?>
    <div class="row g-2 mb-2">
      <?php foreach ($opts as $opt): ?>
      <?php $is_ans = is_array($corr) && in_array($opt, $corr, true); ?>
      <div class="col-md-6">
        <div class="p-2 border rounded small d-flex align-items-center gap-2 <?= $is_ans ? 'bg-success bg-opacity-10 border-success text-success fw-bold' : 'bg-light' ?>">
          <i class="bi <?= $is_ans ? 'bi-check-square-fill text-success' : 'bi-square' ?>"></i>
          <span><?= e($opt) ?></span>
          <?php if ($is_ans): ?><span class="badge bg-success ms-auto">Kunci</span><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php elseif ($q['question_type'] === 'short_answer'): ?>
    <div class="p-2 border rounded bg-light small mb-2">
      <span class="text-muted">Kunci Jawaban Diterima:</span>
      <strong class="text-success ms-1"><?= is_array($corr) ? implode(', ', array_map('e', $corr)) : e($corr) ?></strong>
    </div>

    <?php elseif ($q['question_type'] === 'essay'): ?>
    <div class="p-2 border rounded bg-warning bg-opacity-10 small mb-2 text-warning-emphasis">
      <i class="bi bi-info-circle me-1"></i>Soal Esai: Dinilai secara manual oleh pemeriksa/guru pasca ujian.
    </div>

    <?php elseif ($q['question_type'] === 'matching' && is_array($opts)): ?>
    <div class="p-2 border rounded bg-light small mb-2">
      <span class="text-muted fw-bold d-block mb-1">Pasangan Menjodohkan:</span>
      <ul class="mb-0 ps-3">
        <?php foreach ($opts as $k => $v): ?>
        <li><strong><?= e($k) ?></strong> &rarr; <span class="text-success"><?= e($v) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <?php elseif ($q['question_type'] === 'ordering' && is_array($opts)): ?>
    <div class="p-2 border rounded bg-light small mb-2">
      <span class="text-muted fw-bold d-block mb-1">Urutan Kronologis Benar:</span>
      <ol class="mb-0 ps-3">
        <?php foreach ($opts as $ord): ?>
        <li><?= e($ord) ?></li>
        <?php endforeach; ?>
      </ol>
    </div>
    <?php endif; ?>

    <!-- Explanation if any -->
    <?php if (!empty($q['explanation'])): ?>
    <div class="mt-2 pt-2 border-top small text-muted">
      <i class="bi bi-lightbulb text-warning me-1"></i><strong>Pembahasan:</strong> <?= e($q['explanation']) ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- Modal Add Question -->
<div class="modal fade" id="modalAddQuestion" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="<?= site_url('quizzes/add_question/' . $quiz['id']) ?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
        <div class="modal-header py-2">
          <h6 class="modal-title"><i class="bi bi-plus-circle me-1 text-primary"></i>Tambah Butir Soal Baru</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-2 mb-3">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Tipe Soal <span class="text-danger">*</span></label>
              <select name="question_type" id="selQType" class="form-select form-select-sm" required>
                <option value="multiple_choice">1. Pilihan Ganda (Single Choice)</option>
                <option value="complex_choice">2. Pilihan Ganda Kompleks (Checkboxes)</option>
                <option value="true_false">3. Benar / Salah (True / False)</option>
                <option value="short_answer">4. Isian Singkat</option>
                <option value="essay">5. Esai / Uraian</option>
                <option value="matching">6. Menjodohkan (Matching Pairs)</option>
                <option value="ordering">7. Urutan Jawaban (Chronological Ordering)</option>
                <option value="dropdown">8. Pilihan Dropdown</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Bobot Poin <span class="text-danger">*</span></label>
              <input type="number" name="points" class="form-control form-control-sm" value="1.0" min="0.1" step="0.5" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Teks / Narasi Pertanyaan <span class="text-danger">*</span></label>
            <textarea name="question_text" class="form-control form-control-sm" rows="3" placeholder="Tuliskan butir soal pertanyaan di sini..." required></textarea>
          </div>

          <!-- Dynamic Options Section -->
          <div id="dynamicOptionContainer" class="p-3 bg-light rounded border mb-3">
            <!-- Rendered by JS -->
          </div>

          <div class="mb-2">
            <label class="form-label small fw-semibold">Penjelasan / Pembahasan Soal (Opsional)</label>
            <textarea name="explanation" class="form-control form-control-sm" rows="2" placeholder="Tuliskan pembahasan untuk dipelajari peserta setelah ujian selesai..."></textarea>
          </div>
        </div>
        <div class="modal-footer py-2">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-primary">Simpan Soal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Import Word -->
<div class="modal fade" id="modalImportWord" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="<?= site_url('quizzes/import_word/' . $quiz['id']) ?>" enctype="multipart/form-data">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
        <div class="modal-header py-2">
          <h6 class="modal-title"><i class="bi bi-file-earmark-word me-1 text-success"></i>Impor Soal dari Word (.docx)</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="alert alert-info py-2 small">
            <i class="bi bi-info-circle me-1"></i>
            Unduh template, isi soal sesuai format, lalu unggah kembali. Setiap soal diawali baris <strong>SOAL</strong>.
          </div>

          <div class="mb-3">
            <a href="<?= site_url('quizzes/word_template') ?>" class="btn btn-sm btn-success">
              <i class="bi bi-download me-1"></i>Unduh Template Word
            </a>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Berkas Word <span class="text-danger">*</span></label>
            <input type="file" name="word_file" class="form-control form-control-sm" accept=".docx,.doc" required>
            <div class="form-text small" style="font-size:.75rem">Maksimal 10 MB. Format .docx (disarankan) atau .doc.</div>
          </div>

          <div class="border rounded p-3 bg-light small">
            <div class="fw-semibold mb-2">Format yang didukung:</div>
            <div class="row g-2">
              <div class="col-md-6"><code>TIPE: pilihan_ganda</code> — opsi A–D, <code>JAWABAN: A</code></div>
              <div class="col-md-6"><code>TIPE: pgk</code> — <code>JAWABAN: A,C</code></div>
              <div class="col-md-6"><code>TIPE: benar_salah</code> — <code>JAWABAN: BENAR</code></div>
              <div class="col-md-6"><code>TIPE: isian</code> — jawaban dipisah koma</div>
              <div class="col-md-6"><code>TIPE: esai</code> — dinilai manual</div>
              <div class="col-md-6"><code>TIPE: menjodohkan</code> — <code>A. Tokyo = Jepang</code></div>
              <div class="col-md-6"><code>TIPE: urutan</code> — opsi A, B, C berurutan</div>
            </div>
            <div class="mt-2">Opsional: <code>BOBOT: 2</code> dan <code>PEMBAHASAN: ...</code></div>
          </div>
        </div>
        <div class="modal-footer py-2">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-upload me-1"></i>Impor Sekarang</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Import Bank -->
<div class="modal fade" id="modalImportBank" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="<?= site_url('quizzes/import_bank/' . $quiz['id']) ?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
        <div class="modal-header py-2">
          <h6 class="modal-title"><i class="bi bi-box-arrow-in-down me-1 text-info"></i>Impor Soal dari Bank Soal</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" style="max-height:420px; overflow-y:auto;" id="bankModalBody">
          <p class="text-muted small">Memuat daftar soal dari Bank Soal...</p>
        </div>
        <div class="modal-footer py-2">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-sm btn-info text-white">Impor Soal Terpilih</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var sel = document.getElementById('selQType');
  var container = document.getElementById('dynamicOptionContainer');

  function renderOptions() {
    var type = sel.value;
    var html = '';

    if (type === 'multiple_choice' || type === 'dropdown') {
      html += '<label class="form-label small fw-bold mb-2">Pilihan Opsi &amp; Kunci Jawaban:</label>';
      for (var i = 1; i <= 4; i++) {
        html += '<div class="input-group input-group-sm mb-2">' +
                '<span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="correct_choice" value="opsi_' + i + '" required title="Pilih sebagai kunci"></span>' +
                '<input type="text" name="options[]" class="form-control" placeholder="Pilihan ' + String.fromCharCode(64 + i) + '" required oninput="this.previousElementSibling.firstElementChild.value = this.value">' +
                '</div>';
      }
      html += '<div class="form-text small" style="font-size:.75rem">Centang tombol radio di sebelah kiri opsi yang menjadi kunci jawaban benar.</div>';
    } else if (type === 'complex_choice') {
      html += '<label class="form-label small fw-bold mb-2">Pilihan Opsi Jamak (Bisa lebih dari 1 kunci):</label>';
      for (var i = 1; i <= 4; i++) {
        html += '<div class="input-group input-group-sm mb-2">' +
                '<span class="input-group-text"><input class="form-check-input mt-0" type="checkbox" name="correct_choices[]" value="opsi_' + i + '" title="Tandai sebagai salah satu kunci"></span>' +
                '<input type="text" name="options[]" class="form-control" placeholder="Pilihan ' + String.fromCharCode(64 + i) + '" required oninput="this.previousElementSibling.firstElementChild.value = this.value">' +
                '</div>';
      }
      html += '<div class="form-text small" style="font-size:.75rem">Centang kotak pada semua opsi yang benar.</div>';
    } else if (type === 'true_false') {
      html += '<label class="form-label small fw-bold mb-2">Kunci Jawaban Pernyataan:</label>' +
              '<div class="d-flex gap-4">' +
              '<div class="form-check"><input class="form-check-input" type="radio" name="correct_tf" value="Benar" id="tf1" checked><label class="form-check-label" for="tf1">Benar (True)</label></div>' +
              '<div class="form-check"><input class="form-check-input" type="radio" name="correct_tf" value="Salah" id="tf2"><label class="form-check-label" for="tf2">Salah (False)</label></div>' +
              '</div>';
    } else if (type === 'short_answer') {
      html += '<label class="form-label small fw-bold mb-1">Kunci Jawaban Isian Singkat:</label>' +
              '<input type="text" name="accepted_answers" class="form-control form-control-sm" placeholder="Contoh: Jakarta, DKI Jakarta (pisahkan dengan koma jika ada alternatif ejaan)" required>' +
              '<div class="form-text small" style="font-size:.75rem">Pemeriksaan otomatis mengabaikan huruf besar/kecil (case-insensitive).</div>';
    } else if (type === 'essay') {
      html += '<div class="alert alert-warning py-2 mb-0 small"><i class="bi bi-info-circle me-1"></i>Soal esai tidak memerlukan opsi jawaban. Pemeriksa akan memberikan skor poin secara manual pada menu Hasil Ujian.</div>';
    } else if (type === 'matching') {
      html += '<label class="form-label small fw-bold mb-2">Pasangan Menjodohkan (Premis &rarr; Respon):</label>';
      for (var i = 1; i <= 3; i++) {
        html += '<div class="row g-1 mb-2">' +
                '<div class="col-6"><input type="text" name="matching_keys[]" class="form-control form-control-sm" placeholder="Premis / Pernyataan ' + i + '" required></div>' +
                '<div class="col-6"><input type="text" name="matching_vals[]" class="form-control form-control-sm" placeholder="Pasangan Jawaban ' + i + '" required></div>' +
                '</div>';
      }
    } else if (type === 'ordering') {
      html += '<label class="form-label small fw-bold mb-2">Urutan yang Benar (Masukkan secara urut dari atas ke bawah):</label>';
      for (var i = 1; i <= 4; i++) {
        html += '<div class="input-group input-group-sm mb-2">' +
                '<span class="input-group-text">Tahap ' + i + '</span>' +
                '<input type="text" name="ordering_items[]" class="form-control" placeholder="Langkah ' + i + '" required>' +
                '</div>';
      }
    }

    container.innerHTML = html;
  }

  sel.addEventListener('change', renderOptions);
  renderOptions();

  // Load bank modal
  var modalBank = document.getElementById('modalImportBank');
  modalBank.addEventListener('show.bs.modal', function() {
    fetch('<?= site_url("quizzes/bank?type=") ?>' + '&ajax=1')
      .then(function(r) { return r.text(); })
      .then(function(txt) {
        // Simple client load
        document.getElementById('bankModalBody').innerHTML = '<p class="small text-muted mb-2">Pilih soal yang ingin dimasukkan ke dalam kuis ini:</p>' +
          '<div class="list-group small">' +
          <?php
            $CI =& get_instance();
            $all_bank = $CI->db->where('deleted_at IS NULL', null, false)->limit(30)->get('question_banks')->result_array();
            foreach ($all_bank as $bk):
          ?>
          '<label class="list-group-item d-flex gap-2 align-items-start">' +
          '<input class="form-check-input flex-shrink-0 mt-1" type="checkbox" name="bank_ids[]" value="<?= $bk['id'] ?>">' +
          '<div><div class="fw-bold"><?= e(addslashes(substr($bk['question_text'], 0, 90))) ?>...</div>' +
          '<span class="badge bg-light text-dark border"><?= e($bk['question_type']) ?></span> ' +
          '<span class="badge bg-light text-muted border"><?= e($bk['difficulty']) ?></span> ' +
          '<span class="text-muted"><?= $bk['default_points'] ?> Poin</span></div>' +
          '</label>' +
          <?php endforeach; ?>
          '</div>';
      });
  });
});
</script>
