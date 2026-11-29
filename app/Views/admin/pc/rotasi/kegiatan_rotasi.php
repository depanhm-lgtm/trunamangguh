<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1 fw-bold"><?= esc($title ?? 'Kegiatan Rotasi') ?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="<?= site_url('admin') ?>" class="text-muted text-decoration-none">Admin</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('admin/sistem-rotasi') ?>" class="text-muted text-decoration-none">Sistem Rotasi</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Kegiatan Rotasi</li>
                </ol>
            </nav>
        </div>
        <a href="<?= site_url('admin/sistem-rotasi') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="row g-4">
        <?php foreach(($daftarJenis ?? []) as $kode => $meta): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="fw-bold text-<?= esc($meta['color']) ?>">
                        <i class="bi bi-calendar2-week me-2"></i><?= esc($meta['label']) ?>
                    </div>
                    <a class="btn btn-<?= esc($meta['color']) ?> btn-sm text-white" href="<?= site_url('admin/sistem-rotasi/' . $kode) ?>">
                        <i class="bi bi-plus-circle me-1"></i>Buat/Atur Jadwal
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table table-modern w-100">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4" style="width: 60px;">No</th>
                                    <th style="width: 140px;">Tanggal</th>
                                    <th style="width: 90px;">Sesi</th>
                                    <th style="width: 90px;">Kuota</th>
                                    <th style="width: 140px;">Denda Dasar</th>
                                    <th style="width: 120px;">Status</th>
                                    <th class="text-end pe-4" style="width: 200px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $rows = $barisPerJenis[$kode] ?? []; ?>
                                <?php if(empty($rows)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada jadwal.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($rows as $i => $r): ?>
                                        <tr>
                                            <td class="ps-4"><?= $i + 1 ?></td>
                                            <td><?= esc($r['tanggal_rotasi'] ?? '-') ?></td>
                                            <td><?= (int) ($r['sesi_ke'] ?? 1) ?></td>
                                            <td><?= (int) ($r['kuota'] ?? 0) ?></td>
                                            <td>Rp <?= number_format((int) ($r['denda_dasar'] ?? 0), 0, ',', '.') ?></td>
                                            <td>
                                                <?php
                                                    $st = (string) ($r['status'] ?? '');
                                                    $badge = $st === 'aktif' ? 'bg-success' : ($st === 'arsip' ? 'bg-secondary' : 'bg-danger');
                                                ?>
                                                <span class="badge <?= $badge ?>"><?= esc($st ?: '-') ?></span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/sistem-rotasi/' . $kode) . '?date=' . urlencode((string) ($r['tanggal_rotasi'] ?? '')) ?>">
                                                    <i class="bi bi-eye me-1"></i>Detail
                                                </a>
                                                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/sistem-rotasi/kegiatan/edit/' . (int) $r['id']) ?>">
                                                    <i class="bi bi-pencil me-1"></i>Edit
                                                </a>
                                                <a class="btn btn-sm btn-outline-danger" href="<?= site_url('admin/sistem-rotasi/kegiatan/edit/' . (int) $r['id'] . '?delete=1') ?>">
                                                    <i class="bi bi-trash me-1"></i>Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
