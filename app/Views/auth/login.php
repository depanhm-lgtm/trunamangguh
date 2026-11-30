<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Truna Mangguh</title>
    <link rel="icon" type="image/jpeg" href="<?= base_url('assets/images/bali/truna_logo.jpg') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #09090b;
            --bg-surface: #111114;
            --bg-elevated: #18181b;
            --border-subtle: rgba(255, 255, 255, 0.09);
            --border-strong: rgba(255, 255, 255, 0.16);
            --text-primary: #fafafa;
            --text-muted: #a1a1aa;
            --text-dim: #71717a;
            --amber-400: #fbbf24;
            --amber-500: #f59e0b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(ellipse 75% 55% at 50% 85%, rgba(217, 119, 6, 0.22) 0%, rgba(180, 83, 9, 0.08) 45%, transparent 75%),
                linear-gradient(135deg, rgba(9, 9, 11, 0.72) 0%, rgba(9, 9, 11, 0.84) 100%),
                url('<?= base_url('assets/images/bali/slide_rangda.jpg') ?>') center/cover no-repeat fixed;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            -webkit-font-smoothing: antialiased;
        }

        .login-shell {
            width: 100%;
            max-width: 960px;
            background: rgba(17, 17, 20, 0.94);
            border: 1px solid var(--border-strong);
            border-radius: 20px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            box-shadow:
                0 -8px 50px rgba(245, 158, 11, 0.12),
                0 32px 80px rgba(0, 0, 0, 0.72);
        }

        /* Left Brand / Welcome Panel */
        .welcome-panel {
            padding: 44px 40px;
            background:
                linear-gradient(160deg, rgba(18, 18, 22, 0.86) 0%, rgba(9, 9, 11, 0.94) 100%),
                url('<?= base_url('assets/images/bali/slide_barong.jpg') ?>') center/cover no-repeat;
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-row {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 700;
            font-size: 1.08rem;
            letter-spacing: -0.02em;
            width: fit-content;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            overflow: hidden;
            border: 1px solid rgba(251, 191, 36, 0.45);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #09090b;
        }

        .brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .welcome-copy {
            margin: 32px 0;
        }

        .welcome-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-subtle);
            color: var(--text-muted);
            font-size: 0.74rem;
            font-weight: 500;
            margin-bottom: 18px;
        }

        .welcome-pill .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--amber-400);
        }

        .welcome-copy h1 {
            margin: 0 0 14px;
            font-size: 2.25rem;
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -0.035em;
            color: var(--text-primary);
        }

        .welcome-copy h1 span {
            color: var(--text-muted);
            font-weight: 600;
        }

        .welcome-copy p {
            margin: 0;
            font-size: 0.92rem;
            line-height: 1.65;
            color: var(--text-muted);
        }

        .feature-mini-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 24px;
        }

        .feature-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.84rem;
            color: var(--text-muted);
        }

        .feature-mini i {
            color: var(--amber-400);
            font-size: 0.95rem;
        }

        .welcome-footer {
            font-size: 0.76rem;
            color: var(--text-dim);
        }

        /* Right Form Panel */
        .form-panel {
            padding: 44px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--bg-surface);
        }

        .form-header {
            margin-bottom: 24px;
        }

        .form-header h2 {
            margin: 0 0 6px;
            font-size: 1.45rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .form-header p {
            margin: 0;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-left: 3px solid #ef4444;
            padding: 10px 13px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.84rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Mode Selector */
        .view-mode-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .view-mode-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .view-mode-card {
            border: 1px solid var(--border-subtle);
            border-radius: 11px;
            padding: 10px 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: var(--bg-elevated);
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            user-select: none;
        }

        .view-mode-card:hover {
            border-color: var(--border-strong);
        }

        .view-mode-card.active {
            border-color: rgba(251, 191, 36, 0.55);
            background: rgba(245, 158, 11, 0.1);
        }

        .view-mode-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .view-mode-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .view-mode-card.active .view-mode-icon {
            background: rgba(245, 158, 11, 0.2);
            color: var(--amber-400);
        }

        .view-mode-title {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .view-mode-sub {
            display: block;
            font-size: 0.7rem;
            color: var(--text-dim);
        }

        /* Inputs */
        .field-group {
            margin-bottom: 16px;
        }

        .field-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: var(--text-dim);
            font-size: 0.96rem;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 44px;
            padding: 0 40px 0 40px;
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.92rem;
            color: var(--text-primary);
            background: var(--bg-elevated);
            transition: all 0.2s ease;
            outline: none;
        }

        .form-control::placeholder {
            color: var(--text-dim);
        }

        .form-control:focus {
            border-color: rgba(251, 191, 36, 0.55);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.14);
        }

        .toggle-pw {
            position: absolute;
            right: 8px;
            background: transparent;
            border: none;
            color: var(--text-dim);
            cursor: pointer;
            padding: 6px;
            border-radius: 7px;
            font-size: 0.96rem;
        }

        .toggle-pw:hover {
            color: var(--text-primary);
        }

        .action-row {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 10px;
            margin-top: 22px;
        }

        .btn-launch-primary {
            height: 44px;
            border: none;
            border-radius: 10px;
            background: #ffffff;
            color: #09090b;
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.2s ease;
            box-shadow: 0 0 24px rgba(255, 255, 255, 0.14);
        }

        .btn-launch-primary:hover {
            background: #e4e4e7;
            transform: translateY(-1px);
        }

        .btn-launch-secondary {
            height: 44px;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-launch-secondary:hover {
            background: rgba(255, 255, 255, 0.09);
            color: var(--text-primary);
        }

        @media (max-width: 820px) {
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 440px;
            }
            .welcome-panel {
                display: none;
            }
            .form-panel {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>

<div class="login-shell">
    <!-- Left Panel: Brand & Overview -->
    <div class="welcome-panel">
        <a class="brand-row" href="<?= base_url() ?>">
            <span class="brand-mark"><img src="<?= base_url('assets/images/bali/truna_logo.jpg') ?>" alt="Logo Truna Mangguh"></span>
            <span>Truna Mangguh</span>
        </a>

        <div class="welcome-copy">
            <div class="welcome-pill">
                <span class="dot"></span>
                <span>Portal Administrasi</span>
            </div>
            <h1>Halo,<br><span>Selamat Datang!</span></h1>
            <p>Masuk untuk mengelola presensi kegiatan, jadwal rotasi adat, serta kas dan denda anggota secara terpadu.</p>

            <div class="feature-mini-list">
                <div class="feature-mini">
                    <i class="bi bi-check2-circle"></i>
                    <span>Rekap absensi &amp; denda otomatis</span>
                </div>
                <div class="feature-mini">
                    <i class="bi bi-check2-circle"></i>
                    <span>Penjadwalan rotasi tugas adat</span>
                </div>
                <div class="feature-mini">
                    <i class="bi bi-check2-circle"></i>
                    <span>Laporan kas, nota &amp; ekspor PDF/Excel</span>
                </div>
            </div>
        </div>

        <div class="welcome-footer">
            &copy; <?= date('Y') ?> St. Yowana Karya Truna Desa Mangguh
        </div>
    </div>

    <!-- Right Panel: Login Form -->
    <div class="form-panel">
        <div class="form-header">
            <h2>Login Sistem</h2>
            <p>Pilih mode tampilan dan masukkan akun pengurus Anda.</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post" id="loginForm">
            <?= csrf_field() ?>

            <span class="view-mode-label"><i class="bi bi-sliders"></i> Pilih Mode Tampilan</span>
            <div class="view-mode-grid">
                <label class="view-mode-card active" id="cardModePc" onclick="selectMode('pc')">
                    <input type="radio" name="view_mode" id="radioPc" value="pc" checked>
                    <div class="view-mode-icon"><i class="bi bi-display"></i></div>
                    <div>
                        <span class="view-mode-title">Tampilan PC</span>
                        <span class="view-mode-sub">Desktop / Laptop</span>
                    </div>
                </label>

                <label class="view-mode-card" id="cardModePonsel" onclick="selectMode('ponsel')">
                    <input type="radio" name="view_mode" id="radioPonsel" value="ponsel">
                    <div class="view-mode-icon"><i class="bi bi-phone"></i></div>
                    <div>
                        <span class="view-mode-title">Tampilan Ponsel</span>
                        <span class="view-mode-sub">Smartphone / HP</span>
                    </div>
                </label>
            </div>

            <div class="field-group">
                <label class="field-label" for="username">Username</label>
                <div class="input-wrap">
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" id="username" class="form-control" name="username" placeholder="Masukkan username" required autofocus value="<?= old('username') ?>">
                </div>
            </div>

            <div class="field-group">
                <label class="field-label" for="password">Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" id="password" class="form-control" name="password" placeholder="Masukkan password" required>
                    <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="action-row">
                <button type="submit" class="btn-launch-primary" id="btnLogin">
                    <i class="bi bi-display"></i> Masuk (PC)
                </button>
                <a href="<?= base_url() ?>" class="btn-launch-secondary">
                    Beranda
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function selectMode(mode) {
        const cardPc = document.getElementById('cardModePc');
        const cardPonsel = document.getElementById('cardModePonsel');
        const radioPc = document.getElementById('radioPc');
        const radioPonsel = document.getElementById('radioPonsel');
        const btnLogin = document.getElementById('btnLogin');

        if (mode === 'ponsel') {
            cardPonsel.classList.add('active');
            cardPc.classList.remove('active');
            radioPonsel.checked = true;
            btnLogin.innerHTML = '<i class="bi bi-phone"></i> Masuk (Ponsel)';
        } else {
            cardPc.classList.add('active');
            cardPonsel.classList.remove('active');
            radioPc.checked = true;
            btnLogin.innerHTML = '<i class="bi bi-display"></i> Masuk (PC)';
        }
    }

    document.getElementById('togglePw')?.addEventListener('click', function() {
        const pwInput = document.getElementById('password');
        const icon = this.querySelector('i');
        if (pwInput.type === 'password') {
            pwInput.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pwInput.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });

    window.addEventListener('DOMContentLoaded', () => {
        if (window.innerWidth <= 768) {
            selectMode('ponsel');
        } else {
            selectMode('pc');
        }
    });
</script>

</body>
</html>
