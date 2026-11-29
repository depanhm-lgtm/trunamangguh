# Struktur Folder Profesional — Domain-Driven Organization

## Prinsip Organisasi

File dikelompokkan berdasarkan **domain bisnis** (bukan berdasarkan layer teknis):
- Semua file terkait Keuangan ada di `Finance/`
- Semua file terkait Kehadiran ada di `Attendance/`
- Semua file terkait Rotasi ada di `Rotation/`
- dst.

## Struktur Baru

```
app/
├── Config/
│   ├── Routes.php              ← Route diperbarui ke namespace baru
│   └── ...
├── Controllers/
│   ├── Admin/                  ← Semua controller backend admin
│   │   ├── AnggotaController.php
│   │   ├── BerandaController.php
│   │   ├── KehadiranController.php
│   │   ├── KeuanganController.php
│   │   ├── KegiatanController.php
│   │   ├── PengaturanController.php
│   │   ├── PenggunaController.php
│   │   ├── RingkasanController.php
│   │   └── RotasiController.php        ← (SistemRotasiController → RotasiController)
│   ├── Auth/
│   │   └── AuthController.php
│   ├── BaseController.php
│   ├── KeuanganAnggotaController.php   ← (perlu dipindahkan ke Admin/)
│   ├── LandingController.php
│   ├── NotaPublicController.php
│   └── SetupController.php
├── Filters/
│   ├── AuthFilter.php
│   └── RoleFilter.php
├── Models/
│   ├── Finance/
│   │   ├── TransaksiKeuanganModel.php
│   │   ├── PinjamanModel.php
│   │   ├── KeuanganAnggotaModel.php
│   │   └── NotaModel.php
│   ├── Attendance/
│   │   ├── KehadiranKegiatanModel.php
│   │   └── KehadiranRotasiModel.php
│   ├── Rotation/
│   │   ├── JadwalRotasiModel.php
│   │   └── RotasiModel.php
│   ├── Master/
│   │   ├── AnggotaModel.php
│   │   └── KegiatanModel.php
│   ├── System/
│   │   ├── PenggunaSistemModel.php
│   │   └── PengaturanSistemModel.php
│   └── ... (model lain tetap di root sampai dipindahkan)
├── Services/
│   ├── Finance/
│   │   ├── KeuanganService.php
│   │   ├── KeuanganAnggotaService.php
│   │   ├── SaldoService.php
│   │   ├── NotaService.php
│   │   ├── RiwayatService.php
│   │   └── OptimizedKeuanganService.php
│   ├── Attendance/
│   │   ├── AbsensiService.php
│   │   ├── DendaService.php
│   │   ├── KalkulatorDenda.php
│   │   ├── OptimizedKehadiranService.php
│   │   └── OptimizedDendaService.php
│   ├── Rotation/
│   │   ├── SistemRotasi.php
│   │   ├── JabatanService.php
│   │   └── OptimizedRotasiService.php
│   ├── Member/
│   │   └── AnggotaService.php
│   ├── Report/
│   │   ├── LaporanService.php
│   │   └── ExportService.php
│   ├── Setting/
│   │   └── PengaturanService.php
│   └── Core/
│       ├── PembuatKode.php
│       ├── WhatsAppService.php
│       ├── FeatureToggle.php
│       ├── MigrationHelper.php
│       └── EventDispatcher.php
└── Views/
    └── admin/
        └── ... (view tetap, belum diorganisir)
```

---

## Perubahan Namespace

| File Lama | Namespace Baru |
|---|---|
| `App\Controllers\KeuanganController` | `App\Controllers\Admin\KeuanganController` |
| `App\Controllers\KehadiranController` | `App\Controllers\Admin\KehadiranController` |
| `App\Controllers\SistemRotasiController` | `App\Controllers\Admin\RotasiController` |
| `App\Controllers\AuthController` | `App\Controllers\Auth\AuthController` |
| `App\Services\KeuanganService` | `App\Services\Finance\KeuanganService` |
| `App\Services\DendaService` | `App\Services\Attendance\DendaService` |
| `App\Services\SistemRotasi` | `App\Services\Rotation\SistemRotasi` |
| `App\Models\AnggotaModel` | `App\Models\Master\AnggotaModel` |
| `App\Models\TransaksiKeuanganModel` | `App\Models\Finance\TransaksiKeuanganModel` |

---

## Keuntungan Struktur Baru

| Aspek | Sebelum | Sesudah |
|---|---|---|
| **Navigasi** | 50+ file di root, sulit cari | Terkelompok per domain |
| **Maintenance** | Ubah 1 domain = scroll banyak file | Fokus ke 1 folder |
| **Team** | Conflict di root folder | Bisa kerja di folder berbeda |
| **Onboarding** | Developer baru bingung | Struktur jelas per domain |
| **Testing** | Sulit test 1 domain | Test 1 folder = 1 domain |

---

## Checklist Pindahan

- [x] Services → `Services/Finance/`, `Services/Attendance/`, `Services/Rotation/`, etc.
- [x] Models → `Models/Finance/`, `Models/Attendance/`, `Models/Rotation/`, etc.
- [x] Controllers → `Controllers/Admin/`, `Controllers/Auth/`
- [x] Routes diperbarui ke namespace baru
- [x] Semua `use` statements diperbarui
- [x] Syntax check lolos (0 error)
- [ ] Views → (bisa diorganisir juga: `Views/admin/kehadiran/` → `Views/kehadiran/`)
- [ ] `KeuanganAnggotaController.php` → pindahkan ke `Controllers/Admin/`

---

## Cara Menambah File Baru

### Tambah Service baru untuk Keuangan:
```php
// File: app/Services/Finance/ServiceBaru.php
namespace App\Services\Finance;

class ServiceBaru {
    // logic
}
```

### Tambah Controller baru untuk Admin:
```php
// File: app/Controllers/Admin/ControllerBaru.php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ControllerBaru extends BaseController {
    // logic
}
```

### Register Route:
```php
// File: app/Config/Routes.php
$routes->get('admin/path-baru', 'Admin\ControllerBaru::method');
```

---

## Catatan Penting

1. **BaseController** tetap di root (`App\Controllers`) karena semua Controller extend dari sana
2. **LandingController**, **NotaPublicController**, **SetupController** tetap di root (bukan admin/auth)
3. **FeatureToggle**, **EventDispatcher**, **MigrationHelper** ada di `Core/` (shared infrastructure)
4. Semua file yang belum dipindahkan tetap berfungsi normal (backward compatible)
