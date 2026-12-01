<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-1">Analisis Butir Soal</h1>
      <p class="text-muted mb-0"><?= e($quiz->title) ?> &bull; Total <?= (int) $total_sessions ?> sesi selesai</p>
    </div>
    <a href="<?= site_url('quizzes/results/' . (int) $quiz->id) ?>" class="btn btn-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Hasil
    </a>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:50px">#</th>
            <th>Pertanyaan</th>
            <th>Tipe</th>
            <th class="text-center">Dijawab</th>
            <th class="text-center">Benar</th>
            <th class="text-center">Salah</th>
            <th style="width:180px">Tingkat Benar</th>
            <th class="text-center">Kategori Soal</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($analysis)): ?>
            <tr><td colspan="8" class="text-center py-5 text-muted">Belum ada butir soal pada kuis ini.</td></tr>
          <?php else: ?>
            <?php foreach ($analysis as $idx => $row): $q = $row['question']; ?>
              <tr>
                <td class="text-muted"><?= $idx + 1 ?></td>
                <td><?= e(mb_strimwidth(strip_tags($q['question_text']), 0, 110, '...')) ?></td>
                <td><span class="badge bg-light text-dark border"><?= e($q['question_type']) ?></span></td>
                <td class="text-center"><?= (int) $row['answered'] ?></td>
                <td class="text-center text-success fw-bold"><?= (int) $row['correct'] ?></td>
                <td class="text-center text-danger"><?= (int) $row['wrong'] ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="progress flex-grow-1" style="height:8px;">
                      <div class="progress-bar <?= $row['correct_pct'] >= 75 ? 'bg-success' : ($row['correct_pct'] >= 40 ? 'bg-warning' : 'bg-danger') ?>" style="width:<?= min(100, $row['correct_pct']) ?>%"></div>
                    </div>
                    <span class="small fw-semibold"><?= $row['correct_pct'] ?>%</span>
                  </div>
                </td>
                <td class="text-center">
                  <span class="badge <?= $row['difficulty_label'] === 'Mudah' ? 'bg-success-subtle text-success' : ($row['difficulty_label'] === 'Sedang' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger') ?>">
                    <?= e($row['difficulty_label']) ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
