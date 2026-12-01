<?php defined('BASEPATH') OR exit('No direct script access allowed');
$CI =& get_instance();
$client_ip = $CI->input->ip_address();
$server_ip = !empty($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : @gethostbyname(@gethostname());
$ua = (string) $CI->input->user_agent();
$cur_user = function_exists('btk_current_user') ? btk_current_user() : null;
$totp_enabled = false;
$last_login = '-';
if ($cur_user && !empty($cur_user['id']) && isset($CI->db)) {
    $urow = $CI->db->select('totp_enabled, last_login_at')->where('id', (int) $cur_user['id'])->get('users')->row();
    if ($urow) {
        $totp_enabled = !empty($urow->totp_enabled);
        $last_login = !empty($urow->last_login_at) ? $urow->last_login_at : '-';
    }
}
?>
<span class="btk-net-pill d-inline-flex flex-wrap align-items-center justify-content-center gap-x-2 gap-y-1"
      role="button" tabindex="0"
      data-bs-toggle="modal" data-bs-target="#btkFooterInfoModal"
      title="Klik untuk detail koneksi, User Agent, Profil &amp; Status TOTP"
      style="cursor:pointer; max-width:100%; padding:.28rem .75rem; border-radius:14px; background:rgba(88,133,181,.1); border:1px solid rgba(88,133,181,.24); font-size:.76rem; column-gap:.45rem; row-gap:.15rem;">
  <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-hdd-network text-primary"></i> Publik: <strong class="btk-net-pub">-</strong></span>
  <span class="opacity-50">&bull;</span>
  <span>Lokal: <strong class="btk-net-priv"><?= e($client_ip) ?></strong></span>
  <span class="opacity-50">&bull;</span>
  <span>ISP: <strong class="btk-net-isp">-</strong></span>
</span>

<div class="modal fade" id="btkFooterInfoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2 text-primary"></i>Detail Koneksi &amp; Akun Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="border rounded-3 p-3 h-100">
              <h6 class="fw-bold mb-2 text-primary"><i class="bi bi-globe2 me-1"></i> Informasi Koneksi</h6>
              <table class="table table-sm table-borderless mb-0 small">
                <tr><td class="text-muted ps-0" style="width:115px;">IP Publik</td><td class="fw-semibold font-monospace btk-net-pub">-</td></tr>
                <tr><td class="text-muted ps-0">IP Internal</td><td class="fw-semibold font-monospace btk-net-priv-detail"><?= e($client_ip) ?> (Server: <?= e($server_ip) ?>)</td></tr>
                <tr><td class="text-muted ps-0">ISP / Org</td><td class="fw-semibold btk-net-isp">-</td></tr>
                <tr><td class="text-muted ps-0">Lokasi</td><td class="btk-net-loc">-</td></tr>
                <tr><td class="text-muted ps-0">Layar / Online</td><td id="btkNetEnv">-</td></tr>
              </table>
            </div>
          </div>
          <div class="col-md-6">
            <div class="border rounded-3 p-3 h-100">
              <h6 class="fw-bold mb-2 text-success"><i class="bi bi-person-badge me-1"></i> Profil &amp; Keamanan</h6>
              <?php if ($cur_user): ?>
                <table class="table table-sm table-borderless mb-0 small">
                  <tr><td class="text-muted ps-0" style="width:115px;">Nama</td><td class="fw-semibold"><?= e($cur_user['name']) ?></td></tr>
                  <tr><td class="text-muted ps-0">Username</td><td><code><?= e($cur_user['username']) ?></code></td></tr>
                  <tr><td class="text-muted ps-0">Email</td><td><?= e($cur_user['email']) ?></td></tr>
                  <tr><td class="text-muted ps-0">Role</td><td><?= e(!empty($cur_user['role_names']) ? implode(', ', $cur_user['role_names']) : '-') ?></td></tr>
                  <tr>
                    <td class="text-muted ps-0">Status 2FA TOTP</td>
                    <td>
                      <?php if ($totp_enabled): ?>
                        <span class="badge bg-success">Aktif</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">Nonaktif</span>
                        <a href="<?= site_url('users/profile') ?>" class="ms-1 small text-decoration-none">Aktifkan</a>
                      <?php endif; ?>
                    </td>
                  </tr>
                  <tr><td class="text-muted ps-0">Login Terakhir</td><td><?= e($last_login) ?></td></tr>
                </table>
              <?php else: ?>
                <p class="small text-muted mb-2">Anda sedang mengakses sebagai <strong>Tamu (Belum Login)</strong>.</p>
                <a href="<?= site_url('login') ?>" class="btn btn-sm btn-primary me-1"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a>
                <a href="<?= site_url('register') ?>" class="btn btn-sm btn-outline-secondary">Daftar</a>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-12">
            <div class="border rounded-3 p-3">
              <div class="small fw-bold text-muted mb-1"><i class="bi bi-laptop me-1"></i> User Agent</div>
              <code class="small d-block text-break"><?= e($ua ?: '-') ?></code>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer py-2 d-flex justify-content-between">
        <?php if ($cur_user): ?>
          <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i> Keluar</a>
        <?php else: ?>
          <span></span>
        <?php endif; ?>
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var CACHE_KEY = 'btk_netinfo_v1';
  var clientIp = <?= json_encode($client_ip) ?>;
  var serverIp = <?= json_encode($server_ip) ?>;

  function setText(sel, val) {
    document.querySelectorAll(sel).forEach(function (el) { el.textContent = val; });
  }

  function applyInfo(info) {
    setText('.btk-net-pub', info.ip || clientIp || '-');
    setText('.btk-net-isp', info.isp || 'Lokal / Tidak diketahui');
    setText('.btk-net-loc', info.loc || '-');
  }

  var envEl = document.getElementById('btkNetEnv');
  if (envEl) {
    envEl.textContent = window.screen.width + 'x' + window.screen.height + ' • ' + (navigator.onLine ? 'Online' : 'Offline');
  }

  // Move modal to body so fixed footer stacking context never clips it
  var modalEl = document.getElementById('btkFooterInfoModal');
  if (modalEl && modalEl.parentNode !== document.body) {
    document.body.appendChild(modalEl);
  }

  try {
    var cached = sessionStorage.getItem(CACHE_KEY);
    if (cached) {
      applyInfo(JSON.parse(cached));
      return;
    }
  } catch (e) {}

  var ctrl = typeof AbortController !== 'undefined' ? new AbortController() : null;
  var timer = ctrl ? setTimeout(function () { ctrl.abort(); }, 3000) : null;

  fetch('https://ipwho.is/', ctrl ? { signal: ctrl.signal } : {})
    .then(function (r) { return r.json(); })
    .then(function (d) {
      if (timer) clearTimeout(timer);
      if (d && d.success !== false && d.ip) {
        var info = {
          ip: d.ip,
          isp: (d.connection && (d.connection.isp || d.connection.org)) ? (d.connection.isp || d.connection.org) : '-',
          loc: [d.city, d.region, d.country].filter(Boolean).join(', ') || '-'
        };
        applyInfo(info);
        try { sessionStorage.setItem(CACHE_KEY, JSON.stringify(info)); } catch (e) {}
      } else {
        applyInfo({ ip: clientIp, isp: 'Jaringan Lokal', loc: '-' });
      }
    })
    .catch(function () {
      if (timer) clearTimeout(timer);
      applyInfo({ ip: clientIp, isp: navigator.onLine ? 'Tidak terdeteksi' : 'Offline', loc: '-' });
    });
})();
</script>
