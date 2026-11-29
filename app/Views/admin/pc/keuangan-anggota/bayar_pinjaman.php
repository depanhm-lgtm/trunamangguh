<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= site_url('admin/keuangan-anggota') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <!-- Member Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-person-fill fs-4"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5"><?= esc($anggota['nama_lengkap'] ?? '-') ?></div>
                    <div class="text-muted small"><?= esc($anggota['kode_anggota'] ?? '-') ?> &bull; No. Absen <?= esc($anggota['nomor_absen'] ?? '-') ?> &bull; <?= esc($anggota['nomor_telepon'] ?? '-') ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php if(empty($pinjamanAktif)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i><strong><?= esc($anggota['nama_lengkap']) ?></strong> tidak memiliki pinjaman aktif saat ini.
    </div>
    <?php else: ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning text-dark">
            <h6 class="m-0 font-weight-bold">Formulir Cicilan Pinjaman</h6>
        </div>
        <div class="card-body">
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form id="installmentForm" action="<?= site_url('admin/keuangan-anggota/bayarPinjaman') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="anggota_id" value="<?= (int)($anggota['id'] ?? 0) ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Transaksi</label>
                        <input type="date" class="form-control" name="tanggal_transaksi" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pilih Pinjaman Aktif</label>
                        <select class="form-select" name="pinjaman_id" id="pinjamanSelect" required>
                            <option value="">-- Pilih Pinjaman --</option>
                            <?php foreach($pinjamanAktif as $p): ?>
                                <option value="<?= $p['id'] ?>" data-sisa="<?= esc($p['sisa_tagihan']) ?>" data-jumlah="<?= esc($p['jumlah_pinjaman']) ?>" data-dibayar="<?= esc($p['jumlah_pembayaran']) ?>">
                                    <?= esc($p['kode_pinjaman']) ?> | Sisa: Rp <?= number_format($p['sisa_tagihan'], 0, ',', '.') ?> (Dari Rp <?= number_format($p['jumlah_pinjaman'], 0, ',', '.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Pilih pinjaman yang akan dicicil.</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Sisa Pinjaman</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control" id="sisaPinjaman" value="0" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nominal Cicilan (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control form-control-lg fw-bold" name="jumlah" min="1" required placeholder="0">
                    </div>
                    <div class="form-text">Nominal tidak boleh melebihi sisa pinjaman.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Keterangan (Opsional)</label>
                    <input type="text" class="form-control" name="keterangan" placeholder="Catatan tambahan...">
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= site_url('admin/keuangan-anggota') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save me-1"></i> Simpan Cicilan</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('pinjamanSelect');
    const sisa = document.getElementById('sisaPinjaman');
    function updateSisa() {
        const opt = select.options[select.selectedIndex];
        const val = opt ? opt.getAttribute('data-sisa') : '0';
        sisa.value = Number(val || 0).toLocaleString('id-ID');
    }
    if (select) {
        select.addEventListener('change', updateSisa);
        updateSisa();
    }
});

document.getElementById('installmentForm')?.addEventListener('submit', async function(e) {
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
            alert('Cicilan berhasil dicatat!');
            window.location.href = '<?= site_url('admin/finance/receipts') ?>/' + (parseInt(data.nota_id) || 0);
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
