<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> — <?= e($branding['app_name'] ?? 'BATAKUN') ?></title>
  <?php if (!empty($branding['favicon_path'])): ?><link rel="icon" href="<?= base_url($branding['favicon_path']) ?>"><?php endif; ?>
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/batakun.css') ?>">
  <style>
    body { background-color: var(--btk-sage-bg); min-height: 100vh; padding: 40px 15px; }
    .track-wrapper { max-width: 860px; margin: 0 auto; }
    .track-card { background: #fff; border-radius: 16px; box-shadow: 0 8px 30px rgba(49,87,125,.08); padding: 32px; margin-bottom: 24px; }
  </style>
</head>
<body>

<div class="track-wrapper">
  <!-- Top Bar -->
  <div class="d-flex justify-content-between align-items-center mb-3 px-2">
    <div class="d-flex align-items-center gap-2">
      <span class="fw-bold fs-5" style="color:var(--btk-deep-sage);"><?= e($branding['app_name'] ?? 'BATAKUN') ?></span>
      <span class="border-start ps-3"><?php $this->load->view('partials/bapadah_brand', array('size' => 'sm')); ?></span>
      <span class="text-muted small">&bull; Pelacakan Status Pengaduan</span>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= site_url('track') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-search me-1"></i>Cari Tiket Lain
      </a>
      <a href="<?= site_url('pengaduan') ?>" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Buat Aduan
      </a>
    </div>
  </div>

  <?php if ($success = $this->session->flashdata('reply_success')): ?>
  <div class="alert alert-success alert-dismissible fade show small mb-3">
    <i class="bi bi-check-circle me-1"></i><?= e($success) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <?php if ($error = $this->session->flashdata('reply_error')): ?>
  <div class="alert alert-danger alert-dismissible fade show small mb-3">
    <i class="bi bi-exclamation-triangle me-1"></i><?= e($error) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <!-- Ticket Overview Card -->
  <div class="track-card">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
      <div>
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="badge bg-primary fs-6 font-monospace">#<?= e($complaint['ticket_number']) ?></span>
          <?= btk_status_badge($complaint['status']) ?>
          <span class="badge bg-<?= $complaint['sla_info']['badge'] ?>">
            <i class="bi bi-clock me-1"></i>Target: <?= $complaint['sla_info']['label'] ?>
          </span>
        </div>
        <h4 class="fw-bold mb-1" style="color:var(--btk-primary-text);"><?= e($complaint['title']) ?></h4>
        <div class="small text-muted">
          Kategori: <strong><?= e($complaint['category_name'] ?? 'Umum') ?></strong> &bull;
          Waktu Lapor: <strong><?= btk_format_date($complaint['created_at'], true) ?></strong>
        </div>
      </div>
      <div>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
          <i class="bi bi-printer me-1"></i>Cetak
        </button>
      </div>
    </div>

    <hr class="my-3">

    <!-- Description -->
    <div class="mb-3">
      <label class="form-label small fw-bold text-muted mb-1">Rincian Pengaduan:</label>
      <div class="p-3 bg-light rounded text-break" style="white-space:pre-line; line-height:1.6;">
        <?= e($complaint['description']) ?>
      </div>
    </div>

    <div class="row g-2 small text-muted mb-3">
      <?php if ($complaint['location']): ?>
      <div class="col-sm-6">
        <i class="bi bi-geo-alt me-1 text-primary"></i>Lokasi: <strong class="text-dark"><?= e($complaint['location']) ?></strong>
      </div>
      <?php endif; ?>
      <?php if ($complaint['incident_date']): ?>
      <div class="col-sm-6">
        <i class="bi bi-calendar-event me-1 text-primary"></i>Waktu Kejadian: <strong class="text-dark"><?= btk_format_date($complaint['incident_date'], true) ?></strong>
      </div>
      <?php endif; ?>
      <div class="col-sm-6">
        <i class="bi bi-shield-person me-1 text-success"></i>Status Pelapor: <strong class="text-dark"><?= $complaint['is_anonymous'] ? 'Anonim (Dirahasiakan)' : e($complaint['reporter_name']) ?></strong>
      </div>
      <?php if ($complaint['officer_name']): ?>
      <div class="col-sm-6">
        <i class="bi bi-person-check me-1 text-success"></i>Petugas: <strong class="text-dark"><?= e($complaint['officer_name']) ?></strong>
      </div>
      <?php endif; ?>
    </div>

    <?php
      $cf_rows = !empty($complaint['custom_fields_json']) ? json_decode($complaint['custom_fields_json'], true) : array();
      if (is_array($cf_rows) && !empty($cf_rows)):
    ?>
    <div class="mb-3 p-3 border rounded">
      <div class="small fw-bold text-muted mb-2"><i class="bi bi-list-check me-1"></i>Informasi Tambahan</div>
      <div class="row g-2 small">
        <?php foreach ($cf_rows as $cfr): ?>
        <div class="col-sm-6">
          <span class="text-muted"><?= e($cfr['label'] ?? '') ?>:</span>
          <strong class="ms-1"><?= e($cfr['value'] ?? '-') ?></strong>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Evidence if any -->
    <?php if (!empty($complaint['evidence_path'])): ?>
    <div class="p-3 border rounded bg-light mb-2">
      <label class="form-label small fw-bold text-muted mb-2"><i class="bi bi-paperclip me-1"></i>Lampiran Bukti yang Anda Unggah:</label>
      <?php
        $ext = strtolower(pathinfo($complaint['evidence_path'], PATHINFO_EXTENSION));
        $is_img = in_array($ext, array('jpg','jpeg','png','gif','webp'), true);
      ?>
      <?php if ($is_img): ?>
      <div>
        <a href="<?= base_url($complaint['evidence_path']) ?>" target="_blank">
          <img src="<?= base_url($complaint['evidence_path']) ?>" alt="Bukti" class="img-fluid rounded border" style="max-height:180px;">
        </a>
      </div>
      <?php else: ?>
      <a href="<?= base_url($complaint['evidence_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-file-earmark-arrow-down me-1"></i>Lihat Berkas Lampiran (<?= strtoupper($ext) ?>)
      </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Public Timeline History Card -->
  <div class="track-card">
    <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2 text-primary"></i>Linimasa Penanganan Aduan</h5>
    <div class="timeline-widget ps-2">
      <?php foreach ($timeline as $t): ?>
      <div class="d-flex gap-3 mb-3">
        <div class="text-center" style="width:24px;">
          <i class="bi bi-check-circle-fill text-success" style="font-size:.9rem"></i>
        </div>
        <div class="flex-grow-1 border-bottom pb-2">
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-dark small"><?= e($t['actor_name']) ?></span>
            <span class="text-muted" style="font-size:.72rem"><?= btk_format_date($t['created_at'], true) ?></span>
          </div>
          <div class="small text-muted mt-1"><?= e($t['description']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Communication Thread & Reply -->
  <div class="track-card">
    <h5 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2 text-primary"></i>Pesan Resmi &amp; Balasan Petugas</h5>

    <?php if (empty($replies)): ?>
    <div class="p-4 bg-light rounded text-center small text-muted mb-4">
      Belum ada pesan resmi dari petugas penanganan. Petugas akan menghubungi Anda melalui bagian ini jika membutuhkan klarifikasi lebih lanjut.
    </div>
    <?php else: ?>
    <div class="mb-4">
      <?php foreach ($replies as $rep): ?>
      <?php $is_officer = $rep['sender_type'] === 'officer'; ?>
      <div class="d-flex flex-column <?= $is_officer ? 'align-items-start' : 'align-items-end' ?> mb-3">
        <div class="d-flex align-items-center gap-2 mb-1">
          <strong class="small <?= $is_officer ? 'text-primary' : 'text-success' ?>">
            <i class="bi <?= $is_officer ? 'bi-shield-check' : 'bi-person' ?> me-1"></i><?= e($rep['sender_name']) ?>
          </strong>
          <span class="text-muted" style="font-size:.72rem"><?= btk_format_date($rep['created_at'], true) ?></span>
        </div>
        <div class="p-3 rounded-3 text-break shadow-sm" style="max-width:85%; <?= $is_officer ? 'background:#E8F0FE; color:#1a3c61; border-top-left-radius:0 !important;' : 'background:#F1F4EC; color:#2d4033; border-top-right-radius:0 !important;' ?>">
          <?= nl2br(e($rep['message'])) ?>
          <?php if (!empty($rep['attachment_path'])): ?>
          <div class="mt-2 pt-2 border-top">
            <a href="<?= base_url($rep['attachment_path']) ?>" target="_blank" class="small text-decoration-none fw-semibold">
              <i class="bi bi-paperclip me-1"></i>Lihat Lampiran Berkas
            </a>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Reply Form for Reporter -->
    <?php if (!in_array($complaint['status'], array('closed', 'rejected'), true)): ?>
    <div class="border-top pt-3">
      <form method="POST" action="<?= site_url('pengaduan/reply/' . $complaint['tracking_token']) ?>" enctype="multipart/form-data">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
        <label class="form-label small fw-bold text-dark mb-1">Kirim Balasan / Informasi Tambahan ke Petugas:</label>
        <textarea name="message" class="form-control form-control-sm mb-2" rows="3" placeholder="Tuliskan respon, jawaban, atau informasi tambahan untuk petugas..." required></textarea>
        <div class="d-flex justify-content-between align-items-center gap-2">
          <input type="file" name="attachment" class="form-control form-control-sm" style="width:230px;" title="Unggah lampiran dokumen atau foto jika ada">
          <button type="submit" class="btn btn-sm btn-primary">
            <i class="bi bi-send me-1"></i>Kirim Balasan
          </button>
        </div>
      </form>
    </div>
    <?php else: ?>
    <div class="alert alert-secondary py-2 small mb-0 text-center">
      Pengaduan ini telah berstatus <strong><?= ucfirst($complaint['status']) ?></strong> dan telah ditutup.
    </div>
    <?php endif; ?>
  </div>

  <div class="text-center small text-muted py-2">
    Layanan Pengaduan &amp; Pelacakan Tiket <strong>BAPADAH</strong> &middot;
    <a href="<?= site_url('pengaduan/bapadah') ?>" class="text-decoration-none">Tentang BAPADAH</a>
  </div>
</div>

<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
