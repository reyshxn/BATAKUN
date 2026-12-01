<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="card btk-card">
  <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <div>
      <h5 class="mb-0 fw-bold"><i class="bi bi-book me-2"></i>Data Mata Pelajaran</h5>
      <div class="small text-muted">Mata pelajaran yang dapat dikaitkan dengan kuis/ujian.</div>
    </div>
    <?php if (btk_can('users.manage')): ?>
    <div class="d-flex gap-2">
      <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalImportCsv">
        <i class="bi bi-file-earmark-excel me-1"></i>Impor Excel
      </button>
      <button type="button" class="btn btn-sm btn-btk-primary" data-bs-toggle="modal" data-bs-target="#modalAddSubject">
        <i class="bi bi-plus-circle me-1"></i>Tambah Mata Pelajaran
      </button>
    </div>
    <?php endif; ?>
  </div>
  <?php if (!empty($subjects) && btk_can('users.manage')): ?>
    <?php $this->load->view('partials/batch_bar', array(
      'batch_group' => 'subjects',
      'batch_action_url' => site_url('academic/batch_subjects'),
      'batch_options' => array(
        array('value' => 'delete', 'label' => 'Hapus Mata Pelajaran Terpilih', 'danger' => true),
      ),
    )); ?>
  <?php endif; ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle btk-table mb-0">
      <thead>
        <tr>
          <?php if (btk_can('users.manage')): ?>
            <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="subjects" title="Pilih semua"></th>
          <?php endif; ?>
          <th>Nama Mata Pelajaran</th>
          <th>Kode</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($subjects)): ?>
          <tr><td colspan="<?= btk_can('users.manage') ? 4 : 3 ?>"><div class="btk-empty-state"><i class="bi bi-book"></i>Belum ada mata pelajaran.</div></td></tr>
        <?php else: ?>
          <?php foreach ($subjects as $s): ?>
          <tr>
            <?php if (btk_can('users.manage')): ?>
              <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $s['id'] ?>" data-btk-batch-item="subjects"></td>
            <?php endif; ?>
            <td class="fw-semibold"><?= e($s['nama']) ?></td>
            <td><code><?= e($s['kode'] ?: '-') ?></code></td>
            <td class="text-end">
              <?php if (btk_can('users.manage')): ?>
              <button type="button" class="btn btn-xs btn-outline-primary btn-edit-subject"
                      data-id="<?= (int) $s['id'] ?>"
                      data-nama="<?= e($s['nama']) ?>"
                      data-kode="<?= e($s['kode']) ?>">
                <i class="bi bi-pencil"></i>
              </button>
              <form method="post" action="<?= site_url('academic/delete_subject/' . (int) $s['id']) ?>" class="d-inline"
                    onsubmit="return btkConfirmSubmitForm(this, event, 'Hapus mata pelajaran ini?');">
                <input type="hidden" name="<?= e($this->security->get_csrf_token_name()) ?>" value="<?= e($this->security->get_csrf_hash()) ?>">
                <button type="submit" class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (btk_can('users.manage')): ?>
<div class="modal fade" id="modalAddSubject" tabindex="-1">
  <div class="modal-dialog">
    <?= form_open('academic/store_subject', array('class' => 'modal-content rounded-4')) ?>
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Tambah Mata Pelajaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-12">
          <label class="form-label small fw-semibold">Nama Mata Pelajaran *</label>
          <input type="text" name="nama" class="form-control" placeholder="Contoh: Matematika" required>
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Kode</label>
          <input type="text" name="kode" class="form-control" placeholder="Contoh: MTK">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-btk-primary"><i class="bi bi-save me-1"></i>Simpan</button>
      </div>
    <?= form_close() ?>
  </div>
</div>

<div class="modal fade" id="modalEditSubject" tabindex="-1">
  <div class="modal-dialog">
    <form id="formEditSubject" method="post" action="" class="modal-content rounded-4">
      <input type="hidden" name="<?= e($this->security->get_csrf_token_name()) ?>" value="<?= e($this->security->get_csrf_hash()) ?>">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Edit Mata Pelajaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-12">
          <label class="form-label small fw-semibold">Nama Mata Pelajaran *</label>
          <input type="text" name="nama" id="esNama" class="form-control" required>
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Kode</label>
          <input type="text" name="kode" id="esKode" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-btk-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('.btn-edit-subject').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var d = btn.dataset;
    document.getElementById('formEditSubject').action = '<?= site_url('academic/update_subject/') ?>' + d.id;
    document.getElementById('esNama').value = d.nama || '';
    document.getElementById('esKode').value = d.kode || '';
    new bootstrap.Modal(document.getElementById('modalEditSubject')).show();
  });
});
</script>
<?php $this->load->view('partials/csv_import_modal', array('csv_type' => 'subjects', 'csv_title' => 'Mata Pelajaran')); ?>
<?php endif; ?>
