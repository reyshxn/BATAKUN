<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Quick Create Bar -->
<div class="card btk-card mb-4">
  <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h5 class="mb-0 fw-bold">Selamat datang, <?= e($current_user['name']) ?></h5>
      <div class="small text-muted">Ringkasan operasional platform <?= e($branding->app_name) ?> secara real-time.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <?php if (btk_can('forms.create')): ?>
        <a href="<?= site_url('forms/create') ?>" class="btn btn-btk-primary btn-sm rounded-3">
          <i class="bi bi-plus-circle me-1"></i> Buat Formulir
        </a>
      <?php endif; ?>
      <?php if (btk_can('surveys.manage')): ?>
        <a href="<?= site_url('forms/create?type=survey') ?>" class="btn btn-btk-sage btn-sm rounded-3">
          <i class="bi bi-bar-chart me-1"></i> Buat Survei
        </a>
      <?php endif; ?>
      <?php if (btk_can('quizzes.manage') && btk_cbt_enabled()): ?>
        <a href="<?= site_url('quizzes') ?>" class="btn btn-outline-primary btn-sm rounded-3">
          <i class="bi bi-mortarboard me-1"></i> Buat Kuis
        </a>
      <?php endif; ?>
      <?php if (btk_can('reports.create')): ?>
        <a href="<?= site_url('reports') ?>" class="btn btn-outline-secondary btn-sm rounded-3">
          <i class="bi bi-file-earmark-plus me-1"></i> Buat Laporan
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- 11 KPI Cards -->
<div class="row g-3 mb-4">
  <?php
  if (!btk_is_form_admin()) {
    $cards = array(
      array('Formulir Saya', $metrics['total_forms'], 'bi-ui-checks-grid', 'btk-bg-sage-soft'),
      array('Formulir Aktif', $metrics['active_forms'], 'bi-check2-circle', 'btk-bg-blue-soft'),
      array('Total Respons', $metrics['total_responses'], 'bi-inbox-fill', 'btk-bg-sage-soft'),
    );
  } else {
  $cards = array(
    array('Total Formulir', $metrics['total_forms'], 'bi-ui-checks-grid', 'btk-bg-sage-soft'),
    array('Formulir Aktif', $metrics['active_forms'], 'bi-check2-circle', 'btk-bg-blue-soft'),
    array('Total Respons', $metrics['total_responses'], 'bi-inbox-fill', 'btk-bg-sage-soft'),
    array('Total Pengunjung', $metrics['total_visitors'], 'bi-eye-fill', 'btk-bg-blue-soft'),
    array('Total Survei', $metrics['total_surveys'], 'bi-bar-chart-line-fill', 'btk-bg-sage-soft'),
    array('Total Pengaduan', $metrics['total_complaints'], 'bi-megaphone-fill', 'btk-bg-blue-soft'),
    array('Pengaduan Terbuka', $metrics['open_complaints'], 'bi-hourglass-split', 'btk-bg-sage-soft'),
    array('Pengaduan Selesai', $metrics['resolved_complaints'], 'bi-patch-check-fill', 'btk-bg-blue-soft'),
    array('Total Laporan', $metrics['total_reports'], 'bi-file-earmark-text-fill', 'btk-bg-sage-soft'),
  );
  if (btk_cbt_enabled()) {
    $cards[] = array('Total Kuis', $metrics['total_quizzes'], 'bi-mortarboard-fill', 'btk-bg-blue-soft');
    $cards[] = array('Peserta Ujian', $metrics['total_exam_participants'], 'bi-people-fill', 'btk-bg-sage-soft');
    $cards[] = array('Rata-rata Nilai Kuis', number_format((float) $quiz_stats->avg_score, 1), 'bi-award-fill', 'btk-bg-blue-soft');
  }
  }
  foreach ($cards as $c):
  ?>
    <div class="col-6 col-md-4 col-xl-2">
      <div class="btk-stat-card h-100">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="btk-stat-icon <?= $c[3] ?>"><i class="bi <?= $c[2] ?>"></i></span>
        </div>
        <div class="fs-4 fw-bold mb-0"><?= e($c[1]) ?></div>
        <div class="small text-muted"><?= e($c[0]) ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="card btk-card h-100">
      <div class="card-header bg-transparent border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Tren Respons &amp; Pengunjung (14 Hari Terakhir)</h6>
      </div>
      <div class="card-body">
        <div style="height: 280px;">
          <canvas id="btkTrendChart"></canvas>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card btk-card h-100">
      <div class="card-header bg-transparent border-0 pt-3 pb-0">
        <h6 class="fw-bold mb-0">Distribusi Jenis Formulir</h6>
      </div>
      <div class="card-body d-flex align-items-center justify-content-center">
        <?php if (empty($form_types)): ?>
          <div class="btk-empty-state">
            <i class="bi bi-pie-chart"></i>
            <div class="small">Belum ada data formulir.</div>
          </div>
        <?php else: ?>
          <div style="height: 260px; width: 100%;">
            <canvas id="btkFormTypeChart"></canvas>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Complaint & Quiz Stats Row -->
<div class="row g-3 mb-4">
  <div class="col-lg-<?= btk_cbt_enabled() ? '6' : '12' ?>">
    <div class="card btk-card h-100">
      <div class="card-header bg-transparent border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Statistik Status Pengaduan</h6>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:.65rem;">BAPADAH</span>
      </div>
      <div class="card-body">
        <?php if (empty($complaint_stats)): ?>
          <div class="btk-empty-state py-4">
            <i class="bi bi-megaphone"></i>
            <div class="small">Belum ada tiket pengaduan.</div>
          </div>
        <?php else: ?>
          <div style="height: 220px;"><canvas id="btkComplaintChart"></canvas></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php if (btk_cbt_enabled() && btk_is_form_admin()): ?>
  <div class="col-lg-6">
    <div class="card btk-card h-100">
      <div class="card-header bg-transparent border-0 pt-3 pb-0">
        <h6 class="fw-bold mb-0">Ringkasan Kelulusan Kuis &amp; Ujian</h6>
      </div>
      <div class="card-body d-flex flex-column justify-content-center">
        <?php
        $total_res = isset($quiz_stats->total_results) ? (int) $quiz_stats->total_results : 0;
        $passed = isset($quiz_stats->passed_count) ? (int) $quiz_stats->passed_count : 0;
        $pass_rate = $total_res > 0 ? round(($passed / $total_res) * 100, 1) : 0;
        ?>
        <div class="row text-center g-3">
          <div class="col-4">
            <div class="p-3 rounded-3 btk-bg-sage-soft">
              <div class="fs-4 fw-bold"><?= $total_res ?></div>
              <div class="small">Total Hasil</div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-3 rounded-3 btk-bg-blue-soft">
              <div class="fs-4 fw-bold"><?= $passed ?></div>
              <div class="small">Lulus</div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-3 rounded-3 btk-bg-sage-soft">
              <div class="fs-4 fw-bold"><?= $pass_rate ?>%</div>
              <div class="small">Tingkat Lulus</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Recent Lists Row -->
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card btk-card h-100">
      <div class="card-header bg-transparent border-0 pt-3 pb-2">
        <h6 class="fw-bold mb-0">Formulir Terbaru</h6>
      </div>
      <div class="card-body p-0">
        <?php if (empty($recent_forms)): ?>
          <div class="btk-empty-state"><i class="bi bi-ui-checks"></i><div class="small">Belum ada formulir dibuat.</div></div>
        <?php else: ?>
          <div class="list-group list-group-flush">
            <?php foreach ($recent_forms as $f): ?>
              <a href="<?= site_url('forms/builder/' . $f->id) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div class="text-truncate me-2">
                  <div class="fw-semibold small text-truncate"><?= e($f->title) ?></div>
                  <div class="text-muted" style="font-size:0.75rem;"><?= e(ucfirst($f->form_type)) ?> &bull; <?= (int) $f->response_count ?> respons</div>
                </div>
                <?= btk_status_badge($f->status) ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card btk-card h-100">
      <div class="card-header bg-transparent border-0 pt-3 pb-2">
        <h6 class="fw-bold mb-0">Respons Terbaru</h6>
      </div>
      <div class="card-body p-0">
        <?php if (empty($recent_responses)): ?>
          <div class="btk-empty-state"><i class="bi bi-inbox"></i><div class="small">Belum ada respons masuk.</div></div>
        <?php else: ?>
          <div class="list-group list-group-flush">
            <?php foreach ($recent_responses as $r): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center">
                <div class="text-truncate me-2">
                  <div class="fw-semibold small text-truncate"><?= e($r->respondent_name ?: 'Anonim') ?></div>
                  <div class="text-muted text-truncate" style="font-size:0.75rem;"><?= e($r->form_title) ?></div>
                </div>
                <span class="small text-muted"><?= btk_format_date($r->submitted_at, true) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card btk-card h-100">
      <div class="card-header bg-transparent border-0 pt-3 pb-2">
        <h6 class="fw-bold mb-0">Aktivitas Terbaru</h6>
      </div>
      <div class="card-body p-0">
        <?php if (empty($recent_activities)): ?>
          <div class="btk-empty-state"><i class="bi bi-activity"></i><div class="small">Belum ada aktivitas tercatat.</div></div>
        <?php else: ?>
          <div class="list-group list-group-flush">
            <?php foreach ($recent_activities as $act): ?>
              <div class="list-group-item">
                <div class="d-flex justify-content-between">
                  <span class="fw-semibold small"><?= e($act->username ?: 'Sistem') ?></span>
                  <span class="text-muted" style="font-size:0.72rem;"><?= btk_format_date($act->created_at, true) ?></span>
                </div>
                <div class="small text-muted text-truncate"><?= e($act->activity) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (typeof Chart === 'undefined') return;

  var trendCtx = document.getElementById('btkTrendChart');
  if (trendCtx) {
    new Chart(trendCtx, {
      type: 'line',
      data: {
        labels: <?= json_encode(isset($trend['labels']) ? $trend['labels'] : array()) ?>,
        datasets: [
          {
            label: 'Respons',
            data: <?= json_encode(isset($trend['responses']) ? $trend['responses'] : array()) ?>,
            borderColor: '#344E41',
            backgroundColor: 'rgba(163, 177, 138, 0.25)',
            fill: true,
            tension: 0.35
          },
          {
            label: 'Pengunjung',
            data: <?= json_encode(isset($trend['visitors']) ? $trend['visitors'] : array()) ?>,
            borderColor: '#5885B5',
            backgroundColor: 'rgba(88, 133, 181, 0.18)',
            fill: true,
            tension: 0.35
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }

  <?php if (!empty($form_types)): ?>
  var ftCtx = document.getElementById('btkFormTypeChart');
  if (ftCtx) {
    new Chart(ftCtx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode(array_map(function ($x) { return ucfirst($x->form_type); }, $form_types)) ?>,
        datasets: [{
          data: <?= json_encode(array_map(function ($x) { return (int) $x->total; }, $form_types)) ?>,
          backgroundColor: ['#344E41', '#5885B5', '#A3B18A', '#31577D', '#DCE8F2', '#718096']
        }]
      },
      options: { responsive: true, maintainAspectRatio: false }
    });
  }
  <?php endif; ?>

  <?php if (!empty($complaint_stats)): ?>
  var cmpCtx = document.getElementById('btkComplaintChart');
  if (cmpCtx) {
    new Chart(cmpCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode(array_map(function ($x) { return ucfirst(str_replace('_', ' ', $x->status)); }, $complaint_stats)) ?>,
        datasets: [{
          label: 'Jumlah Tiket',
          data: <?= json_encode(array_map(function ($x) { return (int) $x->total; }, $complaint_stats)) ?>,
          backgroundColor: '#5885B5',
          borderRadius: 6
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
  }
  <?php endif; ?>
});
</script>
