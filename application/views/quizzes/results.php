<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url('quizzes'); ?>">Kuis & Ujian</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Hasil & Peringkat</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">Hasil Ujian: <?= htmlspecialchars($quiz->title); ?></h1>
        </div>
        <div>
            <a href="<?= site_url('quizzes/item_analysis/' . $quiz->id); ?>" class="btn btn-outline-primary">
                <i class="bi bi-bar-chart-steps me-1"></i> Analisis Butir Soal
            </a>
            <a href="<?= site_url('quizzes/participant_cards/' . $quiz->id); ?>" target="_blank" class="btn btn-outline-info ms-1">
                <i class="bi bi-person-badge me-1"></i> Kartu Peserta
            </a>
            <a href="<?= site_url('quizzes/export_results/' . $quiz->id); ?>" class="btn btn-outline-success ms-1">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel/CSV
            </a>
            <a href="<?= site_url('quizzes'); ?>" class="btn btn-secondary ms-1">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="text-muted small">Total Peserta</div>
                <div class="h3 mb-0 fw-bold text-dark"><?= count($results); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="text-muted small">Standar Kelulusan (Passing Grade)</div>
                <div class="h3 mb-0 fw-bold text-primary"><?= (float)$quiz->passing_grade; ?>%</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="text-muted small">Lulus</div>
                <?php 
                    $passed_count = 0;
                    foreach ($results as $r) {
                        if ($r->is_passed) $passed_count++;
                    }
                ?>
                <div class="h3 mb-0 fw-bold text-success"><?= $passed_count; ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="text-muted small">Tingkat Kelulusan</div>
                <div class="h3 mb-0 fw-bold text-info">
                    <?= count($results) > 0 ? round(($passed_count / count($results)) * 100, 1) : 0; ?>%
                </div>
            </div>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Table Results -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if (!empty($results) && btk_can('quizzes.manage')): ?>
                <?php $this->load->view('partials/batch_bar', array(
                    'batch_group' => 'quiz_results',
                    'batch_action_url' => site_url('quizzes/batch_results/' . (int) $quiz->id),
                    'batch_options' => array(
                        array('value' => 'delete', 'label' => 'Hapus Hasil Terpilih', 'danger' => true),
                    ),
                )); ?>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <?php if (btk_can('quizzes.manage')): ?>
                                <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="quiz_results" title="Pilih semua"></th>
                            <?php endif; ?>
                            <th class="text-center" style="width: 50px;">Rank</th>
                            <th>Nama Peserta</th>
                            <th>Mulai & Selesai</th>
                            <th>Durasi Pengerjaan</th>
                            <th class="text-center">Pelanggaran (Anti-Cheat)</th>
                            <th class="text-center">Skor Akhir</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($results)): ?>
                            <tr>
                                <td colspan="<?= btk_can('quizzes.manage') ? 9 : 8; ?>" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                                    Belum ada peserta yang menyelesaikan kuis/ujian ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($results as $idx => $res): ?>
                                <tr>
                                    <?php if (btk_can('quizzes.manage')): ?>
                                        <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $res->id; ?>" data-btk-batch-item="quiz_results"></td>
                                    <?php endif; ?>
                                    <td class="text-center fw-bold text-secondary">
                                        <?php if ($idx === 0): ?>
                                            <span class="badge bg-warning text-dark"><i class="bi bi-trophy-fill"></i> 1</span>
                                        <?php elseif ($idx === 1): ?>
                                            <span class="badge bg-secondary">2</span>
                                        <?php elseif ($idx === 2): ?>
                                            <span class="badge bg-danger-subtle text-danger">3</span>
                                        <?php else: ?>
                                            <?= $idx + 1; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($res->participant_name ?: 'Anonim'); ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($res->participant_email ?: '-'); ?></div>
                                    </td>
                                    <td class="small">
                                        <div><i class="bi bi-play-circle text-success me-1"></i> <?= date('d M Y H:i', strtotime($res->started_at)); ?></div>
                                        <div><i class="bi bi-check2-circle text-primary me-1"></i> <?= $res->submitted_at ? date('d M Y H:i', strtotime($res->submitted_at)) : '-'; ?></div>
                                    </td>
                                    <td class="small text-muted">
                                        <?php 
                                            $dur = (int)$res->duration_seconds;
                                            $mins = floor($dur / 60);
                                            $secs = $dur % 60;
                                            echo $mins . ' menit ' . $secs . ' detik';
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?php $vcount = isset($res->violation_count) && (int)$res->violation_count > 0 ? (int)$res->violation_count : (int)$res->focus_loss_count; ?>
                                        <?php if ($vcount > 0): ?>
                                            <span class="badge bg-warning-subtle text-danger border border-warning">
                                                <i class="bi bi-exclamation-triangle me-1"></i> <?= $vcount; ?> kali
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success">
                                                <i class="bi bi-shield-check me-1"></i> Disiplin
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="fs-5 fw-bold <?= $res->final_score >= $quiz->passing_grade ? 'text-success' : 'text-danger'; ?>">
                                            <?= round((float)$res->final_score, 1); ?>
                                        </div>
                                        <small class="text-muted"><?= round((float)$res->earned_points, 1); ?> / <?= round((float)$res->total_points, 1); ?> poin</small>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($res->is_disqualified)): ?>
                                            <span class="badge bg-danger"><i class="bi bi-shield-x me-1"></i>Didiskualifikasi</span>
                                        <?php elseif ($res->grading_status === 'pending_manual'): ?>
                                            <span class="badge bg-warning text-dark">Perlu Koreksi Essay</span>
                                        <?php elseif ($res->is_passed): ?>
                                            <span class="badge bg-success">Lulus</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Tidak Lulus</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= site_url('quizzes/grade_session/' . $res->session_id); ?>" class="btn btn-sm btn-outline-primary" title="Periksa Lembar Jawaban & Nilai Manual">
                                            <i class="bi bi-pencil-square me-1"></i> Periksa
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
