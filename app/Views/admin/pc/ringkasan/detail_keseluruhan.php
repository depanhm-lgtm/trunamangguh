<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Detail Denda Keseluruhan</h4>
            <div class="text-muted small"><?= esc($anggota['nama_lengkap'] ?? '-') ?> • <?= esc($anggota['kode_anggota'] ?? '-') ?></div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('admin/keuangan-anggota/ringkasan-denda') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="small opacity-75">Total Denda</div>
                    <div class="fs-4 fw-bold">
                        Rp <?= number_format(array_sum(array_column($rincian, 'amount')), 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="small opacity-75">Sudah Dibayar</div>
                    <div class="fs-4 fw-bold">
                        Rp <?= number_format(array_sum(array_column($rincian, 'paid')), 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <div class="small opacity-75">Sisa Tunggakan</div>
                    <div class="fs-4 fw-bold">
                        Rp <?= number_format(array_sum(array_column($rincian, 'sisa')), 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2"></i>Rincian Semua Denda</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Sudah Bayar</th>
                            <th class="text-end">Sisa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($rincian)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-check-circle fs-1 d-block mb-2 text-success"></i>
                                Tidak ada tunggakan denda.
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php $total = 0; $totalPaid = 0; $totalSisa = 0; foreach($rincian as $i => $d): ?>
                            <?php
                                $sisa = (int) $d['sisa'];
                                $total += $d['amount'];
                                $totalPaid += $d['paid'];
                                $totalSisa += $sisa;
                                $isPaid = $sisa <= 0;
                            ?>
                            <tr class="<?= $isPaid ? 'table-success' : '' ?>">
                                <td><?= $i + 1 ?></td>
                                <td><?= date('d/m/Y', strtotime($d['date'])) ?></td>
                                <td>
                                    <?php if($d['type'] == 'rotasi'): ?>
                                        <span class="badge bg-info"><?= esc($d['type_label']) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark"><?= esc($d['type_label']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($d['description']) ?>
                                    <div class="small text-muted"><?= esc($d['subtype']) ?></div>
                                </td>
                                <td>
                                    <?php if($isPaid): ?>
                                        <span class="badge bg-success">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Belum Lunas</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end fw-bold">Rp <?= number_format($d['amount'], 0, ',', '.') ?></td>
                                <td class="text-end text-success">Rp <?= number_format($d['paid'], 0, ',', '.') ?></td>
                                <td class="text-end text-danger fw-bold">Rp <?= number_format($sisa, 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if(!empty($rincian)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="fw-bold text-end">Total</td>
                            <td class="text-end fw-bold">Rp <?= number_format($total, 0, ',', '.') ?></td>
                            <td class="text-end text-success fw-bold">Rp <?= number_format($totalPaid, 0, ',', '.') ?></td>
                            <td class="text-end text-danger fw-bold">Rp <?= number_format($totalSisa, 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3 text-center">
        <?php $sisaTotal = array_sum(array_column($rincian, 'sisa')); ?>
        <?php if($sisaTotal > 0): ?>
        <a href="<?= site_url('admin/keuangan-anggota') ?>" class="btn btn-success">
            <i class="bi bi-cash me-2"></i>Bayar Denda Sekarang
        </a>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
