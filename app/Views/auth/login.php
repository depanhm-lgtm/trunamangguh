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
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --navy-950: #090f1d;
            --navy-900: #0f172a;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at 85% 18%, rgba(14, 165, 233, 0.22) 0%, transparent 45%),
                radial-gradient(circle at 12% 85%, rgba(56, 189, 248, 0.14) 0%, transparent 40%),
                linear-gradient(135deg, var(--navy-950) 0%, var(--navy-900) 58%, #0c3b5e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: var(--slate-900);
            -webkit-font-smoothing: antialiased;
        }

        .login-shell {
            width: 100%;
            max-width: 980px;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            box-shadow: 0 32px 72px rgba(2, 6, 23, 0.52);
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .login-left {
            padding: 42px 44px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--slate-900);
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.02em;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            box-shadow: 0 6px 14px rgba(14, 165, 233, 0.28);
        }

        .back-link {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--slate-500);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            color: var(--primary-dark);
            background: var(--slate-100);
        }

        .login-form-header {
            margin-bottom: 24px;
        }

        .login-form-header h1 {
            margin: 0 0 6px;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--slate-900);
        }

        .login-form-header p {
            margin: 0;
            font-size: 0.92rem;
            color: var(--slate-500);
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.86rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* View Mode Selector */
        .view-mode-container {
            margin-bottom: 20px;
        }

        .view-mode-label {
            display: block;
            font-size: 0.74rem;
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
        }

        .view-mode-card {
            border: 1.5px solid var(--slate-200);
            border-radius: 12px;
            padding: 11px 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            user-select: none;
        }

        .view-mode-card:hover {
            border-color: #94a3b8;
            background: var(--slate-50);
        }

        .view-mode-card.active {
            border-color: var(--primary-dark);
            background: #f0f9ff;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.14);
        }

        .view-mode-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .view-mode-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: var(--slate-100);
            color: var(--slate-700);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .view-mode-card.active .view-mode-icon {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #ffffff;
        }

        .view-mode-text {
            display: flex;
            flex-direction: column;
            line-height: 1.25;
            overflow: hidden;
        }

        .view-mode-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--slate-900);
        }

        .view-mode-sub {
            font-size: 0.72rem;
            color: var(--slate-500);
        }

        .view-mode-check {
            margin-left: auto;
            color: var(--primary-dark);
            font-size: 1rem;
            display: none;
            flex-shrink: 0;
        }

        .view-mode-card.active .view-mode-check {
            display: block;
        }

        /* Form Inputs */
        .field-group {
            margin-bottom: 16px;
        }

        .field-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--slate-700);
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
            color: var(--slate-500);
            font-size: 1rem;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 46px;
            padding: 0 42px 0 40px;
            border: 1.5px solid var(--slate-200);
            border-radius: 11px;
            font-family: inherit;
            font-size: 0.94rem;
            color: var(--slate-900);
            background: var(--slate-50);
            transition: all 0.2s ease;
            outline: none;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.14);
        }

        .toggle-pw {
            position: absolute;
            right: 10px;
            background: transparent;
            border: none;
            color: var(--slate-500);
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .toggle-pw:hover {
            color: var(--slate-900);
            background: var(--slate-100);
        }

        .btn-login {
            width: 100%;
            height: 48px;
            margin-top: 6px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.96rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 22px rgba(14, 165, 233, 0.28);
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(2, 132, 199, 0.36);
        }

        .login-footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid var(--slate-100);
            text-align: center;
            font-size: 0.78rem;
            color: var(--slate-500);
        }

        /* Right Executive Panel */
        .login-right {
            background:
                radial-gradient(circle at 80% 15%, rgba(56, 189, 248, 0.22) 0%, transparent 50%),
                linear-gradient(155deg, #0f172a 0%, #0c3b5e 100%);
            color: #ffffff;
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .panel-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(14, 165, 233, 0.16);
            border: 1px solid rgba(56, 189, 248, 0.32);
            color: #7dd3fc;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            width: fit-content;
            margin-bottom: 18px;
        }

        .login-right h2 {
            margin: 0 0 12px;
            font-size: 1.55rem;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .login-right > div > p {
            margin: 0 0 28px;
            color: #cbd5e1;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .highlight-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .highlight-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .highlight-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: rgba(56, 189, 248, 0.18);
            color: #7dd3fc;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .highlight-item strong {
            display: block;
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .highlight-item span {
            display: block;
            font-size: 0.78rem;
            color: #94a3b8;
            line-height: 1.4;
        }

        .panel-note {
            margin-top: 24px;
            font-size: 0.78rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 860px) {
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
            }
            .login-right {
                display: none;
            }
            .login-left {
                padding: 32px 24px 28px;
            }
        }
    </style>
</head>
<body>

<div class="login-shell">
    <!-- Left Side - Login Form -->
    <div class="login-left">
        <div class="top-row">
            <a class="login-brand" href="<?= base_url() ?>">
                <span class="brand-mark"><i class="bi bi-shield-check"></i></span>
                <span>Absen Truna</span>
            </a>
            <a class="back-link" href="<?= base_url() ?>">
                <i class="bi bi-arrow-left"></i> Beranda
            </a>
        </div>

        <div class="login-form-header">
            <h1>Login Sistem</h1>
            <p>Pilih mode tampilan dan masuk dengan akun pengurus Anda.</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post" id="loginForm">
            <?= csrf_field() ?>

            <!-- 2 Pilihan Tampilan: PC atau Ponsel -->
            <div class="view-mode-container">
                <label class="view-mode-label"><i class="bi bi-sliders"></i> Mode Tampilan</label>
                <div class="view-mode-grid">
                    <label class="view-mode-card active" id="cardModePc" onclick="selectMode('pc')">
                        <input type="radio" name="view_mode" id="radioPc" value="pc" checked>
                        <div class="view-mode-icon">
                            <i class="bi bi-display"></i>
                        </div>
                        <div class="view-mode-text">
                            <span class="view-mode-title">Tampilan PC</span>
                            <span class="view-mode-sub">Desktop / Laptop</span>
                        </div>
                        <div class="view-mode-check">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                    </label>

                    <label class="view-mode-card" id="cardModePonsel" onclick="selectMode('ponsel')">
                        <input type="radio" name="view_mode" id="radioPonsel" value="ponsel">
                        <div class="view-mode-icon">
                            <i class="bi bi-phone"></i>
                        </div>
                        <div class="view-mode-text">
                            <span class="view-mode-title">Tampilan Ponsel</span>
                            <span class="view-mode-sub">Smartphone / HP</span>
                        </div>
                        <div class="view-mode-check">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                    </label>
                </div>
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

            <button type="submit" class="btn-login" id="btnLogin">
                <i class="bi bi-display"></i> Masuk (Tampilan PC)
            </button>
        </form>

        <div class="login-footer">
            &copy; <?= date('Y') ?> St. Yowana Karya Truna Desa Mangguh
        </div>
    </div>

    <!-- Right Side - Executive Info Panel -->
    <div class="login-right">
        <div>
            <div class="panel-pill">
                <i class="bi bi-shield-lock-fill"></i> Portal Administrasi
            </div>
            <h2>Kelola Organisasi Lebih Tertib &amp; Transparan</h2>
            <p>Satu dasbor terpadu untuk pencatatan presensi, jadwal rotasi adat, hingga manajemen kas dan denda anggota.</p>

            <div class="highlight-list">
                <div class="highlight-item">
                    <div class="highlight-icon"><i class="bi bi-calendar2-check"></i></div>
                    <div>
                        <strong>Presensi &amp; Denda Otomatis</strong>
                        <span>Rekap kehadiran kegiatan dan perhitungan denda real-time.</span>
                    </div>
                </div>
                <div class="highlight-item">
                    <div class="highlight-icon"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <strong>Rotasi Tugas Adat</strong>
                        <span>Pengaturan jadwal Mekemit, Nunas, Malang, dan Pesuan Ambu.</span>
                    </div>
                </div>
                <div class="highlight-item">
                    <div class="highlight-icon"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <strong>Kas, Nota &amp; Rekening</strong>
                        <span>Pembayaran denda FIFO, mutasi saldo, dan ekspor PDF/Excel.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel-note">
            <i class="bi bi-lock-fill"></i> Koneksi terenkripsi &bull; Akses khusus pengurus terdaftar
        </div>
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
            btnLogin.innerHTML = '<i class="bi bi-phone"></i> Masuk (Tampilan Ponsel)';
        } else {
            cardPc.classList.add('active');
            cardPonsel.classList.remove('active');
            radioPc.checked = true;
            btnLogin.innerHTML = '<i class="bi bi-display"></i> Masuk (Tampilan PC)';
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
