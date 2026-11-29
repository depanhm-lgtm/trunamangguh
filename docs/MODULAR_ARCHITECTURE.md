# Modular Architecture — Menambah Fitur Tanpa Sentuh Code Lama

## 1. Konsep

Proyek ini sekarang mendukung **CodeIgniter 4 Modules**:

```
modules/                          ← Direktori modul eksternal
├── KeuanganAdvanced/            ← Contoh modul
│   ├── Config/Routes.php        → Auto-discover oleh CI4
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   ├── Views/
│   └── Database/Migrations/     → Auto-discover oleh CI4
│
└── [Modul-mu-di-sini]/
```

**Keuntungan:**
- Modul baru = folder baru, tidak edit file di `app/`
- Hapus modul = hapus folder, aplikasi tetap jalan
- Tim bisa kerja di modul berbeda tanpa conflict
- Update modul = replace folder, tidak affect modul lain

---

## 2. Cara Membuat Modul Baru

### Step 1: Buat Folder Struktur
```bash
mkdir -p modules/NamaModul/{Config,Controllers,Models,Services,Views,Database/Migrations}
```

### Step 2: Buat Routes
**File:** `modules/NamaModul/Config/Routes.php`
```php
<?php

$routes->group('admin/nama-modul', ['filter' => ['auth', 'role:admin,superadmin']], static function ($routes) {
    $routes->get('/', 'Modules\NamaModul\Controllers\ModulController::index');
    $routes->post('store', 'Modules\NamaModul\Controllers\ModulController::store');
});
```

### Step 3: Buat Controller
**File:** `modules/NamaModul/Controllers/ModulController.php`
```php
<?php namespace Modules\NamaModul\Controllers;

use App\Controllers\BaseController;

class ModulController extends BaseController
{
    public function index()
    {
        return $this->renderView('nama_modul/index', [
            'title' => 'Modul Baru',
        ]);
    }
}
```

### Step 4: Buat View
**File:** `modules/NamaModul/Views/nama_modul/index.php`
```php
<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>
<p>Fitur dari modul baru!</p>
<?= $this->endSection() ?>
```

### Step 5: Register Namespace (Sudah Otomatis)
Di `app/Config/Autoload.php` sudah ada:
```php
public $psr4 = [
    APP_NAMESPACE => APPPATH,
    'Modules'     => ROOTPATH . 'modules',  // ← sudah ada
];
```

### Step 6: Auto-Discovery (Sudah Aktif)
Di `app/Config/Modules.php` sudah aktif:
```php
public $enabled = true;
public $aliases = ['events', 'filters', 'registrars', 'routes', 'services', 'migrations'];
```

---

## 3. Cara Menambah Menu untuk Modul

**File:** `app/Views/admin/layouts/layout.php` (atau footer.php)

Tambah menu dengan pengecekan feature toggle:
```php
<?php if (\App\Services\FeatureToggle::isEnabled('modul_nama')): ?>
<a href="<?= base_url('admin/nama-modul') ?>" class="nav-link">
    <span class="nav-icon"><i class="bi bi-box"></i></span>
    <span class="nav-text">Modul Baru</span>
</a>
<?php endif; ?>
```

---

## 4. Cara Menambah Migration untuk Modul

**File:** `modules/NamaModul/Database/Migrations/2025-06-01-000001_CreateModulTables.php`

```php
<?php namespace Modules\NamaModul\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateModulTables extends Migration
{
    public function up()
    {
        $this->forge->addField([...]);
        $this->forge->createTable('modul_data');
    }

    public function down()
    {
        $this->forge->dropTable('modul_data');
    }
}
```

**Jalankan migration:**
```bash
php spark migrate --namespace Modules\NamaModul
```

---

## 5. Cara Menonaktifkan Modul

### Opsi 1: Feature Toggle (Recommended)
```sql
UPDATE pengaturan_sistem SET nilai = '0' WHERE kunci = 'feature_nama_modul';
```

### Opsi 2: Hapus Folder (Permanent)
```bash
rm -rf modules/NamaModul
```
Aplikasi tetap jalan, route menuju modul tersebut akan 404.

### Opsi 3: Disable Namespace (Temporary)
Di `app/Config/Autoload.php`:
```php
public $psr4 = [
    APP_NAMESPACE => APPPATH,
    // 'Modules' => ROOTPATH . 'modules',  // ← comment sementara
];
```

---

## 6. Best Practices Modul

| Do | Don't |
|---|---|
| ✅ Modul hanya access tabel sendiri atau tabel shared (read-only) | ❌ Modul menghapus/modifikasi tabel modul lain |
| ✅ Modul punya Service sendiri | ❌ Modul access Model dari `app/Models/` langsung |
| ✅ Modul pakai Feature Toggle | ❌ Modul langsung aktif tanpa toggle |
| ✅ Modul punya migration sendiri | ❌ Modul ubah migration aplikasi utama |
| ✅ Modul extend BaseController | ❌ Modul bypass filter/auth |
| ✅ Modul punya namespace `Modules\NamaModul` | ❌ Modul pakai namespace `App\` |

---

## 7. Contoh Modul yang Sudah Ada

**Modul:** `modules/KeuanganAdvanced/`
- Route: `/admin/finance-advanced/reports`
- Controller: `Modules\KeuanganAdvanced\Controllers\ReportController`
- Status: Contoh/demo (bisa dihapus atau dikembangkan)

---

## 8. Roadmap: Modul yang Bisa Dibuat

| Modul | Deskripsi |
|---|---|
| `modules/WhatsappGateway/` | Integrasi WhatsApp API (fonnte/wablas) |
| `modules/LaporanBulanan/` | Laporan PDF/Excel otomatis |
| `modules/NotifikasiEmail/` | Email notification system |
| `modules/MobileApi/` | REST API untuk aplikasi mobile |
| `modules/BackupOtomatis/` | Backup database scheduled |
| `modules/ImportExport/` | Import data dari Excel, export ke berbagai format |
| `modules/ChatSupport/` | Live chat atau ticket system |
