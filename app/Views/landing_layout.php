<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen Truna - Sistem Manajemen Organisasi Truna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0ea5e9;
            --primary-blue-dark: #0284c7;
            --primary-blue-light: #e0f2fe;
            --navy-950: #090f1d;
            --navy-900: #0f172a;
            --navy-800: #1e293b;
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --header-height: 76px;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--gray-50);
            color: var(--gray-800);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar Styling */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            min-height: var(--header-height);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.25s ease;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -0.02em;
            color: var(--gray-900);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
            color: var(--white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 6px 14px rgba(14, 165, 233, 0.28);
        }

        .nav-link {
            color: var(--gray-600);
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 0.9rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-blue-dark);
            background-color: rgba(14, 165, 233, 0.08);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
            color: var(--white);
            border-radius: 10px;
            padding: 0.58rem 1.35rem;
            font-weight: 600;
            font-size: 0.94rem;
            text-decoration: none;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 6px 18px rgba(14, 165, 233, 0.28);
            border: none;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.36);
            color: var(--white);
        }

        .btn-outline-hero {
            background: rgba(255, 255, 255, 0.08);
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 10px;
            padding: 0.85rem 1.6rem;
            font-weight: 600;
            font-size: 0.98rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.25s ease;
        }

        .btn-outline-hero:hover {
            background: rgba(255, 255, 255, 0.16);
            color: var(--white);
            border-color: rgba(255, 255, 255, 0.4);
        }

        /* Executive Hero Section */
        .hero {
            padding: calc(var(--header-height) + 56px) 0 84px;
            background:
                radial-gradient(circle at 85% 20%, rgba(14, 165, 233, 0.22) 0%, transparent 45%),
                radial-gradient(circle at 12% 85%, rgba(56, 189, 248, 0.14) 0%, transparent 40%),
                linear-gradient(135deg, var(--navy-950) 0%, var(--navy-900) 55%, #0c3b5e 100%);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(14, 165, 233, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: #7dd3fc;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
        }

        .hero-title {
            font-size: clamp(2.2rem, 4.2vw, 3.35rem);
            font-weight: 800;
            color: var(--white);
            line-height: 1.15;
            letter-spacing: -0.03em;
            margin-bottom: 1.25rem;
        }

        .hero-title span {
            background: linear-gradient(90deg, #38bdf8, #7dd3fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            font-size: 1.06rem;
            line-height: 1.7;
            color: #cbd5e1;
            margin-bottom: 2rem;
            max-width: 540px;
        }

        .hero-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-top: 2.5rem;
            max-width: 540px;
        }

        .hero-stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 1rem 1.1rem;
        }

        .hero-stat-card h3 {
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 0.2rem;
            font-variant-numeric: tabular-nums;
        }

        .hero-stat-card p {
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 500;
            margin: 0;
        }

        /* Executive Preview Card */
        .hero-preview-card {
            background: rgba(255, 255, 255, 0.98);
            color: var(--gray-900);
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 28px 60px rgba(2, 6, 23, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .preview-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.85rem 1rem;
            border-radius: 12px;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
        }

        .preview-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .feature-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 18px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Footer */
        footer {
            background-color: var(--white);
            padding: 32px 0;
            border-top: 1px solid var(--gray-200);
            text-align: center;
        }

        footer p {
            color: var(--gray-500);
            font-size: 0.92rem;
            margin: 0;
        }

        @media (max-width: 576px) {
            .hero-stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <span class="brand-mark"><i class="bi bi-shield-check"></i></span>
                <span>Absen Truna</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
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
                        <a class="btn-login" href="<?= base_url('login') ?>">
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
            <p>&copy; <?= date('Y') ?> Absen Truna. Sistem Manajemen Organisasi Terpadu.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
