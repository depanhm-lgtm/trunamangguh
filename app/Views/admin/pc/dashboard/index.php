<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<style>
    .stat-card {
        border-radius: var(--radius-lg);
        transition: transform var(--transition-base), box-shadow var(--transition-base);
        overflow: hidden;
        position: relative;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
    }
    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 150px; height: 150px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        transform: translate(30%, -30%);
    }
    .chart-container {
        border-radius: var(--radius-lg);
        background: var(--bg-surface);
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    }
    .stat-card-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    }
    .stat-card-success {
        background: linear-gradient(135deg, var(--green-500) 0%, var(--green-600) 100%);
    }
    .stat-card-danger {
        background: linear-gradient(135deg, var(--red-500) 0%, var(--red-600) 100%);
    }
    .stat-card-warning {
        background: linear-gradient(135deg, var(--orange-500) 0%, var(--orange-600) 100%);
    }
</style>

<div class="container-fluid p-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-primary); letter-spacing: -0.5px;">Overview Sistem</h2>
            <p class="text-muted mb-0" style="font-size: 0.95rem;">Pantau aktivitas dan metrik utama organisasi Anda hari ini.</p>
        </div>
        <div>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="loadDashboardData()" style="font-weight: 500;">
                <i class="bi bi-arrow-clockwise me-2"></i> Sinkronisasi Data
            </button>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <!-- Saldo -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-card-primary border-0 shadow-sm text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-uppercase mb-0 opacity-75 fw-bold" style="letter-spacing: 1px; font-size: 0.8rem;">Total Saldo Kas</h6>
                        <div class="bg-white bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0" id="statBalance" style="font-size: 2rem;">Rp 0</h3>
                </div>
            </div>
        </div>

        <!-- Pemasukan -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-card-success border-0 shadow-sm text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-uppercase mb-0 opacity-75 fw-bold" style="letter-spacing: 1px; font-size: 0.8rem;">Pemasukan (Bulan Ini)</h6>
                        <div class="bg-white bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-graph-up-arrow fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0" id="statIncome" style="font-size: 2rem;">Rp 0</h3>
                </div>
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-card-danger border-0 shadow-sm text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-uppercase mb-0 opacity-75 fw-bold" style="letter-spacing: 1px; font-size: 0.8rem;">Pengeluaran (Bulan Ini)</h6>
                        <div class="bg-white bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-graph-down-arrow fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0" id="statExpense" style="font-size: 2rem;">Rp 0</h3>
                </div>
            </div>
        </div>

        <!-- Denda -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-card-warning border-0 shadow-sm text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-uppercase mb-0 opacity-75 fw-bold" style="letter-spacing: 1px; font-size: 0.8rem;">Tunggakan Denda</h6>
                        <div class="bg-white bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-exclamation-triangle fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0" id="statFines" style="font-size: 2rem;">Rp 0</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <!-- Chart Keuangan -->
        <div class="col-lg-8">
            <div class="chart-container h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0" style="color: var(--text-primary);">Analitik Arus Kas</h5>
                    <span class="badge bg-light text-muted border px-3 py-2 rounded-pill">6 Bulan Terakhir</span>
                </div>
                <div style="height: 300px;">
                    <canvas id="financeChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Chart Kehadiran -->
        <div class="col-lg-4">
            <div class="chart-container h-100 d-flex flex-column">
                <h5 class="fw-bold mb-4" style="color: var(--text-primary);">Rasio Kehadiran</h5>
                <div style="height: 220px; position: relative;">
                    <canvas id="attendanceChart"></canvas>
                </div>
                <div class="mt-auto pt-4 text-center">
                    <div class="d-flex justify-content-center gap-4 mb-3">
                        <div>
                            <i class="bi bi-circle-fill text-success small me-1"></i> <span class="fw-medium text-muted">Hadir</span>
                        </div>
                        <div>
                            <i class="bi bi-circle-fill text-danger small me-1"></i> <span class="fw-medium text-muted">Mangkir</span>
                        </div>
                    </div>
                    <div class="p-3 rounded-3" style="background: var(--bg-secondary); border: 1px dashed var(--border);">
                        <span class="d-block text-muted small fw-bold mb-1 text-uppercase">Potensi Denda Terkumpul</span>
                        <h4 class="fw-bold text-danger mb-0" id="attendanceTotalFines">Rp 0</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Terakhir -->
    <div class="row">
        <div class="col-12">
            <h5 class="fw-bold mb-3" style="color: var(--text-primary);">Aktivitas Keuangan Terbaru</h5>
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100">
                    <thead style="color: var(--text-tertiary); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Tipe Transaksi</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody id="recentTransactionsTable">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Require CountUp JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.0/countUp.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
});

function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
}

function loadDashboardData() {
    // 1. Statistics
    fetch('<?= base_url('admin/dashboard/getStatistics') ?>')
        .then(r => r.json())
        .then(data => {
            if(data.error) return;
            // Update simple text if CountUp fails, but try CountUp first
            document.getElementById('statBalance').textContent = formatRupiah(data.balance);
            document.getElementById('statIncome').textContent = formatRupiah(data.totalIncome);
            document.getElementById('statExpense').textContent = formatRupiah(data.totalExpense);
            document.getElementById('statFines').textContent = formatRupiah(data.outstandingFines);
        });

    // 2. Finance Chart
    fetch('<?= base_url('admin/dashboard/getFinanceChart') ?>')
        .then(r => r.json())
        .then(data => {
            if(data.error) return;
            const ctx = document.getElementById('financeChart');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Pemasukan',
                        data: data.income,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#10b981',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y'
                    }, {
                        label: 'Pengeluaran',
                        data: data.expense,
                        borderColor: '#f43f5e',
                        backgroundColor: 'rgba(244, 63, 94, 0.1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#f43f5e',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y'
                    }, {
                        label: 'Denda Terkumpul',
                        data: data.fines,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.15)',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#f59e0b',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        tension: 0.4,
                        fill: false,
                        yAxisID: 'y'
                    }, {
                        label: 'Rasio Kehadiran (%)',
                        data: data.attendanceRate,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#3b82f6',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        tension: 0.3,
                        fill: false,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8 } }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            border: { dash: [4, 4] },
                            grid: { color: '#f1f5f9' },
                            beginAtZero: true,
                            title: { display: true, text: 'Rupiah (Rp)' }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            border: { display: false },
                            grid: { display: false },
                            beginAtZero: true,
                            max: 100,
                            title: { display: true, text: 'Persentase (%)' },
                            ticks: { callback: function(v) { return v + '%'; } }
                        }
                    },
                    interaction: { mode: 'index', intersect: false }
                }
            });
        });

    // 3. Attendance Chart
    fetch('<?= base_url('admin/dashboard/getAttendanceByMonth') ?>')
        .then(r => r.json())
        .then(data => {
            if(data.error) return;
            const ctx = document.getElementById('attendanceChart');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Tidak Hadir'],
                    datasets: [{
                        data: [data.present, data.absent],
                        backgroundColor: ['#10b981', '#f43f5e'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '80%',
                    plugins: { legend: { display: false }, tooltip: { padding: 12 } }
                }
            });
            document.getElementById('attendanceTotalFines').textContent = formatRupiah(data.totalFines);
        });

    // 4. Recent Transactions
    fetch('<?= base_url('admin/dashboard/getRecentTransactions') ?>')
        .then(r => r.json())
        .then(data => {
            if(data.error) return;
            const tbody = document.getElementById('recentTransactionsTable');
            tbody.innerHTML = '';
            
            if (data.items.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas transaksi</td></tr>';
                return;
            }

            data.items.forEach(item => {
                const isIncome = parseFloat(item.income_amount) > 0;
                const amount = isIncome ? item.income_amount : item.expense_amount;
                const color = isIncome ? 'text-success' : 'text-danger';
                const sign = isIncome ? '+' : '-';
                const badgeClass = isIncome ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger';
                const typeText = isIncome ? 'Pemasukan' : 'Pengeluaran';
                
                const row = `
                    <tr>
                        <td class="text-muted fw-medium">${item.date}</td>
                        <td class="fw-bold text-dark">${item.description}</td>
                        <td><span class="badge ${badgeClass} rounded-pill px-3 py-2 border-0">${typeText}</span></td>
                        <td class="text-end ${color} fw-bold" style="font-size: 1.1rem;">${sign} ${formatRupiah(amount)}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        });
}
</script>
<?= $this->endSection() ?>
