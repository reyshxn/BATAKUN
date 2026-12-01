<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Ujian: <?= htmlspecialchars($quiz->title); ?> - BATAKUN</title>
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css'); ?>">
    <style>
        body {
            background-color: var(--sage-bg, #F1F4EC);
            min-height: 100vh;
            padding: 3rem 0;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .result-card {
            max-width: 720px;
            width: 100%;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            background: #fff;
            border: 1px solid var(--border-color, #E2E8F0);
        }
        .score-circle {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }
        .score-pass {
            background-color: #ECFDF5;
            border: 4px solid #10B981;
            color: #065F46;
        }
        .score-fail {
            background-color: #FEF2F2;
            border: 4px solid #EF4444;
            color: #991B1B;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="result-card mx-auto p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">Lembar Hasil Ujian</span>
                <h3 class="fw-bold text-dark"><?= htmlspecialchars($quiz->title); ?></h3>
                <p class="text-muted small">Peserta: <strong class="text-dark"><?= htmlspecialchars($session->participant_name); ?></strong></p>
            </div>

            <!-- Score Display -->
            <div class="text-center mb-4">
                <div class="score-circle <?= ($result && $result->is_passed) ? 'score-pass' : 'score-fail'; ?> mb-3">
                    <div class="fs-1 fw-bold"><?= $result ? round((float)$result->final_score, 1) : 0; ?></div>
                    <div class="small fw-semibold">SKOR AKHIR</div>
                </div>

                <?php if ($result && !empty($result->is_disqualified)): ?>
                    <div class="badge bg-danger px-3 py-2 fs-6 mb-2">
                        <i class="bi bi-shield-x me-1"></i> UJIAN DIHENTIKAN — DIDISKUALIFIKASI
                    </div>
                    <p class="small text-muted">Sesi dihentikan karena pelanggaran aturan ujian. Skor di atas bersifat sementara dan tidak dapat dijadikan dasar kelulusan.</p>
                <?php elseif ($result && $result->grading_status === 'pending_manual'): ?>
                    <div class="badge bg-warning text-dark px-3 py-2 fs-6 mb-2">
                        <i class="bi bi-clock-history me-1"></i> Menunggu Koreksi Essay
                    </div>
                    <p class="small text-muted">Skor di atas adalah skor sementara dari soal objektif. Nilai akhir akan diupdate setelah guru/penguji memeriksa lembar uraian Anda.</p>
                <?php elseif ($result && $result->is_passed): ?>
                    <div class="badge bg-success px-3 py-2 fs-6 mb-2">
                        <i class="bi bi-check-circle me-1"></i> SELAMAT, ANDA DINYATAKAN LULUS!
                    </div>
                    <p class="small text-muted">Anda berhasil melampaui batas nilai minimum (Passing Grade: <?= (float)$quiz->passing_grade; ?>%).</p>
                <?php else: ?>
                    <div class="badge bg-danger px-3 py-2 fs-6 mb-2">
                        <i class="bi bi-x-circle me-1"></i> BELUM MENCAPAI KELULUSAN
                    </div>
                    <p class="small text-muted">Skor Anda belum mencapai batas nilai minimum (Passing Grade: <?= (float)$quiz->passing_grade; ?>%).</p>
                <?php endif; ?>
            </div>

            <!-- Detail Grid -->
            <div class="row g-2 mb-4 bg-light p-3 rounded text-center">
                <div class="col-4">
                    <div class="small text-muted">Total Poin</div>
                    <div class="fw-bold text-dark"><?= $result ? round((float)$result->earned_points, 1) : 0; ?> / <?= $result ? round((float)$result->total_points, 1) : 0; ?></div>
                </div>
                <div class="col-4">
                    <div class="small text-muted">Durasi Pengerjaan</div>
                    <div class="fw-bold text-dark">
                        <?php 
                            $dur = $result ? (int)$result->duration_seconds : 0;
                            echo floor($dur / 60) . 'm ' . ($dur % 60) . 's';
                        ?>
                    </div>
                </div>
                <div class="col-4">
                    <div class="small text-muted">Catatan Integritas</div>
                    <div class="fw-bold <?= (int)$session->focus_loss_count > 0 ? 'text-warning' : 'text-success'; ?>">
                        <?= (int)$session->focus_loss_count > 0 ? (int)$session->focus_loss_count . 'x Pelanggaran' : 'Bersih (Disiplin)'; ?>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2 mb-4">
                <?php if ($certificate && !empty($certificate->file_path)): ?>
                    <a href="<?= site_url('quiz/certificate/' . $session->session_token); ?>" class="btn btn-success btn-lg shadow-sm" target="_blank">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Unduh Sertifikat Kelulusan Resmi (PDF)
                    </a>
                <?php endif; ?>
                <a href="<?= site_url('ujian/' . $quiz->slug); ?>" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-repeat me-1"></i> Kembali ke Halaman Kuis
                </a>
            </div>

            <!-- Optional: Answer Review & Discussion -->
            <?php if ($quiz->show_correct_answers): ?>
                <hr class="my-4">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-card-checklist me-2"></i>Review Pembahasan & Kunci Jawaban</h5>
                <div class="list-group list-group-flush border rounded">
                    <?php foreach ($questions as $idx => $q): ?>
                        <?php 
                            $ans = $answers_map[$q->id] ?? null;
                            $user_val = $ans ? trim($ans->answer_json, '"') : '';
                            $is_right = $ans && $ans->is_correct;
                        ?>
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark">Soal #<?= $idx + 1; ?></span>
                                <?php if ($is_right): ?>
                                    <span class="badge bg-success-subtle text-success"><i class="bi bi-check-lg me-1"></i> Benar (+<?= (float)$ans->points_earned; ?> Poin)</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger"><i class="bi bi-x-lg me-1"></i> Salah (0 Poin)</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-muted small mb-2"><?= htmlspecialchars($q->question_text); ?></div>
                            <div class="small p-2 bg-light rounded">
                                <div><strong>Jawaban Anda:</strong> <?= htmlspecialchars($user_val ?: '(Kosong)'); ?></div>
                                <?php if (!empty($q->explanation)): ?>
                                    <div class="mt-1 text-info-emphasis"><strong>Pembahasan:</strong> <?= htmlspecialchars($q->explanation); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
