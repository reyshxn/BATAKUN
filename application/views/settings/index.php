<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?= form_open('settings', array('class' => 'card btk-card')) ?>
  <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
    <div>
      <h6 class="fw-bold mb-0">Pengaturan Sistem</h6>
      <div class="small text-muted">Konfigurasi operasional seluruh modul BATAKUN.</div>
    </div>
    <button type="submit" class="btn btn-btk-primary btn-sm"><i class="bi bi-save me-1"></i> Simpan Semua Pengaturan</button>
  </div>
  <div class="card-body">
    <div class="row g-4">
      <?php foreach ($grouped_settings as $group => $items): ?>
        <div class="col-md-6">
          <div class="border rounded-3 p-3 h-100">
            <h6 class="fw-bold text-uppercase small text-primary mb-3"><?= e($group) ?></h6>
            <?php foreach ($items as $item): ?>
              <?php
                if (in_array($item->setting_key, array('bapadah_form_config', 'bapadah_forms_list', 'bapadah_landing_form_slug', 'kindai_activation_hash', 'kindai_activation_enc', 'kindai_vault_username', 'kindai_vault_password_hash'), true)) {
                    continue;
                }
                $is_cbt = ($item->setting_key === 'cbt_mode_enabled');
                $is_kindai = ($item->setting_key === 'kindai_mode_enabled');
                $friendly_labels = array(
                    'cbt_mode_enabled'                => 'Mode CBT (Kuis & Ujian)',
                    'kindai_mode_enabled'             => 'Mode KINDAI (Anti-Perundungan)',
                    'landing_shortcut_cbt_enabled'    => 'Shortcut CBT / Ujian di Landing Page',
                    'landing_shortcut_bapadah_enabled'=> 'Shortcut BAPADAH (Pengaduan) di Landing Page',
                    'landing_shortcut_forms_enabled'  => 'Shortcut Form Publik di Landing Page',
                    'landing_shortcut_track_enabled'  => 'Shortcut Lacak Tiket BAPADAH di Landing Page',
                    'smtp_enabled'                    => 'Aktifkan Server SMTP',
                    'smtp_host'                       => 'Host Server SMTP',
                    'smtp_port'                       => 'Port SMTP (587 TLS / 465 SSL)',
                    'smtp_crypto'                     => 'Enkripsi SMTP',
                    'smtp_user'                       => 'Username / Email SMTP',
                    'smtp_pass'                       => 'Password / App Password SMTP',
                    'from_name'                       => 'Nama Pengirim Email',
                    'from_address'                    => 'Alamat Email Pengirim',
                );
                $label_text = isset($friendly_labels[$item->setting_key])
                    ? $friendly_labels[$item->setting_key]
                    : ucwords(str_replace('_', ' ', $item->setting_key));
              ?>
              <div class="mb-3">
                <label class="form-label small fw-semibold mb-1">
                  <?= e($label_text) ?>
                  <?php if ($is_kindai): ?>
                    <span class="badge <?= $item->setting_value == '1' ? 'bg-success' : 'bg-secondary' ?> ms-1">
                      <?= $item->setting_value == '1' ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                  <?php endif; ?>
                </label>
                <?php if ($item->value_type === 'boolean'): ?>
                  <select name="settings[<?= e($item->setting_key) ?>]" class="form-select form-select-sm" <?= $is_kindai ? 'id="kindaiModeSelect"' : '' ?>>
                    <option value="1" <?= $item->setting_value == '1' ? 'selected' : '' ?>>Aktif (Ya)</option>
                    <option value="0" <?= $item->setting_value == '0' ? 'selected' : '' ?>>Nonaktif (Tidak)</option>
                  </select>
                  <?php if ($is_cbt): ?>
                    <div class="form-text small" style="font-size:.75rem">
                      Bila nonaktif: menu Kuis &amp; Ujian, Data Rombel, Mata Pelajaran, dan Data Siswa disembunyikan; halaman kuis/ujian ditolak. Bila aktif: BATAKUN menjadi aplikasi formulir sekaligus CBT dengan timer, anti-kecurangan, dan penilaian.
                    </div>
                  <?php elseif ($is_kindai): ?>
                    <?php if ($item->setting_value == '1'): ?>
                      <div class="mt-2">
                        <a href="<?= site_url('k1nd4i-lk1r') ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                          <i class="bi bi-key-fill me-1"></i>Kelola Kode Aktivasi KINDAI (Vault)
                        </a>
                      </div>
                    <?php endif; ?>
                    <div id="kindaiActivationWrap" class="mt-2 p-2 rounded border bg-light" style="<?= $item->setting_value == '1' ? 'display:none;' : '' ?>">
                      <label class="form-label small fw-semibold mb-1 text-primary">
                        <i class="bi bi-key-fill me-1"></i>Kode Aktivasi Mode KINDAI
                      </label>
                      <input type="password" name="kindai_activation_code" id="kindaiActivationInput" class="form-control form-control-sm font-monospace" placeholder="Masukkan kode aktivasi untuk mengaktifkan KINDAI" autocomplete="off">
                      <div class="form-text small" style="font-size:.73rem">
                        Wajib diisi setiap kali mengaktifkan Mode KINDAI (termasuk setelah dinonaktifkan).
                      </div>
                    </div>
                  <?php elseif (strpos($item->setting_key, 'landing_shortcut_') === 0): ?>
                    <div class="form-text small" style="font-size:.75rem">
                      Aktifkan atau matikan tombol shortcut ini pada halaman utama (Landing Page) kapan saja.
                    </div>
                  <?php endif; ?>
                <?php elseif ($item->setting_key === 'smtp_crypto'): ?>
                  <select name="settings[smtp_crypto]" class="form-select form-select-sm">
                    <option value="tls" <?= $item->setting_value === 'tls' ? 'selected' : '' ?>>TLS (Port 587)</option>
                    <option value="ssl" <?= $item->setting_value === 'ssl' ? 'selected' : '' ?>>SSL (Port 465)</option>
                    <option value="none" <?= $item->setting_value === 'none' ? 'selected' : '' ?>>Tanpa Enkripsi (Port 25)</option>
                  </select>
                <?php elseif ($item->setting_key === 'smtp_pass'): ?>
                  <input type="password" name="settings[smtp_pass]" value="" class="form-control form-control-sm" placeholder="<?= !empty($item->setting_value) ? '•••••••• (kosongkan jika tidak ingin mengubah)' : 'Masukkan password / App Password SMTP' ?>" autocomplete="new-password">
                <?php elseif ($item->value_type === 'integer'): ?>
                  <input type="number" name="settings[<?= e($item->setting_key) ?>]" value="<?= e($item->setting_value) ?>" class="form-control form-control-sm">
                <?php else: ?>
                  <input type="text" name="settings[<?= e($item->setting_key) ?>]" value="<?= e($item->setting_value) ?>" class="form-control form-control-sm">
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
            <?php if ($group === 'complaint'): ?>
              <div class="pt-2 border-top mt-2">
                <a href="<?= site_url('complaints/form-settings') ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-sliders me-1"></i>Kustomisasi Formulir BAPADAH
                </a>
              </div>
            <?php endif; ?>
            <?php if ($group === 'email'): ?>
              <div class="pt-2 border-top mt-2">
                <div class="input-group input-group-sm">
                  <input type="email" id="testSmtpEmailInput" class="form-control" placeholder="email.tujuan@domain.com">
                  <button type="button" id="btnTestSmtp" class="btn btn-outline-primary text-nowrap">
                    <i class="bi bi-send me-1"></i>Uji Kirim SMTP
                  </button>
                </div>
                <div class="form-text small" style="font-size:.73rem">Simpan pengaturan terlebih dahulu sebelum melakukan uji kirim SMTP.</div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?= form_close() ?>

<?= form_open('settings/test-smtp', array('id' => 'formTestSmtp', 'style' => 'display:none;')) ?>
  <input type="hidden" name="test_email_to" id="hiddenTestSmtpTo">
<?= form_close() ?>

<script>
(function () {
  var btnTestSmtp = document.getElementById('btnTestSmtp');
  if (btnTestSmtp) {
    btnTestSmtp.addEventListener('click', function () {
      var emailInp = document.getElementById('testSmtpEmailInput');
      var val = emailInp ? emailInp.value.trim() : '';
      if (!val) { alert('Masukkan alamat email tujuan uji SMTP.'); return; }
      document.getElementById('hiddenTestSmtpTo').value = val;
      document.getElementById('formTestSmtp').submit();
    });
  }
  var sel = document.getElementById('kindaiModeSelect');
  var wrap = document.getElementById('kindaiActivationWrap');
  var inp = document.getElementById('kindaiActivationInput');
  if (!sel || !wrap) return;
  var initialVal = sel.value;
  function syncKindaiBox() {
    if (initialVal !== '1' && sel.value === '1') {
      wrap.style.display = '';
      if (inp) inp.focus();
    } else if (sel.value === '0') {
      wrap.style.display = 'none';
    }
  }
  sel.addEventListener('change', syncKindaiBox);
  syncKindaiBox();
})();
</script>
