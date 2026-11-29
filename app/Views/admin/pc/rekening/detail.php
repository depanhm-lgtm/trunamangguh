<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Detail Rekening</h1>
        <p class="page-subtitle"><?= esc($anggota['nama_lengkap']) ?> &mdash; <?= esc($anggota['nomor_telepon'] ?? '-') ?></p>
    </div>
    <div class="header-actions">
        <a href="<?= base_url('admin/rekening') ?>" class="btn btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<?php foreach ($rekenings as $rek): ?>
<div class="card mb-4">
    <div class="card-header">
        <div>
            <h4 class="card-title"><?= esc($rek['nomor_rekening']) ?></h4>
            <span class="badge badge-info"><?= ucfirst($rek['jenis_rekening']) ?></span>
            <span class="badge <?= $rek['status'] === 'aktif' ? 'badge-success' : 'badge-neutral' ?>"><?= ucfirst($rek['status']) ?></span>
        </div>
        <div class="btn-group">
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSetor<?= $rek['id'] ?>">
                <i class="bi bi-arrow-down-circle"></i> Setor
            </button>
            <button class="btn btn-outline btn-sm" data-bs-toggle="modal" data-bs-target="#modalTarik<?= $rek['id'] ?>">
                <i class="bi bi-arrow-up-circle"></i> Tarik
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="grid grid-cols-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-wallet2"></i></div>
                <div class="stat-content">
                    <div class="stat-value">Rp <?= number_format($rek['saldo'], 2, ',', '.') ?></div>
                    <div class="stat-label">Saldo Saat Ini</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-calendar"></i></div>
                <div class="stat-content">
                    <div class="stat-value"><?= date('d/m/Y', strtotime($rek['tanggal_buka'])) ?></div>
                    <div class="stat-label">Tanggal Buka</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber"><i class="bi bi-clock-history"></i></div>
                <div class="stat-content">
                    <div class="stat-value"><?= count($mutasiData[$rek['id']] ?? []) ?></div>
                    <div class="stat-label">Total Mutasi</div>
                </div>
            </div>
        </div>

        <h5 class="mb-3">Riwayat Mutasi</h5>
        <div class="table-container">
            <table class="data-table compact">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th class="cell-number">Jumlah</th>
                        <th class="cell-number">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($mutasiData[$rek['id']])): ?>
                        <?php foreach ($mutasiData[$rek['id']] as $m): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($m['tanggal_transaksi'])) ?></td>
                            <td>
                                <?php
                                $badgeClass = match($m['jenis_transaksi']) {
                                    'pemasukan' => 'badge-success',
                                    'pengeluaran', 'denda_bayar' => 'badge-danger',
                                    'pinjaman', 'cicilan' => 'badge-info',
                                    default => 'badge-neutral'
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= ucfirst(str_replace('_', ' ', $m['jenis_transaksi'])) ?></span>
                            </td>
                            <td><?= esc($m['keterangan'] ?? '-') ?></td>
                            <td class="amount <?= in_array($m['jenis_transaksi'], ['pemasukan']) ? 'amount-positive' : 'amount-negative' ?>">
                                <?= in_array($m['jenis_transaksi'], ['pemasukan']) ? '+' : '-' ?> Rp <?= number_format($m['jumlah'], 2, ',', '.') ?>
                            </td>
                            <td class="amount">Rp <?= number_format($m['saldo_sesudah'], 2, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="table-empty">
                                <div class="table-empty-icon"><i class="bi bi-inbox"></i></div>
                                <p>Belum ada mutasi</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Setor -->
<div class="modal fade" id="modalSetor<?= $rek['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setor Saldo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/rekening/setor') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="rekening_id" value="<?= $rek['id'] ?>">
                <div class="modal-body">
                    <div class="alert alert-info">
                        No. Rek: <?= esc($rek['nomor_rekening']) ?><br>
                        Saldo: Rp <?= number_format($rek['saldo'], 2, ',', '.') ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah Setor</label>
                        <input type="number" name="jumlah" class="form-input" min="1" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-input" value="Setor tunai">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Setor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tarik -->
<div class="modal fade" id="modalTarik<?= $rek['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tarik Saldo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/rekening/tarik') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="rekening_id" value="<?= $rek['id'] ?>">
                <div class="modal-body">
                    <div class="alert alert-info">
                        No. Rek: <?= esc($rek['nomor_rekening']) ?><br>
                        Saldo: Rp <?= number_format($rek['saldo'], 2, ',', '.') ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah Tarik</label>
                        <input type="number" name="jumlah" class="form-input" min="1" step="0.01" max="<?= $rek['saldo'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-input" value="Tarik tunai">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tarik</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?= $this->endSection() ?>
