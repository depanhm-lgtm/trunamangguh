<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Portal' ?> - OrgSys</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --primary-dark: #5a67d8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg-dark: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.7);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border-color: rgba(148, 163, 184, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        .logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .header-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .user-role {
            font-size: 12px;
            color: var(--text-secondary);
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

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        .welcome-section {
            margin-bottom: 32px;
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            font-size: 15px;
            color: var(--text-secondary);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid var(--border-color);
            padding: 24px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .stat-card.danger {
            border-color: rgba(239, 68, 68, 0.3);
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, var(--bg-card) 100%);
        }

        .stat-card.warning {
            border-color: rgba(245, 158, 11, 0.3);
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, var(--bg-card) 100%);
        }

        .stat-card.primary {
            border-color: rgba(102, 126, 234, 0.3);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, var(--bg-card) 100%);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.danger {
            background: rgba(239, 68, 68, 0.2);
        }

        .stat-icon.danger svg {
            fill: #ef4444;
        }

        .stat-icon.warning {
            background: rgba(245, 158, 11, 0.2);
        }

        .stat-icon.warning svg {
            fill: #f59e0b;
        }

        .stat-icon.primary {
            background: rgba(102, 126, 234, 0.2);
        }

        .stat-icon.primary svg {
            fill: var(--primary);
        }

        .stat-icon.success {
            background: rgba(16, 185, 129, 0.2);
        }

        .stat-icon.success svg {
            fill: var(--success);
        }

        .stat-count {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .stat-footer {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--border-color);
        }

        .stat-link {
            font-size: 13px;
            font-weight: 500;
            color: var(--primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .stat-link:hover {
            color: #818cf8;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title svg {
            width: 24px;
            height: 24px;
            fill: var(--primary);
        }

        .duty-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .duty-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 20px;
            transition: all 0.3s ease;
        }

        .duty-card:hover {
            border-color: var(--primary);
        }

        .duty-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .duty-type {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .duty-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .duty-badge.upcoming {
            background: rgba(102, 126, 234, 0.2);
            color: #818cf8;
        }

        .duty-badge.no-duty {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }

        .duty-date {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .duty-days {
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 12px;
        }

        .duty-fine {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: rgba(239, 68, 68, 0.1);
            border-radius: 10px;
        }

        .duty-fine svg {
            width: 16px;
            height: 16px;
            fill: #ef4444;
        }

        .duty-fine-text {
            font-size: 13px;
            color: #fca5a5;
        }

        .duty-fine-amount {
            font-size: 14px;
            font-weight: 600;
            color: #fca5a5;
            margin-left: auto;
        }

        .no-duty {
            text-align: center;
            padding: 20px;
        }

        .no-duty-icon {
            width: 48px;
            height: 48px;
            background: rgba(16, 185, 129, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
        }

        .no-duty-icon svg {
            width: 24px;
            height: 24px;
            fill: var(--success);
        }

        .no-duty-text {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 16px;
            }

            .header-left {
                width: 100%;
                justify-content: center;
            }

            .header-user {
                width: 100%;
                justify-content: center;
            }

            .welcome-title {
                font-size: 22px;
                text-align: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .duty-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="header-left">
                <div class="logo">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
                    </svg>
                </div>
                <div>
                    <div class="header-title">Portal Anggota</div>
                </div>
            </div>
            <div class="header-user">
                <div class="user-info">
                    <div class="user-name"><?= esc($member['nama_lengkap'] ?? 'Anggota') ?></div>
                    <div class="user-role">No. Absen: <?= esc($member['nomor_absen'] ?? '-') ?></div>
                </div>
                <div class="user-avatar">
                    <?= strtoupper(substr($member['nama_lengkap'] ?? 'A', 0, 1)) ?>
                </div>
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
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1 class="welcome-title">Selamat Datang, <?= esc($member['nama_lengkap'] ?? 'Anggota') ?>!</h1>
            <p class="welcome-subtitle">Berikut ringkasan tugas dan tagihan Anda saat ini.</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <!-- Total Denda Card -->
            <div class="stat-card danger">
                <div class="stat-header">
                    <div class="stat-icon danger">
                        <svg viewBox="0 0 20 20" width="24" height="24">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-count">Rp <?= number_format($dendaTotal['total'] ?? 0, 0, ',', '.') ?></div>
                <div class="stat-label">Total Tagihan Denda</div>
                <div class="stat-footer">
                    <a href="/portal/dashboard/denda" class="stat-link">
                        Lihat Detail
                        <svg style="width:14px;height:14px;fill:currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Denda Kegiatan Card -->
            <div class="stat-card warning">
                <div class="stat-header">
                    <div class="stat-icon warning">
                        <svg viewBox="0 0 20 20" width="24" height="24">
                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-count">Rp <?= number_format($dendaTotal['denda_kegiatan'] ?? 0, 0, ',', '.') ?></div>
                <div class="stat-label">Denda Kehadiran Kegiatan</div>
            </div>

            <!-- Denda Rotasi Card -->
            <div class="stat-card primary">
                <div class="stat-header">
                    <div class="stat-icon primary">
                        <svg viewBox="0 0 20 20" width="24" height="24">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-count">Rp <?= number_format($dendaTotal['denda_rotasi'] ?? 0, 0, ',', '.') ?></div>
                <div class="stat-label">Denda Rotasi Tugas</div>
            </div>
        </div>

        <!-- Upcoming Duties Section -->
        <h2 class="section-title">
            <svg viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
            </svg>
            Jadwal Tugas Terdekat
        </h2>

        <div class="duty-grid">
            <?php
            $jenisLabels = [
                'mekemit' => 'Mekemit (Piket)',
                'nunas' => 'Nunas (Pergi)',
                'malang' => 'Malang (Saku)',
                'pesuan-ambu' => 'Pesuan Ambu',
            ];
            ?>

            <?php foreach (['mekemit', 'nunas', 'malang', 'pesuan-ambu'] as $jenis): ?>
                <?php
                $varName = 'jadwal' . ($jenis === 'pesuan-ambu' ? 'Pesuan' : ucfirst($jenis));
                $jadwal = $$varName;
                ?>
                <div class="duty-card">
                    <div class="duty-header">
                        <span class="duty-type"><?= $jenisLabels[$jenis] ?? ucfirst($jenis) ?></span>
                        <?php if ($jadwal): ?>
                            <span class="duty-badge upcoming">Akan Datang</span>
                        <?php else: ?>
                            <span class="duty-badge no-duty">Tidak Ada</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($jadwal): ?>
                        <div class="duty-date">
                            <?= date('d M Y', strtotime($jadwal['tanggal'])) ?>
                        </div>
                        <div class="duty-days">
                            <?php if ($jadwal['hari_lagi'] == 0): ?>
                                Hari ini!
                            <?php elseif ($jadwal['hari_lagi'] == 1): ?>
                                Besok
                            <?php else: ?>
                                <?= $jadwal['hari_lagi'] ?> hari lagi
                            <?php endif; ?>
                        </div>
                        <?php if ($jadwal['denda'] > 0): ?>
                            <div class="duty-fine">
                                <svg viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <span class="duty-fine-text">Denda jika tidak hadir</span>
                                <span class="duty-fine-amount">Rp <?= number_format($jadwal['denda'], 0, ',', '.') ?></span>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="no-duty">
                            <div class="no-duty-icon">
                                <svg viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <p class="no-duty-text">Tidak ada jadwal terdekat</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
