<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Kegiatan</h6>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/activities/' . $kegiatan['id'] . '/update') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Kegiatan</label>
                <input type="text" class="form-control" name="activity_name" value="<?= esc($kegiatan['nama_kegiatan']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="activity_date" value="<?= date('Y-m-d', strtotime($kegiatan['tanggal_kegiatan'] ?? 'now')) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kegiatan</label>
                <select class="form-select" name="activity_type">
                    <?php 
                    $types = ['SANGKEP', 'KEPURA', 'NGIASIN', 'KHUSUS', 'PIKET', 'TUGAS_PERGI', 'UANG_SAKU', 'BARANG'];
                    foreach($types as $t): 
                    ?>
                        <option value="<?= $t ?>" <?= $kegiatan['jenis_kegiatan'] == $t ? 'selected' : '' ?>><?= str_replace('_', ' ', $t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" class="form-control" name="location" value="<?= esc($kegiatan['lokasi']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Denda Standar</label>
                <input type="number" class="form-control" name="default_fine" value="<?= esc($kegiatan['denda_standar']) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= base_url('admin/activities') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
