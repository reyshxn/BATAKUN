<?php defined('BASEPATH') OR exit('No direct script access allowed');
$app_name = isset($branding->app_name) && $branding->app_name ? $branding->app_name : 'BATAKUN';
$org = isset($branding->org_name) && $branding->org_name ? $branding->org_name : $app_name;
$sections = isset($bundle['sections']) && is_array($bundle['sections']) ? $bundle['sections'] : array();
$questions = isset($bundle['questions']) && is_array($bundle['questions']) ? $bundle['questions'] : array();
$settings = isset($bundle['settings']) ? $bundle['settings'] : null;
// Kelompokkan pertanyaan per section (questions terpisah di get_builder_data)
$by_section = array();
foreach ($questions as $q) {
    $sid = isset($q->section_id) ? (int)$q->section_id : 0;
    $by_section[$sid][] = $q;
}
// urutkan
foreach ($by_section as &$__arr) { usort($__arr, function($a,$b){ return ((isset($a->sort_order)?(int)$a->sort_order:0) <=> (isset($b->sort_order)?(int)$b->sort_order:0)); }); }
unset($__arr);
$q_skip = array('heading','description','section_break');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 24mm 16mm 20mm 16mm; }
  body { font-family: 'DejaVu Sans', Arial, sans-serif; color:#263238; font-size:11px; line-height:1.45; }
  .kop { border-bottom:2px solid #344E41; padding-bottom:8px; margin-bottom:14px; }
  .kop .org { color:#5885B5; font-size:10px; text-transform:uppercase; letter-spacing:.5px; }
  .kop .app { color:#344E41; font-weight:bold; font-size:16px; }
  h1 { color:#344E41; font-size:18px; margin:10px 0 4px; }
  .meta { color:#718096; font-size:10px; margin-bottom:12px; }
  .tagline { color:#718096; font-size:10px; }
  .section { page-break-inside:avoid; margin-top:14px; border:1px solid #E2E8F0; border-radius:6px; }
  .section-title { background:#F1F4EC; color:#344E41; font-weight:bold; padding:6px 10px; border-bottom:1px solid #E2E8F0; }
  .section-desc { color:#718096; font-size:10px; padding:4px 10px; }
  table.q { width:100%; border-collapse:collapse; }
  table.q td { border-top:1px solid #E2E8F0; padding:6px 10px; vertical-align:top; }
  .q-no { width:28px; color:#5885B5; font-weight:bold; }
  .q-label { font-weight:bold; }
  .q-desc { color:#718096; font-size:10px; margin-top:2px; }
  .q-type { display:inline-block; background:#DCE8F2; color:#31577D; font-size:9px; padding:1px 6px; border-radius:8px; }
  .q-req { color:#b00020; font-size:9px; }
  .opts { margin:4px 0 0 14px; color:#263238; font-size:10px; }
  .opts li { margin-bottom:1px; }
  .pts { color:#718096; font-size:9px; }
  .footer { position:fixed; bottom:8mm; left:0; right:0; text-align:center; color:#94A3B8; font-size:8px; }
  .setting { color:#718096; font-size:10px; margin-top:10px; }
</style>
</head>
<body>
  <div class="kop">
    <div class="org"><?= e($org) ?></div>
    <div class="app"><?= e($app_name) ?></div>
    <div class="tagline"><?= e(isset($branding->tagline)?$branding->tagline:'Satu Platform, Beragam Kebutuhan.') ?></div>
  </div>

  <h1><?= e($form->title) ?></h1>
  <div class="meta">
    <?= e(isset($form->form_type)?$form->form_type:'general') ?> &middot;
    status <?= e(isset($form->status)?$form->status:'draft') ?> &middot;
    visibilitas <?= e(isset($form->visibility)?$form->visibility:'public') ?> &middot;
    slug <?= e(isset($form->slug)?$form->slug:'') ?> &middot;
    versi <?= e(isset($bundle['version_id'])?$bundle['version_id']:'1') ?>
  </div>
  <?php if (!empty($form->description)): ?><p><?= e($form->description) ?></p><?php endif; ?>

  <?php foreach ($sections as $si => $sec): ?>
    <?php $sid = isset($sec->id) ? (int)$sec->id : 0; $sqs = isset($by_section[$sid]) ? $by_section[$sid] : array(); ?>
    <div class="section">
      <div class="section-title"><?= e(!empty($sec->title) ? $sec->title : ('Bagian ' . ($si+1))) ?></div>
      <?php if (!empty($sec->description)): ?><div class="section-desc"><?= e($sec->description) ?></div><?php endif; ?>
      <table class="q"><tbody>
        <?php if (empty($sqs)): ?>
          <tr><td colspan="2" class="q-desc">Tidak ada pertanyaan.</td></tr>
        <?php else: ?>
          <?php foreach ($sqs as $i => $q): ?>
            <tr>
              <td class="q-no"><?= $i+1 ?>.</td>
              <td>
                <span class="q-type"><?= e(isset($q->question_type)?$q->question_type:'') ?></span>
                <?php if (!empty($q->is_required)): ?> <span class="q-req">(wajib)</span><?php endif; ?>
                <span class="pts"><?= e(isset($q->points)?$q->points:'0') ?> poin</span>
                <div class="q-label"><?= e(isset($q->label)?$q->label:'Pertanyaan') ?></div>
                <?php if (!empty($q->description)): ?><div class="q-desc"><?= e($q->description) ?></div><?php endif; ?>
                <?php
                  $opts = isset($q->options) && is_array($q->options) ? $q->options : array();
                  $type = isset($q->question_type) ? $q->question_type : '';
                ?>
                <?php if (!empty($opts) && !in_array($type, $q_skip, true)): ?>
                  <ul class="opts">
                    <?php foreach ($opts as $o): ?>
                      <li><?= e(isset($o->option_label)?$o->option_label:(isset($o->label)?$o->label:'')) ?><?= !empty($o->is_correct) ? ' *' : '' ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody></table>
    </div>
  <?php endforeach; ?>

  <div class="setting">
    <strong>Pengaturan:</strong>
    progress bar <?= ($settings && !empty($settings->show_progress_bar)) ? 'ya' : 'tidak' ?>,
    draft <?= ($settings && !empty($settings->allow_draft)) ? 'ya' : 'tidak' ?>,
    konfirmasi <?= e(($settings && isset($settings->confirmation_title)) ? $settings->confirmation_title : 'Terima Kasih!') ?>.
  </div>

  <div class="footer"><?= e($app_name) ?> &middot; diekspor <?= e($exported_at) ?> &middot; halaman {PAGE_NUM} / {PAGE_COUNT}</div>
</body>
</html>
