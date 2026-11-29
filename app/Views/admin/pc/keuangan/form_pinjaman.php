<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning text-dark">
            <h6 class="m-0 font-weight-bold">Formulir Pinjaman Anggota</h6>
        </div>
        <div class="card-body">
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php $errors = session()->getFlashdata('errors'); ?>
            <?php if(!empty($errors) && is_array($errors)): ?>
                <div class="alert alert-danger shadow-sm" role="alert">
                    <div class="fw-bold mb-2">Periksa kembali input:</div>
                    <ul class="mb-0">
                        <?php foreach($errors as $e): ?>
                            <li><?= esc($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="alert alert-info border-left-warning" role="alert">
                <i class="bi bi-info-circle me-1"></i> Transaksi ini akan otomatis tercatat sebagai <strong>Pengeluaran Kas</strong> dan menambah <strong>Tagihan Anggota</strong>.
            </div>

            
            <form action="<?= base_url('admin/finance/save-loan') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Pinjam</label>
                        <input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Anggota Peminjam</label>
                        <select class="form-select" name="member_id" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php foreach($members as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= esc($m['nama_lengkap']) ?> (ID: <?= $m['nomor_absen'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Disetujui/Diberikan Oleh (Kelian)</label>
                    <select class="form-select" name="kelian_id">
                        <option value="">-- Pilih Kelian (Opsional) --</option>
                        <?php if(isset($daftarKelian) && !empty($daftarKelian)): ?>
                            <?php foreach($daftarKelian as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= esc($k['nama_lengkap']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Pinjaman (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control form-control-lg fw-bold text-warning" name="amount" min="0" required placeholder="0">
                    </div>
                </div>





                <div class="mb-3">
                    <label class="form-label fw-bold">Keterangan / Keperluan</label>
                    <textarea class="form-control" name="description" rows="3" required placeholder="Catatan pinjaman..."></textarea>
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save me-1"></i> Simpan Pinjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?= $this->endSection() ?>
