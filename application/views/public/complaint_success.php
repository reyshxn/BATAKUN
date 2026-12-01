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
  <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.css') ?>">
  <style>
    body { background-color: var(--btk-sage-bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
    .success-card { max-width: 620px; width: 100%; background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(49,87,125,.10); padding: 48px 40px; text-align: center; }
    .icon-box { width: 80px; height: 80px; background: linear-gradient(135deg, var(--btk-sage), var(--btk-deep-sage)); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 2.5rem; }
    .ticket-badge { background: #E8F0FE; color: #1a3c61; border: 2px dashed #5885B5; border-radius: 12px; padding: 16px; margin: 24px 0; }
  </style>
</head>
<body>

<div class="success-card">
  <div class="icon-box"><i class="bi bi-check-lg"></i></div>
  <div class="mb-2"><?php $this->load->view('partials/bapadah_brand', array('size' => 'sm')); ?></div>
  <h3 class="fw-bold text-dark mb-1">Pengaduan Anda Berhasil Diterima</h3>
  <p class="text-muted small mb-0">Terima kasih atas laporan Anda. Tim petugas akan segera memverifikasi dan menindaklanjuti pengaduan ini sesuai standar SLA.</p>

  <div class="ticket-badge">
    <div class="small text-muted fw-semibold mb-1">NOMOR TIKET RESMI ANDA:</div>
    <div class="display-6 fw-bold text-primary font-monospace"><?= e($complaint['ticket_number']) ?></div>
    <div class="small text-muted mt-1">Kategori: <strong><?= e($complaint['category_name'] ?? '-') ?></strong> · Simpan nomor tiket ini untuk memantau proses penanganan.</div>
  </div>

  <div class="mb-4 text-start p-3 bg-light rounded">
    <label class="form-label small fw-bold text-success mb-1">
      <i class="bi bi-link-45deg me-1"></i>Tautan Langsung Pelacakan Tiket:
    </label>
    <div class="input-group input-group-sm">
      <input type="text" id="trackUrlInput" class="form-control font-monospace" readonly value="<?= e($track_url) ?>">
      <button class="btn btn-outline-success" type="button" onclick="copyTrackUrl()">
        <i class="bi bi-clipboard me-1"></i>Salin Tautan
      </button>
    </div>
    <div class="form-text small" style="font-size:.75rem">Anda dapat langsung membuka tautan ini di peramban Anda kapan saja tanpa login.</div>
  </div>

  <div class="d-flex flex-wrap justify-content-center gap-2">
    <a href="<?= e($track_url) ?>" class="btn btn-primary px-4">
      <i class="bi bi-search me-1"></i>Lacak Status Sekarang
    </a>
    <a href="<?= site_url('pengaduan') ?>" class="btn btn-outline-secondary px-3">
      <i class="bi bi-plus-circle me-1"></i>Buat Aduan Baru
    </a>
    <a href="<?= site_url() ?>" class="btn btn-link text-muted text-decoration-none">
      Kembali ke Beranda
    </a>
  </div>

  <div class="mt-4 pt-3 border-top small text-muted">
    Diberdayakan oleh <strong>BAPADAH</strong> &middot;
    <a href="<?= site_url('pengaduan/bapadah') ?>" class="text-decoration-none">Filosofi BAPADAH</a>
  </div>
</div>

<script>
function copyTrackUrl() {
  var input = document.getElementById('trackUrlInput');
  input.select();
  input.setSelectionRange(0, 99999);
  function done(){ if(window.btkToast){ window.btkToast('Tautan pelacakan berhasil disalin ke clipboard!','success'); } else if(window.Swal){ window.Swal.fire({icon:'success',title:'Disalin',timer:1500,showConfirmButton:false}); } }
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(input.value).then(done).catch(function(){ document.execCommand('copy'); done(); });
  } else { document.execCommand('copy'); done(); }
}
</script>
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/batakun-core.js') ?>"></script>
</body>
</html>
