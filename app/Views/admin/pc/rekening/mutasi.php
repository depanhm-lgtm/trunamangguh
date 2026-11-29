<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div>
        <h2 class="page-title">Mutasi Rekening</h2>
        <p class="page-subtitle">Riwayat mutasi rekening anggota</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title">Daftar Mutasi</h5>
    </div>
    <div class="card-body">
        <?php if (empty($mutasiList)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Belum ada data mutasi rekening.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mutasiList as $item): ?>
                        <?php foreach ($item['mutasi'] as $m): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                            <td><?= esc($item['anggota']['nama_lengkap']) ?></td>
                            <td><?= esc($m['jenis']) ?></td>
                            <td>Rp <?= number_format($m['jumlah'] ?? 0, 0, ',', '.') ?></td>
                            <td><?= esc($m['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
