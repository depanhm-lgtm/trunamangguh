<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Pembayaran Denda</h4>
            <div class="text-muted small">Proses pembayaran denda dan kirim nota ke nomor HP anggota.</div>
        </div>
        <a href="<?= site_url('admin/keuangan-anggota/ringkasan-denda') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <!-- Member Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <div class="fw-bold fs-5"><?= esc($anggota['nama_lengkap'] ?? '-') ?></div>
                            <div class="text-muted small"><?= esc($anggota['kode_anggota'] ?? '-') ?> • <?= esc($anggota['nomor_telepon'] ?? '-') ?></div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted small">Total Tunggakan</div>
                            <div class="fw-bold text-danger fs-5">Rp <?= number_format((int)($totalDenda ?? 0), 0, ',', '.') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rincian Denda -->
            <?php if(!empty($rincianDenda)): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2"></i>Rincian Denda Belum Dibayar</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end">Sudah Bayar</th>
                                    <th class="text-end">Sisa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($rincianDenda as $i => $d): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= date('d/m/Y', strtotime($d['date'])) ?></td>
                                    <td>
                                        <?php if($d['type'] == 'rotasi'): ?>
                                            <span class="badge bg-info">Rotasi</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Kehadiran</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold">Rp <?= number_format($d['amount'], 0, ',', '.') ?></td>
                                    <td class="text-end text-success">Rp <?= number_format($d['paid'], 0, ',', '.') ?></td>
                                    <td class="text-end text-danger fw-bold">Rp <?= number_format((int)($d['sisa'] ?? 0), 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="fw-bold text-end">Total</td>
                                    <td class="text-end fw-bold">
                                        Rp <?= number_format(array_sum(array_column($rincianDenda, 'amount')), 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end text-success fw-bold">
                                        Rp <?= number_format(array_sum(array_column($rincianDenda, 'paid')), 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end text-danger fw-bold">
                                        Rp <?= number_format(array_sum(array_column($rincianDenda, 'sisa')), 0, ',', '.') ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="alert alert-success mb-4">
                <i class="bi bi-check-circle me-2"></i>Anggota ini tidak memiliki tunggakan denda.
            </div>
            <?php endif; ?>

            <!-- Form Pembayaran -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="<?= site_url('admin/fines/pay') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="member_id" value="<?= (int)($anggota['id'] ?? 0) ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Bayar (Rp)</label>
                            <input type="number" class="form-control" name="amount" min="1" value="<?= (int)($totalDenda ?? 0) ?>" required>
                            <div class="form-text">Sistem akan melunasi denda terlama terlebih dahulu (FIFO).</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan (Opsional)</label>
                            <input type="text" class="form-control" name="description" placeholder="Catatan tambahan...">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= site_url('admin/fines') ?>" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-success" <?= empty($rincianDenda) ? 'disabled' : '' ?>>
                                <i class="bi bi-receipt me-1"></i>Proses & Buat Nota
                            </button>
                        </div>
                    </form>

                    <?php if(!empty($linkWa)): ?>
                        <div class="alert alert-info mt-3 mb-0">
                            <div class="fw-bold mb-1">Kirim Nota</div>
                            <div class="small mb-2">Gateway WhatsApp belum aktif. Gunakan link ini untuk kirim manual.</div>
                            <a href="<?= esc($linkWa) ?>" target="_blank" class="btn btn-sm btn-primary">Buka WhatsApp</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

