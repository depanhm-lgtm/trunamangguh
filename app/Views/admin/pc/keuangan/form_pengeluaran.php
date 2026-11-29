<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-danger text-white">
            <h6 class="m-0 font-weight-bold">Formulir Pengeluaran Dana</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/finance/save-expense') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Transaksi</label>
                        <input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kategori Pengeluaran</label>
                        <select class="form-select" name="category" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= esc($cat['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                            <option value="Operasional">Operasional Umum</option>
                            <option value="Konsumsi">Konsumsi</option>
                            <option value="Perlengkapan">Perlengkapan</option>
                            <option value="Transportasi">Transportasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>



                <div class="mb-3">
                    <label class="form-label fw-bold">Diserahkan Kepada (Penerima Dana)</label>
                    <input type="text" class="form-control" name="receiver" placeholder="Contoh: Toko Bangunan, Bendahara, Bpk. Ketut, dll" required>
                    <div class="form-text">Nama orang atau badan yang menerima uang.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Diserahkan Oleh (Kelian/Petugas)</label>
                    <select class="form-select" name="kelian_id">
                        <option value="">-- Pilih Pemberi (Opsional) --</option>
                        <?php if(isset($daftarKelian) && !empty($daftarKelian)): ?>
                            <?php foreach($daftarKelian as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= esc($k['nama_lengkap']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="form-text">Pilih Kelian yang menyerahkan uang (jika ada).</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control form-control-lg fw-bold text-danger" name="amount" min="0" required placeholder="0">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Pajak (%)</label>
                        <input type="number" class="form-control" name="pajak_persen" min="0" max="100" step="0.01" placeholder="0">
                        <div class="form-text">Opsional (mis: 11).</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Potongan Admin (Rp)</label>
                        <input type="number" class="form-control" name="potongan_admin" min="0" step="1" placeholder="0">
                        <div class="form-text">Opsional (biaya admin).</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Potongan Lain (Rp)</label>
                        <input type="number" class="form-control" name="potongan_lain" min="0" step="1" placeholder="0">
                        <div class="form-text">Opsional (potongan lainnya).</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Keterangan / Uraian</label>
                    <textarea class="form-control" name="description" rows="3" required placeholder="Jelaskan detail pengeluaran ini..."></textarea>
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-danger px-4"><i class="bi bi-save me-1"></i> Simpan Pengeluaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
