<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <span class="badge bg-success mb-1">Komponen 2 • KINDAI Bubuhan</span>
    <h3 class="fw-bold mb-0">Dukungan Teman Sebaya &amp; Sahabat OSIS</h3>
  </div>
  <a href="<?= site_url('kindai') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Hub KINDAI</a>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="card btk-card h-100">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-2"><i class="bi bi-people-fill me-1 text-success"></i>Peran Bubuhan &amp; Duta KINDAI (OSIS)</h5>
        <p class="small text-muted">Dalam budaya Banjar, <em>bubuhan</em> bermakna lingkaran kebersamaan yang saling menjaga. Melalui <strong>KINDAI Bubuhan</strong>, pengurus OSIS dan Duta KINDAI berperan sebagai <strong>pendamping sebaya</strong> yang membantu siswa agar tidak merasa sendirian.</p>
        <ul class="small text-muted ps-3 mb-3" style="line-height:1.7;">
          <li>Menjadi teman yang mau mendengarkan tanpa menghakimi atau menyebarkan cerita korban.</li>
          <li>Mengajak saksi (<em>bystander</em>) untuk tidak ikut menertawakan atau merekam tindakan merendahkan.</li>
          <li>Membantu mengarahkan teman yang membutuhkan bantuan ke <strong>KINDAI Bapadah</strong> atau <strong>Guru BK / Guru Terpercaya</strong>.</li>
        </ul>
        <div class="alert alert-warning py-2 small mb-0">
          <i class="bi bi-shield-exclamation me-1"></i><strong>Batas Peran Siswa:</strong> Siswa/OSIS <u>tidak mengambil alih</u> kewenangan investigasi, sanksi, atau mediasi kasus — penanganan resmi tetap berada pada Guru BK, Wakasek Kesiswaan, dan TPK Sekolah.
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card btk-card h-100 border-success">
      <div class="card-body p-4 d-flex flex-column justify-content-between">
        <div>
          <span class="badge bg-success-subtle text-success border border-success-subtle mb-2">Permainan Interaktif KINDAI 2.0</span>
          <h5 class="fw-bold">SAHABAT &amp; Pilihan Sahabat</h5>
          <p class="small text-muted">Latih kepekaanmu sebagai teman sebaya melalui simulasi skenario nyata yang disusun dari temuan penelitian LKTIR SMAN 1 Martapura.</p>
        </div>
        <a href="<?= site_url('kindai/permainan') ?>" class="btn btn-success w-100">
          <i class="bi bi-controller me-1"></i>Mulai Permainan SAHABAT
        </a>
      </div>
    </div>
  </div>
</div>
