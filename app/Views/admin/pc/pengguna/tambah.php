<?= $this->extend('admin/pc/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-4 fade-in">
    <div>
        <h4 class="mb-1 fw-bold">Tambah Pengguna</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item text-muted">Admin</li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Pengguna</li>
            </ol>
        </nav>
    </div>
    <a class="btn btn-secondary btn-sm" href="<?= base_url('admin/admins') ?>">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm fade-in">
    <div class="card-body p-4">
        <form method="post" action="<?= base_url('admin/admins/store') ?>">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Peran (Role)</label>
                    <select name="role" class="form-select" required>
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                        <option value="superadmin">Superadmin</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Hubungkan dengan Anggota (Opsional)</label>
                    <select name="member_id" class="form-select">
                        <option value="">-- Tidak Terhubung --</option>
                        <?php foreach($daftarAnggota as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= esc($m['nama_lengkap']) ?> (<?= $m['nomor_absen'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Jika dihubungkan, pengguna ini akan dianggap sebagai anggota tersebut.</div>
                </div>
            </div>
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
