<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Audit Trail &amp; Activity Logs</h1>
            <p class="text-muted mb-0">Pemantauan riwayat aktivitas administrator dan riwayat autentikasi pengguna.</p>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4" id="logTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link <?= $active_tab === 'activity' ? 'active fw-bold' : ''; ?>" href="<?= site_url('logs?tab=activity'); ?>">
                <i class="bi bi-journal-text me-1"></i> Aktivitas Administrator
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $active_tab === 'login' ? 'active fw-bold' : ''; ?>" href="<?= site_url('logs?tab=login'); ?>">
                <i class="bi bi-shield-lock me-1"></i> Log Autentikasi Login
            </a>
        </li>
    </ul>

    <?php if ($active_tab === 'activity'): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-activity me-2 text-primary"></i>50 Aktivitas Terakhir</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Pengguna</th>
                                <th>Modul</th>
                                <th>Aktivitas</th>
                                <th>IP &amp; User Agent</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($activity_logs)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada catatan aktivitas.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($activity_logs as $idx => $al): ?>
                                    <tr>
                                        <td class="text-muted"><?= $idx + 1; ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($al['user_full_name'] ?: $al['username'] ?: 'System'); ?></div>
                                            <div class="small text-muted"><?= htmlspecialchars($al['username'] ?: '-'); ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-secondary border"><?= strtoupper($al['module']); ?></span></td>
                                        <td class="small fw-semibold text-dark"><?= htmlspecialchars($al['activity']); ?></td>
                                        <td class="small text-muted">
                                            <div><?= htmlspecialchars($al['ip_address']); ?></div>
                                            <div style="font-size: 0.72rem;"><?= htmlspecialchars(mb_strimwidth($al['user_agent'], 0, 45, '...')); ?></div>
                                        </td>
                                        <td class="small"><?= date('d M Y H:i:s', strtotime($al['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-shield-check me-2 text-success"></i>50 Log Percobaan Login Terakhir</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Identitas (Username/Email)</th>
                                <th>Status</th>
                                <th>Alasan / Keterangan</th>
                                <th>IP Address</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($login_logs)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada catatan log login.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($login_logs as $idx => $ll): ?>
                                    <tr>
                                        <td class="text-muted"><?= $idx + 1; ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($ll['identifier']); ?></td>
                                        <td>
                                            <?php if ($ll['status'] === 'success'): ?>
                                                <span class="badge bg-success">SUCCESS</span>
                                            <?php elseif ($ll['status'] === 'locked'): ?>
                                                <span class="badge bg-danger">LOCKED</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">FAILED</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small text-muted"><?= htmlspecialchars($ll['failure_reason'] ?: '-'); ?></td>
                                        <td class="small font-monospace"><?= htmlspecialchars($ll['ip_address']); ?></td>
                                        <td class="small"><?= date('d M Y H:i:s', strtotime($ll['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
