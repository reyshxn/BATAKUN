<?php
$cfg = isset($form_cfg) ? $form_cfg : btk_bapadah_form_config();
$all_forms = isset($forms) && is_array($forms) ? $forms : btk_bapadah_forms();
$is_kindai_ui = !empty($cfg['is_kindai_preset']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> — <?= e($branding['app_name'] ?? 'BATAKUN') ?></title>
  <?php if (!empty($branding['favicon_path'])): ?><link rel="icon" href="<?= base_url($branding['favicon_path']) ?>"><?php endif; ?>
  <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
  <meta name="theme-color" content="#344E41">
  <link rel="apple-touch-icon" href="<?= base_url(!empty($branding['favicon_path']) ? $branding['favicon_path'] : 'uploads/branding/79edf9af93e10e14caa0ded620fe74d2.ico') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.css') ?>">
  <style>
    body { background-color: var(--btk-sage-bg); min-height: 100vh; padding: 30px 15px; }
    .form-wrapper { max-width: 820px; margin: 0 auto; }
    .hero-box {
      background: linear-gradient(135deg, var(--btk-deep-sage), var(--btk-deep-blue));
      color: #fff;
      border-radius: 16px 16px 0 0;
      padding: 30px 32px;
    }
    .ruang-bapadah-header {
      background: #143642;
      color: #fff;
      border-radius: 14px 14px 0 0;
      padding: 22px 28px;
    }
    .form-card {
      background: var(--btk-surface, #fff);
      border-radius: 0 0 16px 16px;
      box-shadow: 0 10px 40px rgba(49,87,125,.08);
      padding: 32px;
    }
    .rb-urgent {
      background: #FFF6DC;
      border: 1px solid #F3D999;
      border-left: 4px solid #D99B26;
      border-radius: 10px;
      padding: 12px 16px;
      color: #3D2E0A;
    }
    .btn-teal { background: #0E6B6B; border-color: #0E6B6B; color: #fff; }
    .btn-teal:hover { background: #0A5353; border-color: #0A5353; color: #fff; }
  </style>
</head>
<body>

<div class="form-wrapper">
  <!-- Top Bar -->
  <div class="d-flex justify-content-between align-items-center mb-3 px-1 flex-wrap gap-2">
    <div class="d-flex align-items-center gap-3">
      <span class="fw-bold fs-5 btk-app-name" style="color:var(--btk-deep-sage);"><?= e($branding['app_name'] ?? 'BATAKUN') ?></span>
      <span class="border-start ps-3"><?php $this->load->view('partials/bapadah_brand'); ?></span>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <?php if (btk_kindai_enabled()): ?>
      <a href="<?= site_url('kindai') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-shield-check me-1"></i>KINDAI 2.0</a>
      <?php endif; ?>
      <a href="<?= site_url('pengaduan/bapadah') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-info-circle me-1"></i>Filosofi BAPADAH</a>
      <a href="<?= site_url('track') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-search me-1"></i>Lacak Pengaduan</a>
    </div>
  </div>

  <!-- Multi-form Switcher -->
  <?php if (count($all_forms) > 1): ?>
  <div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach ($all_forms as $fslug => $fitem): ?>
      <a href="<?= site_url('pengaduan/form/' . urlencode($fslug)) ?>"
         class="btn btn-sm <?= ($cfg['slug'] ?? '') === $fslug ? 'btn-primary' : 'btn-outline-secondary bg-white' ?>">
        <?= e($fitem['form_name']) ?>
      </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if (!empty($cfg['urgent_notice'])): ?>
  <div class="rb-urgent small mb-3">
    <strong>Butuh pertolongan segera?</strong> <?= e(str_replace('Butuh pertolongan segera?', '', $cfg['urgent_notice'])) ?>
  </div>
  <?php endif; ?>

  <?php if ($is_kindai_ui): ?>
  <!-- RUANG BAPADAH Header & Tabs (sesuai lampiran) -->
  <div class="ruang-bapadah-header">
    <h3 class="fw-bold mb-1"><?= e($cfg['hero_title']) ?></h3>
    <div class="small text-white-50"><?= e($cfg['hero_subtitle']) ?></div>
  </div>
  <div class="form-card pt-3">
    <ul class="nav nav-pills gap-2 mb-4" role="tablist">
      <li class="nav-item">
        <button class="nav-link active btn-teal text-white" data-bs-toggle="pill" data-bs-target="#paneRbSubmit" type="button">Sampaikan laporan</button>
      </li>
      <li class="nav-item">
        <button class="nav-link bg-light text-dark" data-bs-toggle="pill" data-bs-target="#paneRbTrack" type="button">Perkembangan laporan</button>
      </li>
    </ul>

    <div class="tab-content">
      <div class="tab-pane fade show active" id="paneRbSubmit">
        <h5 class="fw-bold mb-1">Ceritakan yang kamu alami</h5>
        <p class="small text-muted mb-3">Nama dan kontak boleh dikosongkan. Ceritakan bagian yang diperlukan untuk meminta bantuan.</p>
  <?php else: ?>
  <!-- Standard BAPADAH Hero -->
  <div class="hero-box">
    <div class="badge bg-light text-dark mb-2 px-3 py-1">BAPADAH • <?= e($cfg['form_name'] ?? 'Layanan Pengaduan') ?></div>
    <h2 class="fw-bold mb-2"><?= e($cfg['hero_title']) ?></h2>
    <p class="mb-0 text-white-50 small" style="line-height:1.6;">
      <?= e($cfg['hero_subtitle']) ?>
      <a href="<?= site_url('pengaduan/bapadah') ?>" class="text-white text-decoration-underline">Apa itu BAPADAH?</a>
    </p>
  </div>
  <div class="form-card">
  <?php endif; ?>

    <?php if ($errors = $this->session->flashdata('form_errors')): ?>
    <div class="alert alert-danger py-2 small mb-4">
      <ul class="mb-0 ps-3">
        <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <?php $old = $this->session->flashdata('form_post') ?: array(); ?>

    <form method="POST" action="<?= site_url('pengaduan/submit') ?>" enctype="multipart/form-data">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      <input type="hidden" name="form_slug" value="<?= e($cfg['slug'] ?? 'umum') ?>">

      <?php if (!empty($cfg['allow_anonymous']) && empty($cfg['reporter_optional'])): ?>
      <div class="p-3 mb-4 rounded border bg-light d-flex align-items-center justify-content-between">
        <div>
          <div class="fw-bold small"><i class="bi bi-incognito me-1 text-primary"></i>Kirim sebagai Pengaduan Anonim?</div>
          <div class="text-muted" style="font-size:.78rem">Nama dan identitas Anda tidak akan dicatat atau ditampilkan ke publik.</div>
        </div>
        <div class="form-check form-switch mb-0">
          <input class="form-check-input fs-5" type="checkbox" name="is_anonymous" value="1" id="toggleAnonymous" <?= !empty($old['is_anonymous']) ? 'checked' : '' ?>>
        </div>
      </div>
      <?php endif; ?>

      <!-- Reporter Info -->
      <div id="reporterFields" class="row g-3 mb-3" style="<?= (!empty($cfg['allow_anonymous']) && empty($cfg['reporter_optional']) && !empty($old['is_anonymous'])) ? 'display:none;' : '' ?>">
        <div class="<?= (!empty($cfg['show_email']) || !empty($cfg['show_phone'])) ? 'col-md-6' : 'col-12' ?>">
          <label class="form-label small fw-semibold"><?= e($cfg['label_reporter_name'] ?? 'Nama Lengkap') ?> <?php if (empty($cfg['reporter_optional'])): ?><span class="text-danger">*</span><?php endif; ?></label>
          <input type="text" name="reporter_name" class="form-control form-control-sm" placeholder="<?= !empty($cfg['reporter_optional']) ? 'Boleh dikosongkan' : 'Nama Anda' ?>" value="<?= e($old['reporter_name'] ?? '') ?>">
        </div>
        <?php if (!empty($cfg['show_email'])): ?>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Alamat Email <?php if (!empty($cfg['require_email'])): ?><span class="text-danger">*</span><?php endif; ?></label>
          <input type="email" name="reporter_email" class="form-control form-control-sm" placeholder="nama@email.com" value="<?= e($old['reporter_email'] ?? '') ?>" <?= !empty($cfg['require_email']) ? 'required' : '' ?>>
        </div>
        <?php endif; ?>
        <?php if (!empty($cfg['show_phone'])): ?>
        <div class="col-12">
          <label class="form-label small fw-semibold"><?= e($cfg['label_phone'] ?? 'Nomor WhatsApp / HP') ?> <?php if (!empty($cfg['require_phone'])): ?><span class="text-danger">*</span><?php endif; ?></label>
          <input type="text" name="reporter_phone" class="form-control form-control-sm" placeholder="<?= e($cfg['placeholder_phone'] ?? '08xxxxxxxxxx') ?>" value="<?= e($old['reporter_phone'] ?? '') ?>" <?= !empty($cfg['require_phone']) ? 'required' : '' ?>>
          <?php if ($is_kindai_ui): ?>
            <div class="form-text" style="font-size:.73rem">Boleh dikosongkan jika ingin membaca pesan melalui halaman perkembangan.</div>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Complaint Details -->
      <div class="row g-3 mb-3">
        <?php if ($is_kindai_ui): ?>
        <?php
          $kindai_cats = array_values(array_filter($categories, function ($cat) {
              return stripos($cat['name'], 'KINDAI') !== false || stripos($cat['name'], 'Perundungan') !== false;
          }));
          if (empty($kindai_cats)) {
              $kindai_cats = $categories;
          }
        ?>
        <div class="col-12" id="kategori">
          <label class="form-label small fw-semibold">Jenis Perundungan <span class="text-danger">*</span></label>
          <select name="category_id" class="form-select form-select-sm" required>
            <option value="">-- Pilih Jenis Perundungan --</option>
            <?php foreach ($kindai_cats as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= ($old['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
              <?= e($cat['name']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php else: ?>
        <div class="<?= !empty($cfg['show_priority']) ? 'col-md-8' : 'col-12' ?>" id="kategori">
          <label class="form-label small fw-semibold">Kategori Pengaduan <span class="text-danger">*</span></label>
          <select name="category_id" class="form-select form-select-sm" required>
            <option value="">-- Pilih Kategori Pengaduan --</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= ($old['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
              <?= e($cat['name']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <?php if (!empty($cfg['show_priority'])): ?>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Tingkat Urgensi</label>
          <select name="priority" class="form-select form-select-sm">
            <option value="medium" <?= ($old['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Sedang (Standar)</option>
            <option value="low"    <?= ($old['priority'] ?? '') === 'low'    ? 'selected' : '' ?>>Rendah</option>
            <option value="high"   <?= ($old['priority'] ?? '') === 'high'   ? 'selected' : '' ?>>Tinggi</option>
            <option value="urgent" <?= ($old['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Mendesak (Urgent)</option>
          </select>
        </div>
        <?php endif; ?>

        <?php if (!empty($cfg['show_title'])): ?>
        <div class="col-12">
          <label class="form-label small fw-semibold"><?= e($cfg['label_title']) ?> <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control form-control-sm" placeholder="<?= e($cfg['placeholder_title']) ?>" value="<?= e($old['title'] ?? '') ?>" required maxlength="255">
        </div>
        <?php endif; ?>

        <div class="col-12">
          <label class="form-label small fw-semibold"><?= e($cfg['label_description']) ?> <span class="text-danger">*</span></label>
          <textarea name="description" class="form-control form-control-sm" rows="4" placeholder="<?= e($cfg['placeholder_description']) ?>" required><?= e($old['description'] ?? '') ?></textarea>
          <?php if ($is_kindai_ui): ?>
            <div class="form-text" style="font-size:.73rem">Hindari data pribadi orang lain yang tidak diperlukan. Jangan tuliskan sandi akun.</div>
          <?php endif; ?>
        </div>

        <?php if (!empty($cfg['show_location'])): ?>
        <div class="col-md-6">
          <label class="form-label small fw-semibold"><?= e($cfg['label_location']) ?> <?php if (!empty($cfg['require_location'])): ?><span class="text-danger">*</span><?php endif; ?></label>
          <input type="text" name="location" class="form-control form-control-sm" placeholder="Contoh: Gedung A Lt. 2 / Ruang Pelayanan..." value="<?= e($old['location'] ?? '') ?>" <?= !empty($cfg['require_location']) ? 'required' : '' ?>>
        </div>
        <?php endif; ?>

        <?php if (!empty($cfg['show_incident_date'])): ?>
        <div class="col-md-6">
          <label class="form-label small fw-semibold"><?= e($cfg['label_incident_date']) ?> <?php if (!empty($cfg['require_incident_date'])): ?><span class="text-danger">*</span><?php endif; ?></label>
          <input type="datetime-local" name="incident_date" class="form-control form-control-sm" value="<?= e($old['incident_date'] ?? '') ?>" <?= !empty($cfg['require_incident_date']) ? 'required' : '' ?>>
        </div>
        <?php endif; ?>

        <?php if (!empty($cfg['custom_fields'])): ?>
          <?php $old_cf = isset($old['custom_fields']) && is_array($old['custom_fields']) ? $old['custom_fields'] : array(); ?>
          <?php foreach ($cfg['custom_fields'] as $cf): ?>
            <?php
              $cf_key = $cf['key'];
              $cf_val = isset($old_cf[$cf_key]) ? $old_cf[$cf_key] : '';
              $cf_req = !empty($cf['required']) ? 'required' : '';
            ?>
            <div class="<?= in_array($cf['type'] ?? 'text', array('textarea', 'select'), true) ? 'col-12' : 'col-md-6' ?>">
              <label class="form-label small fw-semibold"><?= e($cf['label']) ?> <?php if ($cf_req): ?><span class="text-danger">*</span><?php endif; ?></label>
              <?php if (($cf['type'] ?? 'text') === 'textarea'): ?>
                <textarea name="custom_fields[<?= e($cf_key) ?>]" class="form-control form-control-sm" rows="3" placeholder="<?= e($cf['placeholder'] ?? '') ?>" <?= $cf_req ?>><?= e($cf_val) ?></textarea>
              <?php elseif (($cf['type'] ?? 'text') === 'select'): ?>
                <select name="custom_fields[<?= e($cf_key) ?>]" class="form-select form-select-sm" <?= $cf_req ?>>
                  <?php foreach (array_filter(array_map('trim', explode(',', (string) ($cf['options'] ?? '')))) as $opt): ?>
                    <option value="<?= e($opt) ?>" <?= $cf_val === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                  <?php endforeach; ?>
                </select>
              <?php else: ?>
                <input type="<?= e($cf['type'] ?? 'text') ?>" name="custom_fields[<?= e($cf_key) ?>]" class="form-control form-control-sm" placeholder="<?= e($cf['placeholder'] ?? '') ?>" value="<?= e($cf_val) ?>" <?= $cf_req ?>>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($cfg['show_evidence'])): ?>
        <div class="col-12">
          <label class="form-label small fw-semibold"><?= e($cfg['label_evidence']) ?> <?php if (!empty($cfg['require_evidence'])): ?><span class="text-danger">*</span><?php endif; ?></label>
          <input type="file" name="evidence" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" <?= !empty($cfg['require_evidence']) ? 'required' : '' ?>>
          <div class="form-text small" style="font-size:.75rem">Format didukung: JPG, PNG, PDF, DOCX (Maksimal 10 MB)</div>
        </div>
        <?php endif; ?>

        <?php if (!empty($cfg['require_consent'])): ?>
        <div class="col-12 mt-2">
          <div class="form-check small">
            <input class="form-check-input" type="checkbox" name="consent_agree" value="1" id="chkConsent" required>
            <label class="form-check-label fw-semibold" for="chkConsent"><?= e($cfg['consent_text'] ?? 'Saya memahami penggunaan data untuk penanganan laporan oleh petugas.') ?></label>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
        <a href="<?= site_url() ?>" class="btn btn-sm btn-outline-secondary">Batal</a>
        <button type="submit" class="btn <?= $is_kindai_ui ? 'btn-teal' : 'btn-primary' ?> px-4">
          <i class="bi bi-send-fill me-1"></i><?= e($cfg['submit_button_text']) ?>
        </button>
      </div>
    </form>

  <?php if ($is_kindai_ui): ?>
      </div>
      <!-- Tab 2: Perkembangan laporan (sesuai lampiran 2) -->
      <div class="tab-pane fade" id="paneRbTrack">
        <h5 class="fw-bold mb-1">Perkembangan laporan</h5>
        <p class="small text-muted mb-3">Gunakan kode yang diterima setelah mengirim laporan.</p>
        <form method="GET" action="<?= site_url('track') ?>">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Kode laporan atau Kode rahasia</label>
            <input type="text" name="q" class="form-control form-control-sm font-monospace" placeholder="TKT-... atau token rahasia" required>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-teal btn-sm px-3">Lihat perkembangan</button>
            <button type="reset" class="btn btn-light btn-sm px-3">Bersihkan tampilan</button>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>
  </div>
</div>

<script>
var toggleAnon = document.getElementById('toggleAnonymous');
if (toggleAnon) {
  toggleAnon.addEventListener('change', function() {
    var reporterFields = document.getElementById('reporterFields');
    if (reporterFields) {
      reporterFields.style.display = this.checked ? 'none' : 'flex';
    }
  });
}
</script>
<script src="<?= base_url('assets/plugins/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/batakun-core.js') ?>"></script>
</body>
</html>
