<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Edit Jadwal Rotasi</h4>
            <div class="text-muted small">
                <?= esc(strtoupper((string) ($jadwal['jenis_rotasi_kode'] ?? ''))) ?> •
                <?= esc($jadwal['tanggal_rotasi'] ?? '') ?> •
                Sesi <?= (int) ($jadwal['sesi_ke'] ?? 1) ?>
            </div>
        </div>
        <a href="<?= site_url('admin/sistem-rotasi/kegiatan') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <?php if(!empty($modeHapus)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="alert alert-warning">
                            <div class="fw-bold mb-1">Konfirmasi Hapus Jadwal</div>
                            <div class="small">Semua data rotasi pada jadwal ini akan ikut terhapus.</div>
                        </div>
                        <form method="post" action="<?= site_url('admin/sistem-rotasi/kegiatan/delete/' . (int) $jadwal['id']) ?>">
                            <?= csrf_field() ?>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?= site_url('admin/sistem-rotasi/kegiatan/edit/' . (int) $jadwal['id']) ?>" class="btn btn-outline-secondary">Batal</a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form method="post" action="<?= site_url('admin/sistem-rotasi/kegiatan/edit/' . (int) $jadwal['id']) ?>">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal_rotasi" value="<?= esc($jadwal['tanggal_rotasi'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Denda Dasar (Rp)</label>
                                <input type="number" class="form-control" name="denda_dasar" min="0" value="<?= (int) ($jadwal['denda_dasar'] ?? 0) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <select class="form-select" name="status" required>
                                    <?php $st = (string) ($jadwal['status'] ?? 'aktif'); ?>
                                    <option value="aktif" <?= $st === 'aktif' ? 'selected' : '' ?>>aktif</option>
                                    <option value="arsip" <?= $st === 'arsip' ? 'selected' : '' ?>>arsip</option>
                                    <option value="dibatalkan" <?= $st === 'dibatalkan' ? 'selected' : '' ?>>dibatalkan</option>
                                </select>
                            </div>

                            <?php if(($jadwal['jenis_rotasi_kode'] ?? '') === 'nunas'): ?>
                                <div class="border rounded p-3 mb-3">
                                    <div class="fw-bold mb-2">Opsi Nunas</div>
                                    <div class="mb-3 form-check form-switch">
                                        <input type="checkbox" class="form-check-input" id="autoPengganti" name="auto_pengganti" value="1" <?= (int)($jadwal['auto_pengganti'] ?? 0) === 1 ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="autoPengganti">Otomatis Cari Pengganti</label>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Maks Pengganti</label>
                                        <input type="number" class="form-control" name="maks_pengganti" min="0" value="<?= (int)($jadwal['maks_pengganti'] ?? 0) ?>">
                                        <div class="form-text">0 = tanpa batas.</div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if(($jadwal['jenis_rotasi_kode'] ?? '') === 'malang'): ?>
                                <div class="border rounded p-3 mb-3">
                                    <div class="fw-bold mb-2">Opsi Malang Penjor (Pembagian Barang)</div>
                                    <div class="mb-3">
                                        <label class="form-label">Jumlah Barang</label>
                                        <input type="number" class="form-control" name="jumlah_barang" min="0" value="<?= (int)($jadwal['jumlah_barang'] ?? 0) ?>">
                                        <div class="form-text">Jumlah barang yang akan dibagikan (contoh: 2 barang = 2 orang penerima)</div>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Keterangan Barang</label>
                                        <textarea class="form-control" name="keterangan_barang" rows="2"><?= esc($jadwal['keterangan_barang'] ?? '') ?></textarea>
                                        <div class="form-text">Keterangan atau nama barang yang dibagikan</div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if(($jadwal['jenis_rotasi_kode'] ?? '') === 'pesuan-ambu'): ?>
                                <div class="border rounded p-3 mb-3">
                                    <div class="fw-bold mb-2">Opsi Pesuan Ambu (Denda Ambu)</div>
                                    <div class="mb-0">
                                        <label class="form-label">Target Jumlah Ambu</label>
                                        <input type="number" class="form-control" name="jumlah_ambu_target" min="0" value="<?= (int)($jadwal['jumlah_ambu_target'] ?? 0) ?>">
                                        <div class="form-text">Jumlah ambu yang dibutuhkan. Sistem akan menghitung orang yang dibutuhkan berdasarkan denda ambu yang sudah ada.</div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <a href="<?= site_url('admin/sistem-rotasi/kegiatan/edit/' . (int) $jadwal['id'] . '?delete=1') ?>" class="btn btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i>Hapus Jadwal
                                </a>
                                <div class="d-flex gap-2">
                                    <a href="<?= site_url('admin/sistem-rotasi/kegiatan') ?>" class="btn btn-outline-secondary">Batal</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i>Simpan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

