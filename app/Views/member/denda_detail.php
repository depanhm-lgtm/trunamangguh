<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Detail Tagihan' ?> - Portal Anggota</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg-dark: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.7);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border-color: rgba(148, 163, 184, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            color: var(--text-primary);
        }

        .header {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 24px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.05);
            color: var(--text-primary);
        }

        .back-btn svg { width: 18px; height: 18px; fill: currentColor; }

        .header-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logout-btn {
            padding: 8px 16px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 8px;
            color: #fca5a5;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .logout-btn:hover { background: rgba(239, 68, 68, 0.2); }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .page-subtitle {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 24px;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .summary-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 20px;
            text-align: center;
        }

        .summary-card.danger {
            border-color: rgba(239, 68, 68, 0.3);
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, var(--bg-card) 100%);
        }

        .summary-card.warning {
            border-color: rgba(245, 158, 11, 0.3);
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, var(--bg-card) 100%);
        }

        .summary-card.success {
            border-color: rgba(16, 185, 129, 0.3);
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, var(--bg-card) 100%);
        }

        .summary-amount {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .summary-label {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .section {
            margin-bottom: 32px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .section-badge {
            padding: 4px 10px;
            background: rgba(239, 68, 68, 0.2);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: #fca5a5;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .data-table th {
            background: rgba(102, 126, 234, 0.1);
            padding: 14px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 14px;
            color: var(--text-primary);
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-badge.lunas {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }

        .status-badge.sebagian {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }

        .status-badge.belum_bayar {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .amount {
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .amount.danger { color: #f87171; }
        .amount.success { color: #34d399; }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .empty-icon svg {
            width: 32px;
            height: 32px;
            fill: var(--success);
        }

        .empty-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .empty-text {
            font-size: 14px;
            color: var(--text-secondary);
        }

        @media (max-width: 768px) {
            .header-content { flex-direction: column; gap: 12px; }
            .summary-cards { grid-template-columns: 1fr; }
            .data-table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="header-left">
                <a href="/portal/dashboard" class="back-btn">
                    <svg viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    Kembali
                </a>
                <h1 class="header-title">Detail Tagihan Denda</h1>
            </div>
            <div class="header-right">
                <a href="/portal/logout" class="logout-btn">
                    <svg style="width:14px;height:14px;fill:currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                    </svg>
                    Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-container">
        <h1 class="page-title">Detail Tagihan Denda</h1>
        <p class="page-subtitle">Informasi tagihan denda kehadiran dan rotasi Anda.</p>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card danger">
                <div class="summary-amount">Rp <?= number_format($dendaTotal['total'] ?? 0, 0, ',', '.') ?></div>
                <div class="summary-label">Total Tagihan</div>
            </div>
            <div class="summary-card warning">
                <div class="summary-amount">Rp <?= number_format($dendaTotal['denda_kegiatan'] ?? 0, 0, ',', '.') ?></div>
                <div class="summary-label">Denda Kegiatan</div>
            </div>
            <div class="summary-card warning">
                <div class="summary-amount">Rp <?= number_format($dendaTotal['denda_rotasi'] ?? 0, 0, ',', '.') ?></div>
                <div class="summary-label">Denda Rotasi</div>
            </div>
        </div>

        <!-- Denda Kehadiran Section -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Denda Kehadiran Kegiatan</h2>
                <span class="section-badge"><?= count($dendaKegiatan) ?> item</span>
            </div>

            <?php if (empty($dendaKegiatan)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="empty-title">Tidak Ada Denda Kegiatan</div>
                    <div class="empty-text">Selamat! Anda tidak memiliki tagihan denda kehadiran.</div>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Kegiatan</th>
                            <th>Denda Awal</th>
                            <th>Sudah Bayar</th>
                            <th>Sisa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dendaKegiatan as $d): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($d['tanggal'])) ?></td>
                                <td><?= esc($d['nama_kegiatan']) ?></td>
                                <td class="amount">Rp <?= number_format($d['denda_awal'], 0, ',', '.') ?></td>
                                <td class="amount success">Rp <?= number_format($d['sudah_bayar'], 0, ',', '.') ?></td>
                                <td class="amount danger">Rp <?= number_format($d['sisa'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="status-badge <?= $d['status'] ?>">
                                        <?= match($d['status']) {
                                            'lunas' => 'Lunas',
                                            'sebagian' => 'Sebagian',
                                            default => 'Belum Bayar'
                                        } ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Denda Rotasi Section -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Denda Rotasi Tugas</h2>
                <span class="section-badge"><?= count($dendaRotasi) ?> item</span>
            </div>

            <?php if (empty($dendaRotasi)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="empty-title">Tidak Ada Denda Rotasi</div>
                    <div class="empty-text">Selamat! Anda tidak memiliki tagihan denda rotasi.</div>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis Rotasi</th>
                            <th>Denda Awal</th>
                            <th>Sudah Bayar</th>
                            <th>Sisa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dendaRotasi as $d): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($d['tanggal'])) ?></td>
                                <td><?= esc($d['nama_kegiatan']) ?></td>
                                <td class="amount">Rp <?= number_format($d['denda_awal'], 0, ',', '.') ?></td>
                                <td class="amount success">Rp <?= number_format($d['sudah_bayar'], 0, ',', '.') ?></td>
                                <td class="amount danger">Rp <?= number_format($d['sisa'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="status-badge <?= $d['status'] ?>">
                                        <?= match($d['status']) {
                                            'lunas' => 'Lunas',
                                            'sebagian' => 'Sebagian',
                                            default => 'Belum Bayar'
                                        } ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Riwayat Pembayaran Section -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Riwayat Pembayaran</h2>
                <span class="section-badge"><?= count($riwayatPembayaran) ?> transaksi</span>
            </div>

            <?php if (empty($riwayatPembayaran)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm2.5 3a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm6.207.293a1 1 0 00-1.414 0l-6 6a1 1 0 101.414 1.414l6-6a1 1 0 000-1.414zM12.5 10a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="empty-title">Belum Ada Riwayat Pembayaran</div>
                    <div class="empty-text">Riwayat pembayaran denda Anda akan muncul di sini.</div>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nominal</th>
                            <th>Keterangan</th>
                            <th>Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayatPembayaran as $r): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($r['tanggal'])) ?></td>
                                <td class="amount success">Rp <?= number_format($r['nominal'], 0, ',', '.') ?></td>
                                <td><?= esc($r['keterangan']) ?></td>
                                <td>
                                    <?php if ($r['kode_nota']): ?>
                                        <a href="/nota/<?= $r['nota_id'] ?>" target="_blank" style="color: var(--primary); text-decoration: none;">
                                            <?= esc($r['kode_nota']) ?>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
