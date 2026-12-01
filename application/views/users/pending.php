<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url('users'); ?>">Pengguna &amp; Role</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Persetujuan Pendaftaran</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800"><i class="bi bi-person-check me-1"></i>Persetujuan Pendaftaran Pengguna</h1>
            <p class="text-muted mb-0">Akun pendaftaran publik (<code>is_active=0</code>) menunggu persetujuan administrator sebelum dapat masuk.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning text-dark fs-6"><?= (int) $total_pending ?> Menunggu</span>
            <a href="<?= site_url('users'); ?>" class="btn btn-secondary"><i class="bi bi-people me-1"></i> Kembali ke Daftar Pengguna</a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if (!empty($pending)): ?>
                <?php $this->load->view('partials/batch_bar', array(
                    'batch_group' => 'users_pending',
                    'batch_action_url' => site_url('users/batch'),
                    'batch_options' => array(
                        array('value' => 'approve', 'label' => 'Setujui Semua Terpilih'),
                        array('value' => 'reject', 'label' => 'Tolak & Hapus', 'danger' => true),
                    ),
                )); ?>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:38px;" class="text-center"><input type="checkbox" class="form-check-input" data-btk-batch-all="users_pending" title="Pilih semua"></th>
                            <th>Pengguna</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Daftar Pada</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pending)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-check fs-1 d-block mb-2"></i>
                                    Tidak ada pendaftaran yang menunggu persetujuan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pending as $u): ?>
                            <tr>
                                <td class="text-center"><input type="checkbox" class="form-check-input" value="<?= (int) $u->id; ?>" data-btk-batch-item="users_pending"></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($u->name); ?></td>
                                <td><code><?= htmlspecialchars($u->username); ?></code></td>
                                <td class="small"><?= htmlspecialchars($u->email); ?></td>
                                <td class="small text-muted"><?= $u->created_at ? date('d M Y H:i', strtotime($u->created_at)) : '-'; ?></td>
                                <td class="text-center"><span class="badge bg-warning text-dark">Menunggu Persetujuan</span></td>
                                <td class="text-center">
                                    <a href="<?= site_url('users/approve/' . (int) $u->id); ?>" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-circle me-1"></i>Setujui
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
