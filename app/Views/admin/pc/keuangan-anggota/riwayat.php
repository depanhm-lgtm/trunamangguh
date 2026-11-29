<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<?php
$selectedMemberId = (int) ($_GET['anggota_id'] ?? 0);
$selectedMember = null;
foreach ($anggotaList as $a) {
    if ((int) $a['id'] === $selectedMemberId) {
        $selectedMember = $a;
        break;
    }
}
?>

<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Riwayat Keuangan Anggota</h4>
            <div class="text-muted small">Riwayat transaksi, denda, dan pembayaran</div>
        </div>
        <a href="<?= site_url('admin/keuangan-anggota') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Pilih Anggota</label>
                    <select name="anggota_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach ($anggotaList as $a): ?>
                        <option value="<?= $a['id'] ?>" <?= ((int)($a['id']) === $selectedMemberId) ? 'selected' : '' ?>><?= esc($a['nama_lengkap']) ?> (<?= esc($a['kode_anggota'] ?? '') ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($selectedMember): ?>
    <!-- Member Info Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-person-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5"><?= esc($selectedMember['nama_lengkap']) ?></div>
                        <div class="text-muted small"><?= esc($selectedMember['kode_anggota'] ?? '-') ?> &bull; No. Absen <?= esc($selectedMember['nomor_absen'] ?? '-') ?> &bull; <?= esc($selectedMember['nomor_telepon'] ?? '-') ?></div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url('admin/keuangan-anggota/bayar-denda/' . $selectedMemberId) ?>" class="btn btn-danger">
                        <i class="bi bi-cash me-1"></i>Bayar Denda
                    </a>
                    <a href="<?= site_url('admin/keuangan-anggota/bayar-pinjaman/' . $selectedMemberId) ?>" class="btn btn-warning">
                        <i class="bi bi-wallet2 me-1"></i>Bayar Pinjaman
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($selectedMember && empty($riwayat) && empty($riwayat_rotasi) && empty($riwayat_kegiatan) && empty($riwayat_pembayaran)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i><strong><?= esc($selectedMember['nama_lengkap']) ?></strong> belum memiliki riwayat transaksi, denda, atau pembayaran.
    </div>
    <?php endif; ?>

    <?php if (!empty($riwayat)): ?>
    <h5 class="fw-bold mt-4 mb-3"><i class="bi bi-receipt me-2 text-primary"></i>Transaksi Keuangan</h5>
    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Dana Kas</th>
                            <th class="text-end">Nominal</th>
                            <th>Keterangan</th>
                            <th>Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat as $r):
                            $isPemasukan = ($r['jenis_transaksi'] ?? '') === 'pemasukan';
                            $nominal = $isPemasukan ? (float)($r['jumlah_pemasukan'] ?? 0) : (float)($r['jumlah_pengeluaran'] ?? 0);
                            $colorClass = $isPemasukan ? 'text-success' : 'text-danger';
                            $sign = $isPemasukan ? '+' : '-';
                        ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($r['tanggal_transaksi'])) ?></td>
                            <td><span class="badge <?= $isPemasukan ? 'bg-success' : 'bg-danger' ?>"><?= esc($r['jenis_transaksi']) ?></span></td>
                            <td><?= esc($r['dana_kas'] ?? '-') ?></td>
                            <td class="text-end fw-bold <?= $colorClass ?>"><?= $sign ?> Rp <?= number_format($nominal, 0, ',', '.') ?></td>
                            <td><?= esc($r['deskripsi'] ?? '-') ?></td>
                            <td>
                                <?php if (!empty($r['nota_id'])): ?>
                                    <a href="<?= site_url('admin/finance/receipts/' . (int)$r['nota_id']) ?>" class="btn btn-sm btn-outline-primary">Lihat</a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($riwayat_kegiatan)): ?>
    <h5 class="fw-bold mt-4 mb-3"><i class="bi bi-calendar-event me-2 text-warning"></i>Denda Kehadiran Kegiatan</h5>
    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Kegiatan</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th class="text-end">Denda</th>
                            <th class="text-end">Dibayar</th>
                            <th class="text-end">Sisa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat_kegiatan as $k): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($k['tanggal_kegiatan'])) ?></td>
                            <td><?= esc($k['nama_kegiatan'] ?? '-') ?></td>
                            <td><?= esc($k['jenis_kegiatan'] ?? '-') ?></td>
                            <td>
                                <?php if (($k['status_pembayaran'] ?? '') === 'lunas'): ?>
                                    <span class="badge bg-success">Lunas</span>
                                <?php elseif (($k['status_pembayaran'] ?? '') === 'belum_bayar'): ?>
                                    <span class="badge bg-warning text-dark">Belum Bayar</span>
                                <?php else: ?>
                                    <span class="badge bg-info"><?= esc($k['status_pembayaran']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">Rp <?= number_format((int)($k['jumlah_denda'] ?? 0), 0, ',', '.') ?></td>
                            <td class="text-end text-success">Rp <?= number_format((int)($k['jumlah_dibayar'] ?? 0), 0, ',', '.') ?></td>
                            <td class="text-end fw-bold">Rp <?= number_format((int)($k['sisa'] ?? 0), 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($riwayat_rotasi)): ?>
    <h5 class="fw-bold mt-4 mb-3"><i class="bi bi-arrow-repeat me-2 text-info"></i>Denda Rotasi</h5>
    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal Rotasi</th>
                            <th>Jenis Rotasi</th>
                            <th>Status</th>
                            <th class="text-end">Denda</th>
                            <th class="text-end">Dibayar</th>
                            <th class="text-end">Sisa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat_rotasi as $r): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($r['tanggal_rotasi'])) ?></td>
                            <td><?= ucwords(str_replace('-', ' ', esc($r['jenis_rotasi_kode'] ?? '-'))) ?></td>
                            <td>
                                <?php if (($r['status_pembayaran'] ?? '') === 'lunas'): ?>
                                    <span class="badge bg-success">Lunas</span>
                                <?php elseif (($r['status_pembayaran'] ?? '') === 'belum_bayar'): ?>
                                    <span class="badge bg-warning text-dark">Belum Bayar</span>
                                <?php else: ?>
                                    <span class="badge bg-info"><?= esc($r['status_pembayaran']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">Rp <?= number_format((int)($r['jumlah_denda'] ?? 0), 0, ',', '.') ?></td>
                            <td class="text-end text-success">Rp <?= number_format((int)($r['jumlah_dibayar'] ?? 0), 0, ',', '.') ?></td>
                            <td class="text-end fw-bold">Rp <?= number_format((int)($r['sisa'] ?? 0), 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($riwayat_pembayaran)): ?>
    <h5 class="fw-bold mt-4 mb-3"><i class="bi bi-check2-circle me-2 text-success"></i>Riwayat Pembayaran Denda</h5>
    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode Transaksi</th>
                            <th class="text-end">Nominal</th>
                            <th>Keterangan</th>
                            <th>Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat_pembayaran as $p):
                            $nominal = (float)($p['jumlah_pemasukan'] ?? 0);
                        ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($p['tanggal_transaksi'])) ?></td>
                            <td class="fw-bold"><?= esc($p['kode_transaksi'] ?? '-') ?></td>
                            <td class="text-end fw-bold text-success">+ Rp <?= number_format($nominal, 0, ',', '.') ?></td>
                            <td><?= esc($p['deskripsi'] ?? '-') ?></td>
                            <td>
                                <?php if (!empty($p['nota_id'])): ?>
                                    <a href="<?= site_url('admin/finance/receipts/' . (int)$p['nota_id']) ?>" class="btn btn-sm btn-outline-primary">Lihat</a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
