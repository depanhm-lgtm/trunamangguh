<?= $this->extend('admin/pc/layouts/layout') ?>
<?= $this->section('content') ?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold text-primary">Tambah Anggota Baru</h4>
        <a href="<?= base_url('admin/members') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="post" action="<?= base_url('admin/members/store') ?>">
                <?= csrf_field() ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control" value="<?= old('nomor_telepon') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nomor Absen (Opsional)</label>
                        <input type="number" name="nomor_absen" class="form-control" value="<?= old('nomor_absen') ?>">
                        <div class="form-text">Biarkan kosong agar sistem memberikan nomor absen otomatis terbaru.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jabatan</label>
                        <select name="jabatan" class="form-select" required>
                            <option value="Anggota" selected>Anggota</option>
                            <option value="Sayye">Sayye</option>
                            <option value="Kelian">Kelian</option>
                            <option value="Anggota Baru">Anggota Baru</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Bergabung</label>
                        <input type="date" name="tanggal_gabung" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-6">
                         <label class="form-label fw-bold">Email (Opsional)</label>
                         <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
                    </div>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
