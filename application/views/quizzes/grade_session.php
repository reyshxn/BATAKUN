<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url('quizzes'); ?>">Kuis & Ujian</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('quizzes/results/' . $quiz->id); ?>">Hasil Ujian</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Koreksi Jawaban</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">Lembar Koreksi: <?= htmlspecialchars($session->participant_name ?: 'Peserta'); ?></h1>
            <p class="text-muted mb-0"><?= htmlspecialchars($quiz->title); ?> &bull; Sesi ID: #<?= $session->id; ?></p>
        </div>
        <div>
            <a href="<?= site_url('quizzes/results/' . $quiz->id); ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Hasil
            </a>
        </div>
    </div>

    <!-- Alert / Status -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="small text-muted">Peserta</div>
                    <div class="fw-bold"><?= htmlspecialchars($session->participant_name ?: 'Anonim'); ?></div>
                    <div class="small text-secondary"><?= htmlspecialchars($session->participant_email ?: '-'); ?></div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Pelanggaran (Anti-Cheat)</div>
                    <div class="fw-bold <?= (int)$session->focus_loss_count > 0 ? 'text-danger' : 'text-success'; ?>">
                        <?= (int)$session->focus_loss_count; ?> Kali Tercatat
                    </div>
                    <?php if ($result && !empty($result->is_disqualified)): ?>
                        <span class="badge bg-danger mt-1"><i class="bi bi-shield-x me-1"></i>Didiskualifikasi</span>
                    <?php endif; ?>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Skor Saat Ini</div>
                    <div class="fw-bold fs-4 <?= $result && $result->is_passed ? 'text-success' : 'text-danger'; ?>">
                        <?= $result ? round((float)$result->final_score, 1) : 0; ?> / 100
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Status Koreksi</div>
                    <div>
                        <?php if ($result && $result->grading_status === 'completed'): ?>
                            <span class="badge bg-success">Sudah Dikoreksi Lengkap</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Perlu Penilaian Manual</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Violation Log -->
    <?php if (!empty($violations)): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-shield-exclamation text-danger me-1"></i>Riwayat Pelanggaran</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th style="width:170px;">Waktu</th><th>Jenis</th><th>Detail</th><th>IP</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($violations as $v): ?>
                        <tr>
                            <td class="small text-muted"><?= date('d M Y H:i:s', strtotime($v['created_at'])); ?></td>
                            <td><span class="badge bg-danger-subtle text-danger border border-danger-subtle"><?= e($v['violation_type']); ?></span></td>
                            <td class="small"><?= e($v['detail'] ?: '-'); ?></td>
                            <td class="small text-muted"><?= e($v['ip_address'] ?: '-'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Grading Form -->
    <form action="<?= site_url('quizzes/save_grade'); ?>" method="POST">
        <input type="hidden" name="<?= e($this->security->get_csrf_token_name()); ?>" value="<?= e($this->security->get_csrf_hash()); ?>">
        <input type="hidden" name="session_id" value="<?= (int)$session->id; ?>">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">Daftar Pertanyaan & Jawaban Peserta</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($questions as $idx => $q): ?>
                        <?php 
                            $ans = $answers_map[$q->id] ?? null;
                            $user_ans_val = '';
                            if ($ans && $ans->answer_json) {
                                $decoded = json_decode($ans->answer_json, true);
                                $user_ans_val = is_array($decoded) ? implode(', ', $decoded) : (string)$decoded;
                            }
                            $is_essay = in_array($q->question_type, ['essay', 'short_answer']);
                        ?>
                        <div class="list-group-item p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold text-dark mb-0">
                                    <span class="badge bg-primary me-2"><?= $idx + 1; ?></span>
                                    <?= htmlspecialchars($q->question_text); ?>
                                </h6>
                                <span class="badge bg-light text-dark border">Maks: <?= (float)$q->points; ?> Poin</span>
                            </div>

                            <div class="mb-3 ps-4">
                                <div class="small text-muted mb-1">Jawaban Peserta:</div>
                                <div class="p-3 bg-light rounded border">
                                    <?php if (empty($user_ans_val)): ?>
                                        <em class="text-muted">(Tidak dijawab)</em>
                                    <?php else: ?>
                                        <div class="text-dark fw-semibold" style="white-space: pre-wrap;"><?= htmlspecialchars($user_ans_val); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if (!empty($q->explanation) || !empty($q->correct_answer_json)): ?>
                                <div class="mb-3 ps-4">
                                    <div class="small text-muted mb-1">Kunci Jawaban / Pembahasan:</div>
                                    <div class="small text-secondary bg-info-subtle p-2 rounded">
                                        <?php if (!empty($q->correct_answer_json)): ?>
                                            <strong>Kunci:</strong> <?= htmlspecialchars($q->correct_answer_json); ?><br>
                                        <?php endif; ?>
                                        <?php if (!empty($q->explanation)): ?>
                                            <strong>Pembahasan:</strong> <?= htmlspecialchars($q->explanation); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Points Input Field -->
                            <div class="row align-items-center ps-4">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold text-dark mb-1">Nilai Poin Diperoleh:</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.5" min="0" max="<?= (float)$q->points; ?>" name="grades[<?= $ans ? (int)$ans->id : 0; ?>]" class="form-control" value="<?= $ans ? (float)$ans->points_earned : 0; ?>" <?= $ans ? '' : 'disabled'; ?>>
                                        <span class="input-group-text">/ <?= (float)$q->points; ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark mb-1">Status Jawaban:</label>
                                    <select name="is_correct[<?= $q->id; ?>]" class="form-select form-select-sm">
                                        <option value="1" <?= ($ans && $ans->is_correct) ? 'selected' : ''; ?>>Benar</option>
                                        <option value="0" <?= ($ans && !$ans->is_correct) ? 'selected' : ''; ?>>Salah / Sebagian</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <?php if ($q->question_type === 'essay'): ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                            <i class="bi bi-pencil me-1"></i> Soal Essay — Memerlukan Evaluasi Guru/Penguji
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            <i class="bi bi-robot me-1"></i> Dinilai Otomatis oleh Sistem
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="card-footer bg-white text-end py-3">
                <a href="<?= site_url('quizzes/results/' . $quiz->id); ?>" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Penilaian & Perbarui Skor Akhir
                </button>
            </div>
        </div>
    </form>
</div>
