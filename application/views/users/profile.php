<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card btk-card text-center p-4">
      <div class="rounded-circle d-inline-flex align-items-center justify-content-center btk-bg-blue-soft fw-bold mx-auto mb-3" style="width:72px;height:72px;font-size:1.75rem;">
        <?= e(strtoupper(substr($user->name, 0, 1))) ?>
      </div>
      <h5 class="fw-bold mb-1"><?= e($user->name) ?></h5>
      <div class="small text-muted mb-2">@<?= e($user->username) ?> &bull; <?= e($user->email) ?></div>
      <div class="d-flex flex-wrap justify-content-center gap-1">
        <?php foreach ($roles as $r): ?>
          <span class="badge btk-bg-sage-soft"><?= e($r->name) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <?= form_open('users/profile', array('class' => 'card btk-card')) ?>
      <div class="card-header bg-transparent fw-bold">Perbarui Profil &amp; Kata Sandi</div>
      <div class="card-body row g-3">
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Nama Lengkap</label>
          <input type="text" name="name" value="<?= e($user->name) ?>" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Username</label>
          <input type="text" name="username" value="<?= e($user->username) ?>" class="form-control" pattern="[A-Za-z0-9_-]+" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Email</label>
          <input type="email" name="email" value="<?= e($user->email) ?>" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Telepon</label>
          <input type="text" name="phone" value="<?= e($user->phone) ?>" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Departemen</label>
          <input type="text" name="department" value="<?= e($user->department) ?>" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Jabatan</label>
          <input type="text" name="position" value="<?= e($user->position) ?>" class="form-control">
        </div>
        <div class="col-12"><hr class="my-1"></div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kata Sandi Saat Ini (wajib jika ubah sandi)</label>
          <input type="password" name="current_password" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kata Sandi Baru (min. 8 karakter)</label>
          <input type="password" name="new_password" class="form-control" minlength="8">
        </div>
      </div>
      <div class="card-footer bg-transparent text-end">
        <button type="submit" class="btn btn-btk-primary"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
      </div>
    <?= form_close() ?>

    <div class="card btk-card mt-3">
      <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-shield-lock me-1"></i> Autentikasi Dua Langkah (2FA TOTP)</span>
        <?php if (!empty($user->totp_enabled)): ?>
          <span class="badge bg-success">Aktif</span>
        <?php else: ?>
          <span class="badge bg-secondary">Nonaktif</span>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <?php if (!empty($user->totp_enabled)): ?>
          <p class="small text-muted mb-3">Akun Anda dilindungi oleh kode Authenticator 6 digit setiap kali masuk.</p>
          <?= form_open('users/toggle_2fa') ?>
            <input type="hidden" name="mode" value="disable">
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return btkConfirmSubmitForm(this.form, event, 'Nonaktifkan 2FA pada akun Anda?');">
              <i class="bi bi-shield-slash me-1"></i> Nonaktifkan 2FA
            </button>
          <?= form_close() ?>
        <?php else: ?>
          <div class="row g-3 align-items-center">
            <div class="col-auto text-center">
              <div class="p-2 bg-white border rounded-3 d-inline-block" data-btk-qr="<?= e($totp_uri) ?>" data-btk-qr-size="140"></div>
            </div>
            <div class="col">
              <p class="small text-muted mb-2">1. Pindai QR Code di samping menggunakan Google Authenticator / Aegis, atau masukkan kunci rahasia secara manual:</p>
              <div class="mb-2"><code class="fs-6 user-select-all"><?= e($pending_secret) ?></code></div>
              <?= form_open('users/toggle_2fa', array('class' => 'd-flex flex-wrap gap-2 align-items-center')) ?>
                <input type="hidden" name="mode" value="enable">
                <input type="text" name="totp_code" class="form-control form-control-sm font-monospace" style="width:150px;" maxlength="6" pattern="\d{6}" placeholder="Kode 6 digit" required>
                <button type="submit" class="btn btn-sm btn-btk-primary"><i class="bi bi-shield-check me-1"></i> Aktifkan 2FA</button>
              <?= form_close() ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
