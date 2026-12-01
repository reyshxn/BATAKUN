<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $this->load->view('partials/bapadah_page_header', array(
    'subtitle' => 'Detail Pengaduan — verifikasi, tanggapan, dan riwayat penanganan tiket.',
    'badge'    => 'Detail Pengaduan',
)); ?>

<div class="row g-4">
  <!-- Left Column: Details, Evidence & Public Replies -->
  <div class="col-lg-8">

    <!-- Ticket Header Card -->
    <div class="card btk-card mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
          <div>
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge bg-primary fs-6 font-monospace">#<?= e($complaint['ticket_number']) ?></span>
              <?= btk_status_badge($complaint['status']) ?>
              <span class="badge bg-<?= $complaint['sla_info']['badge'] ?>">
                <i class="bi bi-clock me-1"></i>SLA: <?= $complaint['sla_info']['label'] ?>
              </span>
              <?php
                $p_colors = array('urgent' => 'danger', 'high' => 'warning text-dark', 'medium' => 'primary', 'low' => 'secondary');
                $p_color = $p_colors[$complaint['priority']] ?? 'secondary';
              ?>
              <span class="badge bg-<?= $p_color ?>">Prioritas <?= ucfirst($complaint['priority']) ?></span>
            </div>
            <h4 class="fw-bold mb-1" style="color:var(--btk-primary-text)"><?= e($complaint['title']) ?></h4>
            <div class="small text-muted">
              Kategori: <strong><?= e($complaint['category_name'] ?? 'Umum') ?></strong> &bull;
              Dibuat: <strong><?= btk_format_date($complaint['created_at'], true) ?></strong>
            </div>
          </div>
          <a href="<?= site_url('complaints') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
          </a>
        </div>

        <hr class="my-3">

        <!-- Complaint Content -->
        <div class="mb-3">
          <label class="form-label small fw-bold text-muted mb-1">Deskripsi Pengaduan:</label>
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
          <?php if ($complaint['resolution_due_at']): ?>
          <div class="col-sm-6">
            <i class="bi bi-hourglass-split me-1 text-danger"></i>Target Selesai (SLA): <strong class="text-dark"><?= btk_format_date($complaint['resolution_due_at'], true) ?></strong>
          </div>
          <?php endif; ?>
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
          <div class="small fw-bold text-muted mb-2"><i class="bi bi-list-check me-1"></i>Data Isian Tambahan</div>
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

        <!-- Evidence Attachment -->
        <?php if (!empty($complaint['evidence_path'])): ?>
        <div class="p-3 border rounded bg-white">
          <label class="form-label small fw-bold text-muted mb-2"><i class="bi bi-paperclip me-1"></i>Lampiran Bukti Pengaduan:</label>
          <?php
            $ext = strtolower(pathinfo($complaint['evidence_path'], PATHINFO_EXTENSION));
            $is_img = in_array($ext, array('jpg','jpeg','png','gif','webp'), true);
          ?>
          <?php if ($is_img): ?>
          <div>
            <a href="<?= base_url($complaint['evidence_path']) ?>" target="_blank">
              <img src="<?= base_url($complaint['evidence_path']) ?>" alt="Bukti" class="img-fluid rounded border" style="max-height:220px;">
            </a>
            <div class="small text-muted mt-1">Klik gambar untuk melihat resolusi penuh.</div>
          </div>
          <?php else: ?>
          <a href="<?= base_url($complaint['evidence_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-file-earmark-arrow-down me-1"></i>Unduh Berkas Bukti (<?= strtoupper($ext) ?>)
          </a>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Reporter Identity Card -->
    <div class="card btk-card mb-3">
      <div class="card-header bg-transparent py-2">
        <span class="fw-semibold small"><i class="bi bi-person-badge me-1 text-primary"></i>Informasi Pelapor</span>
      </div>
      <div class="card-body py-2">
        <?php if ($complaint['is_anonymous']): ?>
        <div class="alert alert-secondary py-2 px-3 small mb-0 d-flex align-items-center gap-2">
          <i class="bi bi-incognito fs-5"></i>
          <div>Pengaduan ini dikirimkan secara <strong>Anonim</strong>. Identitas pelapor disembunyikan demi privasi.</div>
        </div>
        <?php else: ?>
        <div class="row g-2 small">
          <div class="col-sm-4">
            <span class="text-muted">Nama Pelapor:</span>
            <div class="fw-bold"><?= e($complaint['reporter_name'] ?: '-') ?></div>
          </div>
          <div class="col-sm-4">
            <span class="text-muted">Email:</span>
            <div><?= $complaint['reporter_email'] ? '<a href="mailto:' . e($complaint['reporter_email']) . '">' . e($complaint['reporter_email']) . '</a>' : '-' ?></div>
          </div>
          <div class="col-sm-4">
            <span class="text-muted">Nomor Kontak / HP:</span>
            <div><?= $complaint['reporter_phone'] ? '<a href="tel:' . e($complaint['reporter_phone']) . '">' . e($complaint['reporter_phone']) . '</a>' : '-' ?></div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Public Communication Thread (Replies) -->
    <div class="card btk-card mb-3">
      <div class="card-header bg-transparent py-2 d-flex justify-content-between align-items-center">
        <span class="fw-semibold small"><i class="bi bi-chat-left-dots me-1 text-primary"></i>Komunikasi &amp; Balasan Publik</span>
        <span class="badge bg-light text-muted border"><?= count($replies) ?> Pesan</span>
      </div>
      <div class="card-body">
        <?php if (empty($replies)): ?>
        <p class="text-muted small text-center my-3">Belum ada pertukaran pesan dengan pelapor.</p>
        <?php else: ?>
        <div class="mb-4" style="max-height:380px; overflow-y:auto;">
          <?php foreach ($replies as $rep): ?>
          <?php $is_officer = $rep['sender_type'] === 'officer'; ?>
          <div class="d-flex flex-column <?= $is_officer ? 'align-items-end' : 'align-items-start' ?> mb-3">
            <div class="d-flex align-items-center gap-2 mb-1">
              <strong class="small <?= $is_officer ? 'text-primary' : 'text-success' ?>">
                <i class="bi <?= $is_officer ? 'bi-shield-check' : 'bi-person' ?> me-1"></i><?= e($rep['sender_name']) ?>
              </strong>
              <span class="text-muted" style="font-size:.72rem"><?= btk_format_date($rep['created_at'], true) ?></span>
            </div>
            <div class="p-3 rounded-3 text-break shadow-sm" style="max-width:85%; <?= $is_officer ? 'background:#E8F0FE; color:#1a3c61; border-top-right-radius:0 !important;' : 'background:#F1F4EC; color:#2d4033; border-top-left-radius:0 !important;' ?>">
              <?= nl2br(e($rep['message'])) ?>
              <?php if (!empty($rep['attachment_path'])): ?>
              <div class="mt-2 pt-2 border-top">
                <a href="<?= base_url($rep['attachment_path']) ?>" target="_blank" class="small text-decoration-none fw-semibold">
                  <i class="bi bi-paperclip me-1"></i>Lihat Lampiran
                </a>
              </div>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Send Reply Form -->
        <?php if (btk_can('complaints.manage')): ?>
        <div class="border-top pt-3">
          <form method="POST" action="<?= site_url('complaints/add_reply/' . $complaint['id']) ?>" enctype="multipart/form-data">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <label class="form-label small fw-bold text-primary mb-1">Kirim Balasan Resmi ke Pelapor:</label>
            <textarea name="message" class="form-control form-control-sm mb-2" rows="3" placeholder="Tulis informasi tindak lanjut, pertanyaan konfirmasi, atau solusi penyelesaian..." required></textarea>
            <div class="d-flex justify-content-between align-items-center gap-2">
              <div class="small">
                <input type="file" name="attachment" class="form-control form-control-sm" style="width:230px;" title="Lampirkan dokumen atau foto (maks 5MB)">
              </div>
              <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-send me-1"></i>Kirim Balasan
              </button>
            </div>
          </form>
        </div>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Right Column: Actions, Internal Notes & Timeline -->
  <div class="col-lg-4">

    <!-- Quick Actions Card -->
    <?php if (btk_can('complaints.manage')): ?>
    <div class="card btk-card mb-3">
      <div class="card-header bg-transparent py-2">
        <span class="fw-semibold small"><i class="bi bi-sliders me-1 text-primary"></i>Tindakan &amp; Penugasan</span>
      </div>
      <div class="card-body">
        <!-- Update Status -->
        <form method="POST" action="<?= site_url('complaints/update_status/' . $complaint['id']) ?>" class="mb-3">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <label class="form-label small fw-semibold mb-1">Perbarui Status:</label>
          <div class="input-group input-group-sm mb-2">
            <select name="status" class="form-select">
              <?php foreach (array('submitted'=>'Terkirim','received'=>'Diterima','under_review'=>'Ditinjau','in_progress'=>'Diproses','waiting_for_customer'=>'Menunggu Pelapor','resolved'=>'Selesai','closed'=>'Ditutup','rejected'=>'Ditolak') as $st => $lbl): ?>
              <option value="<?= $st ?>" <?= $complaint['status'] === $st ? 'selected' : '' ?>><?= $lbl ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
          <input type="text" name="status_note" class="form-control form-control-sm" placeholder="Catatan perubahan status (opsional)...">
        </form>

        <!-- Assign Officer -->
        <form method="POST" action="<?= site_url('complaints/assign/' . $complaint['id']) ?>">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <label class="form-label small fw-semibold mb-1">Tugaskan Petugas Penanganan:</label>
          <div class="input-group input-group-sm mb-2">
            <select name="officer_id" class="form-select" required>
              <option value="">-- Pilih Petugas --</option>
              <?php foreach ($officers as $off): ?>
              <option value="<?= $off['id'] ?>" <?= $complaint['assigned_to'] == $off['id'] ? 'selected' : '' ?>>
                <?= e($off['name']) ?>
              </option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-outline-success">Tugaskan</button>
          </div>
          <input type="text" name="assign_notes" class="form-control form-control-sm" placeholder="Instruksi penanganan (opsional)...">
        </form>
      </div>
    </div>
    <?php endif; ?>

    <!-- Public Tracking Link Sharing -->
    <div class="card btk-card mb-3">
      <div class="card-header bg-transparent py-2">
        <span class="fw-semibold small"><i class="bi bi-link-45deg me-1 text-primary"></i>Tautan Pelacakan Pelapor</span>
      </div>
      <div class="card-body py-2">
        <label class="form-label small text-muted mb-1">Tautan Rahasia untuk Pelapor:</label>
        <div class="input-group input-group-sm mb-2">
          <input type="text" id="trackUrlInput" class="form-control bg-light font-monospace small" readonly value="<?= site_url('track/' . $complaint['tracking_token']) ?>">
          <button class="btn btn-outline-primary" type="button" onclick="copyTrackUrl()">
            <i class="bi bi-clipboard"></i>
          </button>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <span class="small text-muted" style="font-size:.75rem">Pelapor dapat melacak tanpa login</span>
          <a href="<?= site_url('track/' . $complaint['tracking_token']) ?>" target="_blank" class="small text-primary text-decoration-none">
            Buka <i class="bi bi-box-arrow-up-right"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Internal Notes (Staff Only) -->
    <div class="card btk-card mb-3">
      <div class="card-header bg-transparent py-2 d-flex justify-content-between align-items-center">
        <span class="fw-semibold small"><i class="bi bi-sticky text-warning me-1"></i>Catatan Internal Tim</span>
        <span class="badge bg-warning text-dark" style="font-size:.7rem">Tersembunyi dari Pelapor</span>
      </div>
      <div class="card-body">
        <div id="notesContainer" class="mb-3" style="max-height:220px; overflow-y:auto;">
          <?php if (empty($internal_notes)): ?>
          <p class="text-muted small mb-0 text-center py-2" id="emptyNotesMsg">Belum ada catatan internal tim.</p>
          <?php else: ?>
          <?php foreach ($internal_notes as $n): ?>
          <div class="p-2 mb-2 bg-light rounded border-start border-3 border-warning small">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <strong><?= e($n['author_name'] ?? 'Petugas') ?></strong>
              <span class="text-muted" style="font-size:.7rem"><?= btk_format_date($n['created_at'], true) ?></span>
            </div>
            <div style="white-space:pre-line;"><?= e($n['note']) ?></div>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <?php if (btk_can('complaints.manage')): ?>
        <form method="POST" action="<?= site_url('complaints/add_note/' . $complaint['id']) ?>">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <textarea name="internal_note" class="form-control form-control-sm mb-2" rows="2" placeholder="Tulis catatan koordinasi internal..." required></textarea>
          <button type="submit" class="btn btn-xs btn-outline-warning text-dark w-100">
            <i class="bi bi-plus-circle me-1"></i>Tambah Catatan Internal
          </button>
        </form>
        <?php endif; ?>
      </div>
    </div>

    <!-- Timeline History -->
    <div class="card btk-card">
      <div class="card-header bg-transparent py-2">
        <span class="fw-semibold small"><i class="bi bi-clock-history me-1 text-primary"></i>Linimasa &amp; Riwayat Audit</span>
      </div>
      <div class="card-body p-3">
        <div class="timeline-widget small">
          <?php foreach ($timeline as $t): ?>
          <div class="d-flex gap-2 mb-3">
            <div class="text-center" style="width:24px;">
              <i class="bi bi-circle-fill text-<?= $t['is_public'] ? 'primary' : 'warning' ?>" style="font-size:.65rem"></i>
            </div>
            <div class="flex-grow-1">
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark"><?= e($t['actor_name']) ?></span>
                <span class="text-muted" style="font-size:.7rem"><?= btk_format_date($t['created_at'], true) ?></span>
              </div>
              <div class="text-muted"><?= e($t['description']) ?></div>
              <?php if (!$t['is_public']): ?>
              <span class="badge bg-light text-warning border" style="font-size:.65rem">Internal</span>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
function copyTrackUrl() {
  var input = document.getElementById('trackUrlInput');
  input.select();
  input.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(input.value).then(function() {
    btkToast('Tautan pelacakan berhasil disalin!', 'success');
  }).catch(function() {
    document.execCommand('copy');
    btkToast('Tautan pelacakan disalin!', 'success');
  });
}
</script>
