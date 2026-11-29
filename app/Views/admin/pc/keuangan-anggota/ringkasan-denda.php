<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Ringkasan Denda Anggota</h4>
            <div class="text-muted small">Daftar denda yang belum dibayar per anggota</div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-warning" onclick="syncDenda()">
                <i class="bi bi-arrow-repeat me-1"></i>Sync Data
            </button>
            <a href="<?= site_url('admin/keuangan-anggota/ringkasan-denda/arsip') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-archive me-1"></i>Lihat Arsip
            </a>
            <a href="<?= site_url('admin/keuangan-anggota/export-pdf') ?>" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
            </a>
            <a href="<?= site_url('admin/keuangan-anggota/export-excel') ?>" class="btn btn-sm btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>

<script>
function syncDenda() {
    if (!confirm('Sync data denda dari transaksi keuangan? Ini akan memperbaiki ketidaksesuaian data.')) return;

    fetch('<?= site_url('admin/keuangan-anggota/sync-denda') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(data => {
        alert(data.message);
        if (data.success) location.reload();
    })
    .catch(err => alert('Error: ' + err));
}
</script>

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
                            <th class="text-end">Jml Disetor</th>
                            <th class="text-end">Pemotongan</th>
                            <th class="text-end">Saldo Kredit</th>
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
                            $setor = (int)($a['jumlah_bayar_disetor'] ?? 0);
                            $potong = (int)($a['pemotongan_denda'] ?? ($a['total_denda_sudah_bayar'] ?? 0));
                            $kredit = (int)($a['saldo_kredit'] ?? 0);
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
                            <td class="text-end text-primary fw-semibold"><?= $setor > 0 ? 'Rp ' . number_format($setor, 0, ',', '.') : '-' ?></td>
                            <td class="text-end text-success fw-bold"><?= $potong > 0 ? 'Rp ' . number_format($potong, 0, ',', '.') : '-' ?></td>
                            <td class="text-end text-info fw-semibold"><?= $kredit > 0 ? 'Rp ' . number_format($kredit, 0, ',', '.') : '-' ?></td>
                            <td class="text-end fw-bold <?= $sisa > 0 ? 'text-danger' : 'text-success' ?>">Rp <?= number_format($sisa, 0, ',', '.') ?></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a class="btn btn-outline-info" href="<?= site_url('admin/keuangan-anggota/riwayat?anggota_id=' . (int)$a['id']) ?>" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if ($sisa > 0): ?>
                                    <a class="btn btn-danger" href="<?= site_url('admin/keuangan-anggota/bayar-denda/' . (int)$a['id']) ?>" title="Bayar Denda">
                                        <i class="bi bi-cash"></i>
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-outline-success" disabled title="Lunas">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="2" class="text-end">Total Anggota Aktif</th>
                            <th class="text-end fw-bold">Rp <?= number_format(array_sum(array_column($anggotaList, 'denda_kegiatan_total')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold">Rp <?= number_format(array_sum(array_column($anggotaList, 'denda_rotasi_total')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-primary">Rp <?= number_format(array_sum(array_column($anggotaList, 'total_denda')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-primary">Rp <?= number_format(array_sum(array_column($anggotaList, 'jumlah_bayar_disetor')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-success">Rp <?= number_format(array_sum(array_column($anggotaList, 'pemotongan_denda')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-info">Rp <?= number_format(array_sum(array_column($anggotaList, 'saldo_kredit')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-danger">Rp <?= number_format(array_sum(array_column($anggotaList, 'total_denda_belum_bayar')), 0, ',', '.') ?></th>
                            <th class="text-center"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <?php if (!empty($anggotaArsipList)): ?>
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-warning text-dark">
            <h6 class="mb-0"><i class="bi bi-archive me-2"></i>Anggota Arsip (Belum Bayar)</h6>
        </div>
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
                            <th class="text-end">Jml Disetor</th>
                            <th class="text-end">Pemotongan</th>
                            <th class="text-end">Saldo Kredit</th>
                            <th class="text-end">Sisa</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($anggotaArsipList as $a): ?>
                        <?php
                            $sisa = (int)($a['total_denda_belum_bayar'] ?? 0);
                            $dendaKegiatan = (int)($a['denda_kegiatan_total'] ?? 0);
                            $dendaRotasi = (int)($a['denda_rotasi_total'] ?? 0);
                            $setor = (int)($a['jumlah_bayar_disetor'] ?? 0);
                            $potong = (int)($a['pemotongan_denda'] ?? ($a['total_denda_sudah_bayar'] ?? 0));
                            $kredit = (int)($a['saldo_kredit'] ?? 0);
                        ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= esc($a['nomor_absen'] ?? '-') ?></td>
                            <td>
                                <div class="fw-semibold text-muted"><?= esc($a['nama_lengkap']) ?></div>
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
                            <td class="text-end text-primary fw-semibold"><?= $setor > 0 ? 'Rp ' . number_format($setor, 0, ',', '.') : '-' ?></td>
                            <td class="text-end text-success fw-bold"><?= $potong > 0 ? 'Rp ' . number_format($potong, 0, ',', '.') : '-' ?></td>
                            <td class="text-end text-info fw-semibold"><?= $kredit > 0 ? 'Rp ' . number_format($kredit, 0, ',', '.') : '-' ?></td>
                            <td class="text-end fw-bold <?= $sisa > 0 ? 'text-danger' : 'text-success' ?>">Rp <?= number_format($sisa, 0, ',', '.') ?></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a class="btn btn-outline-info" href="<?= site_url('admin/keuangan-anggota/riwayat?anggota_id=' . (int)$a['id']) ?>" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if ($sisa > 0): ?>
                                    <a class="btn btn-danger" href="<?= site_url('admin/keuangan-anggota/bayar-denda/' . (int)$a['id']) ?>" title="Bayar Denda">
                                        <i class="bi bi-cash"></i>
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-outline-success" disabled title="Lunas">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="2" class="text-end">Total Anggota Arsip</th>
                            <th class="text-end fw-bold">Rp <?= number_format(array_sum(array_column($anggotaArsipList, 'denda_kegiatan_total')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold">Rp <?= number_format(array_sum(array_column($anggotaArsipList, 'denda_rotasi_total')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-primary">Rp <?= number_format(array_sum(array_column($anggotaArsipList, 'total_denda')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-primary">Rp <?= number_format(array_sum(array_column($anggotaArsipList, 'jumlah_bayar_disetor')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-success">Rp <?= number_format(array_sum(array_column($anggotaArsipList, 'pemotongan_denda')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-info">Rp <?= number_format(array_sum(array_column($anggotaArsipList, 'saldo_kredit')), 0, ',', '.') ?></th>
                            <th class="text-end fw-bold text-danger">Rp <?= number_format(array_sum(array_column($anggotaArsipList, 'total_denda_belum_bayar')), 0, ',', '.') ?></th>
                            <th class="text-center"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
