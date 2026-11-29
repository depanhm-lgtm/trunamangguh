<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Absen Truna - Desktop Mode</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="<?= base_url('assets/css/core/variables.css?v=7') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/core/reset.css?v=7') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/layout/base.css?v=7') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/layout/sidebar.css?v=7') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/components/cards.css?v=7') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/components/tables.css?v=7') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/components/buttons.css?v=7') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/components/forms.css?v=7') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/components/alerts.css?v=7') ?>" rel="stylesheet">
<meta name="csrf-name" content="<?= esc(service('security')->getTokenName()) ?>">
<meta name="csrf-hash" content="<?= esc(service('security')->getHash()) ?>">
<meta name="csrf-header" content="<?= esc(service('security')->getHeaderName()) ?>">
<style>
    /* Professional Desktop Specific Styles */
    .sidebar-menu::-webkit-scrollbar {
        width: 5px;
    }
    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
    }
    .sidebar-menu::-webkit-scrollbar-track {
        background: transparent;
    }
    .sidebar-menu::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.35);
    }
    .nav-pills .nav-link:not(.active) {
        color: #475569 !important;
        font-weight: 500;
    }
</style>
</head>
<body class="layout-desktop">

<div id="nprogress-bar"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="layout-container">
  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="logo-icon">
        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:24px;height:24px;">
          <defs>
            <linearGradient id="logoGrad" x1="0" y1="0" x2="40" y2="40">
              <stop offset="0%" stop-color="#38bdf8"/>
              <stop offset="100%" stop-color="#0284c7"/>
            </linearGradient>
          </defs>
          <path d="M20 2 L36 11 L36 29 L20 38 L4 29 L4 11 Z" fill="url(#logoGrad)" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
          <path d="M20 8 L20 20 M14 14 L20 8 L26 14 M14 26 L20 20 L26 26" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        </svg>
      </div>
      <span class="logo-text">Absen Truna</span>
    </div>
    
    <nav class="sidebar-menu">
      <div class="menu-category">Main Dashboard</div>
    
      <a href="<?= base_url('admin') ?>" class="nav-link <?= uri_string() == 'admin' ? 'active' : '' ?>" data-title="Dashboard">
        <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
        <span class="nav-text">Dashboard</span>
      </a>
      
      <div class="menu-category">Manajemen Inti</div>
      
      <a href="#menuAnggota" class="nav-link submenu-toggle <?= strpos(uri_string(), 'members') !== false ? '' : 'collapsed' ?>" data-bs-toggle="collapse" role="button" data-title="Anggota">
        <span class="nav-icon"><i class="bi bi-people"></i></span>
        <span class="nav-text">Anggota</span>
      </a>
      <div class="collapse submenu <?= strpos(uri_string(), 'members') !== false ? 'show' : '' ?>" id="menuAnggota">
        <a href="<?= base_url('admin/members') ?>" class="nav-link <?= uri_string() == 'admin/members' ? 'active' : '' ?>">Anggota Aktif</a>
        <a href="<?= base_url('admin/members/archive') ?>" class="nav-link <?= strpos(uri_string(), 'members/archive') !== false ? 'active' : '' ?>">Anggota Arsip</a>
      </div>
      
      <a href="<?= base_url('admin/activities') ?>" class="nav-link <?= strpos(uri_string(), 'activities') !== false ? 'active' : '' ?>" data-title="Kegiatan">
        <span class="nav-icon"><i class="bi bi-calendar-event"></i></span>
        <span class="nav-text">Kegiatan</span>
      </a>

      <!-- Sistem Rotasi -->
      <a href="#menuRotasi" class="nav-link submenu-toggle <?= strpos(uri_string(), 'sistem-rotasi') !== false ? '' : 'collapsed' ?>" data-bs-toggle="collapse" role="button" data-title="Sistem Rotasi">
        <span class="nav-icon"><i class="bi bi-arrow-repeat"></i></span>
        <span class="nav-text">Sistem Rotasi</span>
      </a>
      <div class="collapse submenu <?= strpos(uri_string(), 'sistem-rotasi') !== false ? 'show' : '' ?>" id="menuRotasi">
        <a href="<?= base_url('admin/sistem-rotasi') ?>" class="nav-link <?= uri_string() == 'admin/sistem-rotasi' ? 'active' : '' ?>">Dashboard Rotasi</a>
        <a href="<?= base_url('admin/sistem-rotasi/mekemit') ?>" class="nav-link <?= strpos(uri_string(), 'mekemit') !== false ? 'active' : '' ?>">Giliran Mekemit</a>
        <a href="<?= base_url('admin/sistem-rotasi/nunas') ?>" class="nav-link <?= strpos(uri_string(), 'nunas') !== false ? 'active' : '' ?>">Giliran Nunas</a>
        <a href="<?= base_url('admin/sistem-rotasi/malang') ?>" class="nav-link <?= strpos(uri_string(), 'malang') !== false ? 'active' : '' ?>">Giliran Malang</a>
        <a href="<?= base_url('admin/sistem-rotasi/pesuan-ambu') ?>" class="nav-link <?= strpos(uri_string(), 'pesuan-ambu') !== false ? 'active' : '' ?>">Giliran Pesuan Ambu</a>
        <a href="<?= base_url('admin/sistem-rotasi/dudonan-banten') ?>" class="nav-link <?= strpos(uri_string(), 'dudonan-banten') !== false ? 'active' : '' ?>">Giliran Dudonan Banten</a>
        <a href="<?= base_url('admin/sistem-rotasi/dudonan-mendak') ?>" class="nav-link <?= strpos(uri_string(), 'dudonan-mendak') !== false ? 'active' : '' ?>">Giliran Dudonan Mendak</a>
      </div>
      
      <div class="menu-category">Manajemen Kehadiran</div>

      <!-- Kehadiran -->
      <a href="#menuAttendance" class="nav-link submenu-toggle <?= (strpos(uri_string(), 'attendance') !== false && strpos(uri_string(), 'fines') === false) ? '' : 'collapsed' ?>" data-bs-toggle="collapse" role="button" data-title="Kehadiran">
        <span class="nav-icon"><i class="bi bi-clipboard-check"></i></span>
        <span class="nav-text">Kehadiran</span>
      </a>
      <div class="collapse submenu <?= (strpos(uri_string(), 'attendance') !== false && strpos(uri_string(), 'fines') === false) ? 'show' : '' ?>" id="menuAttendance">
        <a href="<?= base_url('admin/attendance') ?>" class="nav-link <?= uri_string() == 'admin/attendance' ? 'active' : '' ?>">Input Kehadiran</a>
        <a href="<?= base_url('admin/attendance/notes') ?>" class="nav-link <?= strpos(uri_string(), 'admin/attendance/notes') !== false ? 'active' : '' ?>">Catatan Kehadiran</a>
      </div>

      <div class="menu-category">Manajemen Keuangan</div>

      <!-- Keuangan Utama -->
      <a href="#menuFinance" class="nav-link submenu-toggle <?= (strpos(uri_string(), 'finance') !== false || strpos(uri_string(), 'loans') !== false) ? '' : 'collapsed' ?>" data-bs-toggle="collapse" role="button" data-title="Kas Utama">
        <span class="nav-icon"><i class="bi bi-bank"></i></span>
        <span class="nav-text">Kas Utama</span>
      </a>
      <div class="collapse submenu <?= (strpos(uri_string(), 'finance') !== false || strpos(uri_string(), 'loans') !== false) ? 'show' : '' ?>" id="menuFinance">
        <a href="<?= base_url('admin/finance') ?>" class="nav-link <?= uri_string() == 'admin/finance' ? 'active' : '' ?>">Dashboard Keuangan</a>
        <a href="<?= base_url('admin/finance/receipts') ?>" class="nav-link <?= strpos(uri_string(), 'receipts') !== false ? 'active' : '' ?>">Riwayat Nota</a>
        <a href="<?= base_url('admin/finance/report') ?>" class="nav-link <?= strpos(uri_string(), 'report') !== false ? 'active' : '' ?>">Laporan Kas</a>
      </div>

      <!-- Keuangan Anggota -->
      <a href="#menuMemberFinance" class="nav-link submenu-toggle <?= strpos(uri_string(), 'keuangan-anggota') !== false ? '' : 'collapsed' ?>" data-bs-toggle="collapse" role="button" data-title="Keuangan Anggota">
        <span class="nav-icon"><i class="bi bi-wallet2"></i></span>
        <span class="nav-text">Keuangan Anggota</span>
      </a>
      <div class="collapse submenu <?= strpos(uri_string(), 'keuangan-anggota') !== false ? 'show' : '' ?>" id="menuMemberFinance">
        <a href="<?= base_url('admin/keuangan-anggota') ?>" class="nav-link <?= uri_string() == 'admin/keuangan-anggota' ? 'active' : '' ?>">Dashboard Anggota</a>
        <a href="<?= base_url('admin/keuangan-anggota/riwayat') ?>" class="nav-link <?= strpos(uri_string(), 'keuangan-anggota/riwayat') !== false ? 'active' : '' ?>">Riwayat Pribadi</a>
        <a href="<?= base_url('admin/keuangan-anggota/ringkasan-denda') ?>" class="nav-link <?= strpos(uri_string(), 'keuangan-anggota/ringkasan-denda') !== false ? 'active' : '' ?>">Ringkasan Denda</a>
      </div>

      <!-- Rekening Anggota -->
      <a href="#menuRekening" class="nav-link submenu-toggle <?= strpos(uri_string(), 'rekening') !== false ? '' : 'collapsed' ?>" data-bs-toggle="collapse" role="button" data-title="Rekening">
        <span class="nav-icon"><i class="bi bi-bank"></i></span>
        <span class="nav-text">Rekening Anggota</span>
      </a>
      <div class="collapse submenu <?= strpos(uri_string(), 'rekening') !== false ? 'show' : '' ?>" id="menuRekening">
        <a href="<?= base_url('admin/rekening') ?>" class="nav-link <?= uri_string() == 'admin/rekening' ? 'active' : '' ?>">Daftar Rekening</a>
        <a href="<?= base_url('admin/rekening/mutasi') ?>" class="nav-link <?= strpos(uri_string(), 'rekening/mutasi') !== false ? 'active' : '' ?>">Mutasi Harian</a>
      </div>
      
      <div class="menu-category">Sistem</div>

      <!-- Pengaturan -->
      <a href="#menuSettings" class="nav-link submenu-toggle <?= (strpos(uri_string(), 'settings') !== false || strpos(uri_string(), 'admins') !== false) ? '' : 'collapsed' ?>" data-bs-toggle="collapse" role="button" data-title="Pengaturan">
        <span class="nav-icon"><i class="bi bi-gear"></i></span>
        <span class="nav-text">Pengaturan</span>
      </a>
      <div class="collapse submenu <?= (strpos(uri_string(), 'settings') !== false || strpos(uri_string(), 'admins') !== false) ? 'show' : '' ?>" id="menuSettings">
        <a href="<?= base_url('admin/settings') ?>" class="nav-link <?= strpos(uri_string(), 'settings') !== false ? 'active' : '' ?>">Konfigurasi Sistem</a>
        <?php if (session()->get('role') === 'superadmin') : ?>
        <a href="<?= base_url('admin/admins') ?>" class="nav-link <?= strpos(uri_string(), 'admins') !== false ? 'active' : '' ?>">Manajemen Admin</a>
        <?php endif; ?>
      </div>
    </nav>
    
    <div class="sidebar-logout">
      <a href="<?= base_url('logout') ?>" class="nav-link logout-link" data-title="Logout">
        <span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span>
        <span class="nav-text">Logout</span>
      </a>
    </div>
  </aside>

  <div class="layout-main">
  <!-- Header -->
  <header class="header">
    <div class="d-flex align-items-center">
        <button class="btn btn-light rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" id="sidebarToggle" style="width: 40px; height: 40px;">
            <i class="bi bi-list fs-5" style="color:#fff"></i>
        </button>
        <h5 class="mb-0 fw-bold" style="letter-spacing: -0.5px; color:#fff;">Panel Manajemen</h5>
    </div>
    
    <div class="d-flex align-items-center gap-3">
      <a href="<?= base_url('switch-mode/ponsel') ?>" class="btn btn-sm btn-outline-light d-flex align-items-center gap-2 rounded-pill px-3 py-1 shadow-sm" title="Beralih ke Tampilan Ponsel" style="border-color: rgba(255,255,255,0.4); background: rgba(255,255,255,0.1); backdrop-filter: blur(4px);">
        <i class="bi bi-phone fs-6"></i>
        <span class="d-none d-sm-inline small fw-semibold">Tampilan Ponsel</span>
      </a>
      <!-- User Dropdown -->
      <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
          <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:40px; height:40px; font-weight:600;">
            <?= strtoupper(substr(session()->get('username') ?: 'A', 0, 1)) ?>
          </div>
          <div class="ms-2 d-none d-md-block">
            <div class="fw-semibold small lh-1" style="color:#fff;"><?= esc(session()->get('username')) ?></div>
            <div class="small" style="font-size: 0.75rem; color:rgba(255,255,255,0.75);"><?= esc(ucfirst(session()->get('role'))) ?></div>
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
          <li><h6 class="dropdown-header">Halo, <?= esc(session()->get('username') ?: 'Admin') ?></h6></li>
          <li><a class="dropdown-item text-primary fw-semibold" href="<?= base_url('switch-mode/ponsel') ?>"><i class="bi bi-phone me-2"></i> Mode Ponsel (HP)</a></li>
          <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Profil Anda</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
        </ul>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="main">
    <div class="container-fluid">
        <?= $this->renderSection('content') ?>
    </div>
  </main>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<?= view('admin/pc/layouts/footer') ?>
<script>
  // Sidebar Logic
  document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    // Check local storage for collapsed state (desktop only)
    if (window.innerWidth >= 992) {
      const collapsed = localStorage.getItem('sidebar-collapsed') === '1';
      if (collapsed) {
        document.body.classList.add('layout-tablet');
        sidebar.classList.add('collapsed');
      }
    }

    sidebarToggle.addEventListener('click', function() {
      if (window.innerWidth < 992) {
        // Mobile toggle
        document.body.classList.toggle('layout-mobile');
        document.body.classList.toggle('sidebar-open');
        sidebar.classList.toggle('show');
        sidebarOverlay.classList.toggle('show');
      } else {
        // Desktop toggle
        document.body.classList.toggle('layout-tablet');
        sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebar-collapsed', document.body.classList.contains('layout-tablet') ? '1' : '0');
      }
    });

    sidebarOverlay.addEventListener('click', function() {
      document.body.classList.remove('layout-mobile');
      document.body.classList.remove('sidebar-open');
      sidebar.classList.remove('show');
      sidebarOverlay.classList.remove('show');
    });
    
    // Handle submenu click when collapsed
    const submenus = document.querySelectorAll('.submenu-toggle');
    submenus.forEach(menu => {
      menu.addEventListener('click', function() {
        if (sidebar.classList.contains('collapsed') && window.innerWidth >= 992) {
          sidebar.classList.remove('collapsed');
          document.body.classList.remove('layout-tablet');
          localStorage.setItem('sidebar-collapsed', '0');
        }
      });
    });
  });
</script>
</body>
</html>

