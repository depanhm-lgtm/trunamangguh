<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Laporan Keuangan & Transaksi</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item text-muted">Admin</li>
                    <li class="breadcrumb-item text-muted">Keuangan</li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Laporan</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('admin/finance/export-pdf') ?>" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF Lengkap</a>
            <button class="btn btn-sm btn-outline-success" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak</button>
        </div>
    </div>

    <!-- Filter & Summary -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form class="row g-3 align-items-end" method="get">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Bulan</label>
                    <select class="form-select" name="month">
                        <?php for($m=1; $m<=12; $m++): ?>
                            <option value="<?= $m ?>" <?= $m == $month ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Tahun</label>
                    <select class="form-select" name="year">
                        <?php for($y=date('Y'); $y>=date('Y')-5; $y--): ?>
                            <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter me-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-table me-2"></i>Rincian Transaksi Bulanan</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Tanggal</th>
                            <th>Kode</th>
                            <th>Keterangan</th>
                            <th class="text-end text-success">Pemasukan</th>
                            <th class="text-end text-danger">Pengeluaran</th>
                            <th class="text-end pe-4 fw-bold">Saldo Berjalan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $balance = 0;
                        $totalIn = 0;
                        $totalOut = 0;
                        
                        if(empty($transactions)): ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">Tidak ada transaksi pada periode ini.</td></tr>
                        <?php else: 
                            foreach ($transactions as $t): 
                                $in = $t['jumlah_pemasukan'];
                                $out = $t['jumlah_pengeluaran'];
                                $balance += ($in - $out);
                                $totalIn += $in;
                                $totalOut += $out;
                        ?>
                        <tr>
                            <td class="ps-4"><?= date('d/m/Y', strtotime($t['tanggal_transaksi'])) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= esc($t['kode_transaksi']) ?></span></td>
                            <td>
                                <div class="text-dark fw-medium"><?= esc($t['deskripsi']) ?></div>
                                <?php if($t['jenis_transaksi'] == 'pemasukan' && $t['penerima_id']): ?>
                                    <div class="small text-muted"><i class="bi bi-person me-1"></i>Diterima: Kelian ID <?= $t['penerima_id'] ?></div>
                                <?php elseif($t['jenis_transaksi'] == 'pengeluaran' && $t['pemberi_id']): ?>
                                    <div class="small text-muted"><i class="bi bi-person me-1"></i>Diserahkan: Kelian ID <?= $t['pemberi_id'] ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-success"><?= $in > 0 ? '+ '.number_format($in, 0, ',', '.') : '-' ?></td>
                            <td class="text-end text-danger"><?= $out > 0 ? '- '.number_format($out, 0, ',', '.') : '-' ?></td>
                            <td class="text-end pe-4 fw-bold">Rp <?= number_format($balance, 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                    <tfoot class="bg-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-end pe-3">Total Periode Ini:</td>
                            <td class="text-end text-success">Rp <?= number_format($totalIn, 0, ',', '.') ?></td>
                            <td class="text-end text-danger">Rp <?= number_format($totalOut, 0, ',', '.') ?></td>
                            <td class="text-end pe-4 text-primary">Surplus: Rp <?= number_format($totalIn - $totalOut, 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Rincian Global Kegiatan & Absen -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom">
             <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-list-check me-2"></i>Rincian Global Kegiatan & Absensi</h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info small"><i class="bi bi-info-circle me-1"></i> Fitur rincian global absensi per kegiatan sedang dalam pengembangan tahap lanjut. Saat ini Anda dapat melihat rekapitulasi pada menu Sistem Rotasi.</div>
            <a href="<?= base_url('admin/sistem-rotasi') ?>" class="btn btn-outline-primary btn-sm">Lihat Rekap Rotasi</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
