<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Atur Giliran Terakhir</h4>
            <div class="text-muted small">Rotasi: <?= esc(strtoupper((string) ($jenisRotasi ?? ''))) ?></div>
        </div>
        <a href="<?= site_url('admin/sistem-rotasi') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-6 col-xl-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="<?= site_url('admin/sistem-rotasi/pointer/' . $jenisRotasi) ?>">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Anggota Terakhir yang Bertugas</label>
                            <select class="form-select" name="member_id" required>
                                <option value="0" <?= (int)($idAnggotaPenunjuk ?? 0) === 0 ? 'selected' : '' ?>>-- Reset (Mulai dari Awal) --</option>
                                <?php foreach(($daftarAnggota ?? []) as $m): ?>
                                    <option value="<?= (int) $m['id'] ?>" <?= (int)($idAnggotaPenunjuk ?? 0) === (int)$m['id'] ? 'selected' : '' ?>>
                                        <?= esc($m['nama_lengkap']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Giliran berikutnya akan dilanjutkan setelah anggota ini.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= site_url('admin/sistem-rotasi') ?>" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

