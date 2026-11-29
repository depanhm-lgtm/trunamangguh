<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Catatan Kehadiran Rotasi</h4>
            <div class="text-muted small">
                <?= esc(strtoupper((string) ($jenisRotasi ?? ''))) ?> •
                <?= esc($tanggalRotasi ?? '') ?> •
                Sesi <?= (int) ($sesi ?? 1) ?> •
                <?= esc($anggota['nama_lengkap'] ?? '-') ?>
            </div>
        </div>
        <a href="<?= site_url('admin/sistem-rotasi/' . $jenisRotasi) . '?date=' . urlencode((string)($tanggalRotasi ?? '')) ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="<?= site_url('admin/sistem-rotasi/catatan/' . (int)($rotasi['id'] ?? 0)) ?>">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea class="form-control" name="catatan" rows="5" placeholder="Tulis catatan kehadiran..."><?= esc($catatan ?? '') ?></textarea>
                            <div class="form-text">Kosongkan jika tidak ada catatan.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= site_url('admin/sistem-rotasi/' . $jenisRotasi) . '?date=' . urlencode((string)($tanggalRotasi ?? '')) ?>" class="btn btn-outline-secondary">Batal</a>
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

