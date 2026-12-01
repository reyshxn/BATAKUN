<div class="container-fluid">
    <?php $this->load->view('partials/bapadah_page_header', array(
        'subtitle' => 'Buat Laporan Baru — sampaikan laporan kegiatan, insiden, atau operasional.',
        'badge'    => 'Laporan Baru',
    )); ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url('reports'); ?>">Laporan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buat Baru</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">Buat Laporan Baru <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2 align-middle" style="font-size:.55rem;vertical-align:middle;">BAPADAH</span></h1>
        </div>
        <div>
            <a href="<?= site_url('reports/list_reports'); ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body pt-3 px-4 pb-0 border-bottom bg-light-subtle">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <?php $this->load->view('partials/bapadah_brand', array('size' => 'sm')); ?>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Laporan &amp; Aspirasi</span>
            </div>
            <p class="text-muted small mb-3">Fitur pelaporan digital dalam ekosistem BATAKUN. Setiap laporan memiliki nilai; bila sesuatu disampaikan dengan baik, layak untuk didengar dan diperhatikan.</p>
        </div>
        <form action="<?= site_url('reports/create'); ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori Laporan <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id']; ?>">
                                    <?= htmlspecialchars($cat['name']); ?> (<?= strtoupper($cat['report_type']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Laporan / Kejadian <span class="text-danger">*</span></label>
                        <input type="date" name="report_date" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Judul Laporan <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Laporan Perbaikan Jaringan Gedung Utama" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi Kejadian / Kegiatan</label>
                        <input type="text" name="location" class="form-control" placeholder="Contoh: Ruang Server, Lantai 2">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Pelapor <span class="text-danger">*</span></label>
                        <input type="text" name="reporter_name" class="form-control" value="<?= htmlspecialchars($this->session->userdata('user')['name'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Petugas PIC Penanggung Jawab (Opsional)</label>
                        <select name="pic_id" class="form-select">
                            <option value="">-- Pilih Petugas PIC --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u['id']; ?>"><?= htmlspecialchars($u['name']); ?> (<?= htmlspecialchars($u['email']); ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Awal</label>
                        <select name="status" class="form-select">
                            <option value="submitted" selected>Submitted (Diajukan)</option>
                            <option value="pending_verification">Pending Verification</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Uraian / Deskripsi Lengkap <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="6" placeholder="Tuliskan uraian detail mengenai kegiatan, kerusakan, atau insiden..." required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Lampiran Berkas / Bukti Foto (Dapat memilih lebih dari 1 file)</label>
                        <input type="file" name="attachments[]" class="form-control" multiple>
                        <div class="form-text">Mendukung format gambar (JPG, PNG) atau dokumen (PDF, DOCX) maksimal 10MB.</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end py-3">
                <a href="<?= site_url('reports/list_reports'); ?>" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Simpan Laporan
                </button>
            </div>
        </form>
    </div>
</div>
