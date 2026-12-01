<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Eksekutif Pengaduan — <?= e($branding->app_name ?? 'BATAKUN') ?></title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; color: #1e293b; font-size: 12px; margin: 24px; }
    h1 { font-size: 18px; margin: 0 0 4px; color: #344E41; }
    .meta { color: #64748b; font-size: 11px; margin-bottom: 18px; }
    .kpi-grid { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
    .kpi-grid td { border: 1px solid #cbd5e1; padding: 10px; text-align: center; background: #f8fafc; }
    .kpi-val { font-size: 18px; font-weight: bold; color: #31577D; }
    table.data { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
    table.data th, table.data td { border: 1px solid #cbd5e1; padding: 7px 10px; text-align: left; }
    table.data th { background: #344E41; color: #fff; font-size: 11px; }
    h2 { font-size: 14px; color: #31577D; margin: 14px 0 6px; }
  </style>
</head>
<body>
  <h1>Laporan Eksekutif Pengaduan (BAPADAH)</h1>
  <div class="meta"><?= e($branding->organization_name ?? $branding->app_name ?? 'BATAKUN') ?> &bull; Dicetak pada <?= e($generated_at) ?></div>

  <table class="kpi-grid">
    <tr>
      <td><div>Total Pengaduan</div><div class="kpi-val"><?= (int) ($kpis['total'] ?? 0) ?></div></td>
      <td><div>Sedang Ditangani</div><div class="kpi-val"><?= (int) ($kpis['open'] ?? 0) ?></div></td>
      <td><div>Selesai</div><div class="kpi-val"><?= (int) ($kpis['resolved'] ?? 0) ?></div></td>
      <td><div>Terlambat SLA</div><div class="kpi-val"><?= (int) ($kpis['overdue'] ?? 0) ?></div></td>
    </tr>
  </table>

  <h2>Tren Pengaduan 12 Bulan Terakhir</h2>
  <table class="data">
    <thead><tr><th>Bulan</th><th>Total Masuk</th><th>Selesai / Ditutup</th></tr></thead>
    <tbody>
      <?php if (empty($monthly)): ?>
        <tr><td colspan="3">Belum ada data pengaduan.</td></tr>
      <?php else: foreach ($monthly as $m): ?>
        <tr><td><?= e($m['ym']) ?></td><td><?= (int) $m['total'] ?></td><td><?= (int) $m['selesai'] ?></td></tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>

  <h2>Distribusi per Kategori</h2>
  <table class="data">
    <thead><tr><th>Kategori</th><th>Jumlah Pengaduan</th></tr></thead>
    <tbody>
      <?php if (empty($by_cat)): ?>
        <tr><td colspan="2">Belum ada data kategori.</td></tr>
      <?php else: foreach ($by_cat as $c): ?>
        <tr><td><?= e($c['category_name']) ?></td><td><?= (int) $c['total'] ?></td></tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</body>
</html>
