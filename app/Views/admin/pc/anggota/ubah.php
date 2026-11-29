<?= $this->extend('admin/pc/layouts/layout') ?>
<?= $this->section('content') ?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold text-primary">Edit Data Anggota</h4>
        <a href="<?= base_url('admin/members') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="post" action="<?= base_url('admin/members/'.$anggota['id'].'/update') ?>">
                <?= csrf_field() ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?= esc($anggota['nama_lengkap']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control" value="<?= esc($anggota['nomor_telepon']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nomor Absen (Opsional)</label>
                        <input type="number" name="nomor_absen" class="form-control" value="<?= esc($anggota['nomor_absen'] ?? '') ?>">
                        <div class="form-text">Ubah nomor ini jika urutan absen salah. Setelah diubah, jalankan <b>Refresh Nomor Absen</b> di halaman Keuangan.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jabatan</label>
                        <select name="jabatan" class="form-select" required>
                            <option value="Sayye" <?= $anggota['jabatan']==='Sayye'?'selected':'' ?>>Sayye</option>
                            <option value="Kelian" <?= $anggota['jabatan']==='Kelian'?'selected':'' ?>>Kelian</option>
                            <option value="Anggota" <?= $anggota['jabatan']==='Anggota'?'selected':'' ?>>Anggota</option>
                            <option value="Anggota Baru" <?= $anggota['jabatan']==='Anggota Baru'?'selected':'' ?>>Anggota Baru</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status Keanggotaan</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" <?= ($anggota['status_aktif'] == 1 && $anggota['status_pending'] == 0) ? 'selected' : '' ?>>Aktif</option>
                            <option value="pending" <?= ($anggota['status_pending'] == 1) ? 'selected' : '' ?>>Pending (Cuti/Sakit)</option>
                            <option value="non_aktif" <?= ($anggota['status_aktif'] == 0) ? 'selected' : '' ?>>Non-Aktif (Keluar/Arsip)</option>
                        </select>
                        <div class="form-text">Mengubah status ke Pending/Non-Aktif akan mempengaruhi kehadiran & rotasi.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Bergabung</label>
                        <input type="date" name="tanggal_gabung" class="form-control" value="<?= esc($anggota['tanggal_gabung']) ?>" required>
                    </div>
                    <div class="col-md-6">
                         <label class="form-label fw-bold">Email (Opsional)</label>
                         <input type="email" name="email" class="form-control" value="<?= esc($anggota['surel'] ?? '') ?>">
                    </div>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
