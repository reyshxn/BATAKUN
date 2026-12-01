<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <?= form_open('forms/create', array('class' => 'card btk-card')) ?>
      <div class="card-header bg-transparent py-3">
        <h6 class="fw-bold mb-0">Informasi Dasar Formulir</h6>
      </div>
      <div class="card-body row g-3">
        <div class="col-12">
          <label class="form-label small fw-semibold">Pilih Template Siap Pakai (Opsional)</label>
          <select name="preset_template" id="presetTemplate" class="form-select">
            <option value="">Formulir Kosong (Mulai dari 0)</option>
            <option value="event_registration">Pendaftaran Event / Seminar</option>
            <option value="service_evaluation">Evaluasi Layanan / Pengajar</option>
            <option value="meeting_attendance">Daftar Hadir Rapat / Kegiatan</option>
            <option value="satisfaction_survey">Survei Kepuasan Pengguna (NPS &amp; Likert)</option>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Judul Formulir *</label>
          <input type="text" name="title" id="formTitleInput" class="form-control" placeholder="Contoh: Survei Kepuasan Layanan 2026" required autofocus>
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Deskripsi</label>
          <textarea name="description" rows="3" class="form-control" placeholder="Jelaskan tujuan formulir ini kepada responden..."></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Jenis Formulir</label>
          <select name="form_type" class="form-select">
            <?php
            $types = btk_is_form_admin()
              ? array(
                  'general' => 'Formulir Umum',
                  'survey' => 'Survei',
                  'quiz' => 'Kuis / Evaluasi',
                  'complaint' => 'Pengaduan',
                  'report' => 'Laporan',
                  'registration' => 'Pendaftaran',
                  'attendance' => 'Absensi',
                  'evaluation' => 'Evaluasi',
                )
              : array('general' => 'Formulir Umum (Biasa)');
            foreach ($types as $k => $lbl):
            ?>
              <option value="<?= $k ?>" <?= $default_type === $k ? 'selected' : '' ?>><?= $lbl ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Privasi Akses</label>
          <select name="visibility" id="formVisibilitySelect" class="form-select">
            <option value="public">Publik (Semua orang dengan tautan)</option>
            <option value="private">Privat (Wajib login)</option>
            <option value="token_only">Token Undangan Khusus</option>
          </select>
        </div>
        <div class="col-12 d-none" id="tokenCustomBox">
          <label class="form-label small fw-semibold">Token Khusus Formulir (Bisa Dikustomisasi)</label>
          <div class="input-group">
            <input type="text" name="access_token" id="accessTokenInput" class="form-control font-monospace" placeholder="Contoh: RAPAT-2026" pattern="[A-Za-z0-9_-]+" value="BTK-<?= strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)) ?>">
            <button type="button" class="btn btn-outline-secondary" id="btnGenToken"><i class="bi bi-shuffle me-1"></i>Acak</button>
          </div>
          <div class="form-text">Hanya huruf, angka, tanda hubung (-), atau garis bawah (_). Pengunjung membuka formulir dengan <code>?token=...</code>.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Jadwal Buka Otomatis (Opsional)</label>
          <input type="datetime-local" name="publish_start_at" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Jadwal Tutup Otomatis (Opsional)</label>
          <input type="datetime-local" name="publish_end_at" class="form-control">
        </div>
      </div>
      <div class="card-footer bg-transparent d-flex justify-content-between">
        <a href="<?= site_url('forms') ?>" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-btk-primary"><i class="bi bi-arrow-right-circle me-1"></i> Lanjut ke Form Builder</button>
      </div>
    <?= form_close() ?>
  </div>
</div>
<script>
document.getElementById('presetTemplate').addEventListener('change', function () {
  var titleEl = document.getElementById('formTitleInput');
  var typeEl = document.querySelector('select[name="form_type"]');
  var map = {
    event_registration: { title: 'Formulir Pendaftaran Kegiatan / Seminar', type: 'registration' },
    service_evaluation: { title: 'Evaluasi Layanan & Kepuasan Instansi', type: 'evaluation' },
    meeting_attendance: { title: 'Daftar Hadir Rapat & Kegiatan', type: 'attendance' },
    satisfaction_survey: { title: 'Survei Kepuasan Pengguna (NPS)', type: 'survey' }
  };
  if (map[this.value]) {
    if (!titleEl.value.trim()) titleEl.value = map[this.value].title;
    if (typeEl) typeEl.value = map[this.value].type;
  }
});
(function () {
  var vis = document.getElementById('formVisibilitySelect');
  var box = document.getElementById('tokenCustomBox');
  var inp = document.getElementById('accessTokenInput');
  var btn = document.getElementById('btnGenToken');
  function syncTokenBox() {
    if (!vis || !box) return;
    if (vis.value === 'token_only') {
      box.classList.remove('d-none');
    } else {
      box.classList.add('d-none');
    }
  }
  if (vis) {
    vis.addEventListener('change', syncTokenBox);
    syncTokenBox();
  }
  if (btn && inp) {
    btn.addEventListener('click', function () {
      var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
      var s = 'BTK-';
      for (var i = 0; i < 6; i++) s += chars.charAt(Math.floor(Math.random() * chars.length));
      inp.value = s;
    });
  }
})();
</script>
