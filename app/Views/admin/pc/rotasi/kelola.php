<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Kelola Urutan - <?= esc($rotationLabel) ?></h1>
            <div class="text-muted" style="font-size: 0.85rem;">
                Jadwal berikutnya akan dimulai setelah anggota "Terakhir Bertugas".
            </div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin/sistem-rotasi') ?>">Kembali</a>
            <a class="btn btn-primary btn-sm" href="<?= site_url('admin/sistem-rotasi/' . str_replace('_', '-', $rotationType)) ?>">Buka Halaman Jadwal</a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="small text-muted">Terakhir Bertugas</div>
                    <div class="h5 mb-0"><?= esc($lastMemberName) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Preview Giliran Berikutnya (10)</div>
                    <div class="text-gray-800">
                        <?php if (! empty($nextMembers)): ?>
                            <?= esc(implode(', ', array_map(static fn ($m) => $m['full_name'], $nextMembers))) ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <div class="m-0 font-weight-bold text-primary">Daftar Anggota (Urutan Berdasarkan ID)</div>
            <form method="post" action="<?= site_url('admin/sistem-rotasi/pointer/' . str_replace('_', '-', $rotationType)) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="member_id" value="0">
                <button class="btn btn-outline-danger btn-sm" type="submit">Reset (Mulai dari Awal)</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">Urutan</th>
                            <th>Nama</th>
                            <th style="width: 180px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $idx => $m): ?>
                            <tr class="<?= (int) $m['id'] === (int) $pointerId ? 'table-warning' : '' ?>">
                                <td class="text-center"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-medium"><?= esc($m['full_name']) ?></div>
                                    <div class="text-muted small">ID: <?= (int) $m['id'] ?></div>
                                </td>
                                <td class="text-center">
                                    <?php if ((int) $m['id'] === (int) $pointerId): ?>
                                        <span class="badge bg-warning text-dark">Terakhir</span>
                                    <?php else: ?>
                                        <form method="post" action="<?= site_url('admin/sistem-rotasi/pointer/' . str_replace('_', '-', $rotationType)) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="member_id" value="<?= (int) $m['id'] ?>">
                                            <button class="btn btn-sm btn-outline-primary" type="submit">Jadikan Terakhir</button>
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
</div>
<?= $this->endSection() ?>
