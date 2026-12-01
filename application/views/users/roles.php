<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card btk-card">
      <div class="card-header bg-transparent fw-bold">Daftar Role</div>
      <div class="list-group list-group-flush">
        <?php foreach ($roles as $r): ?>
          <a href="<?= site_url('users/roles?role=' . (int) $r->id) ?>"
             class="list-group-item list-group-item-action <?= $selected_role_id == $r->id ? 'active' : '' ?>">
            <div class="fw-semibold"><?= e($r->name) ?></div>
            <div class="small opacity-75"><?= e($r->description) ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <?= form_open('users/roles', array('class' => 'card btk-card')) ?>
      <input type="hidden" name="role_id" value="<?= (int) $selected_role_id ?>">
      <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <span class="fw-bold">Matriks Permission</span>
        <button type="submit" class="btn btn-sm btn-btk-primary"><i class="bi bi-save me-1"></i> Simpan Hak Akses</button>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <?php foreach ($grouped_perms as $module => $perms): ?>
            <div class="col-md-6">
              <div class="border rounded-3 p-3 h-100">
                <div class="fw-bold text-uppercase small text-primary mb-2"><?= e($module) ?></div>
                <?php foreach ($perms as $p): ?>
                  <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="permissions[]"
                           value="<?= (int) $p->id ?>" id="perm<?= (int) $p->id ?>"
                           <?= in_array((int) $p->id, $role_perm_ids, true) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="perm<?= (int) $p->id ?>">
                      <strong><?= e($p->name) ?></strong>
                      <span class="text-muted d-block" style="font-size:0.74rem;"><?= e($p->slug) ?></span>
                    </label>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?= form_close() ?>
  </div>
</div>
