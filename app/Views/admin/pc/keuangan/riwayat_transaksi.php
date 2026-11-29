<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/finance') ?>" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            <a href="<?= base_url('admin/finance/receipts') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt"></i> Riwayat Nota</a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form class="row g-3 align-items-end" method="get">
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Dari</label>
                    <input type="date" class="form-control" name="from" value="<?= esc($filters['from'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Sampai</label>
                    <input type="date" class="form-control" name="to" value="<?= esc($filters['to'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Jenis</label>
                    <select class="form-select" name="jenis">
                        <option value="">Semua</option>
                        <option value="pemasukan" <?= ($filters['jenis'] ?? '') === 'pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
                        <option value="pengeluaran" <?= ($filters['jenis'] ?? '') === 'pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Status</label>
                    <select class="form-select" name="status">
                        <option value="">Semua</option>
                        <option value="lunas" <?= ($filters['status'] ?? '') === 'lunas' ? 'selected' : '' ?>>Lunas</option>
                        <option value="belum_lunas" <?= ($filters['status'] ?? '') === 'belum_lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Pencarian</label>
                    <input type="text" class="form-control" name="q" placeholder="Kode, anggota, deskripsi..." value="<?= esc($filters['q'] ?? '') ?>">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Riwayat Transaksi</h6>
            <button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th>Kode Transaksi</th>
                            <th>Anggota</th>
                            <th>Dana</th>
                            <th>Jenis</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-end">Saldo Sebelum</th>
                            <th class="text-end">Saldo Sesudah</th>
                            <th>Status</th>
                            <th>Nota</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($transactions)): ?>
                            <tr><td colspan="11" class="text-center py-5 text-muted">Tidak ada data.</td></tr>
                        <?php else: ?>
                            <?php foreach($transactions as $t): ?>
                            <?php
                                $nominal = ($t['jenis_transaksi'] ?? '') === 'pemasukan' ? (float) ($t['jumlah_pemasukan'] ?? 0) : (float) ($t['jumlah_pengeluaran'] ?? 0);
                                $badge = ($t['jenis_transaksi'] ?? '') === 'pemasukan' ? 'bg-success' : 'bg-danger';
                            ?>
                            <tr>
                                <td class="ps-3"><?= date('d/m/Y', strtotime($t['tanggal_transaksi'] ?? date('Y-m-d'))) ?></td>
                                <td class="fw-bold"><?= esc($t['kode_transaksi'] ?? '-') ?></td>
                                <td>
                                    <?php if(!empty($t['anggota_id'])): ?>
                                        <div class="fw-medium"><?= esc($t['anggota_nama'] ?? '-') ?></div>
                                        <div class="small text-muted"><?= esc($t['anggota_kode'] ?? '') ?></div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $dk = (string) ($t['dana_kas'] ?? 'pendapatan');
                                        $b = $dk === 'denda' ? 'bg-warning text-dark' : ($dk === 'sumbangan' ? 'bg-info text-white' : 'bg-success text-white');
                                    ?>
                                    <span class="badge <?= $b ?>"><?= esc($dk) ?></span>
                                </td>
                                <td><span class="badge <?= $badge ?>"><?= esc($t['jenis_transaksi'] ?? '-') ?></span></td>
                                <td class="text-end fw-bold <?= ($t['jenis_transaksi'] ?? '') === 'pemasukan' ? 'text-success' : 'text-danger' ?>">
                                    <?= ($t['jenis_transaksi'] ?? '') === 'pemasukan' ? '+' : '-' ?> Rp <?= number_format($nominal, 0, ',', '.') ?>
                                </td>
                                <td class="text-end">Rp <?= number_format((float) ($t['saldo_sebelum'] ?? 0), 0, ',', '.') ?></td>
                                <td class="text-end">Rp <?= number_format((float) ($t['sisa_saldo'] ?? 0), 0, ',', '.') ?></td>
                                <td>
                                    <span class="badge <?= ($t['status_bayar'] ?? '') === 'lunas' ? 'bg-primary' : 'bg-warning text-dark' ?>">
                                        <?= esc($t['status_bayar'] ?? '-') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if(!empty($t['nota_id'])): ?>
                                        <a class="btn btn-sm btn-outline-primary" href="<?= base_url('admin/finance/receipts/'.$t['nota_id']) ?>">Lihat</a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('admin/finance/transactions/'.$t['id']) ?>"><i class="bi bi-eye"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <?= $pager->links('transaksi') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
