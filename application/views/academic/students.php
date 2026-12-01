<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="card btk-card mb-3">
  <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <div>
      <h5 class="mb-0 fw-bold"><i class="bi bi-mortarboard me-2"></i>Data Siswa</h5>
      <div class="small text-muted">Akun login siswa (username &amp; kata sandi) beserta rombel dan identitas ujian.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <form method="get" action="<?= site_url('academic/students') ?>" class="d-flex gap-2">
        <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Cari nama / username / NISN..." style="width:240px;">
        <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
      </form>
      <?php if (btk_can('users.manage')): ?>
      <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalImportCsv">
        <i class="bi bi-file-earmark-excel me-1"></i>Impor Excel
      </button>
      <button type="button" class="btn btn-sm btn-btk-primary" data-bs-toggle="modal" data-bs-target="#modalAddStudent">
        <i class="bi bi-person-plus me-1"></i>Tambah Siswa
      </button>
      <?php endif; ?>
    </div>
  </div>
  <?php if (!empty($students) && btk_can('users.manage')): ?>
    <?php $this->load->view('partials/batch_bar', array(
      'batch_group' => 'students',
      'batch_action_url' => site_url('academic/batch_students'),
      'batch_options' => array(
        array('value' => 'activate', 'label' => 'Aktifkan Akun'),
        array('value' => 'deactivate', 'label' => 'Nonaktifkan Akun'),
        array('value' => 'delete', 'label' => 'Hapus Akun Siswa', 'danger' => true),
      ),
    )); ?>
  <?php endif; ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle btk-table mb-0">
      <thead>
        <tr>
          <?php if (btk_can('users.manage')): ?>
            <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="students" title="Pilih semua"></th>
          <?php endif; ?>
          <th>Nama / Username</th>
          <th>Rombel / Kelas</th>
          <th>No. Absen</th>
          <th>NISN</th>
          <th>No. Peserta</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($students)): ?>
          <tr><td colspan="<?= btk_can('users.manage') ? 8 : 7 ?>"><div class="btk-empty-state"><i class="bi bi-people"></i>Belum ada data siswa.</div></td></tr>
        <?php else: ?>
          <?php foreach ($students as $s): ?>
          <tr>
            <?php if (btk_can('users.manage')): ?>
              <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $s['id'] ?>" data-btk-batch-item="students"></td>
            <?php endif; ?>
            <td>
              <div class="fw-semibold"><?= e($s['name']) ?></div>
              <div class="small text-muted"><code><?= e($s['username']) ?></code> &middot; <?= e($s['email']) ?></div>
            </td>
            <td><?= e($s['rombel_nama'] ?: ($s['kelas'] ?: '-')) ?></td>
            <td><?= e($s['no_absen'] ?: '-') ?></td>
            <td><?= e($s['nisn'] ?: '-') ?></td>
            <td><?= e($s['nomor_peserta'] ?: '-') ?></td>
            <td>
              <?php if (!empty($s['is_active'])): ?>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
              <?php else: ?>
                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <?php if (btk_can('users.manage')): ?>
              <button type="button" class="btn btn-xs btn-outline-primary btn-edit-student"
                      data-id="<?= (int) $s['id'] ?>"
                      data-name="<?= e($s['name']) ?>"
                      data-username="<?= e($s['username']) ?>"
                      data-email="<?= e($s['email']) ?>"
                      data-kelas="<?= e($s['kelas']) ?>"
                      data-absen="<?= e($s['no_absen']) ?>"
                      data-nisn="<?= e($s['nisn']) ?>"
                      data-peserta="<?= e($s['nomor_peserta']) ?>"
                      data-rombel="<?= (int) $s['rombel_id'] ?>"
                      data-active="<?= !empty($s['is_active']) ? '1' : '0' ?>">
                <i class="bi bi-pencil"></i>
              </button>
              <form method="post" action="<?= site_url('academic/delete_student/' . (int) $s['id']) ?>" class="d-inline"
                    onsubmit="return btkConfirmSubmitForm(this, event, 'Hapus akun siswa ini?');">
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
  <?php if (!empty($total_pages) && $total_pages > 1): ?>
  <div class="card-footer bg-transparent d-flex justify-content-between align-items-center small">
    <span>Total <?= (int) $total ?> siswa</span>
    <nav>
      <ul class="pagination pagination-sm mb-0">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <li class="page-item <?= $i === (int) $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= site_url('academic/students?page=' . $i . ($search !== '' ? '&q=' . urlencode($search) : '')) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>
  <?php endif; ?>
</div>

<?php if (btk_can('users.manage')): ?>
<div class="modal fade" id="modalAddStudent" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <?= form_open('academic/store_student', array('class' => 'modal-content rounded-4')) ?>
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Tambah Akun Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Nama Lengkap *</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Rombel</label>
          <select name="rombel_id" class="form-select">
            <option value="">— Pilih Rombel —</option>
            <?php foreach ($rombels as $r): ?>
              <option value="<?= (int) $r['id'] ?>"><?= e($r['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Username *</label>
          <input type="text" name="username" class="form-control" placeholder="contoh: siswa001" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kata Sandi * (min. 6)</label>
          <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Email (opsional)</label>
          <input type="email" name="email" class="form-control" placeholder="otomatis bila kosong">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kelas</label>
          <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI IPA 1">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">No. Absen</label>
          <input type="text" name="no_absen" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">NISN</label>
          <input type="text" name="nisn" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Nomor Peserta</label>
          <input type="text" name="nomor_peserta" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-btk-primary"><i class="bi bi-save me-1"></i>Simpan</button>
      </div>
    <?= form_close() ?>
  </div>
</div>

<div class="modal fade" id="modalEditStudent" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="formEditStudent" method="post" action="" class="modal-content rounded-4">
      <input type="hidden" name="<?= e($this->security->get_csrf_token_name()) ?>" value="<?= e($this->security->get_csrf_hash()) ?>">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Edit Akun Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Nama Lengkap *</label>
          <input type="text" name="name" id="esName" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Rombel</label>
          <select name="rombel_id" id="esRombel" class="form-select">
            <option value="">— Pilih Rombel —</option>
            <?php foreach ($rombels as $r): ?>
              <option value="<?= (int) $r['id'] ?>"><?= e($r['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Username *</label>
          <input type="text" name="username" id="esUsername" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kata Sandi Baru (kosongkan bila tetap)</label>
          <input type="password" name="password" class="form-control" minlength="6">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Email</label>
          <input type="email" name="email" id="esEmail" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kelas</label>
          <input type="text" name="kelas" id="esKelas" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">No. Absen</label>
          <input type="text" name="no_absen" id="esAbsen" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">NISN</label>
          <input type="text" name="nisn" id="esNisn" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Nomor Peserta</label>
          <input type="text" name="nomor_peserta" id="esPeserta" class="form-control">
        </div>
        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="esActive">
            <label class="form-check-label small" for="esActive">Akun aktif (dapat login)</label>
          </div>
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
document.querySelectorAll('.btn-edit-student').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var d = btn.dataset;
    document.getElementById('formEditStudent').action = '<?= site_url('academic/update_student/') ?>' + d.id;
    document.getElementById('esName').value = d.name || '';
    document.getElementById('esUsername').value = d.username || '';
    document.getElementById('esEmail').value = d.email || '';
    document.getElementById('esKelas').value = d.kelas || '';
    document.getElementById('esAbsen').value = d.absen || '';
    document.getElementById('esNisn').value = d.nisn || '';
    document.getElementById('esPeserta').value = d.peserta || '';
    document.getElementById('esRombel').value = d.rombel || '';
    document.getElementById('esActive').checked = d.active === '1';
    new bootstrap.Modal(document.getElementById('modalEditStudent')).show();
  });
});
</script>
<?php $this->load->view('partials/csv_import_modal', array('csv_type' => 'students', 'csv_title' => 'Data Siswa')); ?>
<?php endif; ?>
