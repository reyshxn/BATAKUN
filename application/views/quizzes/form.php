<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="card btk-card">
      <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-mortarboard me-2 text-primary"></i><?= e($title) ?></h5>
        <a href="<?= site_url('quizzes') ?>" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
      </div>
      <div class="card-body">
        <form method="POST" action="<?= $is_edit ? site_url('quizzes/update/' . $quiz['id']) : site_url('quizzes/store') ?>">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

          <!-- General Info -->
          <div class="mb-4">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-1"></i>Informasi Umum Kuis</h6>
            
            <div class="mb-3">
              <label class="form-label small fw-semibold">Judul Kuis / Ujian <span class="text-danger">*</span></label>
              <input type="text" name="title" class="form-control form-control-sm" placeholder="Contoh: Ujian Tengah Semester Matematika Wajib" value="<?= e($quiz['title'] ?? '') ?>" required>
            </div>

            <?php if ($is_edit): ?>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Slug Tautan Langsung</label>
              <div class="input-group input-group-sm">
                <span class="input-group-text"><?= site_url('ujian/') ?></span>
                <input type="text" name="slug" class="form-control" value="<?= e($quiz['slug'] ?? '') ?>" placeholder="slug-kustom">
              </div>
              <div class="form-text small" style="font-size:.75rem">Alamat tautan langsung yang dapat diakses oleh siswa.</div>
            </div>
            <?php endif; ?>

            <div class="row g-3 mb-3">
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Mata Pelajaran / Topik</label>
                <input type="text" name="subject" class="form-control form-control-sm" placeholder="Contoh: Matematika" value="<?= e($quiz['subject'] ?? '') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Tingkat / Kelas</label>
                <input type="text" name="grade_level" class="form-control form-control-sm" placeholder="Contoh: Kelas XII IPA" value="<?= e($quiz['grade_level'] ?? '') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Tahun Ajaran / Semester</label>
                <input type="text" name="academic_year" class="form-control form-control-sm" placeholder="Contoh: 2026/2027 Ganjil" value="<?= e($quiz['academic_year'] ?? '') ?>">
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Rombel Sasaran</label>
                <select name="rombel_id" class="form-select form-select-sm">
                  <option value="">Semua rombel (tanpa pembatasan)</option>
                  <?php foreach ((array) $rombels as $rb): ?>
                    <option value="<?= (int) $rb['id'] ?>" <?= (isset($quiz['rombel_id']) && (int) $quiz['rombel_id'] === (int) $rb['id']) ? 'selected' : '' ?>><?= e($rb['nama']) ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="form-text small" style="font-size:.75rem">Siswa hanya dapat membuka ujian ini bila rombelnya sesuai.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Mata Pelajaran (Data Akademik)</label>
                <select name="mata_pelajaran_id" class="form-select form-select-sm">
                  <option value="">— Tidak ditentukan —</option>
                  <?php foreach ((array) $subjects as $mp): ?>
                    <option value="<?= (int) $mp['id'] ?>" <?= (isset($quiz['mata_pelajaran_id']) && (int) $quiz['mata_pelajaran_id'] === (int) $mp['id']) ? 'selected' : '' ?>><?= e($mp['nama']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Deskripsi / Petunjuk Pengerjaan</label>
              <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Tuliskan petunjuk umum tata tertib ujian bagi peserta..."><?= e($quiz['description'] ?? '') ?></textarea>
            </div>
          </div>

          <hr class="my-4">

          <!-- Time & Scoring Configuration -->
          <div class="mb-4">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-clock-history me-1"></i>Durasi, Jadwal &amp; Penilaian</h6>

            <div class="row g-3 mb-3">
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Durasi Ujian (Menit) <span class="text-danger">*</span></label>
                <input type="number" name="duration_minutes" class="form-control form-control-sm" value="<?= $quiz['duration_minutes'] ?? 60 ?>" min="1" max="600" required>
                <div class="form-text small" style="font-size:.75rem">Timer mundur akan aktif saat siswa mulai.</div>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Batas Percobaan Pengerjaan</label>
                <input type="number" name="max_attempts" class="form-control form-control-sm" value="<?= $quiz['max_attempts'] ?? 1 ?>" min="1" max="20" required>
                <div class="form-text small" style="font-size:.75rem">Berapa kali peserta boleh mengulang.</div>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Passing Grade (KKM Kelulusan)</label>
                <div class="input-group input-group-sm">
                  <input type="number" name="passing_grade" class="form-control" value="<?= $quiz['passing_grade'] ?? 70.00 ?>" min="0" max="100" step="0.5" required>
                  <span class="input-group-text">/ 100</span>
                </div>
                <div class="form-text small" style="font-size:.75rem">Nilai minimum untuk status LULUS.</div>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Jadwal Buka Ujian (Opsional)</label>
                <input type="datetime-local" name="start_at" class="form-control form-control-sm" value="<?= !empty($quiz['start_at']) ? date('Y-m-d\TH:i', strtotime($quiz['start_at'])) : '' ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Jadwal Tutup Ujian (Opsional)</label>
                <input type="datetime-local" name="end_at" class="form-control form-control-sm" value="<?= !empty($quiz['end_at']) ? date('Y-m-d\TH:i', strtotime($quiz['end_at'])) : '' ?>">
              </div>
            </div>
          </div>

          <hr class="my-4">

          <!-- Security & Features -->
          <div class="mb-4">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-shield-check me-1"></i>Keamanan &amp; Fitur Tambahan</h6>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Kode Akses / Token Masuk (Opsional)</label>
                <input type="text" name="access_code" class="form-control form-control-sm font-monospace text-uppercase" placeholder="Contoh: UTS2026" value="<?= e($quiz['access_code'] ?? '') ?>">
                <div class="form-text small" style="font-size:.75rem">Hanya peserta yang tahu kode ini yang dapat memulai.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Status Publikasi</label>
                <select name="status" class="form-select form-select-sm">
                  <option value="draft" <?= ($quiz['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Belum dibuka)</option>
                  <option value="published" <?= ($quiz['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published (Siap diakses)</option>
                  <option value="closed" <?= ($quiz['status'] ?? '') === 'closed' ? 'selected' : '' ?>>Closed (Ditutup)</option>
                </select>
              </div>
            </div>

            <div class="row g-3 mt-1">
              <div class="col-md-6">
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" name="shuffle_questions" value="1" id="swShuffleQ" <?= !empty($quiz['shuffle_questions']) ? 'checked' : '' ?>>
                  <label class="form-check-label small" for="swShuffleQ">Acak Urutan Soal (Shuffle Questions)</label>
                </div>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" name="shuffle_options" value="1" id="swShuffleO" <?= !empty($quiz['shuffle_options']) ? 'checked' : '' ?>>
                  <label class="form-check-label small" for="swShuffleO">Acak Opsi Pilihan Ganda (Shuffle Options)</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" name="show_correct_answers" value="1" id="swShowCorrect" <?= !empty($quiz['show_correct_answers']) ? 'checked' : '' ?>>
                  <label class="form-check-label small" for="swShowCorrect">Tampilkan Kunci Jawaban &amp; Pembahasan Pasca Ujian</label>
                </div>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" name="enable_certificate" value="1" id="swCert" <?= !empty($quiz['enable_certificate']) ? 'checked' : '' ?>>
                  <label class="form-check-label small text-success fw-bold" for="swCert">Terbitkan Sertifikat PDF Otomatis bagi yang LULUS</label>
                </div>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <!-- Anti-Cheat -->
          <div class="mb-4">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-shield-exclamation me-1"></i>Deteksi Anti-Kecurangan</h6>

            <div class="alert alert-info py-2 small mb-3">
              <i class="bi bi-info-circle me-1"></i>
              Sistem mencatat pelanggaran peserta (pindah tab, salin/tempel, klik kanan, pintasan terlarang) dan menampilkan jumlahnya di ruang ujian.
            </div>

            <div class="form-check form-switch mb-3">
              <input class="form-check-input" type="checkbox" name="anti_cheat_enabled" value="1" id="swAntiCheat" <?= (!isset($quiz['anti_cheat_enabled']) || !empty($quiz['anti_cheat_enabled'])) ? 'checked' : '' ?>>
              <label class="form-check-label small fw-semibold" for="swAntiCheat">Aktifkan Deteksi Anti-Kecurangan</label>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Batas Maksimal Pelanggaran</label>
                <input type="number" name="max_violations" class="form-control form-control-sm" value="<?= isset($quiz['max_violations']) ? (int)$quiz['max_violations'] : 3 ?>" min="1" max="50" required>
                <div class="form-text small" style="font-size:.75rem">Contoh: isi <strong>2</strong> agar peserta tidak bisa melanjutkan setelah pelanggaran ke-2.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Tindakan Saat Batas Tercapai</label>
                <select name="violation_action" class="form-select form-select-sm">
                  <option value="terminate" <?= (isset($quiz['violation_action']) && $quiz['violation_action'] === 'terminate') ? 'selected' : '' ?>>Hentikan ujian otomatis (tidak bisa dibuka lagi)</option>
                  <option value="warn" <?= (isset($quiz['violation_action']) && $quiz['violation_action'] === 'warn') ? 'selected' : '' ?>>Cukup beri peringatan (tetap dicatat)</option>
                </select>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" name="detect_tab_switch" value="1" id="swDetectTab" <?= (!isset($quiz['detect_tab_switch']) || !empty($quiz['detect_tab_switch'])) ? 'checked' : '' ?>>
                  <label class="form-check-label small" for="swDetectTab">Deteksi pindah tab / aplikasi</label>
                </div>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" name="detect_copy_paste" value="1" id="swDetectCopy" <?= (!isset($quiz['detect_copy_paste']) || !empty($quiz['detect_copy_paste'])) ? 'checked' : '' ?>>
                  <label class="form-check-label small" for="swDetectCopy">Deteksi salin / tempel / potong</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" name="detect_context_menu" value="1" id="swDetectContext" <?= (!isset($quiz['detect_context_menu']) || !empty($quiz['detect_context_menu'])) ? 'checked' : '' ?>>
                  <label class="form-check-label small" for="swDetectContext">Blokir &amp; catat klik kanan</label>
                </div>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" name="detect_shortcut" value="1" id="swDetectShortcut" <?= (!isset($quiz['detect_shortcut']) || !empty($quiz['detect_shortcut'])) ? 'checked' : '' ?>>
                  <label class="form-check-label small" for="swDetectShortcut">Blokir &amp; catat pintasan terlarang (F12, Ctrl+U, dll.)</label>
                </div>
              </div>
            </div>
          </div>

          <div class="pt-3 border-top d-flex justify-content-between align-items-center">
            <a href="<?= site_url('quizzes') ?>" class="btn btn-sm btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary px-4">
              <i class="bi bi-save me-1"></i>Simpan Pengaturan Kuis
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
