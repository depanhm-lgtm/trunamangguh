<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen Truna - St. Yowana Karya Truna Desa Mangguh</title>
    <link rel="icon" type="image/jpeg" href="<?= base_url('assets/images/bali/truna_logo.jpg') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            --amber-glow: rgba(245, 158, 11, 0.2);
            --header-height: 74px;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar */
        .navbar {
            background: rgba(9, 9, 11, 0.8);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            min-height: var(--header-height);
            border-bottom: 1px solid var(--border-subtle);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.12rem;
            letter-spacing: -0.02em;
            color: var(--text-primary) !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(251, 191, 36, 0.45);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #09090b;
            box-shadow: 0 0 16px rgba(245, 158, 11, 0.22);
        }

        .brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Balinese Slideshow & Graffiti Banner */
        .bali-carousel {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--border-strong);
            background: #09090b;
            margin-top: 1.25rem;
            position: relative;
        }

        .bali-slide-item {
            height: 380px;
            position: relative;
            overflow: hidden;
            background: #09090b;
        }

        .bali-slide-item img.slide-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            filter: contrast(1.04) brightness(0.92);
        }

        .slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(9, 9, 11, 0.12) 0%, rgba(9, 9, 11, 0.45) 55%, rgba(9, 9, 11, 0.94) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.75rem 2rem;
            text-align: left;
        }

        .graffiti-stage {
            height: 100%;
            width: 100%;
            background:
                radial-gradient(ellipse 70% 60% at 50% 50%, rgba(245, 158, 11, 0.24) 0%, rgba(180, 83, 9, 0.08) 50%, transparent 80%),
                repeating-linear-gradient(45deg, rgba(255, 255, 255, 0.015) 0px, rgba(255, 255, 255, 0.015) 2px, transparent 2px, transparent 14px),
                #09090b;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            text-align: center;
        }

        .graffiti-logo-badge {
            width: 78px;
            height: 78px;
            border-radius: 18px;
            border: 2px solid rgba(251, 191, 36, 0.55);
            overflow: hidden;
            margin-bottom: 1rem;
            box-shadow: 0 0 32px rgba(245, 158, 11, 0.35);
        }

        .graffiti-logo-badge img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .graffiti-title {
            font-size: clamp(2rem, 5vw, 3.6rem);
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            line-height: 1;
            margin: 0;
            background: linear-gradient(180deg, #fef3c7 0%, #fbbf24 45%, #b45309 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 6px 0 rgba(0, 0, 0, 0.85)) drop-shadow(0 0 24px rgba(245, 158, 11, 0.4));
            transform: skewX(-6deg);
        }

        .graffiti-sub {
            margin-top: 0.75rem;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #d4d4d8;
        }

        .ornament-corner {
            position: absolute;
            width: 76px;
            height: 76px;
            opacity: 0.55;
            pointer-events: none;
        }
        .ornament-tl { top: 14px; left: 14px; }
        .ornament-tr { top: 14px; right: 14px; transform: scaleX(-1); }
        .ornament-bl { bottom: 14px; left: 14px; transform: scaleY(-1); }
        .ornament-br { bottom: 14px; right: 14px; transform: scale(-1, -1); }

        @media (max-width: 768px) {
            .bali-slide-item {
                height: 270px;
            }
            .slide-overlay {
                padding: 1.15rem 1.25rem;
            }
        }

        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.45rem 0.85rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-primary) !important;
            background-color: rgba(255, 255, 255, 0.06);
        }

        /* Crisp White Primary CTA (Launch UI style) */
        .btn-launch-primary {
            background: #ffffff;
            color: #09090b;
            border-radius: 9px;
            padding: 0.55rem 1.2rem;
            font-weight: 600;
            font-size: 0.88rem;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border: 1px solid #ffffff;
            box-shadow: 0 0 24px rgba(255, 255, 255, 0.14);
        }

        .btn-launch-primary:hover {
            background: #e4e4e7;
            color: #09090b;
            transform: translateY(-1px);
        }

        .btn-launch-secondary {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-primary);
            border: 1px solid var(--border-strong);
            border-radius: 9px;
            padding: 0.75rem 1.45rem;
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: all 0.2s ease;
        }

        .btn-launch-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
            border-color: rgba(255, 255, 255, 0.28);
        }

        /* Hero Section with Balinese Barong Background & Warm Amber Glow */
        .hero {
            padding: calc(var(--header-height) + 72px) 0 84px;
            min-height: 76vh;
            display: flex;
            align-items: center;
            background:
                radial-gradient(ellipse 75% 48% at 50% 62%, rgba(217, 119, 6, 0.22) 0%, rgba(180, 83, 9, 0.08) 45%, transparent 75%),
                linear-gradient(180deg, rgba(9, 9, 11, 0.55) 0%, rgba(9, 9, 11, 0.72) 55%, var(--bg-base) 100%),
                url('<?= base_url('assets/images/bali/slide_barong.jpg') ?>') center/cover no-repeat;
            position: relative;
            overflow: hidden;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-subtle);
            color: var(--text-muted);
            font-size: 0.78rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .hero-pill .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--amber-400);
            box-shadow: 0 0 10px var(--amber-500);
        }

        .hero-title {
            font-size: clamp(2.35rem, 4.8vw, 3.85rem);
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.1;
            letter-spacing: -0.035em;
            margin-bottom: 1.25rem;
        }

        .hero-title span {
            color: #a1a1aa;
            font-weight: 600;
        }

        .hero-desc {
            font-size: 1.02rem;
            line-height: 1.65;
            color: var(--text-muted);
            max-width: 580px;
            margin: 0 auto 2rem;
        }

        /* Dashboard Showcase Frame (Launch UI style) */
        .dashboard-frame {
            background: rgba(17, 17, 20, 0.92);
            border: 1px solid var(--border-strong);
            border-radius: 18px;
            padding: 1.5rem;
            box-shadow:
                0 -10px 60px rgba(245, 158, 11, 0.14),
                0 30px 80px rgba(0, 0, 0, 0.7);
            max-width: 1020px;
            margin: 3.25rem auto 0;
            text-align: left;
        }

        .frame-stat-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            height: 100%;
        }

        .frame-stat-label {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 0.35rem;
        }

        .frame-stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
        }

        .surface-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
        }

        .feature-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            transition: transform 0.22s ease, border-color 0.22s ease;
        }

        .feature-card:hover {
            transform: translateY(-3px);
            border-color: rgba(251, 191, 36, 0.35);
        }

        .icon-box-amber {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(251, 191, 36, 0.25);
            color: var(--amber-400);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        .table-dark-custom {
            --bs-table-bg: transparent;
            --bs-table-color: #e4e4e7;
            --bs-table-border-color: rgba(255, 255, 255, 0.07);
            --bs-table-hover-bg: rgba(255, 255, 255, 0.035);
            --bs-table-hover-color: #ffffff;
        }

        .table-dark-custom thead th {
            background-color: rgba(255, 255, 255, 0.03);
            color: #a1a1aa;
            border-bottom: 1px solid var(--border-subtle);
            font-weight: 600;
        }

        /* Footer */
        footer {
            background-color: var(--bg-base);
            padding: 32px 0;
            border-top: 1px solid var(--border-subtle);
            text-align: center;
        }

        footer p {
            color: var(--text-dim);
            font-size: 0.88rem;
            margin: 0;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <span class="brand-mark"><img src="<?= base_url('assets/images/bali/truna_logo.jpg') ?>" alt="Logo Truna Mangguh"></span>
                <span>Truna Mangguh</span>
            </a>
            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center gap-2 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cek-status">Cek Status</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn-launch-primary" href="<?= base_url('login') ?>">
                            <i class="bi bi-box-arrow-in-right"></i> Login Sistem
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> Absen Truna. St. Yowana Karya Truna Desa Mangguh.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
