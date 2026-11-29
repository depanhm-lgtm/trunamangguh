<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Tukar Jadwal</h4>
            <div class="text-muted small">Rotasi: <?= esc(strtoupper((string) ($jenisRotasi ?? ''))) ?> • Tanggal: <?= esc($tanggalRotasi ?? '') ?></div>
        </div>
        <a href="<?= site_url('admin/sistem-rotasi/' . $jenisRotasi) . '?date=' . urlencode((string)($tanggalRotasi ?? '')) ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="<?= site_url('admin/sistem-rotasi/tukar') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="rotation_type" value="<?= esc($jenisRotasi ?? '') ?>">
                        <input type="hidden" name="rotation_date" value="<?= esc($tanggalRotasi ?? '') ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Sesi</label>
                            <select class="form-select" name="sesi" onchange="location.href='<?= site_url('admin/sistem-rotasi/tukar') ?>?rotation_type=<?= esc($jenisRotasi ?? '') ?>&rotation_date=<?= esc($tanggalRotasi ?? '') ?>&sesi=' + encodeURIComponent(this.value)">
                                <option value="<?= (int)($sesi ?? 1) ?>">Sesi <?= (int)($sesi ?? 1) ?></option>
                                <?php foreach(($sesiTersedia ?? []) as $s): ?>
                                    <?php if((int)$s === (int)($sesi ?? 1)) continue; ?>
                                    <option value="<?= (int)$s ?>">Sesi <?= (int)$s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Anggota A</label>
                            <select class="form-select" name="member_id_a" required>
                                <option value="">-- Pilih Anggota --</option>
                                <?php foreach(($daftarRotasi ?? []) as $it): ?>
                                    <option value="<?= (int)$it['anggota_id'] ?>" <?= (int)($idAnggotaA ?? 0) === (int)$it['anggota_id'] ? 'selected' : '' ?>>
                                        <?= esc($it['nama_lengkap'] ?? '-') ?> (<?= esc($it['status'] ?? '-') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Tukar hanya disarankan untuk status Menunggu.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Anggota B</label>
                            <select class="form-select" name="member_id_b" required>
                                <option value="">-- Pilih Anggota --</option>
                                <?php foreach(($daftarRotasi ?? []) as $it): ?>
                                    <option value="<?= (int)$it['anggota_id'] ?>">
                                        <?= esc($it['nama_lengkap'] ?? '-') ?> (<?= esc($it['status'] ?? '-') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= site_url('admin/sistem-rotasi/' . $jenisRotasi) . '?date=' . urlencode((string)($tanggalRotasi ?? '')) ?>" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-arrow-left-right me-1"></i>Tukar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

