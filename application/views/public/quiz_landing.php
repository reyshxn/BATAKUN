<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($quiz->title); ?> - BATAKUN</title>
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css'); ?>">
    <style>
        body {
            background-color: var(--sage-bg, #F1F4EC);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .quiz-card {
            max-width: 680px;
            width: 100%;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            background: #fff;
            border: 1px solid var(--border-color, #E2E8F0);
        }
        .header-stripe {
            height: 8px;
            background: linear-gradient(90deg, #A3B18A, #5885B5);
            border-radius: 1rem 1rem 0 0;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="quiz-card mx-auto overflow-hidden">
            <div class="header-stripe"></div>
            <div class="p-4 p-md-5">
                <div class="d-flex align-items-center mb-3">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-2">Ujian & Kuis Online</span>
                    <span class="badge bg-secondary-subtle text-secondary"><?= htmlspecialchars($quiz->academic_year ?: date('Y')); ?></span>
                </div>
                
                <h2 class="fw-bold text-dark mb-2"><?= htmlspecialchars($quiz->title); ?></h2>
                <p class="text-muted mb-4"><?= nl2br(htmlspecialchars($quiz->description ?: 'Silakan isi data diri Anda dan baca instruksi ujian sebelum memulai.')); ?></p>

                <!-- Information Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded text-center">
                            <i class="bi bi-clock-history fs-4 text-primary d-block mb-1"></i>
                            <div class="small text-muted">Durasi</div>
                            <div class="fw-bold text-dark"><?= (int)$quiz->duration_minutes; ?> Menit</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded text-center">
                            <i class="bi bi-award fs-4 text-success d-block mb-1"></i>
                            <div class="small text-muted">Passing Grade</div>
                            <div class="fw-bold text-dark"><?= (float)$quiz->passing_grade; ?>%</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded text-center">
                            <i class="bi bi-question-circle fs-4 text-info d-block mb-1"></i>
                            <div class="small text-muted">Jumlah Soal</div>
                            <div class="fw-bold text-dark"><?= $total_questions; ?> Soal</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded text-center">
                            <i class="bi bi-arrow-repeat fs-4 text-warning d-block mb-1"></i>
                            <div class="small text-muted">Maksimal Coba</div>
                            <div class="fw-bold text-dark"><?= (int)$quiz->max_attempts; ?>x</div>
                        </div>
                    </div>
                </div>

                <!-- Rules / Notice -->
                <div class="alert alert-warning border-0 bg-warning-subtle small mb-4">
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-shield-exclamation me-1"></i> Peraturan & Integritas Ujian:</h6>
                    <ul class="mb-0 ps-3">
                        <li>Waktu akan langsung berjalan mundur saat Anda mengklik <strong>Mulai Ujian</strong>.</li>
                        <li>Sistem dilengkapi deteksi <strong>Anti-Cheat (Focus Loss)</strong>. Jangan berpindah tab atau meminimalkan browser selama pengerjaan.</li>
                        <li>Jawaban disimpan otomatis (autosave) secara berkala ke server.</li>
                    </ul>
                </div>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <!-- Start Form -->
                <form action="<?= site_url('quiz/start/' . $quiz->slug); ?>" method="POST">
                    <input type="hidden" name="<?= e($this->security->get_csrf_token_name()); ?>" value="<?= e($this->security->get_csrf_hash()); ?>">
                    <?php if (!empty($student)): ?>
                    <div class="alert alert-success border-0 bg-success-subtle small mb-3">
                        <i class="bi bi-person-check me-1"></i> Anda masuk sebagai <strong><?= e($student['name']); ?></strong>. Data diri terisi otomatis dari akun siswa.
                    </div>
                    <?php endif; ?>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap Peserta <span class="text-danger">*</span></label>
                        <input type="text" name="participant_name" class="form-control" placeholder="Masukkan nama lengkap Anda" required
                               value="<?= e(!empty($student) ? $student['name'] : ''); ?>">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label fw-semibold">Kelas / Rombel</label>
                        <input type="text" name="participant_class" class="form-control" placeholder="Contoh: XI IPA 1"
                               value="<?= e(!empty($student) ? $student['kelas'] : ''); ?>">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label fw-semibold">No. Absen</label>
                        <input type="text" name="participant_absen" class="form-control" placeholder="No. absen"
                               value="<?= e(!empty($student) ? $student['no_absen'] : ''); ?>">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label fw-semibold">NISN</label>
                        <input type="text" name="participant_nisn" class="form-control" placeholder="NISN"
                               value="<?= e(!empty($student) ? $student['nisn'] : ''); ?>">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor Peserta</label>
                        <input type="text" name="participant_no_peserta" class="form-control" placeholder="Nomor peserta"
                               value="<?= e(!empty($student) ? $student['nomor_peserta'] : ''); ?>">
                      </div>
                      <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Email (Opsional)</label>
                        <input type="email" name="participant_email" class="form-control" placeholder="nama@email.com (untuk pengiriman hasil/sertifikat)"
                               value="<?= e(!empty($student) ? $student['email'] : ''); ?>">
                      </div>
                    </div>

                    <?php if (!empty($quiz->access_code)): ?>
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-danger">Kode Akses / PIN Ujian <span class="text-danger">*</span></label>
                            <input type="password" name="access_code" class="form-control" placeholder="Masukkan kode akses dari pengawas ujian" required>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                            <i class="bi bi-play-circle me-1"></i> Mulai Kerjakan Ujian Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
