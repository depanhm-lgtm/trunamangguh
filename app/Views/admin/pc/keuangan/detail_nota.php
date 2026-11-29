<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Detail Nota</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item text-muted">Admin</li>
                    <li class="breadcrumb-item text-muted">Keuangan</li>
                    <li class="breadcrumb-item active text-primary" aria-current="page"><?= $nota['kode_nota'] ?></li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/finance') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <button class="btn btn-sm btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak Nota</button>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg print-area position-relative overflow-hidden">
                <div class="card-body receipt-body position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="receipt-mark">TD</div>
                            <div>
                                <div class="receipt-org">ORGANISASI ST. YOWANA KARYA</div>
                                <div class="receipt-org-sub">Desa Manguh, Kecamatan Kintamani</div>
                                <div class="receipt-org-sub">TRUNA DESA MANGUH</div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="receipt-title">NOTA TRANSAKSI</div>
                            <div class="receipt-meta">
                                <div><span class="receipt-meta-k">Kode Nota</span><span class="receipt-meta-sep">:</span><span class="receipt-meta-v"><?= esc($nota['kode_nota']) ?></span></div>
                                <div><span class="receipt-meta-k">Tgl</span><span class="receipt-meta-sep">:</span><span class="receipt-meta-v"><?= date('d/m/Y H:i', strtotime($nota['tanggal_nota'] ?? $nota['created_at'])) ?></span></div>
                                <div><span class="receipt-meta-k">Jenis</span><span class="receipt-meta-sep">:</span><span class="receipt-meta-v text-uppercase"><?= esc($nota['jenis_nota'] ?? 'UMUM') ?></span></div>
                            </div>
                        </div>
                    </div>

                    <div class="receipt-rule"></div>

                    <div class="row g-3 mt-3">
                        <div class="col-12">
                            <div class="receipt-box">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="receipt-row">
                                            <div class="receipt-label">Kode Transaksi</div>
                                            <div class="receipt-value"><?= esc($trx['kode_transaksi'] ?? '-') ?></div>
                                        </div>
                                        <?php if(!empty($trx['anggota_id'])): ?>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Kode Anggota</div>
                                            <div class="receipt-value"><?= esc($trx['anggota_kode'] ?? '-') ?></div>
                                        </div>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Nama Anggota</div>
                                            <div class="receipt-value fw-bold"><?= esc($trx['anggota_nama'] ?? '-') ?></div>
                                        </div>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Jabatan</div>
                                            <div class="receipt-value"><?= esc($trx['anggota_jabatan'] ?? '-') ?></div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-6">
                                        <div class="receipt-row">
                                            <div class="receipt-label">Arus Kas</div>
                                            <div class="receipt-value text-uppercase">
                                                <?php if(($trx['jenis_transaksi'] ?? '') === 'pemasukan'): ?>
                                                    UANG MASUK
                                                <?php elseif(($trx['jenis_transaksi'] ?? '') === 'pengeluaran'): ?>
                                                    UANG KELUAR
                                                <?php else: ?>
                                                    <?= esc($nota['jenis_nota'] ?? 'UMUM') ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Status</div>
                                            <div class="receipt-value text-uppercase">
                                                <?php
                                                    $st = $trx['status_bayar'] ?? ($nota['status'] ?? 'selesai');
                                                    $st = ($st === 'selesai') ? 'lunas' : $st;
                                                ?>
                                                <?= esc($st) ?>
                                            </div>
                                        </div>
                                        <?php if(!empty($nota['nomor_struk'])): ?>
                                        <div class="receipt-row">
                                            <div class="receipt-label">No. Struk</div>
                                            <div class="receipt-value"><?= esc($nota['nomor_struk']) ?></div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="receipt-amount-box">
                                <div>
                                    <div class="receipt-amount-label">TOTAL NETTO</div>
                                    <div class="receipt-amount-sub">Total setelah pajak & potongan</div>
                                </div>
                                <div class="receipt-amount">Rp <?= number_format(($nota['total_netto'] ?? $nota['total_nominal'] ?? 0), 0, ',', '.') ?>,-</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="receipt-box">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div style="flex: 1;">
                                        <div class="receipt-label mb-1">Keterangan</div>
                                        <div class="receipt-notes"><?= nl2br(esc($nota['keterangan'] ?? '-')) ?></div>
                                    </div>
                                    <div class="receipt-breakdown">
                                        <div class="receipt-label mb-1">Rincian</div>
                                        <?php
                                            $bruto = (float) ($nota['total_bruto'] ?? ($nota['total_nominal'] ?? 0));
                                            $pajakPersen = $nota['pajak_persen'] ?? null;
                                            $pajakNominal = (float) ($nota['pajak_nominal'] ?? 0);
                                            $potAdmin = (float) ($nota['potongan_admin'] ?? 0);
                                            $potLain = (float) ($nota['potongan_lain'] ?? 0);
                                            $netto = (float) ($nota['total_netto'] ?? ($nota['total_nominal'] ?? 0));
                                        ?>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Bruto</div>
                                            <div class="receipt-value">Rp <?= number_format($bruto, 0, ',', '.') ?></div>
                                        </div>
                                        <?php if($pajakPersen !== null && $pajakNominal > 0): ?>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Pajak (<?= number_format((float) $pajakPersen, 2, ',', '.') ?>%)</div>
                                            <div class="receipt-value">- Rp <?= number_format($pajakNominal, 0, ',', '.') ?></div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if($potAdmin > 0): ?>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Pot. Admin</div>
                                            <div class="receipt-value">- Rp <?= number_format($potAdmin, 0, ',', '.') ?></div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if($potLain > 0): ?>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Pot. Lain</div>
                                            <div class="receipt-value">- Rp <?= number_format($potLain, 0, ',', '.') ?></div>
                                        </div>
                                        <?php endif; ?>
                                        <div class="receipt-row">
                                            <div class="receipt-label">Netto</div>
                                            <div class="receipt-value fw-bold">Rp <?= number_format($netto, 0, ',', '.') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="receipt-rule mt-4"></div>

                    <div class="row mt-4">
                        <div class="col-6 text-center">
                            <div class="receipt-sign-title">Diterima Oleh</div>
                            <div class="receipt-sign-space"></div>
                            <div class="receipt-sign-name">Petugas</div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="receipt-sign-title">Disetujui Oleh</div>
                            <div class="receipt-sign-space"></div>
                            <div class="receipt-sign-name">Kelian</div>
                        </div>
                    </div>

                    <div class="text-center mt-4 receipt-foot">
                        <div class="receipt-foot-line">Dokumen ini sah dan dicetak secara komputerisasi.</div>
                        <div class="receipt-foot-line"><?= date('d/m/Y H:i:s') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-dashed {
    border-style: dashed !important;
}

.print-area::before {
    content: "";
    position: absolute;
    top: -80%;
    left: -80%;
    width: 260%;
    height: 260%;
    pointer-events: none;
    z-index: 1;
    opacity: 0.03;
    transform: rotate(-30deg);
    transform-origin: center;
    background-repeat: repeat;
    background-size: 220px 40px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='40'%3E%3Ctext x='0' y='26' fill='%23000' font-size='18' font-weight='900' font-style='italic'%3ETRUNA%20DESA%20MANGUH%3C/text%3E%3C/svg%3E");
}

.receipt-body {
    position: relative;
    z-index: 2;
}

.receipt-body {
    z-index: 2;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    padding: 44px;
    position: relative;
}

.receipt-mark {
    width: 44px;
    height: 44px;
    border: 2px solid #111;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    letter-spacing: 1px;
}

.receipt-org {
    font-weight: 900;
    letter-spacing: 0.5px;
}

.receipt-org-sub {
    font-size: 12px;
    opacity: 0.85;
}

.receipt-title {
    font-weight: 900;
    letter-spacing: 1px;
    font-size: 14px;
}

.receipt-meta {
    font-size: 12px;
    margin-top: 6px;
}

.receipt-meta-k {
    display: inline-block;
    width: 90px;
    opacity: 0.7;
}

.receipt-meta-sep {
    display: inline-block;
    width: 12px;
    text-align: center;
    opacity: 0.7;
}

.receipt-meta-v {
    font-weight: 700;
}

.receipt-rule {
    height: 0;
    border-top: 2px dashed #111;
}

.receipt-box {
    border: 2px solid #111;
    border-radius: 10px;
    padding: 14px 14px;
    background: rgba(255, 255, 255, 0.75);
}

.receipt-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 4px 0;
}

.receipt-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    opacity: 0.75;
}

.receipt-value {
    font-size: 12px;
    text-align: right;
    word-break: break-word;
}

.receipt-amount-box {
    border: 2px solid #111;
    border-radius: 10px;
    padding: 14px 14px;
    background: rgba(255, 255, 255, 0.88);
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 12px;
}

.receipt-amount-label {
    font-weight: 900;
    letter-spacing: 1px;
    font-size: 13px;
}

.receipt-amount-sub {
    font-size: 11px;
    opacity: 0.75;
    margin-top: 2px;
}

.receipt-amount {
    font-weight: 900;
    font-size: 22px;
}

.receipt-breakdown {
    width: 220px;
    border-left: 2px dashed #111;
    padding-left: 12px;
}

.receipt-notes {
    font-style: italic;
    font-size: 12px;
    line-height: 1.4;
    margin-top: 6px;
}

.receipt-sign-title {
    font-size: 12px;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.receipt-sign-space {
    height: 48px;
}

.receipt-sign-name {
    display: inline-block;
    padding: 6px 22px;
    border-bottom: 2px solid #111;
    font-weight: 800;
    font-size: 12px;
}

.receipt-foot {
    opacity: 0.75;
    font-size: 11px;
}

.receipt-foot-line {
    line-height: 1.35;
}

@media print {
    body * {
        visibility: hidden;
    }
    .print-area, .print-area * {
        visibility: visible;
    }
    .print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none !important;
        border: none !important;
        background-color: white !important;
        -webkit-print-color-adjust: exact;
    }
    .btn, .breadcrumb, nav {
        display: none !important;
    }
    .print-area::before {
        opacity: 0.04 !important;
    }
}
</style>
<?= $this->endSection() ?>
