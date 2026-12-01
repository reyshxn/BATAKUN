<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Shared Batch Action Bar
 * @var string $batch_group
 * @var string $batch_action_url
 * @var array  $batch_options
 */
?>
<form method="post" action="<?= $batch_action_url ?>" class="btk-batch-bar d-none" data-btk-batch-form="<?= e($batch_group) ?>">
  <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 w-100">
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-primary rounded-pill" data-btk-batch-count="<?= e($batch_group) ?>">0</span>
      <span class="small fw-semibold">data dipilih</span>
      <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" data-btk-batch-clear="<?= e($batch_group) ?>">Batal pilih</button>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <select name="batch_action" class="form-select form-select-sm" style="width:auto;min-width:190px;" required>
        <option value="">-- Pilih Aksi Massal --</option>
        <?php foreach ($batch_options as $opt): ?>
          <option value="<?= e($opt['value']) ?>" <?= !empty($opt['danger']) ? 'data-danger="1"' : '' ?>><?= e($opt['label']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-sm btn-btk-primary"><i class="bi bi-check2-all me-1"></i> Terapkan</button>
    </div>
  </div>
</form>
