<?= $this->extend('admin/pc/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Edit Transaksi (<?= esc($transaction['kode_transaksi'] ?? '') ?>)</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/finance/update/' . $transaction['id']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="alert alert-info small">
                    <i class="bi bi-info-circle me-1"></i> Mengubah nominal transaksi dapat mempengaruhi saldo akhir.
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Transaksi</label>
                        <input type="date" class="form-control" name="date" value="<?= $transaction['tanggal_transaksi'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <select class="form-select" name="category_id">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $transaction['kategori_id'] == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['nama_kategori'] ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Keterangan / Deskripsi</label>
                    <textarea class="form-control" name="description" rows="2" required><?= esc($transaction['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pemberi (Kelian)</label>
                        <select class="form-select" name="pemberi_id">
                            <option value="">-- Tidak Ada --</option>
                            <?php foreach($daftarKelian as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= $transaction['pemberi_id'] == $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_lengkap'] ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Penerima (Kelian)</label>
                        <select class="form-select" name="penerima_id">
                            <option value="">-- Tidak Ada --</option>
                            <?php foreach($daftarKelian as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= $transaction['penerima_id'] == $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_lengkap'] ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <?php
                            $amount = ($transaction['jenis_transaksi'] ?? '') == 'pemasukan' ? ($transaction['jumlah_pemasukan'] ?? 0) : ($transaction['jumlah_pengeluaran'] ?? 0);
                        ?>
                        <input type="number" class="form-control form-control-lg fw-bold" name="amount" min="0" required value="<?= $amount ?>">
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
