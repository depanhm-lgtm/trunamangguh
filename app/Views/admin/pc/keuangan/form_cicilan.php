<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning text-dark">
            <h6 class="m-0 font-weight-bold">Formulir Cicilan Pinjaman</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/finance/save-installment') ?>" method="post">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Transaksi</label>
                        <input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pilih Pinjaman Aktif</label>
                        <select class="form-select" name="pinjaman_id" id="pinjamanSelect" required>
                            <option value="">-- Pilih Pinjaman --</option>
                            <?php foreach(($pinjamanAktif ?? []) as $p): ?>
                                <option value="<?= $p['id'] ?>" data-sisa="<?= esc($p['sisa_tagihan']) ?>" <?= (count($pinjamanAktif) === 1) ? 'selected' : '' ?>>
                                    <?= esc($p['kode_pinjaman']) ?> | <?= esc($p['kode_anggota'] ?? '') ?> - <?= esc($p['nama_lengkap'] ?? '-') ?> | Sisa: Rp <?= number_format($p['sisa_tagihan'], 0, ',', '.') ?>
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
                        <input type="number" class="form-control form-control-lg fw-bold" name="amount" min="0" required placeholder="0">
                    </div>
                    <div class="form-text">Nominal tidak boleh melebihi sisa pinjaman.</div>
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('admin/finance') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save me-1"></i> Simpan Cicilan</button>
                </div>
            </form>
        </div>
    </div>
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
    select.addEventListener('change', updateSisa);
    updateSisa();
});
</script>
<?= $this->endSection() ?>

