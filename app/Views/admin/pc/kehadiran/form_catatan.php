<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Catatan Kehadiran Kegiatan</h4>
            <div class="text-muted small"><?= esc($member['nama_lengkap'] ?? '-') ?> • <?= esc($activity['nama_kegiatan'] ?? '-') ?></div>
        </div>
        <a href="<?= site_url('admin/attendance?year=' . (int)$year . '&month=' . (int)$month) ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <ul class="nav nav-pills mb-4">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/attendance?year=' . (int)$year . '&month=' . (int)$month) ?>">Input Kehadiran</a></li>
        <li class="nav-item"><a class="nav-link active" href="<?= site_url('admin/attendance/notes?year=' . (int)$year . '&month=' . (int)$month) ?>">Catatan Kehadiran</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/attendance/fines') ?>">Denda Keseluruhan</a></li>
    </ul>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="<?= site_url('admin/attendance/note') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="member_id" value="<?= (int)($member['id'] ?? 0) ?>">
                        <input type="hidden" name="activity_id" value="<?= (int)($activity['id'] ?? 0) ?>">
                        <input type="hidden" name="year" value="<?= (int)$year ?>">
                        <input type="hidden" name="month" value="<?= (int)$month ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea class="form-control" name="catatan" rows="5" placeholder="Tulis catatan kehadiran..."><?= esc($catatan ?? '') ?></textarea>
                            <div class="form-text">Kosongkan jika tidak ada catatan.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= site_url('admin/attendance?year=' . (int)$year . '&month=' . (int)$month) ?>" class="btn btn-outline-secondary">Batal</a>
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
