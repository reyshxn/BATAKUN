<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="btk-csrf-name" content="<?= e($this->security->get_csrf_token_name()); ?>">
    <meta name="btk-csrf-hash" content="<?= e($this->security->get_csrf_hash()); ?>">
    <title><?= htmlspecialchars($quiz->title); ?> - Ruang Ujian BATAKUN</title>
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.css'); ?>">
    <style>
        body {
            background-color: var(--blue-bg, #F7F9FC);
            min-height: 100vh;
            user-select: none;
        }
        .exam-navbar {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .timer-box {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 0.35rem 0.85rem;
            border-radius: 0.5rem;
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }
        .timer-danger {
            background: #FEE2E2 !important;
            color: #991B1B !important;
            border-color: #FECACA !important;
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.6; }
            100% { opacity: 1; }
        }
        .q-nav-btn {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
            margin: 3px;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid #CBD5E1;
            background: #fff;
            color: #475569;
            transition: all 0.2s;
        }
        .q-nav-btn.answered {
            background: #3B82F6;
            color: #fff;
            border-color: #2563EB;
        }
        .q-nav-btn.active {
            border: 2px solid #0F172A;
            transform: scale(1.05);
        }
        .question-card {
            display: none;
            background: #fff;
            border-radius: 0.75rem;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .question-card.active {
            display: block;
        }
        .option-item {
            cursor: pointer;
            border: 1px solid #E2E8F0;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            transition: all 0.15s ease-in-out;
        }
        .option-item:hover {
            background-color: #F8FAFC;
            border-color: #94A3B8;
        }
        .option-item.selected {
            background-color: #EFF6FF;
            border-color: #3B82F6;
        }
        .violation-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .35rem .7rem;
            border-radius: .55rem;
            font-size: .8rem;
            font-weight: 600;
            background: #F1F5F9;
            color: #334155;
            border: 1px solid #CBD5E1;
            white-space: nowrap;
        }
        .violation-badge.has-violation {
            background: #FEF3C7;
            color: #92400E;
            border-color: #FDE68A;
        }
        .violation-badge.danger {
            background: #FEE2E2;
            color: #991B1B;
            border-color: #FECACA;
        }
        .anti-cheat-note {
            font-size: .72rem;
            color: #64748B;
        }
        @media (max-width: 575.98px) {
            .violation-badge span.violation-label { display: none; }
        }
    </style>
</head>
<body>
    <!-- Top Sticky Exam Bar -->
    <header class="exam-navbar py-2 border-bottom">
        <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <span class="badge bg-primary me-2">BATAKUN CBT</span>
                <span class="fw-bold text-dark d-none d-md-inline"><?= htmlspecialchars($quiz->title); ?></span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="small fw-semibold text-dark"><?= htmlspecialchars($session->participant_name); ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><span id="autosaveStatus"><i class="bi bi-cloud-check text-success"></i> Terhubung</span></div>
                </div>
                <?php if (!empty($anti_cheat_enabled)): ?>
                <div id="violationBadge" class="violation-badge <?= $violation_count > 0 ? ($violation_count >= $max_violations ? 'danger' : 'has-violation') : ''; ?>" title="Jumlah pelanggaran terdeteksi">
                    <i class="bi bi-shield-exclamation"></i>
                    <span class="violation-label">Pelanggaran</span>
                    <span><strong id="violationCount"><?= (int)$violation_count; ?></strong> / <?= (int)$max_violations; ?></span>
                </div>
                <?php endif; ?>
                <!-- Countdown Timer -->
                <div id="examTimer" class="timer-box d-flex align-items-center">
                    <i class="bi bi-clock me-2"></i>
                    <span id="timerText">--:--</span>
                </div>
                <button type="button" class="btn btn-sm btn-danger px-3 fw-bold" onclick="confirmFinishExam()">
                    <i class="bi bi-check2-circle me-1"></i> Selesai
                </button>
            </div>
        </div>
    </header>

    <div class="container-fluid px-4 py-4">
        <div class="row g-4">
            <!-- Left: Question Area -->
            <div class="col-lg-9 col-md-8">
                <?php foreach ($questions as $idx => $q): ?>
                    <?php 
                        $ans_val = '';
                        if (isset($saved_answers[$q->id])) {
                            $ans_val = $saved_answers[$q->id]->answer_json;
                        }
                    ?>
                    <div class="question-card p-4 mb-4 <?= $idx === 0 ? 'active' : ''; ?>" id="question-card-<?= $idx; ?>" data-qid="<?= $q->id; ?>">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <div>
                                <span class="badge bg-secondary me-2">Nomor <?= $idx + 1; ?> / <?= count($questions); ?></span>
                                <span class="text-muted small">Bobot: <?= (float)$q->points; ?> Poin</span>
                            </div>
                            <div class="text-muted small">
                                <span class="badge bg-light text-secondary border"><?= strtoupper($q->question_type); ?></span>
                            </div>
                        </div>

                        <!-- Question Content -->
                        <div class="fs-5 text-dark mb-4" style="line-height: 1.6;">
                            <?= nl2br(htmlspecialchars($q->question_text)); ?>
                        </div>

                        <!-- Answer Input by Type -->
                        <div class="answer-container mb-4">
                            <?php if ($q->question_type === 'multiple_choice' || $q->question_type === 'true_false'): ?>
                                <?php 
                                    $options = json_decode($q->options_json, true) ?: [];
                                    $clean_saved = trim($ans_val, '"');
                                ?>
                                <div class="options-list">
                                    <?php foreach ($options as $opt_idx => $opt): ?>
                                        <label class="option-item d-flex align-items-center <?= ($clean_saved === (string)$opt_idx) ? 'selected' : ''; ?>">
                                            <input type="radio" name="answer_<?= $q->id; ?>" value="<?= $opt_idx; ?>" class="form-check-input me-3 mt-0" <?= ($clean_saved === (string)$opt_idx) ? 'checked' : ''; ?> onchange="onAnswerSelected(<?= $q->id; ?>, <?= $idx; ?>, this.value)">
                                            <span class="fw-semibold me-2"><?= chr(65 + $opt_idx); ?>.</span>
                                            <span><?= htmlspecialchars($opt); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>

                            <?php elseif ($q->question_type === 'short_answer'): ?>
                                <?php $clean_saved = trim($ans_val, '"'); ?>
                                <div class="mb-3">
                                    <input type="text" class="form-control form-control-lg" placeholder="Ketikkan jawaban singkat Anda di sini..." value="<?= htmlspecialchars($clean_saved); ?>" onchange="onAnswerSelected(<?= $q->id; ?>, <?= $idx; ?>, this.value)">
                                </div>

                            <?php elseif ($q->question_type === 'essay'): ?>
                                <?php $clean_saved = trim($ans_val, '"'); ?>
                                <div class="mb-3">
                                    <textarea class="form-control" rows="6" placeholder="Ketikkan uraian / jawaban lengkap Anda..." onchange="onAnswerSelected(<?= $q->id; ?>, <?= $idx; ?>, this.value)"><?= htmlspecialchars($clean_saved); ?></textarea>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Bottom Navigation Buttons -->
                        <div class="d-flex justify-content-between pt-3 border-top">
                            <button type="button" class="btn btn-outline-secondary" onclick="navigateQuestion(<?= $idx - 1; ?>)" <?= $idx === 0 ? 'disabled' : ''; ?>>
                                <i class="bi bi-chevron-left me-1"></i> Sebelumnya
                            </button>
                            <button type="button" class="btn btn-primary" onclick="navigateQuestion(<?= $idx + 1; ?>)" <?= $idx === count($questions) - 1 ? 'disabled' : ''; ?>>
                                Selanjutnya <i class="bi bi-chevron-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right: Question Palette / Navigation -->
            <div class="col-lg-3 col-md-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-grid-3x3-gap me-2"></i>Navigasi Soal</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap" id="paletteContainer">
                            <?php foreach ($questions as $idx => $q): ?>
                                <?php $is_ans = isset($saved_answers[$q->id]) && strlen($saved_answers[$q->id]->answer_json) > 0; ?>
                                <button type="button" class="q-nav-btn <?= $is_ans ? 'answered' : ''; ?> <?= $idx === 0 ? 'active' : ''; ?>" id="nav-btn-<?= $idx; ?>" onclick="navigateQuestion(<?= $idx; ?>)">
                                    <?= $idx + 1; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <hr>
                        <div class="small">
                            <div class="d-flex align-items-center mb-1">
                                <span class="q-nav-btn answered me-2" style="width: 18px; height: 18px;"></span>
                                <span class="text-muted">Sudah Dijawab</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="q-nav-btn me-2" style="width: 18px; height: 18px;"></span>
                                <span class="text-muted">Belum Dijawab</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden Form for Finish Submission -->
    <form id="finishExamForm" action="<?= site_url('quiz/submit/' . $session->session_token); ?>" method="POST" style="display: none;">
        <input type="hidden" name="<?= e($this->security->get_csrf_token_name()); ?>" value="<?= e($this->security->get_csrf_hash()); ?>">
    </form>

    <script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js'); ?>"></script>
    <script>
    var sessionToken = "<?= $session->session_token; ?>";
    var saveAnswerUrl = "<?= site_url('quiz/save_answer/' . $session->session_token); ?>";
    var logFocusUrl = "<?= site_url('quiz/focus_loss/' . $session->session_token); ?>";
    var resultUrl = "<?= site_url('quiz/result/' . $session->session_token); ?>";
    var expiresAt = <?= (int)$expires_epoch * 1000; ?>;
    var currentIndex = 0;
    var totalQuestions = <?= count($questions); ?>;

    var CSRF_NAME = (document.querySelector('meta[name="btk-csrf-name"]') || {}).content || 'batakun_csrf';
    var CSRF_HASH = (document.querySelector('meta[name="btk-csrf-hash"]') || {}).content || '';

    var antiCheat = <?= json_encode(array(
        'enabled'           => !empty($anti_cheat_enabled),
        'max'               => (int)$max_violations,
        'count'             => (int)$violation_count,
        'action'            => $violation_action,
        'detectTabSwitch'   => !empty($detect_tab_switch),
        'detectCopyPaste'   => !empty($detect_copy_paste),
        'detectContextMenu' => !empty($detect_context_menu),
        'detectShortcut'    => !empty($detect_shortcut),
    ), JSON_UNESCAPED_UNICODE); ?>;

    var violationState = {
        count: antiCheat.count || 0,
        max: antiCheat.max || 1,
        terminated: false,
        lastAt: 0,
        lastType: ''
    };

    function csrfAppend(fd) {
        if (CSRF_HASH) fd.append(CSRF_NAME, CSRF_HASH);
    }

    function updateViolationBadge() {
        var badge = document.getElementById('violationBadge');
        var countEl = document.getElementById('violationCount');
        if (countEl) countEl.textContent = violationState.count;
        if (badge) {
            badge.classList.remove('has-violation', 'danger');
            if (violationState.count >= violationState.max) {
                badge.classList.add('danger');
            } else if (violationState.count > 0) {
                badge.classList.add('has-violation');
            }
        }
    }

    function violationDialog(title, text, icon) {
        if (window.Swal) {
            return window.Swal.fire({
                title: title,
                text: text,
                icon: icon || 'warning',
                confirmButtonText: 'Mengerti'
            });
        }
        window.alert(title + '\n' + text);
        return { then: function (cb) { if (cb) cb(); } };
    }

    function logViolation(type, detail) {
        if (!antiCheat.enabled || violationState.terminated) return;

        var now = Date.now();
        // Debounce duplicate events fired by blur + visibilitychange together.
        if (now - violationState.lastAt < 1200 && violationState.lastType === type) return;
        violationState.lastAt = now;
        violationState.lastType = type;

        var fd = new FormData();
        fd.append('type', type);
        fd.append('detail', detail || '');
        csrfAppend(fd);

        fetch(logFocusUrl, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        })
        .then(function (res) { return res.json(); })
        .then(function (res) {
            var d = (res && res.data) ? res.data : {};
            if (typeof d.count === 'number') violationState.count = d.count;
            if (typeof d.max === 'number' && d.max > 0) violationState.max = d.max;
            updateViolationBadge();

            if (d.terminated) {
                violationState.terminated = true;
                violationDialog(
                    'Ujian Dihentikan',
                    'Ujian Anda dihentikan otomatis karena pelanggaran melebihi batas (' + violationState.count + '/' + violationState.max + '). Jawaban yang sudah tersimpan akan dinilai.',
                    'error'
                ).then(function () {
                    window.location.href = resultUrl;
                });
            } else if (d.count >= d.max && antiCheat.action === 'warn') {
                violationDialog(
                    'Peringatan Terakhir',
                    'Pelanggaran Anda sudah ' + d.count + ' kali. Panitia dapat menghentikan ujian bila pelanggaran berlanjut.',
                    'warning'
                );
            } else {
                if (window.Swal) {
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'warning',
                        title: 'Pelanggaran ' + violationState.count + '/' + violationState.max + ' tercatat',
                        text: detail || '',
                        timer: 2600,
                        timerProgressBar: true,
                        showConfirmButton: false
                    });
                }
            }
        })
        .catch(function () {
            // Network hiccup: keep local count so the participant still sees feedback.
            violationState.count += 1;
            updateViolationBadge();
        });
    }

    // Timer countdown
    var timerInterval = setInterval(function() {
        var now = new Date().getTime();
        var distance = expiresAt - now;

        if (distance <= 0) {
            clearInterval(timerInterval);
            document.getElementById('timerText').innerHTML = "00:00";
            window.alert("Waktu ujian telah habis! Jawaban Anda akan otomatis dikirimkan.");
            document.getElementById('finishExamForm').submit();
            return;
        }

        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        var minStr = minutes < 10 ? "0" + minutes : minutes;
        var secStr = seconds < 10 ? "0" + seconds : seconds;

        document.getElementById('timerText').innerHTML = minStr + ":" + secStr;

        if (distance < 5 * 60 * 1000) { // under 5 mins
            document.getElementById('examTimer').classList.add('timer-danger');
        }
    }, 1000);

    // Question Navigation
    function navigateQuestion(index) {
        if (index < 0 || index >= totalQuestions) return;
        document.querySelectorAll('.question-card').forEach(function(el) { el.classList.remove('active'); });
        document.querySelectorAll('.q-nav-btn').forEach(function(el) { el.classList.remove('active'); });

        document.getElementById('question-card-' + index).classList.add('active');
        document.getElementById('nav-btn-' + index).classList.add('active');
        currentIndex = index;
    }

    // Answer Autosave via AJAX
    function onAnswerSelected(questionId, cardIndex, answerValue) {
        var statusEl = document.getElementById('autosaveStatus');
        statusEl.innerHTML = '<span class="spinner-border spinner-border-sm text-primary"></span> Menyimpan...';

        // Update selected visual styling for radios
        var card = document.getElementById('question-card-' + cardIndex);
        var radios = card.querySelectorAll('input[type="radio"]');
        radios.forEach(function(r) {
            if (r.checked) {
                r.closest('.option-item').classList.add('selected');
            } else {
                r.closest('.option-item').classList.remove('selected');
            }
        });

        var formData = new FormData();
        formData.append('question_id', questionId);
        formData.append('answer', answerValue);
        csrfAppend(formData);

        fetch(saveAnswerUrl, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.status === 'success') {
                statusEl.innerHTML = '<i class="bi bi-cloud-check text-success"></i> Tersimpan';
                document.getElementById('nav-btn-' + cardIndex).classList.add('answered');
            } else {
                statusEl.innerHTML = '<i class="bi bi-cloud-slash text-danger"></i> Gagal simpan';
            }
        })
        .catch(function(err) {
            statusEl.innerHTML = '<i class="bi bi-cloud-slash text-danger"></i> Offline';
        });
    }

    // ── Anti-Cheat Detection ──────────────────────────────────────────────
    if (antiCheat.enabled && antiCheat.detectTabSwitch) {
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                logViolation('tab_switch', 'Peserta berpindah tab atau meninggalkan halaman ujian.');
            }
        });

        window.addEventListener('blur', function () {
            if (!document.hidden) {
                logViolation('focus_loss', 'Jendela ujian kehilangan fokus.');
            }
        });
    }

    if (antiCheat.enabled && antiCheat.detectCopyPaste) {
        ['copy', 'cut', 'paste'].forEach(function (evt) {
            document.addEventListener(evt, function (e) {
                if (e.target && /^(INPUT|TEXTAREA)$/.test(e.target.tagName) && evt === 'paste') {
                    // Pasting into an answer field is still logged, but not blocked.
                }
                logViolation(evt, 'Aktivitas ' + evt + ' terdeteksi di ruang ujian.');
            }, true);
        });
    }

    if (antiCheat.enabled && antiCheat.detectContextMenu) {
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            logViolation('context_menu', 'Klik kanan diblokir saat ujian berlangsung.');
            return false;
        });
    }

    if (antiCheat.enabled && antiCheat.detectShortcut) {
        document.addEventListener('keydown', function (e) {
            var key = (e.key || '').toLowerCase();
            var blocked =
                key === 'f12' ||
                (e.ctrlKey && e.shiftKey && (key === 'i' || key === 'j' || key === 'c')) ||
                (e.ctrlKey && (key === 'u' || key === 'p' || key === 's')) ||
                (e.metaKey && (key === 'u' || key === 'p' || key === 's'));

            if (blocked) {
                e.preventDefault();
                logViolation('keyboard_shortcut', 'Pintasan terlarang: ' + (e.ctrlKey ? 'Ctrl+' : '') + (e.shiftKey ? 'Shift+' : '') + (e.key || ''));
                return false;
            }
        }, true);
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateViolationBadge();
        if (antiCheat.enabled && violationState.count === 0 && window.Swal) {
            window.Swal.fire({
                title: 'Mode Ujian Terpantau',
                html: '<div style="text-align:left;font-size:.92rem;line-height:1.55">'
                    + '<p class="mb-2">Sistem mencatat pelanggaran secara otomatis:</p>'
                    + '<ul style="padding-left:1.1rem;margin-bottom:.6rem">'
                    + '<li>Berpindah tab / aplikasi</li>'
                    + '<li>Menyalin, menempel, atau klik kanan</li>'
                    + '<li>Pintasan keyboard terlarang (F12, Ctrl+U, dll.)</li>'
                    + '</ul>'
                    + '<p class="mb-0"><strong>Batas: ' + antiCheat.max + ' pelanggaran.</strong> '
                    + (antiCheat.action === 'terminate' ? 'Ujian otomatis dihentikan bila batas tercapai.' : 'Panitia akan menindak pelanggaran.')
                    + '</p></div>',
                icon: 'info',
                confirmButtonText: 'Saya Mengerti',
                allowOutsideClick: false
            });
        }
    });

    function confirmFinishExam() {
        var extra = violationState.count > 0
            ? ' Tercatat ' + violationState.count + ' pelanggaran pada sesi ini.'
            : '';
        if (window.btkConfirm) {
            window.btkConfirm("Apakah Anda yakin ingin menyelesaikan ujian ini sekarang? Pastikan seluruh soal telah Anda periksa." + extra, "Konfirmasi", function() {
                document.getElementById('finishExamForm').submit();
            }, "warning");
        }
    }
    </script>
    <script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/batakun-core.js') ?>"></script>
</body>
</html>
