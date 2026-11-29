<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= base_url('admin/finance') ?>" class="btn btn-sm btn-secondary shadow-sm"><i class="bi bi-arrow-left fa-sm text-white-50"></i> Kembali</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Riwayat Nota</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>Kode Nota</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($receipts as $r): ?>
                        <tr>
                            <td class="fw-bold text-primary">
                                <a href="<?= base_url('admin/finance/receipts/'.$r['id']) ?>" class="text-decoration-none">
                                    <?= esc($r['kode_nota']) ?>
                                </a>
                            </td>
                            <td><?= date('d/m/Y', strtotime($r['tanggal_nota'] ?? $r['created_at'])) ?></td>
                            <td>
                                <?php 
                                    $jenis = $r['jenis_nota'] ?? 'umum';
                                    $badge = 'bg-secondary';
                                    if($jenis == 'pemasukan') $badge = 'bg-success';
                                    elseif($jenis == 'pengeluaran') $badge = 'bg-danger';
                                    elseif($jenis == 'pinjaman') $badge = 'bg-warning text-dark';
                                ?>
                                <span class="badge <?= $badge ?>"><?= ucfirst($jenis) ?></span>
                            </td>
                            <td><?= esc($r['keterangan'] ?? '-') ?></td>
                            <td class="text-end fw-bold">Rp <?= number_format($r['total_nominal'] ?? 0, 0, ',', '.') ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/finance/receipts/'.$r['id']) ?>" class="btn btn-sm btn-info text-white" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button class="btn btn-sm btn-secondary" onclick="window.open('<?= base_url('admin/finance/receipts/'.$r['id']) ?>', '_blank')" title="Cetak">
                                    <i class="bi bi-printer"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($receipts)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat nota.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
