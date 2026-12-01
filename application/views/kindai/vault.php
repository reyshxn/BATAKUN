<?php defined('BASEPATH') OR exit('No direct script access allowed');
$app_name = isset($branding->app_name) && $branding->app_name ? $branding->app_name : 'BATAKUN';
$theme    = (isset($branding->default_theme) && $branding->default_theme === 'dark') ? 'dark' : 'light';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= e($theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> — <?= e($app_name) ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <style>
    body { background: var(--btk-blue-bg); min-height: 100vh; padding: 32px 16px; }
    .vault-wrap { max-width: 820px; margin: 0 auto; }
  </style>
</head>
<body>
<div class="vault-wrap">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"><i class="bi bi-shield-lock me-1"></i>KINDAI KEY VAULT</span>
      <span class="small text-muted">Masuk sebagai: <strong><?= e($vault_user) ?></strong></span>
    </div>
    <div class="d-flex gap-2">
      <span class="badge <?= $kindai_enabled ? 'bg-success' : 'bg-secondary' ?> d-inline-flex align-items-center">
        Mode KINDAI: <?= $kindai_enabled ? 'Aktif' : 'Nonaktif' ?>
      </span>
      <a href="<?= site_url('k1nd4i-lk1r/logout') ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Keluar Vault</a>
    </div>
  </div>

  <?php if ($ok = $this->session->flashdata('success')): ?>
    <div class="alert alert-success small py-2 mb-3"><i class="bi bi-check-circle me-1"></i><?= e($ok) ?></div>
  <?php endif; ?>
  <?php if ($err = $this->session->flashdata('error')): ?>
    <div class="alert alert-danger small py-2 mb-3"><i class="bi bi-exclamation-triangle me-1"></i><?= e($err) ?></div>
  <?php endif; ?>

  <!-- Current Code Card -->
  <div class="card btk-card mb-4">
    <div class="card-body p-4">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
        <div>
          <h6 class="fw-bold mb-1"><i class="bi bi-key-fill me-1 text-primary"></i>Kode Aktivasi KINDAI Saat Ini (Sebelumnya)</h6>
          <div class="small text-muted">Disimpan terenkripsi (<code>AES-256-CBC</code> + <code>bcrypt</code>) dan didekripsi khusus di sesi vault ini.</div>
        </div>
        <div class="small text-muted">Diperbarui: <strong><?= $hash_updated ? btk_format_date($hash_updated, true) : '—' ?></strong></div>
      </div>

      <div class="input-group input-group-sm mt-3">
        <input type="password" id="currentKindaiCodeInput" class="form-control font-monospace fw-bold" value="<?= e($current_code) ?>" readonly>
        <button type="button" class="btn btn-outline-secondary" id="btnToggleCodeVis"><i class="bi bi-eye"></i> Tampilkan</button>
        <button type="button" class="btn btn-outline-primary" id="btnCopyVaultCode"><i class="bi bi-clipboard"></i> Salin</button>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Update Activation Code -->
    <div class="col-md-6">
      <div class="card btk-card h-100">
        <div class="card-header bg-transparent py-3">
          <h6 class="fw-bold mb-0"><i class="bi bi-arrow-repeat me-1 text-primary"></i>Perbarui Kode Aktivasi KINDAI</h6>
        </div>
        <div class="card-body p-4">
          <?= form_open('k1nd4i-lk1r') ?>
            <input type="hidden" name="vault_action" value="update_code">
            <div class="mb-3">
              <label class="form-label small fw-semibold">Kode Aktivasi Baru <span class="text-danger">*</span></label>
              <input type="text" name="new_code" class="form-control form-control-sm font-monospace" placeholder="Minimal 8 karakter" minlength="8" required autocomplete="off">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Konfirmasi Kode Baru <span class="text-danger">*</span></label>
              <input type="text" name="confirm_code" class="form-control form-control-sm font-monospace" placeholder="Ulangi kode baru" minlength="8" required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-btk-primary btn-sm w-100"><i class="bi bi-save me-1"></i>Simpan Kode Aktivasi Baru</button>
          <?= form_close() ?>
        </div>
      </div>
    </div>

    <!-- Update Vault Credentials -->
    <div class="col-md-6">
      <div class="card btk-card h-100">
        <div class="card-header bg-transparent py-3">
          <h6 class="fw-bold mb-0"><i class="bi bi-shield-check me-1 text-success"></i>Ubah Username &amp; Password Vault</h6>
        </div>
        <div class="card-body p-4">
          <?= form_open('k1nd4i-lk1r') ?>
            <input type="hidden" name="vault_action" value="update_vault_pass">
            <div class="mb-2">
              <label class="form-label small fw-semibold">Username Vault <span class="text-danger">*</span></label>
              <input type="text" name="new_vault_username" class="form-control form-control-sm" value="<?= e($vault_user) ?>" minlength="4" required autocomplete="off">
            </div>
            <div class="mb-2">
              <label class="form-label small fw-semibold">Password Vault Saat Ini <span class="text-danger">*</span></label>
              <input type="password" name="current_vault_password" class="form-control form-control-sm" required autocomplete="current-password">
            </div>
            <div class="mb-2">
              <label class="form-label small fw-semibold">Password Vault Baru <span class="text-muted fw-normal">(opsional)</span></label>
              <input type="password" name="new_vault_password" class="form-control form-control-sm" placeholder="Kosongkan jika hanya ganti username" minlength="8" autocomplete="new-password">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
              <input type="password" name="confirm_vault_password" class="form-control form-control-sm" minlength="8" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-outline-success btn-sm w-100"><i class="bi bi-key me-1"></i>Perbarui Kredensial Vault</button>
          <?= form_close() ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var inp = document.getElementById('currentKindaiCodeInput');
  var btnVis = document.getElementById('btnToggleCodeVis');
  var btnCopy = document.getElementById('btnCopyVaultCode');
  if (btnVis && inp) {
    btnVis.addEventListener('click', function () {
      var isPwd = inp.type === 'password';
      inp.type = isPwd ? 'text' : 'password';
      btnVis.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i> Sembunyikan' : '<i class="bi bi-eye"></i> Tampilkan';
    });
  }
  if (btnCopy && inp) {
    btnCopy.addEventListener('click', function () {
      if (navigator.clipboard) {
        navigator.clipboard.writeText(inp.value);
      } else {
        var prev = inp.type;
        inp.type = 'text';
        inp.select();
        document.execCommand('copy');
        inp.type = prev;
      }
      btnCopy.innerHTML = '<i class="bi bi-check2"></i> Disalin';
      setTimeout(function () { btnCopy.innerHTML = '<i class="bi bi-clipboard"></i> Salin'; }, 1500);
    });
  }
})();
</script>
</body>
</html>
