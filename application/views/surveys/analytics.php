<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Header Actions & Filters -->
<div class="card btk-card mb-4">
  <div class="card-body py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="d-flex align-items-center gap-2 mb-1">
          <a href="<?= site_url('surveys') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
          </a>
          <h4 class="mb-0 fw-bold" style="color:var(--btk-primary-text)"><?= e($form['title']) ?></h4>
          <?= btk_status_badge($form['status']) ?>
        </div>
        <div class="small text-muted font-monospace">
          Slug: /<?= e($form['slug']) ?> &bull; Dibuat: <?= btk_format_date($form['created_at']) ?>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2 align-items-center">
        <!-- Date filter form -->
        <form method="GET" action="<?= site_url('surveys/analytics/' . $form['id']) ?>" class="d-flex gap-1 align-items-center">
          <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($date_from) ?>" title="Dari Tanggal">
          <span class="text-muted small">-</span>
          <input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($date_to) ?>" title="Sampai Tanggal">
          <button type="submit" class="btn btn-sm btn-primary" title="Filter Periode"><i class="bi bi-filter"></i></button>
          <?php if ($date_from || $date_to): ?>
          <a href="<?= site_url('surveys/analytics/' . $form['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="bi bi-x"></i></a>
          <?php endif; ?>
        </form>

        <a href="<?= site_url('surveys/export_csv/' . $form['id'] . '?date_from=' . urlencode($date_from) . '&date_to=' . urlencode($date_to)) ?>" class="btn btn-sm btn-outline-success">
          <i class="bi bi-file-earmark-spreadsheet me-1"></i>Ekspor CSV
        </a>

        <button type="button" class="btn btn-sm btn-outline-info" id="btnShareModal">
          <i class="bi bi-share me-1"></i>Bagikan
        </button>
      </div>
    </div>
  </div>
</div>

<!-- 4 KPI Stats Overview -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card btk-card border-start border-4 border-primary">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small fw-semibold">Total Responden</div>
            <h3 class="fw-bold mb-0 mt-1"><?= number_format($overview['total_responses']) ?></h3>
          </div>
          <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-circle">
            <i class="bi bi-people fs-4"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card btk-card border-start border-4 border-info">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small fw-semibold">Total Pengunjung</div>
            <h3 class="fw-bold mb-0 mt-1"><?= number_format($overview['view_count']) ?></h3>
          </div>
          <div class="p-3 bg-info bg-opacity-10 text-info rounded-circle">
            <i class="bi bi-eye fs-4"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card btk-card border-start border-4 border-success">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small fw-semibold">Tingkat Selesai</div>
            <h3 class="fw-bold mb-0 mt-1"><?= $overview['completion_rate'] ?>%</h3>
          </div>
          <div class="p-3 bg-success bg-opacity-10 text-success rounded-circle">
            <i class="bi bi-check2-circle fs-4"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card btk-card border-start border-4 border-warning">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small fw-semibold">Rata-rata Durasi</div>
            <h3 class="fw-bold mb-0 mt-1"><?= $overview['avg_duration_sec'] > 0 ? gmdate('i:s', $overview['avg_duration_sec']) : '00:00' ?></h3>
          </div>
          <div class="p-3 bg-warning bg-opacity-10 text-warning rounded-circle">
            <i class="bi bi-stopwatch fs-4"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Navigation Tabs -->
<ul class="nav nav-pills mb-4" id="surveyTabs" role="tablist">
  <li class="nav-item">
    <button class="nav-link active" id="tab-questions" data-bs-toggle="pill" data-bs-target="#content-questions" type="button">
      <i class="bi bi-pie-chart me-1"></i>Analisis Pertanyaan (<?= count($questions_analytics) ?>)
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link" id="tab-crosstab" data-bs-toggle="pill" data-bs-target="#content-crosstab" type="button">
      <i class="bi bi-grid-3x3 me-1"></i>Analisis Silang (Cross-Tabulation)
    </button>
  </li>
</ul>

<div class="tab-content" id="surveyTabsContent">
  <!-- TAB 1: QUESTIONS ANALYTICS -->
  <div class="tab-pane fade show active" id="content-questions">
    <?php if (empty($questions_analytics)): ?>
    <div class="card btk-card py-5 text-center">
      <i class="bi bi-clipboard-x display-4 text-muted"></i>
      <h6 class="mt-3">Belum Ada Pertanyaan pada Survei Ini</h6>
    </div>
    <?php else: ?>
    <?php foreach ($questions_analytics as $idx => $q): ?>
    <div class="card btk-card mb-4">
      <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
        <div>
          <span class="badge bg-secondary me-2">#<?= $idx + 1 ?></span>
          <strong class="fs-6"><?= e($q['label']) ?></strong>
        </div>
        <div>
          <span class="badge bg-light text-dark border"><?= e(strtoupper(str_replace('_', ' ', $q['question_type']))) ?></span>
          <span class="badge bg-info text-white ms-1"><?= number_format($q['total_answers']) ?> Jawaban</span>
        </div>
      </div>
      <div class="card-body">
        <?php if ($q['total_answers'] === 0): ?>
          <p class="text-muted small mb-0 py-3 text-center">Belum ada responden yang menjawab pertanyaan ini.</p>
        <?php else: ?>

          <!-- 1. NPS (Net Promoter Score) -->
          <?php if ($q['question_type'] === 'nps' && !empty($q['summary'])): ?>
            <div class="row align-items-center mb-4">
              <div class="col-md-4 text-center p-3 border-end">
                <div class="text-muted small fw-semibold">Net Promoter Score (NPS)</div>
                <?php 
                  $nps = $q['summary']['nps_score'];
                  $nps_badge = $nps >= 50 ? 'bg-success' : ($nps >= 0 ? 'bg-primary' : 'bg-danger');
                ?>
                <div class="display-3 fw-bold my-2 <?= $nps >= 0 ? 'text-success' : 'text-danger' ?>">
                  <?= $nps > 0 ? '+' : '' ?><?= $nps ?>
                </div>
                <span class="badge <?= $nps_badge ?> px-3 py-1">
                  <?= $nps >= 50 ? 'Sangat Baik (World-Class)' : ($nps >= 0 ? 'Positif / Baik' : 'Perlu Peningkatan') ?>
                </span>
              </div>
              <div class="col-md-8 px-md-4">
                <div class="mb-3">
                  <div class="d-flex justify-content-between small mb-1">
                    <span class="text-success fw-bold"><i class="bi bi-emoji-smile me-1"></i>Promoters (Skor 9-10)</span>
                    <span class="fw-bold"><?= $q['summary']['promoter_pct'] ?>% (<?= $q['summary']['promoters'] ?>)</span>
                  </div>
                  <div class="progress" style="height:10px;">
                    <div class="progress-bar bg-success" style="width:<?= $q['summary']['promoter_pct'] ?>%"></div>
                  </div>
                </div>

                <div class="mb-3">
                  <div class="d-flex justify-content-between small mb-1">
                    <span class="text-warning fw-bold"><i class="bi bi-emoji-neutral me-1"></i>Passives (Skor 7-8)</span>
                    <span class="fw-bold"><?= $q['summary']['passive_pct'] ?>% (<?= $q['summary']['passives'] ?>)</span>
                  </div>
                  <div class="progress" style="height:10px;">
                    <div class="progress-bar bg-warning" style="width:<?= $q['summary']['passive_pct'] ?>%"></div>
                  </div>
                </div>

                <div>
                  <div class="d-flex justify-content-between small mb-1">
                    <span class="text-danger fw-bold"><i class="bi bi-emoji-frown me-1"></i>Detractors (Skor 0-6)</span>
                    <span class="fw-bold"><?= $q['summary']['detractor_pct'] ?>% (<?= $q['summary']['detractors'] ?>)</span>
                  </div>
                  <div class="progress" style="height:10px;">
                    <div class="progress-bar bg-danger" style="width:<?= $q['summary']['detractor_pct'] ?>%"></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- NPS Breakdown Chart -->
            <div style="height:220px;">
              <canvas id="chart-q-<?= $q['question_id'] ?>"></canvas>
            </div>

          <!-- 2. Skala Likert / Rating -->
          <?php elseif (in_array($q['question_type'], array('linear_scale', 'rating'), true) && !empty($q['summary'])): ?>
            <div class="row align-items-center mb-4">
              <div class="col-md-4 text-center p-3 border-end">
                <div class="text-muted small fw-semibold">Indeks Kesetujuan / Kepuasan</div>
                <div class="display-4 fw-bold text-primary my-1"><?= $q['summary']['likert_index'] ?>%</div>
                <div class="text-muted small">Rata-rata: <strong><?= $q['summary']['mean'] ?></strong> / <?= $q['summary']['max_scale'] ?></div>
                <div class="text-muted small">Median: <strong><?= $q['summary']['median'] ?></strong> &bull; Modus: <strong><?= $q['summary']['mode'] ?></strong></div>
              </div>
              <div class="col-md-8 px-md-4">
                <div style="height:200px;">
                  <canvas id="chart-q-<?= $q['question_id'] ?>"></canvas>
                </div>
              </div>
            </div>

          <!-- 3. Choice Questions (Multiple Choice, Dropdown, Yes/No, Checkboxes) -->
          <?php elseif (!empty($q['data'])): ?>
            <div class="row align-items-center">
              <div class="col-lg-6 mb-3 mb-lg-0">
                <div style="height:240px; position:relative;">
                  <canvas id="chart-q-<?= $q['question_id'] ?>"></canvas>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="table-responsive">
                  <table class="table table-sm align-middle btk-table mb-0">
                    <thead>
                      <tr>
                        <th>Pilihan Jawaban</th>
                        <th style="width:80px" class="text-center">Jumlah</th>
                        <th style="width:120px">Persentase</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($q['data'] as $d): ?>
                      <tr>
                        <td class="fw-semibold small"><?= e($d['label']) ?></td>
                        <td class="text-center small"><?= number_format($d['count']) ?></td>
                        <td>
                          <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:6px;">
                              <div class="progress-bar bg-primary" style="width:<?= $d['percentage'] ?>%"></div>
                            </div>
                            <span class="small text-muted" style="min-width:35px"><?= $d['percentage'] ?>%</span>
                          </div>
                        </td>
                      </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

          <!-- 4. Number Statistic -->
          <?php elseif ($q['question_type'] === 'number' && !empty($q['summary'])): ?>
            <div class="row g-2 text-center">
              <div class="col-sm-4">
                <div class="p-3 bg-light rounded">
                  <div class="text-muted small">Nilai Rata-rata (Mean)</div>
                  <h4 class="fw-bold mb-0 text-primary"><?= $q['summary']['mean'] ?></h4>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="p-3 bg-light rounded">
                  <div class="text-muted small">Nilai Tengah (Median)</div>
                  <h4 class="fw-bold mb-0 text-info"><?= $q['summary']['median'] ?></h4>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="p-3 bg-light rounded">
                  <div class="text-muted small">Rentang (Min - Max)</div>
                  <h4 class="fw-bold mb-0 text-dark"><?= $q['summary']['min'] ?> - <?= $q['summary']['max'] ?></h4>
                </div>
              </div>
            </div>

          <!-- 5. Open Text Samples -->
          <?php elseif (!empty($q['samples'])): ?>
            <div class="text-muted small mb-2"><i class="bi bi-chat-dots me-1"></i>Sampel Jawaban Responden Terbaru:</div>
            <div class="list-group list-group-flush border rounded" style="max-height:220px; overflow-y:auto;">
              <?php foreach ($q['samples'] as $sample): ?>
              <div class="list-group-item small py-2">
                <i class="bi bi-quote text-muted me-1"></i><?= e($sample) ?>
              </div>
              <?php endforeach; ?>
            </div>

          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- TAB 2: CROSS-TABULATION -->
  <div class="tab-pane fade" id="content-crosstab">
    <div class="card btk-card mb-4">
      <div class="card-header bg-transparent py-3">
        <h6 class="mb-1 fw-bold"><i class="bi bi-diagram-3 me-2 text-primary"></i>Pilih Dua Pertanyaan untuk Analisis Silang</h6>
        <p class="small text-muted mb-0">Bandingkan relasi antara dua pertanyaan survei secara langsung (Matriks Baris vs Kolom).</p>
      </div>
      <div class="card-body">
        <form method="GET" action="<?= site_url('surveys/analytics/' . $form['id']) ?>" class="row g-3 align-items-end" id="formCrosstab">
          <input type="hidden" name="date_from" value="<?= e($date_from) ?>">
          <input type="hidden" name="date_to" value="<?= e($date_to) ?>">

          <div class="col-md-5">
            <label class="form-label small fw-semibold">Pertanyaan 1 (Sumbu Baris / X)</label>
            <select name="q1" class="form-select form-select-sm" required>
              <option value="">-- Pilih Pertanyaan Baris --</option>
              <?php foreach ($choice_questions as $cq): ?>
              <option value="<?= $cq['id'] ?>" <?= $selected_q1 == $cq['id'] ? 'selected' : '' ?>>
                <?= e($cq['label']) ?> (<?= e($cq['question_type']) ?>)
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-5">
            <label class="form-label small fw-semibold">Pertanyaan 2 (Sumbu Kolom / Y)</label>
            <select name="q2" class="form-select form-select-sm" required>
              <option value="">-- Pilih Pertanyaan Kolom --</option>
              <?php foreach ($choice_questions as $cq): ?>
              <option value="<?= $cq['id'] ?>" <?= $selected_q2 == $cq['id'] ? 'selected' : '' ?>>
                <?= e($cq['label']) ?> (<?= e($cq['question_type']) ?>)
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-2">
            <button type="submit" class="btn btn-sm btn-primary w-100">
              <i class="bi bi-calculator me-1"></i>Hitung Matriks
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Crosstab Matrix Result -->
    <?php if ($crosstab): ?>
    <div class="card btk-card">
      <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0 fw-bold">Matriks Tabulasi Silang</h6>
          <span class="small text-muted">Basis Data: <?= number_format($crosstab['total']) ?> Pasangan Respons Terisi</span>
        </div>
        <button type="button" class="btn btn-sm btn-outline-success" onclick="window.print()">
          <i class="bi bi-printer me-1"></i>Cetak Matriks
        </button>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle btk-table mb-0 text-center">
            <thead class="table-light">
              <tr>
                <th class="text-start" style="min-width:200px">
                  <div class="small text-muted"><?= e($crosstab['q1']->label) ?> &darr;</div>
                  <div><?= e($crosstab['q2']->label) ?> &rarr;</div>
                </th>
                <?php foreach ($crosstab['cols'] as $c): ?>
                <th class="small"><?= e($c) ?></th>
                <?php endforeach; ?>
                <th class="table-secondary small fw-bold">Total Baris</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $col_totals = array();
                foreach ($crosstab['cols'] as $c) $col_totals[$c] = 0;
                $grand_total = 0;
              ?>
              <?php foreach ($crosstab['rows'] as $r): ?>
              <?php $row_sum = 0; ?>
              <tr>
                <td class="text-start fw-semibold small bg-light"><?= e($r) ?></td>
                <?php foreach ($crosstab['cols'] as $c): ?>
                <?php 
                  $cell = $crosstab['matrix'][$r][$c] ?? 0;
                  $row_sum += $cell;
                  $col_totals[$c] += $cell;
                  $grand_total += $cell;
                ?>
                <td class="<?= $cell > 0 ? 'fw-bold text-primary' : 'text-muted' ?>">
                  <?= $cell ?>
                  <?php if ($cell > 0 && $crosstab['total'] > 0): ?>
                  <div class="text-muted" style="font-size:.7rem"><?= round(($cell / $crosstab['total']) * 100, 1) ?>%</div>
                  <?php endif; ?>
                </td>
                <?php endforeach; ?>
                <td class="table-secondary fw-bold"><?= $row_sum ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot class="table-secondary fw-bold">
              <tr>
                <td class="text-start">Total Kolom</td>
                <?php foreach ($crosstab['cols'] as $c): ?>
                <td><?= $col_totals[$c] ?></td>
                <?php endforeach; ?>
                <td><?= $grand_total ?></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
    <?php elseif ($selected_q1 && $selected_q2): ?>
    <div class="card btk-card py-4 text-center">
      <i class="bi bi-info-circle display-5 text-muted"></i>
      <h6 class="mt-2">Tidak Ditemukan Pasangan Data Respons</h6>
      <p class="text-muted small">Belum ada respons yang mengisi kedua pertanyaan ini secara bersamaan.</p>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Custom Link Sharing -->
<div class="modal fade" id="modalShareLink" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title"><i class="bi bi-share me-1 text-primary"></i>Bagikan Tautan Survei</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-3">Gunakan tautan berikut untuk membagikan survei kepada responden.</p>

        <!-- Direct Custom Link -->
        <div class="mb-3">
          <label class="form-label small fw-bold text-success mb-1">
            <i class="bi bi-lightning-charge-fill me-1"></i>Tautan Langsung Kustom (Direct Custom Link)
          </label>
          <div class="input-group input-group-sm">
            <input type="text" id="shareDirectLink" class="form-control bg-light font-monospace" readonly 
                   value="<?= site_url($form['slug']) ?>">
            <button class="btn btn-outline-success" type="button" onclick="copyInput('shareDirectLink')">
              <i class="bi bi-clipboard me-1"></i>Salin
            </button>
          </div>
          <div class="form-text small" style="font-size:.78rem">Format singkat: http://domain.batakun.tes/<?= e($form['slug']) ?></div>
        </div>

        <!-- Standard Link -->
        <div class="mb-3">
          <label class="form-label small fw-semibold text-muted mb-1">
            <i class="bi bi-link-45deg me-1"></i>Tautan Standar
          </label>
          <div class="input-group input-group-sm">
            <input type="text" id="shareStandardLink" class="form-control bg-light font-monospace" readonly
                   value="<?= site_url('f/' . $form['slug']) ?>">
            <button class="btn btn-outline-primary" type="button" onclick="copyInput('shareStandardLink')">
              <i class="bi bi-clipboard me-1"></i>Salin
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer py-2">
        <a href="<?= site_url($form['slug']) ?>" target="_blank" class="btn btn-sm btn-primary">
          <i class="bi bi-box-arrow-up-right me-1"></i>Buka Formulir Publik
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js local initialization script -->
<script src="<?= base_url('assets/plugins/chartjs/chart.umd.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var palette = ['#5885B5', '#A3B18A', '#344E41', '#31577D', '#DCE8F2', '#E63946', '#F4A261', '#2A9D8F', '#E76F51', '#457B9D'];

  // Initialize charts for each analytical question
  <?php foreach ($questions_analytics as $q): ?>
    <?php if (!empty($q['data']) && in_array($q['question_type'], array('multiple_choice', 'dropdown', 'yes_no', 'checkboxes', 'image_choice'), true)): ?>
    (function() {
      var ctx = document.getElementById('chart-q-<?= $q['question_id'] ?>');
      if (!ctx) return;
      var labels = <?= json_encode(array_column($q['data'], 'label'), JSON_UNESCAPED_UNICODE) ?>;
      var data   = <?= json_encode(array_column($q['data'], 'count')) ?>;
      var isPie  = <?= count($q['data']) <= 5 ? 'true' : 'false' ?>;

      new Chart(ctx, {
        type: isPie ? 'doughnut' : 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Responden',
            data: data,
            backgroundColor: isPie ? palette.slice(0, labels.length) : '#5885B5',
            borderRadius: isPie ? 0 : 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: isPie, position: 'bottom' }
          },
          scales: isPie ? {} : {
            y: { beginAtZero: true, ticks: { precision: 0 } }
          }
        }
      });
    })();
    <?php elseif ($q['question_type'] === 'linear_scale' || $q['question_type'] === 'rating'): ?>
    (function() {
      var ctx = document.getElementById('chart-q-<?= $q['question_id'] ?>');
      if (!ctx) return;
      var labels = <?= json_encode(array_column($q['data'], 'label'), JSON_UNESCAPED_UNICODE) ?>;
      var data   = <?= json_encode(array_column($q['data'], 'count')) ?>;

      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Jumlah Responden',
            data: data,
            backgroundColor: '#A3B18A',
            borderRadius: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } }
          }
        }
      });
    })();
    <?php elseif ($q['question_type'] === 'nps'): ?>
    (function() {
      var ctx = document.getElementById('chart-q-<?= $q['question_id'] ?>');
      if (!ctx) return;
      var labels = <?= json_encode(array_column($q['data'], 'label'), JSON_UNESCAPED_UNICODE) ?>;
      var data   = <?= json_encode(array_column($q['data'], 'count')) ?>;
      var colors = labels.map(function(s) {
        var num = parseInt(s, 10);
        if (num >= 9) return '#2A9D8F'; // promoter
        if (num >= 7) return '#F4A261'; // passive
        return '#E63946'; // detractor
      });

      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Distribusi Skor NPS',
            data: data,
            backgroundColor: colors,
            borderRadius: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } }
          }
        }
      });
    })();
    <?php endif; ?>
  <?php endforeach; ?>

  // Share Modal handler
  var btnShare = document.getElementById('btnShareModal');
  if (btnShare) {
    btnShare.addEventListener('click', function() {
      var modal = new bootstrap.Modal(document.getElementById('modalShareLink'));
      modal.show();
    });
  }
});

function copyInput(elementId) {
  var input = document.getElementById(elementId);
  input.select();
  input.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(input.value).then(function() {
    btkToast('Tautan berhasil disalin!', 'success');
  }).catch(function() {
    document.execCommand('copy');
    btkToast('Tautan berhasil disalin!', 'success');
  });
}
</script>
