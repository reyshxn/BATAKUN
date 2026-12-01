<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="card btk-card">
  <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <div>
      <h5 class="mb-0 fw-bold"><i class="bi bi-diagram-3 me-2"></i>Data Rombel</h5>
      <div class="small text-muted">Rombongan belajar yang menentukan kuis/ujian untuk siswa.</div>
    </div>
    <?php if (btk_can('users.manage')): ?>
    <div class="d-flex gap-2">
      <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalImportCsv">
        <i class="bi bi-file-earmark-excel me-1"></i>Impor Excel
      </button>
      <button type="button" class="btn btn-sm btn-btk-primary" data-bs-toggle="modal" data-bs-target="#modalAddRombel">
        <i class="bi bi-plus-circle me-1"></i>Tambah Rombel
      </button>
    </div>
    <?php endif; ?>
  </div>
  <?php if (!empty($rombels) && btk_can('users.manage')): ?>
    <?php $this->load->view('partials/batch_bar', array(
      'batch_group' => 'rombels',
      'batch_action_url' => site_url('academic/batch_rombels'),
      'batch_options' => array(
        array('value' => 'delete', 'label' => 'Hapus Rombel Terpilih', 'danger' => true),
      ),
    )); ?>
  <?php endif; ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle btk-table mb-0">
      <thead>
        <tr>
          <?php if (btk_can('users.manage')): ?>
            <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="rombels" title="Pilih semua"></th>
          <?php endif; ?>
          <th>Nama Rombel</th>
          <th>Tingkat</th>
          <th>Tahun Ajaran</th>
          <th class="text-center">Jumlah Siswa</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rombels)): ?>
          <tr><td colspan="<?= btk_can('users.manage') ? 6 : 5 ?>"><div class="btk-empty-state"><i class="bi bi-diagram-3"></i>Belum ada rombel.</div></td></tr>
        <?php else: ?>
          <?php foreach ($rombels as $r): ?>
          <tr>
            <?php if (btk_can('users.manage')): ?>
              <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $r['id'] ?>" data-btk-batch-item="rombels"></td>
            <?php endif; ?>
            <td class="fw-semibold"><?= e($r['nama']) ?></td>
            <td><?= e($r['tingkat'] ?: '-') ?></td>
            <td><?= e($r['tahun_ajaran'] ?: '-') ?></td>
            <td class="text-center"><span class="badge btk-bg-blue-soft"><?= (int) $r['student_count'] ?></span></td>
            <td class="text-end">
              <?php if (btk_can('users.manage')): ?>
              <button type="button" class="btn btn-xs btn-outline-primary btn-edit-rombel"
                      data-id="<?= (int) $r['id'] ?>"
                      data-nama="<?= e($r['nama']) ?>"
                      data-tingkat="<?= e($r['tingkat']) ?>"
                      data-tahun="<?= e($r['tahun_ajaran']) ?>">
                <i class="bi bi-pencil"></i>
              </button>
              <form method="post" action="<?= site_url('academic/delete_rombel/' . (int) $r['id']) ?>" class="d-inline"
                    onsubmit="return btkConfirmSubmitForm(this, event, 'Hapus rombel ini?');">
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
<div class="modal fade" id="modalAddRombel" tabindex="-1">
  <div class="modal-dialog">
    <?= form_open('academic/store_rombel', array('class' => 'modal-content rounded-4')) ?>
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Tambah Rombel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-12">
          <label class="form-label small fw-semibold">Nama Rombel *</label>
          <input type="text" name="nama" class="form-control" placeholder="Contoh: XI IPA 1" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Tingkat</label>
          <input type="text" name="tingkat" class="form-control" placeholder="Contoh: XI">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Tahun Ajaran</label>
          <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2025/2026">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-btk-primary"><i class="bi bi-save me-1"></i>Simpan</button>
      </div>
    <?= form_close() ?>
  </div>
</div>

<div class="modal fade" id="modalEditRombel" tabindex="-1">
  <div class="modal-dialog">
    <form id="formEditRombel" method="post" action="" class="modal-content rounded-4">
      <input type="hidden" name="<?= e($this->security->get_csrf_token_name()) ?>" value="<?= e($this->security->get_csrf_hash()) ?>">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Edit Rombel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-12">
          <label class="form-label small fw-semibold">Nama Rombel *</label>
          <input type="text" name="nama" id="erNama" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Tingkat</label>
          <input type="text" name="tingkat" id="erTingkat" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Tahun Ajaran</label>
          <input type="text" name="tahun_ajaran" id="erTahun" class="form-control">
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
document.querySelectorAll('.btn-edit-rombel').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var d = btn.dataset;
    document.getElementById('formEditRombel').action = '<?= site_url('academic/update_rombel/') ?>' + d.id;
    document.getElementById('erNama').value = d.nama || '';
    document.getElementById('erTingkat').value = d.tingkat || '';
    document.getElementById('erTahun').value = d.tahun || '';
    new bootstrap.Modal(document.getElementById('modalEditRombel')).show();
  });
});
</script>
<?php $this->load->view('partials/csv_import_modal', array('csv_type' => 'rombels', 'csv_title' => 'Data Rombel')); ?>
<?php endif; ?>
