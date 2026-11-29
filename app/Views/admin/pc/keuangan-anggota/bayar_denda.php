<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold"><?= $title ?></h4>
            <div class="text-muted small">Proses pembayaran denda dan kirim nota ke nomor HP anggota.</div>
        </div>
        <a href="<?= site_url('admin/keuangan-anggota') ?>" class="btn btn-sm btn-outline-secondary">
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
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-5"><?= esc($anggota['nama_lengkap'] ?? '-') ?></div>
                                <div class="text-muted small"><?= esc($anggota['kode_anggota'] ?? '-') ?> &bull; No. Absen <?= esc($anggota['nomor_absen'] ?? '-') ?> &bull; <?= esc($anggota['nomor_telepon'] ?? '-') ?></div>
                            </div>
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
                                    <td><?= date('d/m/Y', strtotime($d['date'] ?? date('Y-m-d'))) ?></td>
                                    <td>
                                        <?php if($d['type'] == 'rotasi'): ?>
                                            <span class="badge bg-info">Rotasi</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Kehadiran</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold">Rp <?= number_format($d['amount'] ?? 0, 0, ',', '.') ?></td>
                                    <td class="text-end text-success">Rp <?= number_format($d['paid'] ?? 0, 0, ',', '.') ?></td>
                                    <td class="text-end text-danger fw-bold">Rp <?= number_format((int)($d['sisa'] ?? 0), 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="fw-bold text-end">Total</td>
                                    <td class="text-end fw-bold">Rp <?= number_format(array_sum(array_column($rincianDenda, 'amount')), 0, ',', '.') ?></td>
                                    <td class="text-end text-success fw-bold">Rp <?= number_format(array_sum(array_column($rincianDenda, 'paid')), 0, ',', '.') ?></td>
                                    <td class="text-end text-danger fw-bold">Rp <?= number_format(array_sum(array_column($rincianDenda, 'sisa')), 0, ',', '.') ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="alert alert-success mb-4">
                <i class="bi bi-check-circle me-2"></i><?= esc($anggota['nama_lengkap'] ?? 'Anggota') ?> tidak memiliki tunggakan denda.
            </div>
            <?php endif; ?>

            <!-- Form Pembayaran -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-cash-stack me-2 text-success"></i>Form Pembayaran</h6>
                    <form id="paymentForm" method="post" action="<?= site_url('admin/keuangan-anggota/bayarDenda') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="anggota_id" value="<?= (int)($anggota['id'] ?? 0) ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Bayar (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control form-control-lg fw-bold" name="jumlah" min="1" value="<?= (int)($totalDenda ?? 0) ?>" required>
                            </div>
                            <div class="form-text text-muted mt-2">
                                <i class="bi bi-info-circle me-1"></i>Sistem mendukung <strong>pembayaran cicilan</strong> (kurang dari total denda) dan <strong>kelebihan pembayaran</strong> (otomatis menjadi Saldo Kredit anggota).
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan (Opsional)</label>
                            <input type="text" class="form-control" name="keterangan" placeholder="Catatan tambahan...">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= site_url('admin/keuangan-anggota') ?>" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-receipt me-1"></i>Proses & Buat Nota
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('paymentForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

    const formData = new FormData(this);
    try {
        const res = await fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        });
        const data = await res.json();
        if (data.success) {
            alert('Pembayaran denda sebesar Rp ' + parseInt(formData.get('jumlah')).toLocaleString('id-ID') + ' berhasil diproses!');
            window.location.href = '<?= site_url('admin/keuangan-anggota') ?>';
        } else {
            alert('Gagal: ' + (data.message || 'Terjadi kesalahan'));
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    } catch (err) {
        alert('Error koneksi: ' + err.message);
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});
</script>
<?= $this->endSection() ?>
