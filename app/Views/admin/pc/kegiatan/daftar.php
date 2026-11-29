<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary"><?= $title ?></h6>
        <a href="<?= base_url('admin/activities/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Tambah Kegiatan
        </a>
    </div>
    <div class="card-body">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="alert">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive table-responsive-custom">
            <table class="table table-modern w-100" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($activities)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data kegiatan</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($activities as $i => $item): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($item['nama_kegiatan'] ?? '') ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($item['tanggal_kegiatan'] ?? date('Y-m-d'))) ?></td>
                                <td><?= esc($item['jenis_kegiatan'] ?? '') ?></td>
                                <td><?= esc($item['lokasi'] ?? '-') ?></td>
                                <td>Rp <?= number_format($item['denda_standar'] ?? 0, 0, ',', '.') ?></td>
                                <td>
                                    <?php if (($item['status'] ?? '') == 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= site_url('admin/activities/' . $item['id'] . '/edit') ?>" class="btn btn-warning btn-sm" title="Edit Kegiatan">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="post" action="<?= site_url('admin/activities/' . $item['id'] . '/delete') ?>" class="d-inline" onsubmit="return confirm('Yakin hapus kegiatan &quot;<?= esc($item['nama_kegiatan']) ?>&quot;?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Kegiatan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
