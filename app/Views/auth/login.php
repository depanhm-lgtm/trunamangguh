<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Absen Truna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --royal: #3b5bdb;
            --royal-dark: #2f49bd;
            --royal-light: #edf2ff;
            --cyan-accent: #74c0fc;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --slate-50: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #3b5bdb 0%, #4c6ef5 48%, #74c0fc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Geometric Background Shapes matching reference */
        .geo-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .geo-circle-1 {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(165, 216, 255, 0.55), rgba(76, 110, 245, 0.1));
            top: -110px;
            right: -60px;
        }

        .geo-circle-2 {
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(165, 216, 255, 0.45), rgba(59, 91, 219, 0.08));
            bottom: -90px;
            right: 6%;
        }

        .geo-ring-1 {
            position: absolute;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            border: 26px solid rgba(255, 255, 255, 0.12);
            top: -150px;
            left: 18%;
        }

        .geo-ring-2 {
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            border: 22px solid rgba(59, 91, 219, 0.22);
            bottom: -140px;
            left: 12%;
        }

        .geo-dots {
            position: absolute;
            width: 160px;
            height: 160px;
            background-image: radial-gradient(rgba(255, 255, 255, 0.32) 2px, transparent 2px);
            background-size: 18px 18px;
            top: 22%;
            right: 6%;
        }

        /* Main Split Card */
        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 960px;
            min-height: 540px;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.3);
        }

        /* Left Royal Blue Welcome Panel */
        .welcome-panel {
            background: linear-gradient(150deg, #364fc7 0%, #3b5bdb 45%, #4c6ef5 100%);
            color: #ffffff;
            padding: 44px 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .welcome-panel::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            border: 24px solid rgba(255, 255, 255, 0.08);
            top: 22%;
            right: -95px;
            pointer-events: none;
        }

        .welcome-panel::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(116, 192, 252, 0.14);
            bottom: -70px;
            left: -50px;
            pointer-events: none;
        }

        .panel-dots {
            position: absolute;
            width: 110px;
            height: 130px;
            background-image: radial-gradient(rgba(255, 255, 255, 0.25) 2px, transparent 2px);
            background-size: 16px 16px;
            bottom: 24px;
            right: 26px;
            pointer-events: none;
        }

        .brand-row {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #ffffff;
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.02em;
            width: fit-content;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--royal);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.18);
        }

        .welcome-copy {
            position: relative;
            z-index: 1;
            margin: 36px 0;
        }

        .welcome-copy h1 {
            margin: 0 0 16px;
            font-size: 2.55rem;
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.025em;
        }

        .welcome-copy p {
            margin: 0;
            font-size: 0.94rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.85);
            max-width: 340px;
        }

        .welcome-footer {
            position: relative;
            z-index: 1;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.72);
        }

        /* Right White Form Panel */
        .form-panel {
            background: #ffffff;
            padding: 44px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            margin: 0 0 6px;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--slate-900);
            letter-spacing: -0.02em;
        }

        .form-subtitle {
            margin: 0 0 22px;
            font-size: 0.86rem;
            color: var(--slate-500);
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.84rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Mode Selector */
        .view-mode-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--slate-500);
            margin-bottom: 8px;
        }

        .view-mode-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 18px;
        }

        .view-mode-card {
            border: 1.5px solid var(--slate-200);
            border-radius: 8px;
            padding: 9px 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
            display: flex;
            align-items: center;
            gap: 9px;
            position: relative;
            user-select: none;
        }

        .view-mode-card:hover {
            border-color: #94a3b8;
        }

        .view-mode-card.active {
            border-color: var(--royal);
            background: var(--royal-light);
        }

        .view-mode-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .view-mode-icon {
            width: 32px;
            height: 32px;
            border-radius: 7px;
            background: #f1f5f9;
            color: var(--slate-700);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .view-mode-card.active .view-mode-icon {
            background: var(--royal);
            color: #ffffff;
        }

        .view-mode-title {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--slate-900);
            line-height: 1.2;
        }

        .view-mode-sub {
            display: block;
            font-size: 0.68rem;
            color: var(--slate-500);
        }

        /* Accent-bar Inputs matching reference */
        .accent-field {
            position: relative;
            border: 1px solid #cbd5e1;
            border-left: 4px solid var(--royal);
            border-radius: 4px;
            background: #ffffff;
            padding: 8px 38px 8px 14px;
            margin-bottom: 14px;
            transition: all 0.2s ease;
        }

        .accent-field:focus-within {
            border-color: var(--royal);
            box-shadow: 0 4px 12px rgba(59, 91, 219, 0.12);
        }

        .accent-field label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--slate-500);
            margin-bottom: 2px;
        }

        .accent-field input {
            width: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--slate-900);
            background: transparent;
            padding: 0;
        }

        .toggle-pw {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--slate-500);
            cursor: pointer;
            padding: 6px;
            font-size: 0.98rem;
        }

        .toggle-pw:hover {
            color: var(--royal);
        }

        /* Dual Action Buttons matching reference */
        .action-row {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-primary-royal {
            height: 44px;
            border: none;
            border-radius: 5px;
            background: var(--royal);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.2s ease;
            box-shadow: 0 8px 18px rgba(59, 91, 219, 0.28);
        }

        .btn-primary-royal:hover {
            background: var(--royal-dark);
            transform: translateY(-1px);
        }

        .btn-outline-royal {
            height: 44px;
            border: 1.5px solid var(--royal);
            border-radius: 5px;
            background: #ffffff;
            color: var(--royal);
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-outline-royal:hover {
            background: var(--royal-light);
            color: var(--royal-dark);
        }

        @media (max-width: 820px) {
            .login-card {
                grid-template-columns: 1fr;
                max-width: 440px;
                min-height: auto;
            }
            .welcome-panel {
                padding: 28px 26px;
            }
            .welcome-copy {
                margin: 18px 0 10px;
            }
            .welcome-copy h1 {
                font-size: 1.85rem;
            }
            .welcome-footer {
                display: none;
            }
            .form-panel {
                padding: 28px 26px;
            }
        }
    </style>
</head>
<body>

<div class="geo-bg">
    <div class="geo-circle-1"></div>
    <div class="geo-circle-2"></div>
    <div class="geo-ring-1"></div>
    <div class="geo-ring-2"></div>
    <div class="geo-dots"></div>
</div>

<div class="login-card">
    <!-- Left Panel: Royal Blue Welcome -->
    <div class="welcome-panel">
        <div class="panel-dots"></div>

        <a class="brand-row" href="<?= base_url() ?>">
            <span class="brand-logo"><i class="bi bi-shield-check"></i></span>
            <span>ABSEN TRUNA</span>
        </a>

        <div class="welcome-copy">
            <h1>Halo,<br>Selamat Datang!</h1>
            <p>Sistem manajemen presensi kegiatan, rotasi tugas adat, dan keuangan St. Yowana Karya Truna Desa Mangguh.</p>
        </div>

        <div class="welcome-footer">
            &copy; <?= date('Y') ?> St. Yowana Karya Truna Desa Mangguh
        </div>
    </div>

    <!-- Right Panel: Crisp White Form -->
    <div class="form-panel">
        <h2 class="form-title">Login Sistem</h2>
        <p class="form-subtitle">Pilih mode tampilan dan masukkan akun pengurus Anda.</p>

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

            <div class="accent-field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus value="<?= old('username') ?>">
            </div>

            <div class="accent-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <div class="action-row">
                <button type="submit" class="btn-primary-royal" id="btnLogin">
                    <i class="bi bi-display"></i> MASUK (PC)
                </button>
                <a href="<?= base_url() ?>" class="btn-outline-royal">
                    BERANDA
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
            btnLogin.innerHTML = '<i class="bi bi-phone"></i> MASUK (PONSEL)';
        } else {
            cardPc.classList.add('active');
            cardPonsel.classList.remove('active');
            radioPc.checked = true;
            btnLogin.innerHTML = '<i class="bi bi-display"></i> MASUK (PC)';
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
