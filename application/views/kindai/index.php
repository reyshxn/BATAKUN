<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="kindai-hero mb-4 shadow-sm">
  <div class="row align-items-center g-4">
    <div class="col-lg-8">
      <div class="d-flex flex-wrap gap-2 mb-2">
        <span class="badge bg-light text-dark px-3 py-1">KINDAI 2.0 • Model Anti-Perundungan Sekolah</span>
        <span class="badge bg-warning text-dark px-3 py-1"><i class="bi bi-trophy-fill me-1"></i>Juara 2 LKTIR IPS Se-Kalimantan Selatan 2026</span>
      </div>
      <h1 class="fw-bold mb-2">Kindness Inspiring Nurturing Digital Anti-Bullying Initiative</h1>
      <p class="mb-3 text-white-50" style="line-height:1.65;">
        <strong>KINDAI</strong> merupakan hasil penelitian LKTIR (Lomba Karya Tulis Ilmiah Remaja) <strong>SMAN 1 Martapura</strong> yang memperoleh predikat <strong>Juara 2 pada Bidang IPS</strong> pada Lomba Karya Tulis Ilmiah IPA dan IPS se-Kalimantan Selatan Tahun 2026 (Kode Naskah: <code>04IPS</code>).
        Mengadaptasi filosofi <em>kindai</em> (lumbung padi masyarakat Banjar) sebagai simbol perlindungan, kepedulian, dan keamanan siswa.
      </p>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('kindai/belajar') ?>" class="btn btn-light fw-semibold text-dark"><i class="bi bi-journal-bookmark-fill me-1 text-success"></i>Belajar Bersama KINDAI</a>
        <a href="<?= site_url('kindai/bapadah') ?>" class="btn btn-light fw-semibold text-dark"><i class="bi bi-megaphone-fill me-1 text-primary"></i>KINDAI Bapadah (Lapor Aman)</a>
        <a href="<?= site_url('kindai/permainan') ?>" class="btn btn-outline-light fw-semibold"><i class="bi bi-controller me-1"></i>Mainkan SAHABAT &amp; Pilihan Sahabat</a>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25 small">
        <div class="fw-bold mb-2"><i class="bi bi-shield-check me-1"></i>Landasan &amp; Tata Kelola</div>
        <ul class="mb-0 ps-3" style="line-height:1.6;">
          <li>Selaras <strong>Permendikdasmen No. 6 Tahun 2026</strong> tentang Budaya Sekolah Aman dan Nyaman.</li>
          <li>Perlindungan data anak sesuai <strong>UU No. 27 Tahun 2022</strong> tentang Pelindungan Data Pribadi.</li>
          <li>Memisahkan <strong>Jalur Edukasi</strong> dan <strong>Jalur Bantuan &amp; Pelaporan (BAPADAH)</strong> dengan akses terbatas petugas sekolah berwenang.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- 5 Komponen Utama KINDAI -->
<div class="mb-4">
  <h4 class="fw-bold mb-1">Lima Komponen Utama KINDAI</h4>
  <p class="text-muted small mb-3">Belajar satu langkah demi satu langkah — pilih komponen sesuai kebutuhan Anda.</p>

  <div class="row g-3">
    <div class="col-md-6 col-xl">
      <a href="<?= site_url('kindai/mangarti') ?>" class="text-decoration-none">
        <div class="kindai-pillar-card p-4 h-100">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-primary">1</span>
            <h5 class="fw-bold mb-0">KINDAI Mangarti</h5>
          </div>
          <div class="small text-primary fw-semibold mb-2">Mengenali Perundungan</div>
          <p class="small text-muted mb-0">Sosialisasi &amp; edukasi 4 bentuk perundungan (fisik, verbal, sosial, siber) serta kuis pemahaman.</p>
        </div>
      </a>
    </div>

    <div class="col-md-6 col-xl">
      <a href="<?= site_url('kindai/bubuhan') ?>" class="text-decoration-none">
        <div class="kindai-pillar-card p-4 h-100">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-success">2</span>
            <h5 class="fw-bold mb-0">KINDAI Bubuhan</h5>
          </div>
          <div class="small text-success fw-semibold mb-2">Dukungan Teman Sebaya</div>
          <p class="small text-muted mb-0">Program OSIS melalui Duta KINDAI, Sahabat OSIS, peran saksi aman, dan permainan SAHABAT.</p>
        </div>
      </a>
    </div>

    <div class="col-md-6 col-xl">
      <a href="<?= site_url('kindai/bapadah') ?>" class="text-decoration-none">
        <div class="kindai-pillar-card p-4 h-100 border-primary">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-warning text-dark">3</span>
            <h5 class="fw-bold mb-0">KINDAI Bapadah</h5>
          </div>
          <div class="small text-warning fw-semibold mb-2">Akses Bantuan &amp; Pelaporan</div>
          <p class="small text-muted mb-0">Pelaporan aman terenkripsi token, pemilahan kondisi mendesak vs non-mendesak, dan rujukan BK.</p>
        </div>
      </a>
    </div>

    <div class="col-md-6 col-xl">
      <a href="<?= site_url('kindai/bapandir') ?>" class="text-decoration-none">
        <div class="kindai-pillar-card p-4 h-100">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-info text-dark">4</span>
            <h5 class="fw-bold mb-0">KINDAI Bapandir</h5>
          </div>
          <div class="small text-info fw-semibold mb-2">Literasi &amp; Etika Digital</div>
          <p class="small text-muted mb-0">Pembinaan komunikasi positif di WhatsApp, Instagram Stories, grup kelas, dan manajemen emosi.</p>
        </div>
      </a>
    </div>

    <div class="col-md-6 col-xl">
      <a href="<?= site_url('kindai/badamai') ?>" class="text-decoration-none">
        <div class="kindai-pillar-card p-4 h-100">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-danger">5</span>
            <h5 class="fw-bold mb-0">KINDAI Badamai</h5>
          </div>
          <div class="small text-danger fw-semibold mb-2">Penyelesaian Aman &amp; Adil</div>
          <p class="small text-muted mb-0">Penanganan kolaboratif Guru BK, Wakasek Kesiswaan, Wali Kelas, &amp; Orang Tua tanpa memaksa korban.</p>
        </div>
      </a>
    </div>
  </div>
</div>

<!-- Dua Jalur Layanan (Gambar 2 PDF) -->
<div class="row g-4">
  <div class="col-lg-6">
    <div class="card btk-card h-100">
      <div class="card-body p-4">
        <span class="badge bg-success-subtle text-success border border-success-subtle mb-2">Jalur 1 • Edukasi Universal</span>
        <h5 class="fw-bold">Ruang Belajar KINDAI &amp; Permainan SAHABAT</h5>
        <p class="small text-muted">Siswa dapat mempelajari komponen <strong>Mangarti, Bubuhan, Bapandir, dan Badamai</strong> melalui materi, studi kasus, kuis, serta permainan interaktif <strong>SAHABAT</strong> dan <strong>Pilihan Sahabat</strong> tanpa mengikuti urutan wajib.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= site_url('kindai/mangarti') ?>" class="btn btn-sm btn-outline-success">Mulai Mangarti</a>
          <a href="<?= site_url('kindai/permainan') ?>" class="btn btn-sm btn-success">Mainkan SAHABAT</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card btk-card h-100">
      <div class="card-body p-4">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">Jalur 2 • Bantuan &amp; Pelaporan (BAPADAH)</span>
        <h5 class="fw-bold">Pelaporan Aman &amp; Penelaahan Risiko</h5>
        <p class="small text-muted">Kondisi mendesak ditangani langsung oleh Guru BK / Guru terpercaya untuk perlindungan segera. Kondisi non-mendesak dapat dilaporkan melalui <strong>KINDAI Bapadah</strong> dengan akses terbatas petugas berwenang dan pantauan status via token rahasia.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= site_url('kindai/bapadah') ?>" class="btn btn-sm btn-primary">Buka KINDAI Bapadah</a>
          <a href="<?= site_url('track') ?>" class="btn btn-sm btn-outline-primary">Lacak Status Laporan</a>
        </div>
      </div>
    </div>
  </div>
</div>
