<?= $this->extend('admin/pc/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-4 fade-in">
    <div>
        <h4 class="mb-1 fw-bold">Manajemen Pengguna Sistem</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item text-muted">Admin</li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Pengguna</li>
            </ol>
        </nav>
    </div>
    <a class="btn btn-primary btn-sm" href="<?= base_url('admin/admins/create') ?>">
        <i class="bi bi-plus-circle me-1"></i> Tambah Pengguna
    </a>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm fade-in">
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-custom">
            <table class="table table-modern w-100">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Nama Pengguna</th>
                        <th>Peran</th>
                        <th>Terhubung Anggota</th>
                        <th>Status</th>
                        <th>Dibuat Pada</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarPengguna as $u): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?= esc($u['nama_pengguna']) ?></td>
                        <td>
                            <?php if($u['peran'] == 'superadmin'): ?>
                                <span class="badge bg-danger">Superadmin</span>
                            <?php elseif($u['peran'] == 'admin'): ?>
                                <span class="badge bg-primary">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-info">Petugas</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($u['anggota_id']): ?>
                                <span class="badge bg-secondary">ID: <?= $u['anggota_id'] ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($u['aktif']): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Non-Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        <td class="text-end pe-4">
                            <a href="<?= base_url('admin/admins/edit/'.$u['id']) ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if($u['id'] != session()->get('id')): ?>
                            <form method="post" action="<?= base_url('admin/admins/delete/'.$u['id']) ?>" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
