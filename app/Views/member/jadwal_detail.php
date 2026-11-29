<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Jadwal Rotasi' ?> - Portal Anggota</title>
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

        .rotation-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .rotation-tab {
            padding: 10px 20px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .rotation-tab:hover {
            border-color: var(--primary);
            color: var(--text-primary);
        }

        .rotation-tab.active {
            background: linear-gradient(135deg, var(--primary) 0%, #764ba2 100%);
            border-color: transparent;
            color: white;
        }

        .rotation-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .rotation-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid var(--border-color);
            padding: 24px;
            transition: all 0.3s ease;
        }

        .rotation-card:hover {
            border-color: var(--primary);
            transform: translateY(-4px);
        }

        .rotation-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .rotation-type {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .rotation-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .rotation-badge.urgent {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .rotation-badge.upcoming {
            background: rgba(102, 126, 234, 0.2);
            color: #818cf8;
        }

        .rotation-badge.completed {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }

        .next-duty {
            text-align: center;
            padding: 24px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .next-duty-label {
            font-size: 12px;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .next-duty-date {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .next-duty-countdown {
            font-size: 14px;
            color: var(--primary);
            font-weight: 500;
        }

        .next-duty-fine {
            margin-top: 12px;
            padding: 10px 14px;
            background: rgba(239, 68, 68, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .next-duty-fine svg {
            width: 16px;
            height: 16px;
            fill: #ef4444;
        }

        .next-duty-fine-text {
            font-size: 13px;
            color: #f87171;
        }

        .queue-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .queue-title {
            font-size: 12px;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .queue-position {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .queue-number {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
            color: white;
        }

        .queue-info {
            flex: 1;
        }

        .queue-text {
            font-size: 14px;
            color: var(--text-primary);
            font-weight: 500;
        }

        .queue-subtext {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .no-duty {
            text-align: center;
            padding: 32px 24px;
        }

        .no-duty-icon {
            width: 64px;
            height: 64px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .no-duty-icon svg {
            width: 32px;
            height: 32px;
            fill: var(--success);
        }

        .no-duty-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .no-duty-text {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .history-section {
            margin-top: 32px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title svg {
            width: 20px;
            height: 20px;
            fill: var(--primary);
        }

        .history-list {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .history-item {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-date {
            min-width: 100px;
        }

        .history-date-text {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .history-date-sub {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .history-status {
            flex: 1;
            padding: 0 16px;
        }

        .history-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .history-status-badge.hadir {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }

        .history-status-badge.tidak-hadir {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .history-status-badge.menunggu {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }

        .history-fine {
            text-align: right;
        }

        .history-fine-label {
            font-size: 11px;
            color: var(--text-secondary);
        }

        .history-fine-amount {
            font-size: 14px;
            font-weight: 600;
            color: #f87171;
        }

        .history-fine-amount.paid {
            color: #34d399;
        }

        @media (max-width: 768px) {
            .header-content { flex-direction: column; gap: 12px; }
            .rotation-grid { grid-template-columns: 1fr; }
            .rotation-tabs { overflow-x: auto; flex-wrap: nowrap; padding-bottom: 8px; }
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
                <h1 class="header-title">Jadwal Giliran Tugas</h1>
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
        <h1 class="page-title">Jadwal Giliran Tugas</h1>
        <p class="page-subtitle">Informasi jadwal dan antrean rotasi tugas Anda.</p>

        <!-- Rotation Type Tabs -->
        <div class="rotation-tabs">
            <a href="/portal/dashboard/jadwal?jenis=mekemit" class="rotation-tab <?= ($jenisRotasi ?? '') === 'mekemit' ? 'active' : '' ?>">
                Mekemit (Piket)
            </a>
            <a href="/portal/dashboard/jadwal?jenis=nunas" class="rotation-tab <?= ($jenisRotasi ?? '') === 'nunas' ? 'active' : '' ?>">
                Nunas (Pergi)
            </a>
            <a href="/portal/dashboard/jadwal?jenis=malang" class="rotation-tab <?= ($jenisRotasi ?? '') === 'malang' ? 'active' : '' ?>">
                Malang (Saku)
            </a>
            <a href="/portal/dashboard/jadwal?jenis=pesuan-ambu" class="rotation-tab <?= ($jenisRotasi ?? '') === 'pesuan-ambu' ? 'active' : '' ?>">
                Pesuan Ambu
            </a>
        </div>

        <!-- Next Duty Cards -->
        <div class="rotation-grid">
            <?php
            $jenisLabels = [
                'mekemit' => 'Mekemit (Piket Penjaga)',
                'nunas' => 'Nunas (Tugas Pergi)',
                'malang' => 'Malang (Uang Saku)',
                'pesuan-ambu' => 'Pesuan Ambu (Bawa Barang)',
            ];

            $jenisIcons = [
                'mekemit' => '<path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
                'nunas' => '<path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
                'malang' => '<path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
                'pesuan-ambu' => '<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
            ];
            ?>

            <?php foreach (['mekemit', 'nunas', 'malang', 'pesuan-ambu'] as $jenis): ?>
                <?php
                 $jadwal = $jadwalPerJenis[$jenis] ?? null;
                 $detailAntrean = $antrean[$jenis] ?? null;
                 ?>
                 <div class="rotation-card">
                     <div class="rotation-card-header">
                         <span class="rotation-type"><?= $jenisLabels[$jenis] ?? ucfirst($jenis) ?></span>
                         <?php if ($jadwal): ?>
                             <?php if ($jadwal['hari_lagi'] <= 1): ?>
                                 <span class="rotation-badge urgent">Urgent</span>
                             <?php else: ?>
                                 <span class="rotation-badge upcoming">Akan Datang</span>
                             <?php endif; ?>
                         <?php else: ?>
                             <span class="rotation-badge completed">Selesai</span>
                         <?php endif; ?>
                     </div>

                     <?php if ($jadwal): ?>
                         <div class="next-duty">
                             <div class="next-duty-label">Jadwal Terdekat</div>
                             <div class="next-duty-date">
                                 <?= date('d M Y', strtotime($jadwal['tanggal'])) ?>
                             </div>
                             <div class="next-duty-countdown">
                                 <?php if ($jadwal['hari_lagi'] == 0): ?>
                                     Hari ini!
                                 <?php elseif ($jadwal['hari_lagi'] == 1): ?>
                                     Besok
                                 <?php else: ?>
                                     <?= $jadwal['hari_lagi'] ?> hari lagi
                                 <?php endif; ?>
                             </div>
                             <?php if ($jadwal['denda'] > 0): ?>
                                 <div class="next-duty-fine">
                                     <svg viewBox="0 0 20 20">
                                         <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                     </svg>
                                     <span class="next-duty-fine-text">Denda: Rp <?= number_format($jadwal['denda'], 0, ',', '.') ?></span>
                                 </div>
                             <?php endif; ?>
                         </div>
                     <?php else: ?>
                         <div class="no-duty">
                             <div class="no-duty-icon">
                                 <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                     <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                 </svg>
                             </div>
                             <div class="no-duty-title">Tidak Ada Jadwal</div>
                             <div class="no-duty-text">Belum ada jadwal <?= $jenisLabels[$jenis] ?? '' ?> terdekat.</div>
                         </div>
                     <?php endif; ?>

                     <?php if ($detailAntrean): ?>
                         <div class="queue-section">
                             <div class="queue-title">Posisi Antrean</div>
                             <div class="queue-position">
                                 <div class="queue-number"><?= $detailAntrean['posisi'] ?? '-' ?></div>
                                 <div class="queue-info">
                                     <div class="queue-text">Giliran ke-<?= $detailAntrean['posisi'] ?? '-' ?></div>
                                     <div class="queue-subtext">dari <?= $detailAntrean['total'] ?? 0 ?> anggota</div>
                                 </div>
                             </div>
                         </div>
                     <?php endif; ?>
                 </div></div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
