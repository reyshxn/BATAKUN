<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="card btk-card">
  <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <form method="get" action="<?= site_url('users') ?>" class="d-flex flex-wrap gap-2">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Cari nama / username / email..." style="width:240px;">
      <select name="role" class="form-select form-select-sm" style="width:180px;">
        <option value="0">Semua Role</option>
        <?php foreach ($roles as $r): ?>
          <option value="<?= (int) $r->id ?>" <?= $role_id == $r->id ? 'selected' : '' ?>><?= e($r->name) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i> Filter</button>
    </form>

    <div class="d-flex gap-2">
      <?php if (btk_can('users.manage')): ?>
        <a href="<?= site_url('users/pending') ?>" class="btn btn-sm btn-outline-warning">
          <i class="bi bi-person-check me-1"></i> Persetujuan Pendaftaran
        </a>
        <a href="<?= site_url('users/roles') ?>" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-shield-lock me-1"></i> Kelola Role &amp; Permission
        </a>
        <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalImportCsv">
          <i class="bi bi-file-earmark-excel me-1"></i> Impor Excel
        </button>
        <button type="button" class="btn btn-sm btn-btk-primary" data-bs-toggle="modal" data-bs-target="#modalAddUser">
          <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
        </button>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!empty($users) && btk_can('users.manage')): ?>
    <?php $this->load->view('partials/batch_bar', array(
      'batch_group' => 'users',
      'batch_action_url' => site_url('users/batch'),
      'batch_options' => array(
        array('value' => 'activate', 'label' => 'Aktifkan / Setujui'),
        array('value' => 'deactivate', 'label' => 'Nonaktifkan'),
        array('value' => 'delete', 'label' => 'Hapus Akun', 'danger' => true),
      ),
    )); ?>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-hover align-middle btk-table mb-0">
      <thead>
        <tr>
          <?php if (btk_can('users.manage')): ?>
            <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="users" title="Pilih semua"></th>
          <?php endif; ?>
          <th>Nama</th>
          <th>Username</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Login Terakhir</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
          <tr>
            <td colspan="<?= btk_can('users.manage') ? 8 : 7 ?>">
              <div class="btk-empty-state"><i class="bi bi-people"></i>Tidak ada pengguna ditemukan.</div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($users as $u): ?>
            <tr>
              <?php if (btk_can('users.manage')): ?>
                <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $u->id ?>" data-btk-batch-item="users"></td>
              <?php endif; ?>
              <td>
                <div class="fw-semibold"><?= e($u->name) ?></div>
                <div class="small text-muted"><?= e($u->position ?: '-') ?></div>
              </td>
              <td><code><?= e($u->username) ?></code></td>
              <td><?= e($u->email) ?></td>
              <td><span class="badge btk-bg-blue-soft"><?= e($u->role_names ?: '-') ?></span></td>
              <td><?= btk_status_badge($u->is_active ? 'active' : 'inactive') ?></td>
              <td class="small text-muted"><?= btk_format_date($u->last_login_at, true) ?></td>
              <td class="text-end">
                <?php if (btk_can('users.manage')): ?>
                  <?php if (!$u->is_active): ?>
                    <a href="<?= site_url('users/approve/' . (int) $u->id) ?>" class="btn btn-sm btn-success" title="Setujui akun"><i class="bi bi-check-circle"></i> Setujui</a>
                  <?php endif; ?>
                  <button type="button" class="btn btn-sm btn-outline-primary btn-edit-user"
                    data-id="<?= (int) $u->id ?>"
                    data-name="<?= e($u->name) ?>"
                    data-username="<?= e($u->username) ?>"
                    data-email="<?= e($u->email) ?>"
                    data-phone="<?= e($u->phone) ?>"
                    data-department="<?= e($u->department) ?>"
                    data-position="<?= e($u->position) ?>"
                    data-active="<?= (int) $u->is_active ?>"
                    data-roles="<?= e(json_encode($u->role_ids)) ?>">
                    <i class="bi bi-pencil"></i> Edit
                  </button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($total_pages > 1): ?>
    <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
      <div class="small text-muted">Total <?= (int) $total ?> pengguna</div>
      <ul class="pagination pagination-sm mb-0">
        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= site_url('users?page=' . $p . '&q=' . urlencode($search) . '&role=' . $role_id) ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </div>
  <?php endif; ?>
</div>

<?php if (btk_can('users.manage')): ?>
<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="modalAddUser" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <?= form_open('users/store', array('class' => 'modal-content rounded-4')) ?>
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Nama Lengkap *</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Username *</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Email *</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kata Sandi (min. 8 karakter) *</label>
          <input type="password" name="password" class="form-control" minlength="8" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Telepon</label>
          <input type="text" name="phone" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Unit / Departemen</label>
          <input type="text" name="department" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Jabatan</label>
          <input type="text" name="position" class="form-control">
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Role Pengguna</label>
          <div class="d-flex flex-wrap gap-3">
            <?php foreach ($roles as $r): ?>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="roles[]" value="<?= (int) $r->id ?>" id="addRole<?= (int) $r->id ?>">
                <label class="form-check-label small" for="addRole<?= (int) $r->id ?>"><?= e($r->name) ?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-12">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked id="addUserActive">
            <label class="form-check-label small" for="addUserActive">Akun Aktif</label>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-btk-primary">Simpan Pengguna</button>
      </div>
    <?= form_close() ?>
  </div>
</div>

<!-- Modal Edit Pengguna -->
<div class="modal fade" id="modalEditUser" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="formEditUser" method="post" action="" class="modal-content rounded-4">
      <input type="hidden" name="<?= e($this->security->get_csrf_token_name()) ?>" value="<?= e($this->security->get_csrf_hash()) ?>">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Edit Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Nama Lengkap *</label>
          <input type="text" name="name" id="editName" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Username *</label>
          <input type="text" name="username" id="editUsername" class="form-control" pattern="[A-Za-z0-9_-]+" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Email *</label>
          <input type="email" name="email" id="editEmail" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kata Sandi Baru (kosongkan jika tidak diubah)</label>
          <input type="password" name="password" class="form-control" minlength="8">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Telepon</label>
          <input type="text" name="phone" id="editPhone" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Unit / Departemen</label>
          <input type="text" name="department" id="editDept" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Jabatan</label>
          <input type="text" name="position" id="editPos" class="form-control">
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Role Pengguna</label>
          <div class="d-flex flex-wrap gap-3">
            <?php foreach ($roles as $r): ?>
              <div class="form-check">
                <input class="form-check-input edit-role-cb" type="checkbox" name="roles[]" value="<?= (int) $r->id ?>" id="editRole<?= (int) $r->id ?>">
                <label class="form-check-label small" for="editRole<?= (int) $r->id ?>"><?= e($r->name) ?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-12">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActive">
            <label class="form-check-label small" for="editActive">Akun Aktif</label>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-btk-primary">Perbarui</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.btn-edit-user').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = this.getAttribute('data-id');
      document.getElementById('formEditUser').action = '<?= site_url('users/update/') ?>' + id;
      document.getElementById('editName').value = this.getAttribute('data-name') || '';
      document.getElementById('editUsername').value = this.getAttribute('data-username') || '';
      document.getElementById('editEmail').value = this.getAttribute('data-email') || '';
      document.getElementById('editPhone').value = this.getAttribute('data-phone') || '';
      document.getElementById('editDept').value = this.getAttribute('data-department') || '';
      document.getElementById('editPos').value = this.getAttribute('data-position') || '';
      document.getElementById('editActive').checked = this.getAttribute('data-active') === '1';

      var roles = [];
      try { roles = JSON.parse(this.getAttribute('data-roles') || '[]'); } catch (e) {}
      document.querySelectorAll('.edit-role-cb').forEach(function (cb) {
        cb.checked = roles.indexOf(parseInt(cb.value, 10)) !== -1;
      });
      bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditUser')).show();
    });
  });
});
</script>
<?php $this->load->view('partials/csv_import_modal', array(
  'csv_type' => 'users',
  'csv_title' => 'Pengguna Aplikasi',
  'import_action_url' => site_url('users/import_excel'),
  'template_url' => site_url('users/template_excel'),
)); ?>
<?php endif; ?>
