<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Detail Transaksi</h4>
            <div class="text-muted small"><?= esc($trx['kode_transaksi'] ?? '') ?></div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/finance/transactions') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            <?php if(!empty($trx['nota_id'])): ?>
                <a href="<?= base_url('admin/finance/receipts/'.$trx['nota_id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-receipt"></i> Nota</a>
            <?php endif; ?>
            <button class="btn btn-sm btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">Informasi Transaksi</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-4 fw-bold text-muted">Tanggal</div>
                        <div class="col-8"><?= date('d/m/Y', strtotime($trx['tanggal_transaksi'] ?? date('Y-m-d'))) ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold text-muted">Jenis</div>
                        <div class="col-8">
                            <span class="badge <?= ($trx['jenis_transaksi'] ?? '') === 'pemasukan' ? 'bg-success' : 'bg-danger' ?>">
                                <?= esc($trx['jenis_transaksi'] ?? '-') ?>
                            </span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold text-muted">Status</div>
                        <div class="col-8">
                            <span class="badge <?= ($trx['status_bayar'] ?? '') === 'lunas' ? 'bg-primary' : 'bg-warning text-dark' ?>">
                                <?= esc($trx['status_bayar'] ?? '-') ?>
                            </span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold text-muted">Keterangan</div>
                        <div class="col-8"><?= esc($trx['deskripsi'] ?? '-') ?></div>
                    </div>
                    <hr>
                    <?php
                        $nominal = ($trx['jenis_transaksi'] ?? '') === 'pemasukan' ? (float) ($trx['jumlah_pemasukan'] ?? 0) : (float) ($trx['jumlah_pengeluaran'] ?? 0);
                    ?>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold text-muted">Nominal</div>
                        <div class="col-8 fw-bold"><?= ($trx['jenis_transaksi'] ?? '') === 'pemasukan' ? '+ ' : '- ' ?>Rp <?= number_format($nominal, 0, ',', '.') ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold text-muted">Saldo Sebelum</div>
                        <div class="col-8">Rp <?= number_format((float) ($trx['saldo_sebelum'] ?? 0), 0, ',', '.') ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold text-muted">Saldo Sesudah</div>
                        <div class="col-8">Rp <?= number_format((float) ($trx['sisa_saldo'] ?? 0), 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">Informasi Anggota</h6>
                </div>
                <div class="card-body">
                    <?php if(empty($trx['anggota_id'])): ?>
                        <div class="text-muted">Transaksi ini tidak terkait anggota.</div>
                    <?php else: ?>
                        <div class="row mb-2">
                            <div class="col-4 fw-bold text-muted">Kode Anggota</div>
                            <div class="col-8"><?= esc($trx['anggota_kode'] ?? '-') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-bold text-muted">Nama</div>
                            <div class="col-8 fw-bold"><?= esc($trx['anggota_nama'] ?? '-') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-bold text-muted">Jabatan</div>
                            <div class="col-8"><?= esc($trx['anggota_jabatan'] ?? '-') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-bold text-muted">Telepon</div>
                            <div class="col-8"><?= esc($trx['anggota_telepon'] ?? '-') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-bold text-muted">Email</div>
                            <div class="col-8"><?= esc($trx['anggota_email'] ?? '-') ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">Informasi Nota</h6>
                </div>
                <div class="card-body">
                    <?php if(!$nota): ?>
                        <div class="text-muted">Nota belum tersedia.</div>
                    <?php else: ?>
                        <div class="row mb-2">
                            <div class="col-4 fw-bold text-muted">Kode Nota</div>
                            <div class="col-8 fw-bold"><?= esc($nota['kode_nota'] ?? '-') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-bold text-muted">Tanggal Nota</div>
                            <?php
                            $tanggalNota = $nota['tanggal_nota'] ?? $nota['created_at'] ?? date('Y-m-d');
                            ?>
                            <div class="col-8"><?= date('d/m/Y', strtotime($tanggalNota)) ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-bold text-muted">Nomor Struk</div>
                            <div class="col-8"><?= esc($nota['nomor_struk'] ?? '-') ?></div>
                        </div>
                        <div class="row">
                            <div class="col-4 fw-bold text-muted">Aksi</div>
                            <div class="col-8">
                                <a href="<?= base_url('admin/finance/receipts/'.$nota['id']) ?>" class="btn btn-sm btn-outline-primary">Lihat</a>
                                <button class="btn btn-sm btn-outline-secondary" onclick="window.open('<?= base_url('admin/finance/receipts/'.$nota['id']) ?>','_blank')">Cetak</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
