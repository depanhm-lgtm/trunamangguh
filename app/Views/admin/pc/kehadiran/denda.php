<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Kehadiran</h4>
            <div class="text-muted small">Denda Keseluruhan (Belum Bayar)</div>
        </div>
        <a href="<?= site_url('admin/summary') ?>" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-cash-coin me-1"></i>Buka Pembayaran Denda
        </a>
    </div>

    <ul class="nav nav-pills mb-4">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/attendance') ?>">Input Kehadiran</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/attendance/notes') ?>">Catatan Kehadiran</a></li>
        <li class="nav-item"><a class="nav-link active" href="<?= site_url('admin/attendance/fines') ?>">Denda Keseluruhan</a></li>
    </ul>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="p-3 border rounded bg-light">
                <div class="small text-muted">Total Denda</div>
                <div class="fw-bold text-danger">Rp <?= number_format((int)($grandTotal ?? 0), 0, ',', '.') ?></div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if (empty($rows)): ?>
                <div class="text-center text-muted py-5">Tidak ada denda belum bayar.</div>
            <?php else: ?>
                <div class="table-responsive table-responsive-custom">
                    <table class="table table-modern w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">No Absen</th>
                                <th>Anggota</th>
                                <th class="text-end">Denda Kegiatan</th>
                                <th class="text-end">Denda Rotasi</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($rows as $r): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= esc($r['member']['nomor_absen'] ?? '-') ?></td>
                                    <td>
                                        <div class="fw-bold"><?= esc($r['member']['nama_lengkap'] ?? '-') ?></div>
                                        <div class="small text-muted"><?= esc($r['member']['kode_anggota'] ?? '-') ?></div>
                                    </td>
                                    <td class="text-end">Rp <?= number_format((int)($r['kegiatan'] ?? 0), 0, ',', '.') ?></td>
                                    <td class="text-end">Rp <?= number_format((int)($r['rotasi'] ?? 0), 0, ',', '.') ?></td>
                                    <td class="text-end fw-bold text-danger">Rp <?= number_format((int)($r['total'] ?? 0), 0, ',', '.') ?></td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a class="btn btn-outline-info" href="<?= site_url('admin/fines/detail-all/' . (int)($r['member']['id'] ?? 0)) ?>" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a class="btn btn-primary" href="<?= site_url('admin/fines/pay/' . (int)($r['member']['id'] ?? 0)) ?>" title="Bayar">
                                                <i class="bi bi-cash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

