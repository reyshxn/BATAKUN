<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php if (empty($branding_unlocked)): ?>
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <?= form_open('branding', array('class' => 'card btk-card')) ?>
        <input type="hidden" name="action" value="unlock_branding">
        <div class="card-body p-4 text-center">
          <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3 text-white fs-3" style="width:56px;height:56px;background:linear-gradient(135deg,#344E41,#5885B5);">
            <i class="bi bi-shield-lock-fill"></i>
          </div>
          <h5 class="fw-bold mb-1">Pengaturan Branding Terproteksi</h5>
          <p class="small text-muted mb-3">Masukkan kode aktivasi aplikasi untuk membuka dan mengubah identitas aplikasi.</p>
          <div class="mb-3 text-start">
            <label class="form-label small fw-semibold">Kode Aktivasi *</label>
            <input type="password" name="branding_activation_code" class="form-control" placeholder="Masukkan kode aktivasi..." autocomplete="off" autofocus required>
          </div>
          <button type="submit" class="btn btn-btk-primary w-100">
            <i class="bi bi-unlock me-1"></i> Buka Pengaturan Branding
          </button>
        </div>
      <?= form_close() ?>
    </div>
  </div>
<?php else: ?>
<?= form_open_multipart('branding', array('class' => 'card btk-card')) ?>
  <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
    <div>
      <h6 class="fw-bold mb-0">Identitas &amp; Branding Aplikasi</h6>
      <div class="small text-muted">Ubah nama, logo, favicon, tagline, versi, dan tampilan publik tanpa mengedit kode.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= site_url('branding?lock=1') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-lock me-1"></i> Kunci</a>
      <button type="submit" class="btn btn-btk-primary btn-sm"><i class="bi bi-save me-1"></i> Simpan Branding</button>
    </div>
  </div>
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Nama Aplikasi *</label>
      <input type="text" name="app_name" value="<?= e($branding->app_name) ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Tagline *</label>
      <input type="text" name="tagline" value="<?= e($branding->tagline) ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Nama Organisasi</label>
      <input type="text" name="organization_name" value="<?= e($branding->organization_name) ?>" class="form-control">
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Deskripsi Singkat</label>
      <input type="text" name="description" value="<?= e($branding->description) ?>" class="form-control">
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold">Versi</label>
      <input type="text" name="app_version" value="<?= e($branding->app_version) ?>" class="form-control">
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold">Version Code</label>
      <input type="number" name="version_code" value="<?= (int) $branding->version_code ?>" class="form-control">
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold">Release Channel</label>
      <select name="release_channel" class="form-select">
        <option value="stable" <?= $branding->release_channel === 'stable' ? 'selected' : '' ?>>Stable</option>
        <option value="beta" <?= $branding->release_channel === 'beta' ? 'selected' : '' ?>>Beta</option>
        <option value="alpha" <?= $branding->release_channel === 'alpha' ? 'selected' : '' ?>>Alpha</option>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold">Tanggal Rilis</label>
      <input type="date" name="release_date" value="<?= e($branding->release_date) ?>" class="form-control">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold">Email Kontak</label>
      <input type="email" name="contact_email" value="<?= e($branding->contact_email) ?>" class="form-control">
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Telepon Kontak</label>
      <input type="text" name="contact_phone" value="<?= e($branding->contact_phone) ?>" class="form-control">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold">Teks Footer</label>
      <input type="text" name="footer_text" value="<?= e($branding->footer_text) ?>" class="form-control">
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Teks Copyright</label>
      <input type="text" name="copyright_text" value="<?= e($branding->copyright_text) ?>" class="form-control">
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold">Warna Primer (Sage)</label>
      <input type="color" name="primary_color" value="<?= e($branding->primary_color) ?>" class="form-control form-control-color w-100">
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold">Warna Sekunder (Blue)</label>
      <input type="color" name="secondary_color" value="<?= e($branding->secondary_color) ?>" class="form-control form-control-color w-100">
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold">Tema Default</label>
      <select name="default_theme" class="form-select">
        <option value="light" <?= $branding->default_theme === 'light' ? 'selected' : '' ?>>Light Mode</option>
        <option value="dark" <?= $branding->default_theme === 'dark' ? 'selected' : '' ?>>Dark Mode</option>
      </select>
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <div class="form-check form-switch mb-2">
        <input class="form-check-input" type="checkbox" name="public_form_branding" value="1" id="pubBrand" <?= $branding->public_form_branding ? 'checked' : '' ?>>
        <label class="form-check-label small" for="pubBrand">Tampilkan Branding di Form Publik</label>
      </div>
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">Logo Aplikasi</label>
      <input type="file" name="logo_file" class="form-control form-control-sm" accept="image/*">
      <?php if (!empty($branding->logo_path)): ?>
        <img src="<?= base_url($branding->logo_path) ?>" alt="Logo" class="mt-2 rounded" style="max-height:48px;">
      <?php endif; ?>
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Favicon</label>
      <input type="file" name="favicon_file" class="form-control form-control-sm" accept="image/*,.ico">
      <?php if (!empty($branding->favicon_path)): ?>
        <img src="<?= base_url($branding->favicon_path) ?>" alt="Favicon" class="mt-2 rounded" style="max-height:32px;">
      <?php endif; ?>
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Background Login</label>
      <input type="file" name="login_bg_file" class="form-control form-control-sm" accept="image/*">
      <?php if (!empty($branding->login_bg_path)): ?>
        <img src="<?= base_url($branding->login_bg_path) ?>" alt="Login BG" class="mt-2 rounded" style="max-height:48px;">
      <?php endif; ?>
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Hero Image Landing Page</label>
      <input type="file" name="hero_image_file" class="form-control form-control-sm" accept="image/*">
      <div class="form-text">Gambar bagian paling atas landing page (disarankan 1600&times;700, maks 5 MB).</div>
      <?php if (!empty($branding->hero_image_path)): ?>
        <img src="<?= base_url($branding->hero_image_path) ?>" alt="Hero" class="mt-2 rounded w-100" style="max-height:96px;object-fit:cover;">
      <?php endif; ?>
    </div>

    <div class="col-12">
      <label class="form-label small fw-semibold">Changelog Rilis</label>
      <textarea name="changelog" rows="3" class="form-control"><?= e($branding->changelog) ?></textarea>
    </div>
  </div>
<?= form_close() ?>
<?php endif; ?>
