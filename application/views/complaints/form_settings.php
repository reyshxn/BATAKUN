<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $this->load->view('partials/bapadah_page_header', array(
    'subtitle' => btk_kindai_enabled()
        ? 'Kelola banyak formulir BAPADAH (mis. Aduan Fasilitas, Ruang Bapadah KINDAI), pilih formulir landing page, dan terapkan preset.'
        : 'Kelola banyak formulir BAPADAH (mis. Aduan Fasilitas, Pengaduan Umum), pilih formulir landing page, dan terapkan preset.',
    'badge'    => 'Multi-Formulir BAPADAH',
)); ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <a href="<?= site_url('complaints') ?>" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i>Kembali ke Pengaduan
  </a>
  <div class="d-flex flex-wrap gap-2">
    <button type="button" class="btn btn-sm btn-btk-primary" data-bs-toggle="modal" data-bs-target="#modalBlankBapadahForm">
      <i class="bi bi-file-earmark-plus me-1"></i>+ Buat Formulir dari 0
    </button>
    <form method="POST" action="<?= site_url('complaints/form-settings') ?>" class="d-inline">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      <input type="hidden" name="bapadah_action" value="add_preset">
      <input type="hidden" name="preset_type" value="fasilitas">
      <button type="submit" class="btn btn-sm btn-outline-success"><i class="bi bi-plus-circle me-1"></i>+ Preset Aduan Fasilitas</button>
    </form>
    <?php if (btk_kindai_enabled()): ?>
    <form method="POST" action="<?= site_url('complaints/form-settings') ?>" class="d-inline">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      <input type="hidden" name="bapadah_action" value="add_preset">
      <input type="hidden" name="preset_type" value="kindai-bapadah">
      <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-shield-heart me-1"></i>+ Preset KINDAI BAPADAH</button>
    </form>
    <?php endif; ?>
    <a href="<?= site_url('pengaduan/form/' . $active_slug) ?>" target="_blank" class="btn btn-sm btn-primary">
      <i class="bi bi-box-arrow-up-right me-1"></i>Buka Formulir Ini
    </a>
  </div>
</div>

<!-- Daftar Formulir & Pilihan Landing Page -->
<div class="card btk-card mb-4">
  <div class="card-body p-3">
    <div class="row g-3 align-items-center">
      <div class="col-lg-7">
        <div class="small fw-bold text-muted mb-2">Pilih Formulir yang Diedit:</div>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach ($forms as $slug => $f): ?>
            <a href="<?= site_url('complaints/form-settings?form=' . urlencode($slug)) ?>"
               class="btn btn-sm <?= $slug === $active_slug ? 'btn-btk-primary' : 'btn-outline-secondary' ?>">
              <?= e($f['form_name']) ?>
              <?php if ($slug === $landing_slug): ?>
                <span class="badge bg-warning text-dark ms-1">Landing</span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-5">
        <form method="POST" action="<?= site_url('complaints/form-settings') ?>" class="d-flex gap-2 align-items-end">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <input type="hidden" name="bapadah_action" value="set_landing">
          <div class="flex-grow-1">
            <label class="form-label small fw-bold text-muted mb-1">Formulir Utama di Landing Page (<code>/pengaduan</code>)</label>
            <select name="landing_form_slug" class="form-select form-select-sm">
              <?php foreach ($forms as $slug => $f): ?>
                <option value="<?= e($slug) ?>" <?= $slug === $landing_slug ? 'selected' : '' ?>><?= e($f['form_name']) ?> (/pengaduan/form/<?= e($slug) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-sm btn-btk-sage text-nowrap"><i class="bi bi-check2 me-1"></i>Terapkan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<form method="POST" action="<?= site_url('complaints/form-settings?form=' . urlencode($active_slug)) ?>">
  <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
  <input type="hidden" name="bapadah_action" value="save_form">
  <input type="hidden" name="target_slug" value="<?= e($active_slug) ?>">

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card btk-card mb-4">
        <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
          <h6 class="fw-bold mb-0"><i class="bi bi-card-heading me-1 text-primary"></i>Identitas &amp; Teks Header Formulir</h6>
          <code class="small">/pengaduan/form/<?= e($active_slug) ?></code>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Formulir (Admin)</label>
            <input type="text" name="form_name" class="form-control form-control-sm" value="<?= e($form_cfg['form_name']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Judul Utama (Hero)</label>
            <input type="text" name="hero_title" class="form-control form-control-sm" value="<?= e($form_cfg['hero_title']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Deskripsi Pengantar</label>
            <textarea name="hero_subtitle" class="form-control form-control-sm" rows="2"><?= e($form_cfg['hero_subtitle']) ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Peringatan Kondisi Mendesak (Opsional)</label>
            <textarea name="urgent_notice" class="form-control form-control-sm" rows="2" placeholder="Contoh: Butuh pertolongan segera? Temui guru BK..."><?= e($form_cfg['urgent_notice'] ?? '') ?></textarea>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" name="is_kindai_preset" value="1" id="cfgKindaiPreset" <?= !empty($form_cfg['is_kindai_preset']) ? 'checked' : '' ?>>
            <label class="form-check-label small fw-semibold" for="cfgKindaiPreset"><?= btk_kindai_enabled() ? 'Tampilkan Gaya Portal <em>RUANG BAPADAH (KINDAI 2.0)</em> + Tab Perkembangan Laporan' : 'Tampilkan Gaya Portal Ringkas + Tab Perkembangan Laporan' ?></label>
          </div>
          <div class="mb-0">
            <label class="form-label small fw-semibold">Teks Tombol Kirim</label>
            <input type="text" name="submit_button_text" class="form-control form-control-sm" value="<?= e($form_cfg['submit_button_text']) ?>" required>
          </div>
        </div>
      </div>

      <div class="card btk-card">
        <div class="card-header bg-transparent py-3">
          <h6 class="fw-bold mb-0"><i class="bi bi-ui-checks me-1 text-primary"></i>Kolom Bawaan &amp; Persetujuan</h6>
        </div>
        <div class="card-body">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="allow_anonymous" value="1" id="cfgAnon" <?= !empty($form_cfg['allow_anonymous']) ? 'checked' : '' ?>>
            <label class="form-check-label small fw-semibold" for="cfgAnon">Izinkan Pelapor Mengirim Secara Anonim</label>
          </div>
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="reporter_optional" value="1" id="cfgRepOpt" <?= !empty($form_cfg['reporter_optional']) ? 'checked' : '' ?>>
            <label class="form-check-label small fw-semibold" for="cfgRepOpt">Nama Pelapor Bersifat Opsional (seperti Ruang Bapadah)</label>
          </div>
          <div class="mb-3">
            <input type="text" name="label_reporter_name" class="form-control form-control-sm" value="<?= e($form_cfg['label_reporter_name'] ?? 'Nama Lengkap') ?>" placeholder="Label nama pelapor">
          </div>

          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="show_priority" value="1" id="cfgPriority" <?= !empty($form_cfg['show_priority']) ? 'checked' : '' ?>>
            <label class="form-check-label small fw-semibold" for="cfgPriority">Tampilkan Tingkat Urgensi</label>
          </div>
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="show_title" value="1" id="cfgShowTitle" <?= !empty($form_cfg['show_title']) ? 'checked' : '' ?>>
            <label class="form-check-label small fw-semibold" for="cfgShowTitle">Tampilkan Input Judul Ringkas (jika mati, judul dibuat otomatis dari cerita)</label>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="show_email" value="1" id="cfgEmail" <?= !empty($form_cfg['show_email']) ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="cfgEmail">Tampilkan Email</label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="require_email" value="1" id="reqEmail" <?= !empty($form_cfg['require_email']) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="reqEmail">Wajib</label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="show_phone" value="1" id="cfgPhone" <?= !empty($form_cfg['show_phone']) ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="cfgPhone">Tampilkan Kontak / Cara Menghubungi</label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="require_phone" value="1" id="reqPhone" <?= !empty($form_cfg['require_phone']) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="reqPhone">Wajib</label>
              </div>
            </div>
            <div class="col-6"><input type="text" name="label_phone" class="form-control form-control-sm" value="<?= e($form_cfg['label_phone'] ?? 'Nomor WhatsApp / HP') ?>"></div>
            <div class="col-6"><input type="text" name="placeholder_phone" class="form-control form-control-sm" value="<?= e($form_cfg['placeholder_phone'] ?? '') ?>" placeholder="Placeholder kontak..."></div>
          </div>

          <div class="mb-2">
            <label class="form-label small fw-semibold">Label Judul &amp; Placeholder</label>
            <input type="text" name="label_title" class="form-control form-control-sm mb-1" value="<?= e($form_cfg['label_title']) ?>">
            <input type="text" name="placeholder_title" class="form-control form-control-sm" value="<?= e($form_cfg['placeholder_title']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Label Uraian / Cerita &amp; Placeholder</label>
            <input type="text" name="label_description" class="form-control form-control-sm mb-1" value="<?= e($form_cfg['label_description']) ?>">
            <input type="text" name="placeholder_description" class="form-control form-control-sm" value="<?= e($form_cfg['placeholder_description']) ?>">
          </div>

          <div class="border rounded p-2 mb-2">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="show_location" value="1" id="cfgLoc" <?= !empty($form_cfg['show_location']) ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="cfgLoc">Kolom Lokasi Kejadian</label>
              </div>
              <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="require_location" value="1" id="reqLoc" <?= !empty($form_cfg['require_location']) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="reqLoc">Wajib</label>
              </div>
            </div>
            <input type="text" name="label_location" class="form-control form-control-sm" value="<?= e($form_cfg['label_location']) ?>">
          </div>

          <div class="border rounded p-2 mb-2">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="show_incident_date" value="1" id="cfgDate" <?= !empty($form_cfg['show_incident_date']) ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="cfgDate">Kolom Tanggal / Waktu</label>
              </div>
              <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="require_incident_date" value="1" id="reqDate" <?= !empty($form_cfg['require_incident_date']) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="reqDate">Wajib</label>
              </div>
            </div>
            <input type="text" name="label_incident_date" class="form-control form-control-sm" value="<?= e($form_cfg['label_incident_date']) ?>">
          </div>

          <div class="border rounded p-2 mb-2">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="show_evidence" value="1" id="cfgEv" <?= !empty($form_cfg['show_evidence']) ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="cfgEv">Kolom Lampiran Bukti</label>
              </div>
              <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="require_evidence" value="1" id="reqEv" <?= !empty($form_cfg['require_evidence']) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="reqEv">Wajib</label>
              </div>
            </div>
            <input type="text" name="label_evidence" class="form-control form-control-sm" value="<?= e($form_cfg['label_evidence']) ?>">
          </div>

          <div class="border rounded p-2">
            <div class="form-check form-switch mb-1">
              <input class="form-check-input" type="checkbox" name="require_consent" value="1" id="cfgConsent" <?= !empty($form_cfg['require_consent']) ? 'checked' : '' ?>>
              <label class="form-check-label small fw-semibold" for="cfgConsent">Wajib Centang Persetujuan Data</label>
            </div>
            <input type="text" name="consent_text" class="form-control form-control-sm" value="<?= e($form_cfg['consent_text'] ?? '') ?>">
          </div>
        </div>
      </div>
    </div>

    <!-- Right: Custom Fields & Actions -->
    <div class="col-lg-6">
      <div class="card btk-card mb-4">
        <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
          <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-plus-square me-1 text-primary"></i>Kolom Tambahan Kustom</h6>
            <div class="small text-muted">Tambahkan isian sesuai kebutuhan formulir ini.</div>
          </div>
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddCustomField">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kolom
          </button>
        </div>
        <div class="card-body">
          <div id="customFieldsContainer" class="d-flex flex-column gap-3">
            <?php if (empty($form_cfg['custom_fields'])): ?>
              <div class="text-center text-muted small py-4 border rounded" id="cfEmptyState">
                Belum ada kolom tambahan kustom. Klik <strong>Tambah Kolom</strong> untuk menambahkan isian baru.
              </div>
            <?php else: ?>
              <?php foreach ($form_cfg['custom_fields'] as $idx => $cf): ?>
                <div class="cf-row border rounded p-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-secondary-subtle text-secondary">Kolom Tambahan #<?= $idx + 1 ?></span>
                    <button type="button" class="btn btn-xs btn-outline-danger btn-remove-cf"><i class="bi bi-trash"></i> Hapus</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-7">
                      <label class="form-label small fw-semibold mb-1">Label Kolom</label>
                      <input type="text" name="cf_label[<?= $idx ?>]" class="form-control form-control-sm" value="<?= e($cf['label']) ?>" required>
                    </div>
                    <div class="col-md-5">
                      <label class="form-label small fw-semibold mb-1">Tipe Input</label>
                      <select name="cf_type[<?= $idx ?>]" class="form-select form-select-sm cf-type-select">
                        <?php foreach (array('text' => 'Teks Singkat', 'textarea' => 'Paragraf', 'select' => 'Dropdown Pilihan', 'number' => 'Angka', 'date' => 'Tanggal', 'email' => 'Email', 'tel' => 'No. Telepon') as $tk => $tl): ?>
                          <option value="<?= $tk ?>" <?= ($cf['type'] ?? 'text') === $tk ? 'selected' : '' ?>><?= $tl ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-12">
                      <input type="text" name="cf_placeholder[<?= $idx ?>]" class="form-control form-control-sm" value="<?= e($cf['placeholder'] ?? '') ?>" placeholder="Placeholder (opsional)">
                    </div>
                    <div class="col-12 cf-options-wrap" style="<?= ($cf['type'] ?? 'text') === 'select' ? '' : 'display:none;' ?>">
                      <input type="text" name="cf_options[<?= $idx ?>]" class="form-control form-control-sm" value="<?= e($cf['options'] ?? '') ?>" placeholder="Opsi dropdown dipisah koma">
                    </div>
                    <div class="col-12">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="cf_required[<?= $idx ?>]" value="1" <?= !empty($cf['required']) ? 'checked' : '' ?>>
                        <label class="form-check-label small">Wajib diisi oleh pelapor</label>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center gap-2">
            <?php if (count($forms) > 1): ?>
              <button type="submit" name="bapadah_action" value="delete_form" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus formulir ini?')">
                <i class="bi bi-trash me-1"></i>Hapus Formulir
              </button>
            <?php else: ?>
              <span></span>
            <?php endif; ?>
            <button type="submit" class="btn btn-btk-primary px-4">
              <i class="bi bi-save me-1"></i>Simpan Formulir Ini
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<!-- Modal Buat Formulir Baru dari 0 -->
<div class="modal fade" id="modalBlankBapadahForm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="<?= site_url('complaints/form-settings') ?>" class="modal-content">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      <input type="hidden" name="bapadah_action" value="add_blank">
      <div class="modal-header">
        <h6 class="modal-title fw-bold"><i class="bi bi-file-earmark-plus me-1 text-primary"></i>Buat Formulir Aduan Baru (Dari 0)</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nama Formulir <span class="text-danger">*</span></label>
          <input type="text" name="new_form_name" class="form-control form-control-sm" placeholder="Contoh: Aduan Kebersihan / Layanan Akademik" required>
        </div>
        <div class="mb-0">
          <label class="form-label small fw-semibold">Slug URL Kustom (Opsional)</label>
          <div class="input-group input-group-sm">
            <span class="input-group-text">/pengaduan/form/</span>
            <input type="text" name="new_form_slug" class="form-control font-monospace" placeholder="aduan-kebersihan">
          </div>
          <div class="form-text small">Kosongkan untuk membuat slug otomatis.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm btn-btk-primary"><i class="bi bi-plus-lg me-1"></i>Buat &amp; Kustomisasi</button>
      </div>
    </form>
  </div>
</div>

<script>
(function () {
  var container = document.getElementById('customFieldsContainer');
  var addBtn = document.getElementById('btnAddCustomField');
  var nextIndex = <?= count($form_cfg['custom_fields']) ?>;

  function bindRow(row) {
    var sel = row.querySelector('.cf-type-select');
    var opts = row.querySelector('.cf-options-wrap');
    if (sel && opts) {
      sel.addEventListener('change', function () {
        opts.style.display = (this.value === 'select') ? '' : 'none';
      });
    }
    var rem = row.querySelector('.btn-remove-cf');
    if (rem) {
      rem.addEventListener('click', function () { row.remove(); });
    }
  }
  container.querySelectorAll('.cf-row').forEach(bindRow);

  addBtn.addEventListener('click', function () {
    var empty = document.getElementById('cfEmptyState');
    if (empty) empty.remove();
    var idx = nextIndex++;
    var row = document.createElement('div');
    row.className = 'cf-row border rounded p-3';
    row.innerHTML =
      '<div class="d-flex justify-content-between align-items-center mb-2">' +
        '<span class="badge bg-secondary-subtle text-secondary">Kolom Tambahan</span>' +
        '<button type="button" class="btn btn-xs btn-outline-danger btn-remove-cf"><i class="bi bi-trash"></i> Hapus</button>' +
      '</div>' +
      '<div class="row g-2">' +
        '<div class="col-md-7"><label class="form-label small fw-semibold mb-1">Label Kolom</label><input type="text" name="cf_label[' + idx + ']" class="form-control form-control-sm" required></div>' +
        '<div class="col-md-5"><label class="form-label small fw-semibold mb-1">Tipe Input</label><select name="cf_type[' + idx + ']" class="form-select form-select-sm cf-type-select"><option value="text">Teks Singkat</option><option value="textarea">Paragraf</option><option value="select">Dropdown Pilihan</option><option value="number">Angka</option><option value="date">Tanggal</option><option value="email">Email</option><option value="tel">No. Telepon</option></select></div>' +
        '<div class="col-12"><input type="text" name="cf_placeholder[' + idx + ']" class="form-control form-control-sm" placeholder="Placeholder (opsional)"></div>' +
        '<div class="col-12 cf-options-wrap" style="display:none;"><input type="text" name="cf_options[' + idx + ']" class="form-control form-control-sm" placeholder="Opsi dropdown dipisah koma"></div>' +
        '<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="cf_required[' + idx + ']" value="1"><label class="form-check-label small">Wajib diisi oleh pelapor</label></div></div>' +
      '</div>';
    container.appendChild(row);
    bindRow(row);
  });
})();
</script>
