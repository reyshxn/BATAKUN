<div class="container-fluid">
    <?php $this->load->view('partials/bapadah_page_header', array(
        'subtitle' => 'Dasbor Analitik Laporan — agregasi performa, statistik, dan tren BAPADAH.',
        'badge'    => 'Analitik',
    )); ?>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Dasbor Analitik & Eksekutif <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2 align-middle" style="font-size:.5rem;vertical-align:middle;">BAPADAH</span></h1>
            <p class="text-muted mb-0">Agregasi performa, statistik, dan tren lintas modul platform BATAKUN.</p>
        </div>
        <div>
            <a href="<?= site_url('reports/list_reports'); ?>" class="btn btn-outline-primary me-2">
                <i class="bi bi-journal-text me-1"></i> Data Laporan
            </a>
            <a href="<?= site_url('reports/create'); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Buat Laporan Baru
            </a>
        </div>
    </div>

    <!-- Executive Metric Cards -->
    <div class="row g-3 mb-4">
        <!-- Formulir & Respons -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Formulir & Respons</span>
                        <div class="p-2 bg-primary-subtle text-primary rounded"><i class="bi bi-ui-checks fs-5"></i></div>
                    </div>
                    <div class="h3 fw-bold text-dark mb-1"><?= number_format($summary['forms']['responses']); ?></div>
                    <div class="small text-muted">
                        <span class="text-success fw-bold"><?= $summary['forms']['active']; ?></span> aktif dari <?= $summary['forms']['total']; ?> formulir
                    </div>
                </div>
            </div>
        </div>

        <!-- Survei & Feedback -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Survei Terisi</span>
                        <div class="p-2 bg-success-subtle text-success rounded"><i class="bi bi-pie-chart fs-5"></i></div>
                    </div>
                    <div class="h3 fw-bold text-dark mb-1"><?= number_format($summary['surveys']['responses']); ?></div>
                    <div class="small text-muted">
                        Total <?= $summary['surveys']['total']; ?> survei kepuasan & evaluasi
                    </div>
                </div>
            </div>
        </div>

        <!-- Kuis & Ujian -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-info border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Ujian & Kelulusan</span>
                        <div class="p-2 bg-info-subtle text-info rounded"><i class="bi bi-award fs-5"></i></div>
                    </div>
                    <div class="h3 fw-bold text-dark mb-1"><?= number_format($summary['quizzes']['participants']); ?></div>
                    <div class="small text-muted">
                        <span class="text-primary fw-bold"><?= $summary['quizzes']['pass_rate']; ?>%</span> lulus (<?= $summary['quizzes']['passed']; ?> peserta)
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengaduan & SLA -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Pengaduan Layanan</span>
                        <div class="p-2 bg-warning-subtle text-warning rounded"><i class="bi bi-chat-left-dots fs-5"></i></div>
                    </div>
                    <div class="h3 fw-bold text-dark mb-1"><?= number_format($summary['complaints']['total']); ?></div>
                    <div class="small text-muted">
                        <span class="text-success fw-bold"><?= $summary['complaints']['resolved']; ?> Selesai</span> &bull; 
                        <span class="text-danger fw-bold"><?= $summary['complaints']['pending']; ?> Pending</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cross Trends Chart -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="card-title fw-bold text-dark mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Tren Aktivitas Bulanan (<?= $current_year; ?>)</h6>
                    <div class="d-flex align-items-center">
                        <form action="<?= site_url('reports'); ?>" method="GET" class="d-inline-flex">
                            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                                <?php for($y = date('Y'); $y >= date('Y') - 3; $y--): ?>
                                    <option value="<?= $y; ?>" <?= $y === $current_year ? 'selected' : ''; ?>><?= $y; ?></option>
                                <?php endfor; ?>
                            </select>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="crossTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Module Distribution Radar / Doughnut -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="card-title fw-bold text-dark mb-0"><i class="bi bi-pie-chart me-2 text-success"></i>Komposisi Aktivitas Platform</h6>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <div style="height: 250px; width: 100%;">
                        <canvas id="moduleShareChart"></canvas>
                    </div>
                    <div class="small text-muted mt-3 text-center">
                        Distribusi volume transaksi data di seluruh platform BATAKUN
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reports Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="card-title fw-bold text-dark mb-0"><i class="bi bi-file-earmark-text me-2 text-info"></i>Laporan Terbaru</h6>
            <a href="<?= site_url('reports/list_reports'); ?>" class="btn btn-sm btn-outline-secondary">Lihat Semua Laporan</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nomor Laporan</th>
                            <th>Judul & Lokasi</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>PIC</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_reports)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada laporan internal yang diajukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_reports as $r): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= htmlspecialchars($r['report_number']); ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($r['title']); ?></div>
                                        <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($r['location'] ? $r['location'] : '-'); ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-secondary border"><?= htmlspecialchars($r['category_name']); ?></span>
                                    </td>
                                    <td class="small"><?= date('d M Y', strtotime($r['report_date'])); ?></td>
                                    <td class="small"><?= htmlspecialchars($r['pic_name'] ? $r['pic_name'] : 'Belum Ditugaskan'); ?></td>
                                    <td>
                                        <?php if ($r['status'] === 'completed' || $r['status'] === 'verified'): ?>
                                            <span class="badge bg-success"><?= strtoupper(str_replace('_', ' ', $r['status'])); ?></span>
                                        <?php elseif ($r['status'] === 'rejected'): ?>
                                            <span class="badge bg-danger">REJECTED</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><?= strtoupper(str_replace('_', ' ', $r['status'])); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= site_url('reports/detail/' . $r['id']); ?>" class="btn btn-sm btn-outline-primary" title="Buka Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= site_url('reports/export_pdf/' . $r['id']); ?>" class="btn btn-sm btn-outline-danger" title="Unduh PDF" target="_blank">
                                            <i class="bi bi-file-pdf"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/plugins/chartjs/chart.umd.min.js'); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var trendsData = <?= json_encode($trends); ?>;
    
    // 1. Line Chart: Cross-Module Trends
    var ctxLine = document.getElementById('crossTrendsChart');
    if (ctxLine) {
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: trendsData.labels,
                datasets: [
                    {
                        label: 'Respons Formulir',
                        data: trendsData.responses,
                        borderColor: '#5885B5',
                        backgroundColor: 'rgba(88, 133, 181, 0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Pengaduan Layanan',
                        data: trendsData.complaints,
                        borderColor: '#E65100',
                        backgroundColor: 'transparent',
                        tension: 0.3,
                        borderDash: [5, 5]
                    },
                    {
                        label: 'Peserta Ujian',
                        data: trendsData.exams,
                        borderColor: '#344E41',
                        backgroundColor: 'transparent',
                        tension: 0.3
                    },
                    {
                        label: 'Laporan Internal',
                        data: trendsData.reports,
                        borderColor: '#A3B18A',
                        backgroundColor: 'transparent',
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    // 2. Doughnut Chart: Module Share
    var ctxDoughnut = document.getElementById('moduleShareChart');
    if (ctxDoughnut) {
        var summary = <?= json_encode($summary); ?>;
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: ['Form Respons', 'Survei', 'Peserta Kuis', 'Pengaduan', 'Laporan'],
                datasets: [{
                    data: [
                        summary.forms.responses,
                        summary.surveys.responses,
                        summary.quizzes.participants,
                        summary.complaints.total,
                        summary.reports.total
                    ],
                    backgroundColor: ['#5885B5', '#A3B18A', '#344E41', '#E65100', '#90A4AE']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
