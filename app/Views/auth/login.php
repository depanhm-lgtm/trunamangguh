<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Absen Truna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= base_url('ui/css/login.css?v=2') ?>" rel="stylesheet">
    <style>
        /* Two View Modes Selector Styling */
        .view-mode-container {
            margin-bottom: 20px;
        }
        .view-mode-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 8px;
        }
        .view-mode-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .view-mode-card {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 10px;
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
            background: #f8fafc;
        }
        .view-mode-card.active {
            border-color: #0284c7;
            background: #f0f9ff;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.15);
        }
        .view-mode-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .view-mode-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #f1f5f9;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .view-mode-card.active .view-mode-icon {
            background: #0284c7;
            color: #ffffff;
        }
        .view-mode-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            overflow: hidden;
        }
        .view-mode-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: #1e293b;
        }
        .view-mode-sub {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 2px;
        }
        .view-mode-check {
            margin-left: auto;
            color: #0284c7;
            font-size: 1.1rem;
            display: none;
            flex-shrink: 0;
        }
        .view-mode-card.active .view-mode-check {
            display: block;
        }
    </style>
</head>
<body>

<!-- Background Ambient Wave/Blobs -->
<div class="bg-blobs">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
</div>

<div class="login-wrapper">
    <!-- Left Side - Login Form -->
    <div class="login-left">
        <div class="login-brand">
            <div class="login-brand-icon">
                <i class="bi bi-shield-check"></i>
            </div>
            <span>Absen Truna</span>
        </div>
        
        <div class="login-form-header">
            <h2>Login Sistem</h2>
            <p>Silakan pilih tampilan dan masukkan akun Anda.</p>
        </div>
        
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert" style="background:#fee2e2; color:#b91c1c; border-left: 4px solid #ef4444; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 0.85rem;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <form action="<?= base_url('login') ?>" method="post" id="loginForm">
            <?= csrf_field() ?>
            
            <!-- 2 Pilihan Tampilan: PC atau Ponsel -->
            <div class="view-mode-container">
                <label class="view-mode-label"><i class="bi bi-sliders me-1"></i> Pilih Mode Tampilan:</label>
                <div class="view-mode-grid">
                    <!-- Opsi 1: Tampilan PC -->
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

                    <!-- Opsi 2: Tampilan Ponsel -->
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
            
            <div class="form-group">
                <i class="bi bi-person"></i>
                <input type="text" class="form-control" name="username" placeholder="Username" required autofocus value="<?= old('username') ?>">
            </div>
            
            <div class="form-group">
                <i class="bi bi-lock"></i>
                <input type="password" class="form-control" name="password" placeholder="Password" required>
            </div>
            
            <button type="submit" class="btn-login" id="btnLogin">Masuk ke Sistem</button>
        </form>
        
        <div class="login-footer">
            &copy; <?= date('Y') ?> St. Yowana Karya Truna Desa Mangguh
        </div>
    </div>
    
    <!-- Right Side - Illustration -->
    <div class="login-right">
        <div class="illustration-box">
            <!-- Isometric illustration with PC & Smartphone theme -->
            <svg viewBox="0 0 400 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Desk/Surface -->
                <path d="M50 250 L200 170 L350 250 L200 330 Z" fill="#b2dfdb" opacity="0.3"/>
                <!-- Laptop Base -->
                <path d="M100 220 L230 150 L260 170 L130 240 Z" fill="#cfd8dc"/>
                <!-- Laptop Keyboard Area -->
                <path d="M115 220 L225 160 L245 175 L135 235 Z" fill="#90a4ae"/>
                <!-- Laptop Screen (open) -->
                <path d="M230 150 L100 220 L100 120 L230 50 Z" fill="#eceff1"/>
                <!-- Screen Content (Website UI) -->
                <path d="M110 205 L220 145 L220 65 L110 125 Z" fill="#ffffff"/>
                <rect x="130" y="100" width="55" height="35" transform="skewY(-28)" fill="#0284c7" opacity="0.25"/>
                <line x1="120" y1="130" x2="180" y2="98" stroke="#0284c7" stroke-width="4"/>
                <line x1="120" y1="145" x2="160" y2="123" stroke="#38bdf8" stroke-width="4"/>
                
                <!-- Smartphone Stand / Device on Desk -->
                <path d="M270 230 L300 215 L320 225 L290 240 Z" fill="#b0bec5"/>
                <rect x="275" y="150" width="40" height="75" rx="6" fill="#1e293b"/>
                <rect x="278" y="155" width="34" height="60" rx="3" fill="#0284c7"/>
                <circle cx="295" cy="220" r="3" fill="#ffffff" opacity="0.6"/>
                <rect x="282" y="162" width="26" height="5" rx="2" fill="#ffffff" opacity="0.8"/>
                <rect x="282" y="172" width="18" height="3" rx="1" fill="#ffffff" opacity="0.6"/>
                <rect x="282" y="180" width="22" height="3" rx="1" fill="#ffffff" opacity="0.6"/>
                
                <!-- Coffee Cup -->
                <path d="M65 220 L85 210 L85 230 L65 240 Z" fill="#ffffff"/>
                <path d="M65 220 L85 210 L90 212 L70 222 Z" fill="#0284c7"/>
            </svg>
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
            btnLogin.innerHTML = '<i class="bi bi-phone me-1"></i> Masuk (Tampilan Ponsel)';
        } else {
            cardPc.classList.add('active');
            cardPonsel.classList.remove('active');
            radioPc.checked = true;
            btnLogin.innerHTML = '<i class="bi bi-display me-1"></i> Masuk (Tampilan PC)';
        }
    }

    // Auto-detect mobile screen on load if user hasn't explicitly chosen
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