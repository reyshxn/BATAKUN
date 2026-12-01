<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Bank Soal Master</h1>
            <p class="text-muted mb-0">Repositori soal terpusat yang dapat digunakan kembali pada berbagai kuis dan ujian.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('quizzes/word_template') ?>" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-word me-1"></i> Unduh Template Word
            </a>
            <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalImportWordBank">
                <i class="bi bi-file-earmark-arrow-up me-1"></i> Impor Word
            </button>
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalImportAikenGift">
                <i class="bi bi-file-earmark-text me-1"></i> Impor Aiken / GIFT
            </button>
            <div class="btn-group">
              <a href="<?= site_url('quizzes/export_bank/aiken') ?>" class="btn btn-outline-secondary">Ekspor Aiken</a>
              <a href="<?= site_url('quizzes/export_bank/gift') ?>" class="btn btn-outline-secondary">Ekspor GIFT</a>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddBankQuestion">
                <i class="bi bi-plus-circle me-1"></i> Tambah Soal Baru
            </button>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= site_url('quizzes/bank'); ?>" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Kategori</label>
                    <input type="text" name="category" class="form-control form-control-sm" placeholder="Semua Kategori" value="<?= htmlspecialchars($this->input->get('category') ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Mata Pelajaran</label>
                    <input type="text" name="subject" class="form-control form-control-sm" placeholder="Semua Mapel" value="<?= htmlspecialchars($this->input->get('subject') ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Tingkat Kesulitan</label>
                    <select name="difficulty" class="form-select form-select-sm">
                        <option value="">Semua Tingkat</option>
                        <option value="easy" <?= $this->input->get('difficulty') === 'easy' ? 'selected' : ''; ?>>Mudah (Easy)</option>
                        <option value="medium" <?= $this->input->get('difficulty') === 'medium' ? 'selected' : ''; ?>>Sedang (Medium)</option>
                        <option value="hard" <?= $this->input->get('difficulty') === 'hard' ? 'selected' : ''; ?>>Sulit (Hard)</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-filter"></i> Saring</button>
                    <a href="<?= site_url('quizzes/bank'); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Questions Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if (!empty($bank_questions)): ?>
                <?php $this->load->view('partials/batch_bar', array(
                    'batch_group' => 'quiz_bank',
                    'batch_action_url' => site_url('quizzes/batch_bank'),
                    'batch_options' => array(
                        array('value' => 'delete', 'label' => 'Hapus Soal Terpilih', 'danger' => true),
                    ),
                )); ?>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="quiz_bank" title="Pilih semua"></th>
                            <th style="width: 50px;" class="text-center">#</th>
                            <th>Soal</th>
                            <th>Mapel & Kategori</th>
                            <th>Tipe Soal</th>
                            <th>Kesulitan</th>
                            <th class="text-center">Poin</th>
                            <th style="width: 120px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bank_questions)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada soal di Bank Soal. Klik tombol "Tambah Soal Baru" untuk mulai membuat.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($bank_questions as $idx => $bq): ?>
                                <tr>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $bq->id; ?>" data-btk-batch-item="quiz_bank"></td>
                                    <td class="text-center text-muted"><?= $idx + 1; ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars(mb_strimwidth($bq->question_text, 0, 90, '...')); ?></div>
                                        <?php if (!empty($bq->tags_json)): ?>
                                            <?php $tags = json_decode($bq->tags_json, true) ?: []; ?>
                                            <?php foreach ($tags as $tag): ?>
                                                <span class="badge bg-light text-secondary border me-1"><?= htmlspecialchars($tag); ?></span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold"><?= htmlspecialchars($bq->subject ?: 'Umum'); ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($bq->category ?: '-'); ?> | <?= htmlspecialchars($bq->grade_level ?: 'Semua'); ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                                            <?= str_replace('_', ' ', strtoupper($bq->question_type)); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($bq->difficulty === 'easy'): ?>
                                            <span class="badge bg-success-subtle text-success">Mudah</span>
                                        <?php elseif ($bq->difficulty === 'hard'): ?>
                                            <span class="badge bg-danger-subtle text-danger">Sulit</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning">Sedang</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center fw-bold text-primary"><?= (float)$bq->default_points; ?></td>
                                    <td class="text-center">
                                        <a href="<?= site_url('quizzes/delete_bank_question/' . $bq->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return btkConfirmNav(event, 'Hapus soal ini dari Bank Soal?', '<?= site_url('quizzes/delete_bank_question/' . $bq->id); ?>');" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Bank Question -->
<div class="modal fade" id="modalAddBankQuestion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="<?= site_url('quizzes/store_bank_question'); ?>" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Soal ke Bank Soal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mata Pelajaran</label>
                        <input type="text" name="subject" class="form-control" placeholder="Contoh: Matematika, Bahasa Indonesia" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori / Topik</label>
                        <input type="text" name="category" class="form-control" placeholder="Contoh: Aljabar, Tata Bahasa">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tingkat Kelas / Grade</label>
                        <input type="text" name="grade_level" class="form-control" placeholder="Contoh: Kelas 10, Umum">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tingkat Kesulitan</label>
                        <select name="difficulty" class="form-select">
                            <option value="easy">Mudah (Easy)</option>
                            <option value="medium" selected>Sedang (Medium)</option>
                            <option value="hard">Sulit (Hard)</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Tipe Soal</label>
                        <select name="question_type" class="form-select" id="bankQuestionType">
                            <option value="multiple_choice">Pilihan Ganda (Multiple Choice)</option>
                            <option value="true_false">Benar / Salah (True / False)</option>
                            <option value="short_answer">Isian Singkat (Short Answer)</option>
                            <option value="essay">Uraian / Essay</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bobot Poin Default</label>
                        <input type="number" step="0.5" name="default_points" class="form-control" value="10" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Teks Pertanyaan / Soal</label>
                        <textarea name="question_text" class="form-control" rows="3" required placeholder="Tuliskan teks pertanyaan di sini..."></textarea>
                    </div>

                    <!-- Dynamic Options Container -->
                    <div class="col-12" id="bankOptionsContainer">
                        <label class="form-label fw-semibold">Pilihan Jawaban (Pilih radio untuk jawaban benar)</label>
                        <div class="input-group mb-2">
                            <div class="input-group-text">
                                <input class="form-check-input mt-0" type="radio" name="bank_correct_radio" value="0" checked>
                            </div>
                            <input type="text" name="bank_options[]" class="form-control" placeholder="Pilihan A" required>
                        </div>
                        <div class="input-group mb-2">
                            <div class="input-group-text">
                                <input class="form-check-input mt-0" type="radio" name="bank_correct_radio" value="1">
                            </div>
                            <input type="text" name="bank_options[]" class="form-control" placeholder="Pilihan B" required>
                        </div>
                        <div class="input-group mb-2">
                            <div class="input-group-text">
                                <input class="form-check-input mt-0" type="radio" name="bank_correct_radio" value="2">
                            </div>
                            <input type="text" name="bank_options[]" class="form-control" placeholder="Pilihan C">
                        </div>
                        <div class="input-group mb-2">
                            <div class="input-group-text">
                                <input class="form-check-input mt-0" type="radio" name="bank_correct_radio" value="3">
                            </div>
                            <input type="text" name="bank_options[]" class="form-control" placeholder="Pilihan D">
                        </div>
                    </div>

                    <div class="col-12" id="bankShortAnswerContainer" style="display: none;">
                        <label class="form-label fw-semibold">Kunci Jawaban Singkat</label>
                        <input type="text" name="bank_short_answer_key" class="form-control" placeholder="Jawaban tepat yang diharapkan">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Pembahasan / Penjelasan Jawaban (Opsional)</label>
                        <textarea name="explanation" class="form-control" rows="2" placeholder="Penjelasan kenapa jawaban tersebut benar..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan ke Bank Soal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import Word ke Bank Soal -->
<div class="modal fade" id="modalImportWordBank" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= site_url('quizzes/import_word_bank') ?>" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-file-earmark-word me-1 text-success"></i>Impor Bank Soal dari Word (.docx)</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border small d-flex justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <div class="fw-semibold">Gunakan template Word resmi agar struktur tabel soal terbaca otomatis.</div>
                        <div class="text-muted">Format didukung: <code>.docx</code> / <code>.doc</code> (maks. 10 MB).</div>
                    </div>
                    <a href="<?= site_url('quizzes/word_template') ?>" class="btn btn-sm btn-success text-nowrap">
                        <i class="bi bi-download me-1"></i>Unduh Template Word
                    </a>
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Berkas Word <span class="text-danger">*</span></label>
                        <input type="file" name="word_file" class="form-control form-control-sm" accept=".docx,.doc" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kategori Default</label>
                        <input type="text" name="category" class="form-control form-control-sm" value="Umum" placeholder="Contoh: Semester 1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Mata Pelajaran</label>
                        <input type="text" name="subject" class="form-control form-control-sm" placeholder="Contoh: Matematika">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tingkat Kesulitan</label>
                        <select name="difficulty" class="form-select form-select-sm">
                            <option value="easy">Mudah (Easy)</option>
                            <option value="medium" selected>Sedang (Medium)</option>
                            <option value="hard">Sulit (Hard)</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-upload me-1"></i>Impor ke Bank Soal</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var typeSelect = document.getElementById('bankQuestionType');
    var optContainer = document.getElementById('bankOptionsContainer');
    var shortContainer = document.getElementById('bankShortAnswerContainer');

    function toggleTypeFields() {
        var val = typeSelect.value;
        if (val === 'multiple_choice') {
            optContainer.style.display = 'block';
            shortContainer.style.display = 'none';
        } else if (val === 'true_false') {
            optContainer.style.display = 'block';
            shortContainer.style.display = 'none';
        } else if (val === 'short_answer') {
            optContainer.style.display = 'none';
            shortContainer.style.display = 'block';
        } else {
            optContainer.style.display = 'none';
            shortContainer.style.display = 'none';
        }
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', toggleTypeFields);
    }
});
</script>

<!-- Modal Impor Aiken / GIFT -->
<div class="modal fade" id="modalImportAikenGift" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <?= form_open_multipart('quizzes/import_bank_text', array('class' => 'modal-content rounded-4')) ?>
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Impor Soal Format Aiken / GIFT</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Format Soal</label>
          <select name="format" class="form-select">
            <option value="aiken">Format Aiken (.txt)</option>
            <option value="gift">Format Moodle GIFT (.txt)</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Mata Pelajaran</label>
          <input type="text" name="subject" class="form-control" value="Umum" placeholder="Contoh: Informatika">
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Unggah Berkas (.txt) atau Tempel Teks di Bawah</label>
          <input type="file" name="bank_file" accept=".txt" class="form-control mb-2">
          <textarea name="raw_text" rows="7" class="form-control font-monospace small" placeholder="Contoh Aiken:&#10;Ibu kota Kalimantan Selatan adalah?&#10;A. Banjarmasin&#10;B. Banjarbaru&#10;C. Martapura&#10;ANSWER: B"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i> Impor ke Bank Soal</button>
      </div>
    <?= form_close() ?>
  </div>
</div>
