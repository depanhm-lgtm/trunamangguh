<?= $this->extend('admin/pc/layouts/layout') ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center justify-content-between mb-4 fade-in">
    <div>
        <h4 class="mb-1 fw-bold">Arsip Anggota</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item text-muted">Admin</li>
                <li class="breadcrumb-item text-muted"><a href="<?= base_url('admin/members') ?>" class="text-muted">Anggota</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Arsip</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-secondary btn-sm" href="<?= base_url('admin/members') ?>">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 fade-in">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Lengkap</th>
                            <th>Jabatan</th>
                            <th>Tanggal Bergabung</th>
                            <th>Tanggal Resign</th>
                            <th>Alasan Resign</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($daftarArsip as $m): ?>
                        <?php 
                            // Determine badge classes
                            $badgeClass = 'badge-secondary';
                            if ($m['jabatan'] == 'Kelian') $badgeClass = 'badge-danger';
                            elseif ($m['jabatan'] == 'Sayye') $badgeClass = 'badge-primary';
                            elseif ($m['jabatan'] == 'Anggota') $badgeClass = 'badge-primary';
                            elseif ($m['jabatan'] == 'Anggota Baru') $badgeClass = 'badge-info';
                        ?>
                        <tr>
                            <td class="ps-4 text-muted" data-label="No"><?= $no++ ?></td>
                            <td class="fw-bold text-dark" data-label="Nama Lengkap">
                                <a href="<?= base_url('admin/members/'.$m['id'].'/detail') ?>" class="text-decoration-none text-dark">
                                    <?= esc($m['nama_lengkap']) ?>
                                    <div class="small text-muted"><?= esc($m['kode_anggota']) ?></div>
                                </a>
                            </td>
                            <td data-label="Jabatan">
                                <span class="badge <?= $badgeClass ?>"><?= esc($m['jabatan']) ?></span>
                            </td>
                            <td data-label="Tanggal Bergabung"><?= date('d M Y', strtotime($m['tanggal_gabung'])) ?></td>
                            <td data-label="Tanggal Nonaktif">
                                <?php if (!empty($m['tanggal_nonaktif'])): ?>
                                    <?= date('d M Y', strtotime($m['tanggal_nonaktif'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Alasan Nonaktif">
                                <small class="text-muted"><?= esc(substr($m['alasan_nonaktif'] ?? '-', 0, 50)) ?></small>
                            </td>
                            <td class="text-end pe-4" data-label="Aksi">
                                <div class="btn-group btn-group-sm">
                                    <a class="btn btn-outline-info" href="<?= base_url('admin/members/'.$m['id'].'/detail') ?>" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a class="btn btn-outline-secondary" href="<?= base_url('admin/members/'.$m['id'].'/edit') ?>" title="Edit / Aktifkan">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="post" action="<?= base_url('admin/members/'.$m['id'].'/delete') ?>" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($daftarArsip)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="p-3 bg-light rounded-circle mb-3">
                                        <i class="bi bi-archive fs-1 text-secondary"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1">Belum ada anggota diarsipkan</h6>
                                    <p class="small text-muted mb-0">Anggota yang resign akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
