<?= $this->extend('admin/ponsel/layouts/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Greeting Banner -->
<div class="ponsel-hero">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <span class="badge bg-white text-primary fw-bold mb-2" style="font-size: 0.7rem; padding: 4px 8px; border-radius: 6px;">
                <i class="bi bi-calendar-event me-1"></i> <?= date('d M Y') ?>
            </span>
            <h4 class="mb-1">Halo, <?= esc(session()->get('username') ?: 'Pengurus') ?>! 👋</h4>
            <p class="small">Selamat datang di Panel Absen Truna (Mode Ponsel).</p>
        </div>
        <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px; font-size: 1.25rem; font-weight: 700; flex-shrink: 0;">
            <?= strtoupper(substr(session()->get('username') ?: 'A', 0, 1)) ?>
        </div>
    </div>
    
    <!-- Balance Highlight Inside Hero -->
    <div class="mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.2);">
        <span class="d-block" style="font-size: 0.72rem; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.5px;">Total Saldo Kas Organisasi</span>
        <h3 class="fw-bold mb-0 text-white" id="statBalance">Rp 0</h3>
    </div>
</div>

<!-- Quick Stat Grid (2x2) -->
<div class="ponsel-stat-grid">
    <div class="ponsel-stat-tile">
        <div class="stat-icon" style="background: #dcfce7; color: #16a34a;">
            <i class="bi bi-arrow-down-left"></i>
        </div>
        <span class="stat-label">Pemasukan</span>
        <span class="stat-value text-success" id="statIncome" style="font-size: 1.05rem;">Rp 0</span>
    </div>
    
    <div class="ponsel-stat-tile">
        <div class="stat-icon" style="background: #fee2e2; color: #dc2626;">
            <i class="bi bi-arrow-up-right"></i>
        </div>
        <span class="stat-label">Pengeluaran</span>
        <span class="stat-value text-danger" id="statExpense" style="font-size: 1.05rem;">Rp 0</span>
    </div>

    <div class="ponsel-stat-tile">
        <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
            <i class="bi bi-exclamation-triangle"></i>
        </div>
        <span class="stat-label">Sisa Denda</span>
        <span class="stat-value text-warning" id="statFines" style="font-size: 1.05rem;">Rp 0</span>
    </div>

    <div class="ponsel-stat-tile">
        <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">
            <i class="bi bi-people-fill"></i>
        </div>
        <span class="stat-label">Total Anggota</span>
        <span class="stat-value text-primary" style="font-size: 1.05rem;">45 Orang</span>
    </div>
</div>

<!-- Quick Action Shortcuts -->
<div class="ponsel-card">
    <div class="ponsel-card-title">
        <i class="bi bi-lightning-charge-fill text-warning"></i>
        <span>Aksi Cepat</span>
    </div>
    <div class="ponsel-quick-actions">
        <a href="<?= base_url('admin/attendance') ?>" class="ponsel-action-item">
            <div class="action-icon" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <span class="action-name">Absensi</span>
        </a>
        <a href="<?= base_url('admin/sistem-rotasi') ?>" class="ponsel-action-item">
            <div class="action-icon" style="background: #f3e8ff; color: #9333ea;">
                <i class="bi bi-arrow-repeat"></i>
            </div>
            <span class="action-name">Rotasi</span>
        </a>
        <a href="<?= base_url('admin/keuangan-anggota/ringkasan-denda') ?>" class="ponsel-action-item">
            <div class="action-icon" style="background: #fee2e2; color: #ef4444;">
                <i class="bi bi-receipt"></i>
            </div>
            <span class="action-name">Denda</span>
        </a>
        <a href="<?= base_url('admin/members') ?>" class="ponsel-action-item">
            <div class="action-icon" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-person-lines-fill"></i>
            </div>
            <span class="action-name">Anggota</span>
        </a>
    </div>
</div>

<!-- Transaksi Terbaru (Mobile Feed Style) -->
<div class="ponsel-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="ponsel-card-title mb-0">
            <i class="bi bi-clock-history text-primary"></i>
            <span>Transaksi Terbaru</span>
        </div>
        <a href="<?= base_url('admin/keuangan/riwayat') ?>" class="text-primary text-decoration-none fw-semibold" style="font-size: 0.75rem;">
            Lihat Semua <i class="bi bi-chevron-right"></i>
        </a>
    </div>
    
    <div id="recentTransactionsContainer">
        <!-- Loaded via AJAX -->
        <div class="text-center py-3 text-muted">
            <div class="spinner-border spinner-border-sm text-primary me-1" role="status"></div>
            <span class="small">Memuat transaksi...</span>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    loadPonselDashboard();
});

function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
}

function loadPonselDashboard() {
    // 1. Fetch Statistics
    fetch('<?= base_url('admin/dashboard/getStatistics') ?>')
        .then(r => r.json())
        .then(data => {
            if (data.error) return;
            document.getElementById('statBalance').textContent = formatRupiah(data.balance);
            document.getElementById('statIncome').textContent = formatRupiah(data.totalIncome);
            document.getElementById('statExpense').textContent = formatRupiah(data.totalExpense);
            document.getElementById('statFines').textContent = formatRupiah(data.outstandingFines);
        })
        .catch(err => console.error(err));

    // 2. Fetch Recent Transactions
    fetch('<?= base_url('admin/dashboard/getRecentTransactions') ?>')
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('recentTransactionsContainer');
            if (!container) return;
            
            if (!data || data.length === 0) {
                container.innerHTML = '<p class="text-muted small text-center py-2 mb-0">Belum ada transaksi.</p>';
                return;
            }

            let html = '<div class="d-flex flex-column gap-2">';
            data.slice(0, 5).forEach(tx => {
                const isIncome = tx.tipe === 'masuk';
                const colorClass = isIncome ? 'text-success' : 'text-danger';
                const sign = isIncome ? '+' : '-';
                const icon = isIncome ? 'bi-arrow-down-left-circle-fill text-success' : 'bi-arrow-up-right-circle-fill text-danger';

                html += `
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background:#f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex align-items-center gap-2" style="min-width:0;">
                            <i class="bi ${icon} fs-5 flex-shrink-0"></i>
                            <div class="text-truncate">
                                <div class="fw-semibold text-truncate" style="font-size:0.82rem; color:#1e293b;">${tx.keterangan || 'Transaksi'}</div>
                                <div class="text-muted" style="font-size:0.68rem;">${tx.tanggal || '-'}</div>
                            </div>
                        </div>
                        <div class="fw-bold ${colorClass} text-end flex-shrink-0 ms-2" style="font-size:0.85rem;">
                            ${sign} ${formatRupiah(tx.jumlah)}
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
        })
        .catch(err => {
            const container = document.getElementById('recentTransactionsContainer');
            if (container) container.innerHTML = '<p class="text-muted small text-center py-2 mb-0">Gagal memuat transaksi.</p>';
        });
}
</script>
<?= $this->endSection() ?>
