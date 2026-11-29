<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Detail Denda Kehadiran</h4>
            <div class="text-muted small"><?= esc($anggota['nama_lengkap'] ?? '-') ?> • <?= esc($anggota['kode_anggota'] ?? '-') ?></div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('admin/fines/detail-all/' . $anggota['id']) ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-grid me-1"></i>Semua Denda
            </a>
            <a href="<?= site_url('admin/fines') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-calendar-event me-2"></i>Riwayat Denda Kehadiran</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Kegiatan</th>
                            <th>Nama Kegiatan</th>
                            <th>Jenis</th>
                            <th>Status Kehadiran</th>
                            <th>Status Pembayaran</th>
                            <th class="text-end">Denda</th>
                            <th class="text-end">Sudah Bayar</th>
                            <th class="text-end">Sisa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($items)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-check-circle fs-1 d-block mb-2 text-success"></i>
                                Tidak ada denda kehadiran.
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php $total = 0; $totalPaid = 0; $totalSisa = 0; foreach($items as $i => $item): ?>
                            <?php
                                $sisa = (int)($item['sisa'] ?? 0);
                                $total += (int)$item['jumlah_denda'];
                                $totalPaid += (int)($item['jumlah_dibayar'] ?? 0);
                                $totalSisa += $sisa;
                                $statusClass = match($item['status_pembayaran'] ?? 'belum_bayar') {
                                    'lunas' => 'badge-success',
                                    'sebagian' => 'badge-warning',
                                    default => 'badge-danger',
                                };
                                $statusText = match($item['status_pembayaran'] ?? 'belum_bayar') {
                                    'lunas' => 'Lunas',
                                    'sebagian' => 'Sebagian',
                                    default => 'Belum Bayar',
                                };
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($item['tanggal_kegiatan'])) ?></td>
                                <td><?= esc($item['nama_kegiatan']) ?></td>
                                <td><?= esc($item['jenis_kegiatan'] ?? '-') ?></td>
                                <td><?= esc($item['status_kehadiran'] ?? '-') ?></td>
                                <td><span class="badge <?= $statusClass ?>"><?= $statusText ?></span></td>
                                <td class="text-end fw-bold">Rp <?= number_format((int)$item['jumlah_denda'], 0, ',', '.') ?></td>
                                <td class="text-end text-success">Rp <?= number_format((int)($item['jumlah_dibayar'] ?? 0), 0, ',', '.') ?></td>
                                <td class="text-end text-danger fw-bold">Rp <?= number_format($sisa, 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if(!empty($items)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="6" class="fw-bold text-end">Total</td>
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
</div>
<?= $this->endSection() ?>
