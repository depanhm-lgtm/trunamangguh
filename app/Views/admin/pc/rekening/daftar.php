<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Rekening Anggota</h1>
        <p class="page-subtitle">Sistem keuangan profesional dengan rekening per anggota</p>
    </div>
    <div class="header-actions">
        <a href="<?= base_url('admin/rekening/arsip') ?>" class="btn btn-outline">
            <i class="bi bi-archive"></i> Arsip Rekening
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-danger text-white">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="stat-details">
                <div class="stat-label">Total Denda</div>
                <div class="stat-value">Rp <?= number_format(array_sum(array_column($anggotaList, 'total_denda')), 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning text-white">
                <i class="bi bi-journal-x"></i>
            </div>
            <div class="stat-details">
                <div class="stat-label">Total Pinjaman</div>
                <div class="stat-value">Rp <?= number_format(array_sum(array_column($anggotaList, 'total_pinjaman')), 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-info text-white">
                <i class="bi bi-wallet2"></i>
            </div>
            <div class="stat-details">
                <div class="stat-label">Total Tagihan Anggota</div>
                <div class="stat-value">Rp <?= number_format(array_sum(array_column($anggotaList, 'sisa_tagihan')), 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="table-container">
    <div class="table-header">
        <h3 class="table-title">Daftar Rekening Anggota</h3>
        <div class="table-actions">
            <div class="search-bar">
                <i class="bi bi-search input-icon"></i>
                <input type="text" class="form-input" id="searchRekening" placeholder="Cari anggota...">
            </div>
        </div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">No. Absen</th>
                <th width="30%">Nama Anggota</th>
                <th width="15%">Total Denda</th>
                <th width="15%">Total Pinjaman</th>
                <th width="15%">Sisa Tagihan</th>
                <th width="5%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($anggotaList as $i => $anggota): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>
                    <div class="fw-bold text-center"><?= esc($anggota['nomor_absen'] ?? '-') ?></div>
                </td>
                <td>
                    <div class="cell-name"><?= esc($anggota['nama_lengkap']) ?></div>
                    <div class="cell-muted"><?= esc($anggota['nomor_telepon'] ?? '-') ?></div>
                </td>
                <td>
                    <?php if ($anggota['total_denda'] > 0): ?>
                        <span class="text-danger fw-bold">Rp <?= number_format($anggota['total_denda'], 0, ',', '.') ?></span>
                    <?php else: ?>
                        <span class="text-muted">Rp 0</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($anggota['total_pinjaman'] > 0): ?>
                        <span class="text-danger fw-bold">Rp <?= number_format($anggota['total_pinjaman'], 0, ',', '.') ?></span>
                    <?php else: ?>
                        <span class="text-muted">Rp 0</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($anggota['sisa_tagihan'] > 0): ?>
                        <span class="text-danger fw-bold">Rp <?= number_format($anggota['sisa_tagihan'], 0, ',', '.') ?></span>
                    <?php else: ?>
                        <span class="text-muted">Rp 0</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= base_url('admin/rekening/detail/' . $anggota['id']) ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
