<?php
// BAPADAH page header strip. Optional: $subtitle, $badge.
$subtitle = isset($subtitle) ? $subtitle : 'Pengaduan & Laporan — Reporting & Public Feedback';
$badge    = isset($badge) ? $badge : 'BAPADAH';
?>
<div class="bapadah-page-header">
  <div class="bapadah-page-icon"><i class="bi bi-megaphone-fill"></i></div>
  <div class="bapadah-page-copy">
    <div class="bapadah-page-brand">
      <span class="bapadah-name">BAPADAH</span>
      <span class="bapadah-tagline">Suara Disampaikan, Perubahan Dihadirkan.</span>
    </div>
    <div class="bapadah-page-sub"><?= e($subtitle) ?></div>
  </div>
  <span class="bapadah-page-badge"><?= e($badge) ?></span>
</div>
