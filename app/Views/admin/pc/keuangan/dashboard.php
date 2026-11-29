<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<style>
    .finance-card {
        border-radius: 16px;
        transition: all 0.3s ease;
        border: none;
        overflow: hidden;
        position: relative;
    }
    .finance-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
    }
    .finance-card::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 120px; height: 120px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        transform: translate(30%, -30%);
    }
    .btn-action-finance {
        border-radius: 10px;
        font-weight: 500;
        padding: 0.5rem 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }
    .btn-action-finance:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .fund-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    .fund-card:hover {
        border-color: #e2e8f0;
        box-shadow: 0 10px 20px rgba(0,0,0,0.03);
    }
</style>

<div class="container-fluid p-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <h2 class="mb-1 fw-bold" style="color: #1e293b; letter-spacing: -0.5px;">Dashboard Keuangan</h2>
            <p class="text-muted mb-0 small">Kelola arus kas, dana, dan transaksi organisasi secara transparan.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('admin/finance/create-income') ?>" class="btn btn-success btn-action-finance text-white">
                <i class="bi bi-arrow-down-circle"></i> Pemasukan
            </a>
            <a href="<?= base_url('admin/finance/create-expense') ?>" class="btn btn-danger btn-action-finance text-white">
                <i class="bi bi-arrow-up-circle"></i> Pengeluaran
            </a>
            <a href="<?= base_url('admin/finance/create-loan') ?>" class="btn btn-warning btn-action-finance text-dark">
                <i class="bi bi-cash-stack"></i> Pinjaman
            </a>
            <a href="<?= site_url('admin/finance/export-pdf') ?>" class="btn btn-outline-danger btn-action-finance">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
            <div class="dropdown">
                <button class="btn btn-light border btn-action-finance" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i> Lainnya
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 rounded-3">
                    <li><a class="dropdown-item py-2" href="<?= site_url('admin/finance/export-pdf') ?>"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i> Export PDF Lengkap</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('admin/finance/create-installment') ?>"><i class="bi bi-receipt-cutoff me-2 text-muted"></i> Cicilan Pinjaman</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('admin/finance/transactions') ?>"><i class="bi bi-table me-2 text-muted"></i> Riwayat Transaksi</a></li>
                </ul>
            </div>
        </div>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 border-0 d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-3 text-success"></i> 
            <div class="fw-medium"><?= session()->getFlashdata('success') ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Summary Cards -->
    <div class="row g-4 mb-5">
        <!-- Saldo Kas -->
        <div class="col-xl-3 col-md-6">
            <div class="card finance-card shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: 1px solid rgba(255,255,255,0.1);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-uppercase small fw-bold opacity-75" style="letter-spacing: 1px;">Total Saldo Kas</div>
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-wallet2 fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0">Rp <?= number_format($summary['balance'], 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <!-- Pemasukan -->
        <div class="col-xl-3 col-md-6">
            <div class="card finance-card shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); border: 1px solid rgba(255,255,255,0.1);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-uppercase small fw-bold opacity-75" style="letter-spacing: 1px;">Pemasukan (Bulan Ini)</div>
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-graph-up-arrow fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1">Rp <?= number_format($summary['income_month'], 0, ',', '.') ?></h3>
                    <div class="small opacity-75">Total: Rp <?= number_format($summary['income_total'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="col-xl-3 col-md-6">
            <div class="card finance-card shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #be123c 0%, #9f1239 100%); border: 1px solid rgba(255,255,255,0.1);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-uppercase small fw-bold opacity-75" style="letter-spacing: 1px;">Pengeluaran (Bulan Ini)</div>
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-graph-down-arrow fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1">Rp <?= number_format($summary['expense_month'], 0, ',', '.') ?></h3>
                    <div class="small opacity-75">Total: Rp <?= number_format($summary['expense_total'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <!-- Status Arus Kas -->
        <div class="col-xl-3 col-md-6">
            <div class="card finance-card shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 1px solid rgba(255,255,255,0.1);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-uppercase small fw-bold opacity-75" style="letter-spacing: 1px;">Surplus/Defisit (Bln Ini)</div>
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-activity fs-5"></i>
                        </div>
                    </div>
                    <?php $diff = $summary['income_month'] - $summary['expense_month']; ?>
                    <h3 class="fw-bold mb-0">
                        <?= $diff >= 0 ? '+' : '' ?>Rp <?= number_format($diff, 0, ',', '.') ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>



    <!-- Pinjaman / Piutang Section -->
    <?php if (($pinjaman_stats['total_pinjaman'] ?? 0) > 0): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 py-4 d-flex flex-row align-items-center justify-content-between rounded-top-4">
                    <h5 class="m-0 fw-bold text-dark"><i class="bi bi-cash-stack me-2 text-warning"></i>Pinjaman Anggota (Piutang)</h5>
                    <a href="<?= base_url('admin/finance/create-loan') ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                        <i class="bi bi-plus-circle me-1"></i> Catat Pinjaman
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-4 mb-4">
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-warning bg-opacity-10 rounded-4">
                                <h6 class="text-warning fw-bold mb-1">Total Pinjaman Aktif</h6>
                                <h4 class="fw-bold text-dark mb-0"><?= number_format($pinjaman_stats['total_pinjaman'], 0, ',', '.') ?></h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-primary bg-opacity-10 rounded-4">
                                <h6 class="text-primary fw-bold mb-1">Total Nilai Pinjaman</h6>
                                <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($pinjaman_stats['total_pinjam'], 0, ',', '.') ?></h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-success bg-opacity-10 rounded-4">
                                <h6 class="text-success fw-bold mb-1">Total Sudah Bayar</h6>
                                <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($pinjaman_stats['total_bayar'], 0, ',', '.') ?></h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-danger bg-opacity-10 rounded-4">
                                <h6 class="text-danger fw-bold mb-1">Sisa Tagihan</h6>
                                <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($pinjaman_stats['total_sisa'], 0, ',', '.') ?></h4>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($active_loans)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Kode</th>
                                    <th>Anggota</th>
                                    <th class="text-end">Jumlah Pinjaman</th>
                                    <th class="text-end">Sisa Tagihan</th>
                                    <th class="text-center">Progress</th>
                                    <th class="text-center">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($active_loans as $loan): ?>
                                <?php
                                    $progress = $loan['jumlah_pinjaman'] > 0
                                        ? round(($loan['jumlah_pembayaran'] ?? 0) / $loan['jumlah_pinjaman'] * 100, 1)
                                        : 0;
                                    $progressClass = $progress >= 75 ? 'success' : ($progress >= 50 ? 'warning' : 'danger');
                                ?>
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge bg-light text-dark border"><?= esc($loan['kode_pinjaman']) ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold"><?= esc($loan['nama_lengkap'] ?? '-') ?></span>
                                            <small class="text-muted">(<?= esc($loan['kode_anggota'] ?? '-') ?>)</small>
                                        </div>
                                    </td>
                                    <td class="text-end fw-semibold">Rp <?= number_format($loan['jumlah_pinjaman'], 0, ',', '.') ?></td>
                                    <td class="text-end fw-semibold text-danger">Rp <?= number_format($loan['sisa_tagihan'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <div class="progress" style="width: 80px; height: 8px;">
                                                <div class="progress-bar bg-<?= $progressClass ?>" style="width: <?= $progress ?>%"></div>
                                            </div>
                                            <small class="text-muted"><?= $progress ?>%</small>
                                        </div>
                                    </td>
                                    <td class="text-center text-muted small"><?= date('d/m/Y', strtotime($loan['tanggal_transaksi'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-check-circle fs-1 mb-3 d-block text-success"></i>
                        Semua pinjaman sudah lunas
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Content Row -->
    <div class="row g-4">
        <!-- Area Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 h-100 rounded-4">
                <div class="card-header bg-white border-0 py-4 d-flex flex-row align-items-center justify-content-between rounded-top-4">
                    <h5 class="m-0 fw-bold text-dark">Grafik Arus Kas (12 Bulan)</h5>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="myAreaChart" style="height: 320px; width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 h-100 rounded-4">
                <div class="card-header bg-white border-0 py-4 d-flex flex-row align-items-center justify-content-between rounded-top-4">
                    <h5 class="m-0 fw-bold text-dark">Transaksi Terakhir</h5>
                    <a href="<?= base_url('admin/finance/transactions') ?>" class="btn btn-sm btn-light rounded-pill px-3">Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush px-2 pb-2">
                        <?php if(empty($recent_transactions)): ?>
                            <div class="text-center p-5 text-muted">Belum ada aktivitas transaksi</div>
                        <?php else: ?>
                            <?php foreach($recent_transactions as $t): ?>
                            <?php $isIncome = $t['transaction_type'] == 'pemasukan'; ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-3 border-0 mb-2 rounded-3 bg-light">
                                <div class="d-flex align-items-center gap-3" style="max-width: 65%;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 <?= $isIncome ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?>" style="width: 40px; height: 40px;">
                                        <i class="bi <?= $isIncome ? 'bi-arrow-down-left' : 'bi-arrow-up-right' ?>"></i>
                                    </div>
                                    <div class="d-flex flex-column overflow-hidden">
                                        <span class="text-truncate fw-bold text-dark" title="<?= esc($t['description']) ?>"><?= esc($t['description']) ?></span>
                                        <small class="text-muted">
                                            <?= date('d M Y', strtotime($t['transaction_date'])) ?>
                                            <?php
                                                $dk = (string) ($t['dana_kas'] ?? 'pendapatan');
                                                $b = $dk === 'denda' ? 'text-warning' : ($dk === 'sumbangan' ? 'text-info' : 'text-success');
                                            ?>
                                            <i class="bi bi-circle-fill ms-2 me-1" style="font-size: 5px;"></i><span class="<?= $b ?>"><?= ucfirst($dk) ?></span>
                                        </small>
                                    </div>
                                </div>
                                <div class="text-end fw-bold <?= $isIncome ? 'text-success' : 'text-danger' ?>">
                                    <?= $isIncome ? '+' : '-' ?> <?= number_format($isIncome ? $t['income_amount'] : $t['expense_amount'], 0, ',', '.') ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Set new default font family and font color to mimic Bootstrap's default styling
    Chart.defaults.font.family = 'Inter, -apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';
    Chart.defaults.color = '#858796';

    var ctx = document.getElementById("myAreaChart");
    var myLineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart['labels'] ?? []) ?>,
            datasets: [{
                label: "Pemasukan",
                lineTension: 0.3,
                backgroundColor: "rgba(28, 200, 138, 0.05)",
                borderColor: "rgba(28, 200, 138, 1)",
                pointRadius: 3,
                pointBackgroundColor: "rgba(28, 200, 138, 1)",
                pointBorderColor: "rgba(28, 200, 138, 1)",
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "rgba(28, 200, 138, 1)",
                pointHoverBorderColor: "rgba(28, 200, 138, 1)",
                pointHitRadius: 10,
                pointBorderWidth: 2,
                data: <?= json_encode($chart['income'] ?? []) ?>,
            },
            {
                label: "Pengeluaran",
                lineTension: 0.3,
                backgroundColor: "rgba(231, 74, 59, 0.05)",
                borderColor: "rgba(231, 74, 59, 1)",
                pointRadius: 3,
                pointBackgroundColor: "rgba(231, 74, 59, 1)",
                pointBorderColor: "rgba(231, 74, 59, 1)",
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "rgba(231, 74, 59, 1)",
                pointHoverBorderColor: "rgba(231, 74, 59, 1)",
                pointHitRadius: 10,
                pointBorderWidth: 2,
                data: <?= json_encode($chart['expense'] ?? []) ?>,
            }],
        },
        options: {
            maintainAspectRatio: false,
            layout: {
                padding: { left: 10, right: 25, top: 25, bottom: 0 }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { maxTicksLimit: 7 }
                },
                y: {
                    ticks: {
                        maxTicksLimit: 5,
                        padding: 10,
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: { color: "rgb(234, 236, 244)", zeroLineColor: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2], zeroLineBorderDash: [2] }
                },
            },
            plugins: {
                legend: { display: true },
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyColor: "#858796",
                    titleMarginBottom: 10,
                    titleColor: '#6e707e',
                    titleFont: { size: 14 },
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    intersect: false,
                    mode: 'index',
                    caretPadding: 10,
                    callbacks: {
                        label: function(context) {
                            var label = context.dataset.label || '';
                            if (label) { label += ': '; }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
});
</script>
<?= $this->endSection() ?>
