<?= $this->extend('admin/pc/layouts/layout') ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center justify-content-between mb-4 fade-in">
    <div>
        <h4 class="mb-1 fw-bold">Detail Anggota</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item text-muted">Admin</li>
                <li class="breadcrumb-item text-muted"><a href="<?= base_url('admin/members') ?>" class="text-muted">Anggota</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-secondary btn-sm" href="<?= base_url('admin/members') ?>">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <a class="btn btn-primary btn-sm" href="<?= base_url('admin/members/'.$anggota['id'].'/edit') ?>">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <?php if ($anggota['status_aktif'] == 1 && $anggota['status_pending'] == 0): ?>
        <button class="btn btn-warning btn-sm" onclick="showResignModal(<?= $anggota['id'] ?>, '<?= esc($anggota['nama_lengkap']) ?>')">
            <i class="bi bi-archive me-1"></i> Arsipkan
        </button>
        <?php endif; ?>
        <form method="post" action="<?= base_url('admin/members/'.$anggota['id'].'/delete') ?>" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        </form>
    </div>
</div>

<!-- Informasi Dasar -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 fade-in">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <h6 class="text-muted small mb-2">Informasi Pribadi</h6>
            <h5 class="fw-bold mb-1"><?= esc($anggota['nama_lengkap']) ?></h5>
            <div class="text-muted small mb-3"><?= esc($anggota['kode_anggota']) ?></div>
            <div class="mb-2">
                <span class="badge badge-primary"><?= esc($anggota['jabatan']) ?></span>
            </div>
            <div class="mb-2">
                <?php
                $statusBadge = 'badge-success';
                $statusText = 'Aktif';
                if ($anggota['status_aktif'] == 0) {
                    $statusBadge = 'badge-secondary';
                    $statusText = 'Non-Aktif';
                } elseif ($anggota['status_pending'] == 1) {
                    $statusBadge = 'badge-warning';
                    $statusText = 'Pending';
                }
                ?>
                <span class="badge <?= $statusBadge ?>"><?= $statusText ?></span>
            </div>
            <div class="small text-muted mt-3">
                <div><i class="bi bi-telephone me-2"></i><?= esc($anggota['nomor_telepon'] ?? '-') ?></div>
                <?php if (!empty($anggota['surel'])): ?>
                <div><i class="bi bi-envelope me-2"></i><?= esc($anggota['surel']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <h6 class="text-muted small mb-2">Dashboard Kehadiran</h6>
            <div class="row">
                <div class="col-6">
                    <div class="text-center">
                        <div class="h3 fw-bold text-primary mb-0"><?= $total_kehadiran_kegiatan ?></div>
                        <div class="small text-muted">Kehadiran Kegiatan</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-center">
                        <div class="h3 fw-bold text-success mb-0"><?= $total_kehadiran_rotasi ?></div>
                        <div class="small text-muted">Kehadiran Rotasi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Kegiatan -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-light">
            <h6 class="fw-bold mb-0">Detail Kegiatan</h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info small">
                <i class="bi bi-info-circle me-2"></i>
                Menampilkan riwayat kegiatan yang diikuti anggota.
            </div>
            <div class="text-center py-4 text-muted">
                <i class="bi bi-calendar-event fs-1 text-secondary mb-2 d-block"></i>
                <small>Data kegiatan akan ditampilkan di sini</small>
            </div>
        </div>
    </div>

    <!-- Detail Kehadiran Rotasi -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-light">
            <h6 class="fw-bold mb-0">Detail Kehadiran Rotasi</h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info small">
                <i class="bi bi-info-circle me-2"></i>
                Menampilkan riwayat rotasi dan kehadiran anggota.
            </div>
            <div class="text-center py-4 text-muted">
                <i class="bi bi-arrow-repeat fs-1 text-secondary mb-2 d-block"></i>
                <small>Data rotasi akan ditampilkan di sini</small>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <h6 class="text-muted small mb-2">Keuangan</h6>
            <div class="mb-3">
                <div class="small text-muted mb-1">Saldo Global</div>
                <div class="h4 fw-bold text-primary mb-0">Rp <?= number_format($saldo ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="mb-3">
                <div class="small text-muted mb-1">Denda Belum Bayar</div>
                <div class="h4 fw-bold text-danger mb-0">Rp <?= number_format($total_denda_belum_bayar ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="mb-3">
                <div class="small text-muted mb-1">Pinjaman Aktif</div>
                <div class="h4 fw-bold text-warning mb-0"><?= count($pinjaman_aktif ?? $pinjamanAktif ?? []) ?></div>
            </div>
            <div class="d-grid gap-2">
                <a href="<?= base_url('admin/keuangan-anggota/bayar-denda/' . $anggota['id']) ?>" class="btn btn-sm btn-success <?= ($total_denda_belum_bayar ?? 0) <= 0 ? 'disabled' : '' ?>">
                    <i class="bi bi-receipt me-1"></i>Bayar Denda
                </a>
                <a href="<?= base_url('admin/keuangan-anggota/bayar-pinjaman/' . $anggota['id']) ?>" class="btn btn-sm btn-outline-primary <?= empty($pinjaman_aktif ?? $pinjamanAktif ?? []) ? 'disabled' : '' ?>">
                    <i class="bi bi-wallet me-1"></i>Bayar Pinjaman
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Tambahan -->
<div class="card border-0 shadow-sm rounded-4 mb-4 fade-in">
    <div class="card-header bg-light">
        <h6 class="fw-bold mb-0">Informasi Keanggotaan</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label small text-muted">Tanggal Bergabung</label>
                    <div><?= date('d M Y', strtotime($anggota['tanggal_gabung'] ?? date('Y-m-d'))) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label small text-muted">Nomor Absen</label>
                    <div><?= esc($anggota['nomor_absen'] ?? '-') ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label small text-muted">Total Ketidakhadiran</label>
                    <div><?= $anggota['total_ketidakhadiran'] ?? 0 ?></div>
                </div>
            </div>
        </div>
        <?php if ($anggota['status_aktif'] == 0 && !empty($anggota['tanggal_nonaktif'])): ?>
        <div class="row mt-3 pt-3 border-top">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label small text-muted">Tanggal Nonaktif</label>
                    <div><?= $anggota['tanggal_nonaktif'] ? date('d M Y', strtotime($anggota['tanggal_nonaktif'])) : '-' ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label small text-muted">Alasan Nonaktif</label>
                    <div><?= esc($anggota['alasan_nonaktif'] ?? '-') ?></div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Pinjaman Aktif -->
<?php $listPinjaman = $pinjaman_aktif ?? $pinjamanAktif ?? []; ?>
<?php if (!empty($listPinjaman)): ?>
<div class="card border-0 shadow-sm rounded-4 mb-4 fade-in">
    <div class="card-header bg-light">
        <h6 class="fw-bold mb-0">Pinjaman Aktif</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-custom">
            <table class="table table-modern w-100">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Jumlah Pinjaman</th>
                        <th>Sisa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listPinjaman as $pinjaman): ?>
                    <tr>
                        <td class="ps-4"><?= date('d M Y', strtotime($pinjaman['tanggal_pinjaman'] ?? date('Y-m-d'))) ?></td>
                        <td class="fw-bold">Rp <?= number_format($pinjaman['jumlah_pinjaman'] ?? 0, 0, ',', '.') ?></td>
                        <td class="text-danger">Rp <?= number_format($pinjaman['sisa_pinjaman'] ?? 0, 0, ',', '.') ?></td>
                        <td><span class="badge badge-warning">Aktif</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Riwayat Transaksi -->
<div class="card border-0 shadow-sm rounded-4 fade-in">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Riwayat Transaksi Terakhir</h6>
        <a class="btn btn-sm btn-outline-primary" href="<?= base_url('admin/keuangan-anggota/riwayat?anggota_id=' . $anggota['id']) ?>">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-custom">
            <table class="table table-modern w-100">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th>Nominal</th>
                        <th>Dibayar</th>
                        <th>Sisa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $listTransaksi = $riwayat_transaksi ?? $riwayatTransaksi ?? []; ?>
                    <?php if (empty($listTransaksi)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="d-flex flex-column align-items-center">
                                <div class="p-3 bg-light rounded-circle mb-3">
                                    <i class="bi bi-clock-history fs-1 text-secondary"></i>
                                </div>
                                <h6 class="fw-bold mb-1">Belum ada riwayat transaksi</h6>
                                <p class="small text-muted mb-0">Transaksi anggota akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($listTransaksi as $r): ?>
                    <?php
                    $jenisBadge = 'bg-primary';
                    if ($r['jenis_transaksi'] === 'pemasukan') {
                        $jenisBadge = 'bg-success';
                    } elseif ($r['jenis_transaksi'] === 'pengeluaran') {
                        $jenisBadge = 'bg-danger';
                    } elseif (strpos($r['jenis_transaksi'] ?? '', 'denda') !== false) {
                        $jenisBadge = 'bg-warning';
                    } elseif ($r['jenis_transaksi'] === 'pinjaman') {
                        $jenisBadge = 'bg-info';
                    }

                    $statusBadge = 'bg-danger';
                    $statusText = 'Belum Bayar';
                    if ($r['status_pembayaran'] === 'lunas') {
                        $statusBadge = 'bg-success';
                        $statusText = 'Lunas';
                    } elseif ($r['status_pembayaran'] === 'sebagian') {
                        $statusBadge = 'bg-warning';
                        $statusText = 'Sebagian';
                    }
                    ?>
                    <tr>
                        <td class="ps-4"><?= date('d M Y H:i', strtotime($r['tanggal_transaksi'] ?? date('Y-m-d'))) ?></td>
                        <td>
                            <span class="badge <?= $jenisBadge ?>"><?= ucfirst(str_replace('_', ' ', $r['jenis_transaksi'] ?? '')) ?></span>
                        </td>
                        <td class="fw-bold">Rp <?= number_format($r['nominal'] ?? 0, 0, ',', '.') ?></td>
                        <td class="text-success">Rp <?= number_format($r['jumlah_dibayar'] ?? 0, 0, ',', '.') ?></td>
                        <td class="text-danger">Rp <?= number_format($r['sisa'] ?? 0, 0, ',', '.') ?></td>
                        <td><span class="badge <?= $statusBadge ?>"><?= $statusText ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Resign/Archive -->
<div class="modal fade" id="resignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Resign/Archive Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="resignForm" action="<?= base_url('admin/members/resign') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="anggota_id" id="resign_anggota_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Anggota</label>
                        <input type="text" class="form-control" id="resign_nama" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Nonaktif</label>
                        <textarea class="form-control" name="alasan_nonaktif" rows="3" required minlength="5" placeholder="Masukkan alasan nonaktif..."></textarea>
                        <div class="form-text">Anggota akan diarsipkan dan tidak akan mendapatkan rotasi atau denda lagi. Semua riwayat transaksi dan denda tetap tersimpan.</div>
                    </div>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Anggota yang diarsipkan tidak akan dapat diaktifkan kembali secara otomatis. Pastikan data sudah benar.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="resignForm" class="btn btn-danger">Arsipkan</button>
            </div>
        </div>
    </div>
</div>

<script>
function showResignModal(anggotaId, nama) {
    document.getElementById('resign_anggota_id').value = anggotaId;
    document.getElementById('resign_nama').value = nama;
    new bootstrap.Modal(document.getElementById('resignModal')).show();
}
</script>

<?= $this->endSection() ?>
