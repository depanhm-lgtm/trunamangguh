<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= $title ?></h6>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/activities/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Kegiatan</label>
                <input type="text" class="form-control" name="activity_name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="activity_date" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kegiatan</label>
                <select class="form-select" name="activity_type">
                    <option value="SANGKEP">SANGKEP</option>
                    <option value="KEPURA">KEPURA</option>
                    <option value="NGIASIN">NGIASIN</option>
                    <option value="KHUSUS">KHUSUS</option>
                    <option value="PIKET">PIKET</option>
                    <option value="TUGAS_PERGI">TUGAS PERGI</option>
                    <option value="UANG_SAKU">UANG SAKU</option>
                    <option value="BARANG">BARANG</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" class="form-control" name="location">
            </div>
            <div class="mb-3">
                <label class="form-label">Denda Standar</label>
                <input type="number" class="form-control" name="default_fine" value="0">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('admin/activities') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
