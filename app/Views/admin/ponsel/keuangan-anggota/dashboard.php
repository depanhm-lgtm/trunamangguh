<?= $this->extend('admin/ponsel/layouts/layout') ?>

<?= $this->section('content') ?>

<?php
    $grandTotalDenda = 0;
    $grandTotalSisa = 0;
    foreach ($anggotaAktif as $a) {
        $grandTotalDenda += ($a['total_denda'] ?? 0);
        $grandTotalSisa += ($a['sisa_denda'] ?? 0);
    }
?>

<!-- Header Summary Card -->
<div class="ponsel-card" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color:#ffffff;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="text-white-50 small text-uppercase fw-bold" style="letter-spacing: 0.5px;">Rekap Tagihan Denda</span>
        <span class="badge bg-danger text-white">Belum Lunas</span>
    </div>
    <h3 class="fw-bold mb-3 text-warning">Rp <?= number_format($grandTotalSisa, 0, ',', '.') ?></h3>
    <div class="d-flex justify-content-between pt-2 border-top border-secondary small text-white-50">
        <span>Total Denda: Rp <?= number_format($grandTotalDenda, 0, ',', '.') ?></span>
        <span><?= count($anggotaAktif) ?> Anggota</span>
    </div>
</div>

<!-- Search Box -->
<div class="mb-3">
    <div class="input-group input-group-sm">
        <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3 text-muted">
            <i class="bi bi-search"></i>
        </span>
        <input type="text" id="searchFinanceMember" class="form-control bg-white border-start-0 rounded-end-pill py-2" placeholder="Cari nama anggota..." onkeyup="filterFinanceMembers()">
    </div>
</div>

<!-- Member Finance Cards -->
<div id="financeMemberList">
    <?php foreach ($anggotaAktif as $a): ?>
        <?php 
            $sisa = $a['sisa_denda'] ?? 0;
            $hasDebt = $sisa > 0;
        ?>
        <div class="ponsel-member-card finance-item" data-name="<?= strtolower(esc($a['nama'])) ?>">
            <div class="ponsel-member-info">
                <div class="ponsel-avatar" style="<?= $hasDebt ? 'background: linear-gradient(135deg, #f59e0b, #d97706);' : 'background: linear-gradient(135deg, #10b981, #059669);' ?>">
                    <?= strtoupper(substr($a['nama'], 0, 1)) ?>
                </div>
                <div>
                    <div class="ponsel-member-name"><?= esc($a['nama']) ?></div>
                    <div class="ponsel-member-sub">
                        <?php if ($hasDebt): ?>
                            <span class="text-danger fw-bold">Sisa: Rp <?= number_format($sisa, 0, ',', '.') ?></span>
                        <?php else: ?>
                            <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Lunas</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div>
                <?php if ($hasDebt): ?>
                    <a href="<?= base_url('admin/keuangan-anggota/bayar-denda/' . $a['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1" style="font-size: 0.75rem; font-weight:600;">
                        <i class="bi bi-cash-coin me-1"></i> Bayar
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('admin/members/' . $a['id'] . '/detail') ?>" class="btn btn-sm btn-light border rounded-pill px-3 py-1 text-muted" style="font-size: 0.75rem;">
                        Detail
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function filterFinanceMembers() {
    const q = document.getElementById('searchFinanceMember').value.toLowerCase().trim();
    const items = document.querySelectorAll('.finance-item');

    items.forEach(item => {
        const name = item.getAttribute('data-name');
        if (name.includes(q)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
<?= $this->endSection() ?>
