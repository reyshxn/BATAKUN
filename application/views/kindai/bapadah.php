<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <span class="badge bg-warning text-dark mb-1">Komponen 3 • KINDAI Bapadah</span>
    <h3 class="fw-bold mb-0">Akses Bantuan &amp; Pelaporan Aman</h3>
  </div>
  <a href="<?= site_url('kindai') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Hub KINDAI</a>
</div>

<div class="alert alert-danger d-flex align-items-start gap-3 mb-4 shadow-sm">
  <i class="bi bi-exclamation-octagon-fill fs-3"></i>
  <div class="small">
    <div class="fw-bold fs-6">Kondisi Mendesak / Darurat?</div>
    <p class="mb-1">Jika Anda atau teman Anda berada dalam ancaman fisik segera atau tekanan psikologis berat, <strong>jangan hanya menunggu respon aplikasi</strong>. Segera hubungi langsung <strong>Guru BK</strong>, <strong>Guru Terpercaya</strong>, atau <strong>Tim Penanganan Kekerasan (TPK) Sekolah</strong>.</p>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="card btk-card h-100">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-1 text-primary"></i>Alur Penanganan Laporan KINDAI Bapadah</h5>
        <ol class="small text-muted ps-3 mb-4" style="line-height:1.75;">
          <li><strong>Pengisian Laporan Aman:</strong> Siswa dapat melapor secara <strong>terbuka</strong> maupun <strong>anonim</strong> dengan perlindungan data anak (UU No. 27 Tahun 2022).</li>
          <li><strong>Penyimpanan Akses Terbatas:</strong> Laporan hanya dapat diakses oleh petugas sekolah berwenang (Guru BK / Wakasek Kesiswaan / TPK).</li>
          <li><strong>Penelaahan Risiko:</strong> Petugas memilah kondisi <em>Non-mendesak</em> (pendampingan, Sahabat OSIS, atau rujukan) dan <em>Mendesak</em> (perlindungan segera).</li>
          <li><strong>Pembaruan Status &amp; Token Rahasia:</strong> Pelapor menerima nomor tiket dan token rahasia untuk memantau perkembangan tanpa login.</li>
        </ol>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= site_url('pengaduan?jalur=kindai') ?>" class="btn btn-primary">
            <i class="bi bi-megaphone-fill me-1"></i>Buat Laporan KINDAI Bapadah
          </a>
          <a href="<?= site_url('track') ?>" class="btn btn-outline-primary">
            <i class="bi bi-search me-1"></i>Lacak Tiket Rahasia
          </a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card btk-card h-100">
      <div class="card-body p-4">
        <h6 class="fw-bold mb-2"><i class="bi bi-tags me-1 text-primary"></i>Kategori Pelaporan Tersedia</h6>
        <ul class="list-group list-group-flush small">
          <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
              <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                <span><?= e($cat['name']) ?></span>
                <?php if (stripos($cat['name'], 'KINDAI') !== false): ?>
                  <span class="badge bg-primary-subtle text-primary">KINDAI</span>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
