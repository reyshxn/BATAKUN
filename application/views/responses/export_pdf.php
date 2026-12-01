<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Rekap Respons: <?= e($form->title) ?></title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; color: #1e293b; font-size: 10px; margin: 18px; }
    h1 { font-size: 15px; margin: 0 0 4px; color: #344E41; }
    .meta { color: #64748b; font-size: 9.5px; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; vertical-align: top; word-wrap: break-word; }
    th { background: #344E41; color: #fff; font-size: 9.5px; }
    tr:nth-child(even) td { background: #f8fafc; }
  </style>
</head>
<body>
  <h1>Rekap Respons Formulir: <?= e($form->title) ?></h1>
  <div class="meta"><?= e($branding->app_name ?? 'BATAKUN') ?> &bull; Total <?= count($rows) ?> respons &bull; Dicetak pada <?= e($generated_at) ?></div>

  <table>
    <thead>
      <tr>
        <?php foreach ($headers as $h): ?>
          <th><?= e($h) ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="<?= count($headers) ?>">Belum ada respons.</td></tr>
      <?php else: foreach ($rows as $r): ?>
        <tr>
          <?php foreach ($r as $cell): ?>
            <td><?= e($cell) ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</body>
</html>
