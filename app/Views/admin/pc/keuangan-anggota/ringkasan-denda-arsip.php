<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Ringkasan Denda Anggota Arsip</h4>
            <div class="text-muted small">Daftar denda anggota yang sudah tidak aktif</div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('admin/keuangan-anggota/ringkasan-denda') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Lihat Anggota Aktif
            </a>
            <a href="<?= site_url('admin/keuangan-anggota/export-pdf/arsip') ?>" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
            </a>
            <a href="<?= site_url('admin/keuangan-anggota/export-excel/arsip') ?>" class="btn btn-sm btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No Absen</th>
                            <th>Nama</th>
                            <th class="text-end">Denda Kegiatan</th>
                            <th class="text-end">Denda Rotasi</th>
                            <th class="text-end">Total Denda</th>
                            <th class="text-end">Sudah Bayar</th>
                            <th class="text-end">Sisa</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($anggotaList as $a): ?>
                        <?php
                            $sisa = (int)($a['total_denda_belum_bayar'] ?? 0);
                            $dendaKegiatan = (int)($a['denda_kegiatan_total'] ?? 0);
                            $dendaRotasi = (int)($a['denda_rotasi_total'] ?? 0);
                        ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= esc($a['nomor_absen'] ?? '-') ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($a['nama_lengkap']) ?></div>
                                <div class="small text-muted"><?= esc($a['kode_anggota'] ?? '-') ?></div>
                            </td>
                            <td class="text-end">
                                <?php if ($dendaKegiatan > 0): ?>
                                <span class="text-warning">Rp <?= number_format($dendaKegiatan, 0, ',', '.') ?></span>
                                <?php else: ?>
                                <span class="text-muted">Rp 0</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ($dendaRotasi > 0): ?>
                                <span class="text-info">Rp <?= number_format($dendaRotasi, 0, ',', '.') ?></span>
                                <?php else: ?>
                                <span class="text-muted">Rp 0</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end fw-bold">Rp <?= number_format((int)($a['total_denda'] ?? 0), 0, ',', '.') ?></td>
                            <td class="text-end text-success">Rp <?= number_format((int)($a['total_denda_sudah_bayar'] ?? 0), 0, ',', '.') ?></td>
                            <td class="text-end fw-bold <?= $sisa > 0 ? 'text-danger' : 'text-success' ?>">Rp <?= number_format($sisa, 0, ',', '.') ?></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a class="btn btn-outline-info" href="<?= site_url('admin/keuangan-anggota/riwayat?anggota_id=' . (int)$a['id']) ?>" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
