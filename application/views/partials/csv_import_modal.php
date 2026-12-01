<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @var string $csv_type  'students'|'rombels'|'subjects'|'users'
 * @var string $csv_title
 * @var string $import_action_url (opsional)
 * @var string $template_url (opsional)
 */
$action_url = !empty($import_action_url) ? $import_action_url : site_url('academic/import_csv/' . $csv_type);
$tpl_url = !empty($template_url) ? $template_url : site_url('academic/template_csv/' . $csv_type);
?>
<div class="modal fade" id="modalImportCsv" tabindex="-1">
  <div class="modal-dialog">
    <?= form_open_multipart($action_url, array('class' => 'modal-content rounded-4')) ?>
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-excel me-2 text-success"></i>Impor <?= e($csv_title) ?> (Excel / CSV)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-2">Unduh template Excel (<code>.xlsx</code>) terlebih dahulu agar format kolom sesuai, lalu unggah kembali berkas Excel (<code>.xlsx</code>) atau CSV Anda.</p>
        <a href="<?= $tpl_url ?>" class="btn btn-sm btn-outline-success mb-3">
          <i class="bi bi-download me-1"></i> Unduh Template Excel (.xlsx)
        </a>
        <div>
          <label class="form-label small fw-semibold">Pilih Berkas Excel (.xlsx) atau CSV *</label>
          <input type="file" name="csv_file" accept=".xlsx,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-btk-primary"><i class="bi bi-upload me-1"></i> Mulai Impor</button>
      </div>
    <?= form_close() ?>
  </div>
</div>
