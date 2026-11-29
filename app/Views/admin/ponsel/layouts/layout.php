<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <title><?= esc($title ?? 'Absen Truna') ?> - Mode Ponsel</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Mobile CSS -->
    <link href="<?= base_url('assets/css/ponsel.css?v=' . time()) ?>" rel="stylesheet">
    
    <meta name="csrf-name" content="<?= esc(service('security')->getTokenName()) ?>">
    <meta name="csrf-hash" content="<?= esc(service('security')->getHash()) ?>">
    <meta name="csrf-header" content="<?= esc(service('security')->getHeaderName()) ?>">
</head>
<body class="layout-ponsel">

<!-- Top App Bar -->
<header class="ponsel-topbar">
    <div class="topbar-brand">
        <i class="bi bi-phone-fill text-warning"></i>
        <span><?= esc($title ?? 'Absen Truna') ?></span>
    </div>
    <div class="topbar-actions">
        <!-- Switch to PC Mode -->
        <a href="<?= base_url('switch-mode/pc') ?>" class="btn-switch-pc" title="Ganti ke Tampilan PC">
            <i class="bi bi-display"></i>
            <span>Mode PC</span>
        </a>
    </div>
</header>

<!-- Main Container -->
<main class="ponsel-container">
    <?= $this->renderSection('content') ?>
</main>

<!-- Bottom Navigation Bar -->
<nav class="ponsel-bottom-nav">
    <a href="<?= base_url('admin/dashboard') ?>" class="nav-item-btn <?= (uri_string() == 'admin' || uri_string() == 'admin/dashboard') ? 'active' : '' ?>">
        <i class="bi bi-house-door<?= (uri_string() == 'admin' || uri_string() == 'admin/dashboard') ? '-fill' : '' ?>"></i>
        <span>Beranda</span>
    </a>
    <a href="<?= base_url('admin/attendance') ?>" class="nav-item-btn <?= strpos(uri_string(), 'attendance') !== false ? 'active' : '' ?>">
        <i class="bi bi-clipboard-check<?= strpos(uri_string(), 'attendance') !== false ? '-fill' : '' ?>"></i>
        <span>Kehadiran</span>
    </a>
    <a href="<?= base_url('admin/sistem-rotasi') ?>" class="nav-item-btn <?= strpos(uri_string(), 'sistem-rotasi') !== false ? 'active' : '' ?>">
        <i class="bi bi-arrow-repeat"></i>
        <span>Rotasi</span>
    </a>
    <a href="<?= base_url('admin/keuangan-anggota') ?>" class="nav-item-btn <?= strpos(uri_string(), 'keuangan') !== false ? 'active' : '' ?>">
        <i class="bi bi-wallet2"></i>
        <span>Keuangan</span>
    </a>
    <a href="#offcanvasMenu" data-bs-toggle="offcanvas" role="button" class="nav-item-btn">
        <i class="bi bi-grid-fill"></i>
        <span>Menu</span>
    </a>
</nav>

<!-- Offcanvas Full Menu Drawer -->
<div class="offcanvas offcanvas-bottom offcanvas-ponsel" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
    <div class="offcanvas-header pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-weight:700;">
                <?= strtoupper(substr(session()->get('username') ?: 'A', 0, 1)) ?>
            </div>
            <div>
                <h6 class="offcanvas-title fw-bold mb-0" id="offcanvasMenuLabel"><?= esc(session()->get('username') ?: 'Admin') ?></h6>
                <span class="badge bg-light text-dark small" style="font-size:0.7rem;"><?= esc(ucfirst(session()->get('role') ?: 'User')) ?></span>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body pt-3">
        <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.72rem; letter-spacing: 0.5px;">Menu Utama Aplikasi</h6>
        
        <div class="ponsel-menu-grid">
            <a href="<?= base_url('admin/members') ?>" class="ponsel-menu-tile">
                <i class="bi bi-people-fill text-primary"></i>
                <span>Anggota</span>
            </a>
            <a href="<?= base_url('admin/activities') ?>" class="ponsel-menu-tile">
                <i class="bi bi-calendar-check-fill text-success"></i>
                <span>Kegiatan</span>
            </a>
            <a href="<?= base_url('admin/attendance/notes') ?>" class="ponsel-menu-tile">
                <i class="bi bi-journal-text text-info"></i>
                <span>Catatan</span>
            </a>
            <a href="<?= base_url('admin/rekening') ?>" class="ponsel-menu-tile">
                <i class="bi bi-bank2 text-warning"></i>
                <span>Rekening</span>
            </a>
            <a href="<?= base_url('admin/keuangan-anggota/ringkasan-denda') ?>" class="ponsel-menu-tile">
                <i class="bi bi-receipt text-danger"></i>
                <span>Denda</span>
            </a>
            <a href="<?= base_url('admin/panduan') ?>" class="ponsel-menu-tile">
                <i class="bi bi-question-circle-fill text-secondary"></i>
                <span>Panduan</span>
            </a>
            <a href="<?= base_url('admin/settings') ?>" class="ponsel-menu-tile">
                <i class="bi bi-gear-fill text-dark"></i>
                <span>Pengaturan</span>
            </a>
            <a href="<?= base_url('switch-mode/pc') ?>" class="ponsel-menu-tile" style="background:#e0f2fe; border-color:#bae6fd;">
                <i class="bi bi-display text-primary"></i>
                <span class="text-primary fw-bold">Mode PC</span>
            </a>
            <a href="<?= base_url('logout') ?>" class="ponsel-menu-tile" style="background:#fee2e2; border-color:#fca5a5;">
                <i class="bi bi-box-arrow-right text-danger"></i>
                <span class="text-danger fw-bold">Logout</span>
            </a>
        </div>
        
        <div class="mt-3 p-3 bg-light rounded-3 text-center">
            <small class="text-muted d-block">&copy; <?= date('Y') ?> ST. Yowana Karya Truna</small>
            <small class="text-muted" style="font-size:0.7rem;">Desa Mangguh - Mobile App View</small>
        </div>
    </div>
</div>

<!-- Toast Feedback Container -->
<div class="toast-container position-fixed bottom-0 start-50 translate-middle-x p-3" style="z-index: 1080; margin-bottom: 70px;">
    <div id="ponselToast" class="toast align-items-center text-white bg-dark border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="ponselToastBody">
                Pesan notifikasi
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showPonselToast(message, isSuccess = true) {
        const toastEl = document.getElementById('ponselToast');
        const bodyEl = document.getElementById('ponselToastBody');
        if (!toastEl || !bodyEl) return;
        
        toastEl.className = 'toast align-items-center text-white border-0 shadow ' + (isSuccess ? 'bg-success' : 'bg-danger');
        bodyEl.innerHTML = message;
        const toast = new bootstrap.Toast(toastEl, { delay: 2500 });
        toast.show();
    }
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>
