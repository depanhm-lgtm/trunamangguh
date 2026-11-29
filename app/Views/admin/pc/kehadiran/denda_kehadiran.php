<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1"><?= esc($title) ?></h2>
            <p class="text-muted mb-0">Daftar denda kehadiran anggota yang belum dibayar</p>
        </div>
        <div>
            <a href="<?= base_url('admin/attendance') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <?php if (empty($rows)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-check-circle text-success fs-1 mb-3"></i>
                    <h5 class="text-muted">Tidak ada denda kehadiran yang belum dibayar</h5>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">No Absen</th>
                                <th>Nama Anggota</th>
                                <th>Jabatan</th>
                                <th>Total Denda</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= esc($row['member']['nomor_absen'] ?? '-') ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($row['member']['nama_lengkap']) ?></div>
                                    <div class="text-muted small"><?= esc($row['member']['kode_anggota'] ?? '-') ?></div>
                                </td>
                                <td><?= esc($row['member']['jabatan']) ?></td>
                                <td>
                                    <span class="badge bg-danger">Rp <?= number_format($row['total'], 0, ',', '.') ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">Belum Bayar</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a class="btn btn-outline-info" href="<?= site_url('admin/fines/detail-attendance/' . $row['member']['id']) ?>" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a class="btn btn-primary" href="<?= site_url('admin/fines/pay/' . $row['member']['id']) ?>" title="Bayar">
                                            <i class="bi bi-cash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="fw-bold">Total Keseluruhan</td>
                                <td colspan="3">
                                <span class="badge bg-danger fs-6">Rp <?= number_format($grandTotal, 0, ',', '.') ?></span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
