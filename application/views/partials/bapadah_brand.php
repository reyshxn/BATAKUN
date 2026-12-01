<?php
// BAPADAH brand strip. Pass $size ('sm'|'lg') optionally.
$size = isset($size) ? $size : 'sm';
$tagline = isset($tagline) ? $tagline : 'Suara Disampaikan, Perubahan Dihadirkan.';
$sub = isset($sub) ? $sub : 'Reporting & Public Feedback';
?>
<span class="bapadah-brand bapadah-brand-<?= e($size) ?>">
  <span class="bapadah-name">BAPADAH</span>
  <span class="bapadah-meta">
    <span class="bapadah-tagline"><?= e($tagline) ?></span>
    <span class="bapadah-sub"><?= e($sub) ?></span>
  </span>
</span>
