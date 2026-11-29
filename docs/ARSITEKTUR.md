# Arsitektur Sistem — TRYNAMMGH (CodeIgniter 4)

## 1. Struktur Direktori

```
app/
├── Config/               # Konfigurasi aplikasi
│   ├── App.php          # Base URL, timezone, locale
│   ├── Routes.php       # Definisi routing
│   ├── Filters.php      # Konfigurasi filter (CSRF, Auth, Role)
│   └── Database.php     # Konfigurasi database
├── Controllers/          # Thin controllers (hanya validasi & delegasi)
│   ├── BaseController.php
│   ├── BerandaController.php
│   ├── AnggotaController.php
│   ├── KegiatanController.php
│   ├── KehadiranController.php
│   ├── KeuanganController.php
│   ├── KeuanganAnggotaController.php
│   ├── RingkasanController.php
│   ├── SistemRotasiController.php
│   ├── PengaturanController.php
│   └── PenggunaController.php
├── Models/               # Pure data access layer
│   ├── AnggotaModel.php
│   ├── KegiatanModel.php
│   ├── KehadiranKegiatanModel.php
│   ├── KehadiranRotasiModel.php
│   ├── TransaksiKeuanganModel.php
│   ├── PinjamanModel.php
│   ├── JadwalRotasiModel.php
│   ├── RotasiModel.php
│   └── ...
├── Services/             # Business logic layer
│   ├── AnggotaService.php
│   ├── KeuanganService.php
│   ├── KeuanganAnggotaService.php
│   ├── DendaService.php
│   ├── LaporanService.php
│   ├── AbsensiService.php
│   ├── SistemRotasi.php
│   ├── PengaturanService.php
│   ├── KalkulatorDenda.php
│   ├── JabatanService.php
│   ├── NotaService.php
│   ├── RiwayatService.php
│   ├── SaldoService.php
│   ├── ExportService.php
│   ├── WhatsAppService.php
│   └── PembuatKode.php
├── Filters/              # Middleware
│   ├── AuthFilter.php    # Cek login
│   └── RoleFilter.php    # Cek role (superadmin/admin/petugas)
├── Language/             # Internationalization (i18n)
│   ├── en/               # English (default fallback)
│   └── id/               # Bahasa Indonesia
│       ├── General.php
│       ├── Auth.php
│       └── Validation.php
├── Views/                # Presentation layer
│   ├── errors/           # Error pages (403, 404, 500)
│   └── admin/            # Admin views
│       ├── layouts/      # Layout template
│       ├── anggota/
│       ├── kegiatan/
│       ├── kehadiran/
│       ├── keuangan/
│       ├── ringkasan/
│       ├── rotasi/
│       ├── pengaturan/
│       └── pengguna/
└── Database/
    └── Migrations/       # Database migrations
```

---

## 2. Layer Architecture

### 2.1 Controller Layer (Thin)
**Responsibility:**
- Menerima request HTTP
- Validasi input (form validation)
- Panggil Service
- Return view atau JSON response

**Anti-pattern yang dihindari:**
- Tidak ada business logic
- Tidak ada query database langsung
- Tidak ada transaksi database

**Contoh Controller Method (max ~30 baris):**
```php
public function simpanPemasukan()
{
    if (!$this->validate($this->rulesPemasukan)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $result = $this->keuanganService->catatPemasukan([
        'kategori' => $this->request->getPost('category'),
        'jumlah' => (float) $this->request->getPost('amount'),
        'deskripsi' => $this->request->getPost('description'),
        'dibuat_oleh' => $this->getCurrentUserId(),
    ]);

    return redirect()->to('admin/finance')->with('success', 'Pemasukan berhasil dicatat');
}
```

### 2.2 Service Layer (Thick)
**Responsibility:**
- Business logic utama
- Koordinasi antar model
- Database transactions
- Perhitungan, validasi bisnis
- Integrasi eksternal (WhatsApp, Export)

**Pattern yang digunakan:**
- Constructor injection untuk models
- Atomic transactions untuk multi-table operations
- Return value objects/array (bukan langsung echo/print)

**Contoh Service Method:**
```php
public function catatPemasukan(array $data): array
{
    $this->db->transStart();
    try {
        $saldoTerakhir = $this->getSaldoKasTerakhir();
        $saldoBaru = $saldoTerakhir + $data['jumlah'];
        
        $trxId = $this->transaksiModel->insert([
            'kode_transaksi' => PembuatKode::generate('TRX', ...),
            'jumlah_pemasukan' => $data['jumlah'],
            'sisa_saldo' => $saldoBaru,
            'dibuat_oleh' => $data['dibuat_oleh'],
        ]);
        
        $this->db->transComplete();
        return ['success' => true, 'trx_id' => $trxId, 'saldo_baru' => $saldoBaru];
    } catch (\Exception $e) {
        $this->db->transRollback();
        throw $e;
    }
}
```

### 2.3 Model Layer (Pure Data Access)
**Responsibility:**
- CRUD operation ke database
- Query builder
- Relationships (jika menggunakan CodeIgniter Model features)

**Anti-pattern yang dihindari:**
- Tidak ada business logic
- Tidak ada transaksi database
- Tidak ada perhitungan

**Contoh Model:**
```php
class TransaksiKeuanganModel extends Model
{
    protected $table = 'transaksi_keuangan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_transaksi', 'tanggal_transaksi', 'deskripsi',
        'jumlah_pemasukan', 'jumlah_pengeluaran', 'sisa_saldo',
        'jenis_transaksi', 'status_bayar', 'dibuat_oleh'
    ];
}
```

### 2.4 View Layer (Presentation)
**Responsibility:**
- Render HTML
- Display data dari controller
- Form dengan CSRF token
- Tidak ada logic bisnis (hanya conditional display)

**Pattern yang digunakan:**
- Layout system (extends layout template)
- Sections (title, content)
- Helper functions (base_url, site_url, csrf_field)

---

## 3. Data Flow

### 3.1 Create Operation
```
Browser → POST /admin/members/store
    ↓
Route → AnggotaController::simpan()
    ↓
Validasi input (CI4 Validation)
    ↓
AnggotaService::tambahAnggota($data)
    ↓
AnggotaModel::insert($data)
    ↓
Database
    ↓
Redirect dengan flash message
```

### 3.2 Read Operation
```
Browser → GET /admin/members
    ↓
Route → AnggotaController::daftar()
    ↓
AnggotaModel::findAll() atau AnggotaService::getDaftar()
    ↓
Database
    ↓
Render view dengan data
```

### 3.3 Complex Operation (Multi-table)
```
Browser → POST /admin/summary/pay-fine
    ↓
Route → RingkasanController::prosesBayarDenda()
    ↓
Validasi input
    ↓
DendaService::bayarDenda($data)
    ↓
[START TRANSACTION]
    ├── KehadiranRotasiModel::update (status denda)
    ├── KehadiranKegiatanModel::update (status denda)
    ├── TransaksiKeuanganModel::insert (catat pemasukan)
    ├── SaldoService::update (update saldo)
    └── NotaService::generate (buat nota)
[COMMIT]
    ↓
WhatsAppService::send (notifikasi, opsional)
    ↓
JSON Response / Redirect
```

---

## 4. Security Architecture

### 4.1 Request Flow dengan Security
```
HTTP Request
    ↓
CSRF Filter (global)
    ├── except: api/*
    └── Validate token for POST requests
    ↓
AuthFilter (route-level)
    ├── Check session isLoggedIn
    └── If not → redirect /login
    ↓
RoleFilter (route-level)
    ├── Check role in allowed list
    └── If not → return 403 Forbidden
    ↓
Controller
    ↓
Service
    ↓
Model → Database
```

### 4.2 CSRF Protection
- Token di-generate per session
- Form POST wajib include `csrf_field()`
- Token di-refresh setelah setiap request POST
- API routes di-exclude dari CSRF

### 4.3 Role-Based Access Control
| Route Group | Required Role |
|---|---|
| `/admin` | admin, superadmin |
| `/admin/admins/*` | superadmin |
| `/admin/settings/*` | superadmin, admin |
| `/admin/finance/*` | admin, superadmin, petugas (read-only for petugas) |

### 4.4 Input Validation
- Server-side validation di Controller
- HTML escaping di View (`esc()`)
- SQL injection prevention via Query Builder/Parameter Binding
- XSS prevention via CI4's Security class

---

## 5. Database Design Principles

### 5.1 Naming Convention
| Layer | Convention | Contoh |
|---|---|---|
| Tabel | snake_case, plural | `transaksi_keuangan`, `kehadiran_rotasi` |
| Kolom | snake_case | `jumlah_pemasukan`, `status_pembayaran` |
| Model | PascalCase, singular + Model | `TransaksiKeuanganModel` |
| Service | PascalCase + Service | `KeuanganService` |
| Controller | PascalCase + Controller | `KeuanganController` |

### 5.2 Indexing Strategy
- Primary key auto-increment pada semua tabel
- Foreign key dengan index untuk performa JOIN
- Composite index pada query frequent (anggota_id + status_pembayaran)
- Index pada kolom date untuk filter rentang waktu

### 5.3 Soft Delete vs Hard Delete
- **Soft delete** untuk data transaksi (keuangan, kehadiran)
- **Hard delete** untuk master data yang memang bisa dihapus (jenis kegiatan, kategori)
- **Cascade delete** dengan transaksi atomik untuk kompleks operation

---

## 6. Performance Optimization

### 6.1 Query Optimization
- Gunakan `SUM()` / `COUNT()` di DB, bukan `findAll()` lalu loop di PHP
- Select hanya kolom yang dibutuhkan (bukan `SELECT *`)
- Batch insert untuk data banyak (absensi batch)
- Gunakan index untuk kolom yang sering di-filter

### 6.2 N+1 Query Prevention
**Before (N+1):**
```php
foreach ($anggota as $m) {
    $denda = $dendaModel->where('anggota_id', $m['id'])->findAll(); // N queries
}
```

**After (2 queries):**
```php
$dendaMap = $laporanService->rincianDendaBelumBayarPerAnggota(); // 2 queries total
foreach ($anggota as $m) {
    $denda = $dendaMap[$m['id']] ?? [];
}
```

### 6.3 Caching
- Page cache via CI4 `pagecache` filter
- Data cache untuk pengaturan sistem (rarely changed)
- Query result cache untuk laporan yang jarang berubah

---

## 7. Error Handling

### 7.1 Controller Level
```php
try {
    $result = $this->service->doSomething($data);
} catch (\Exception $e) {
    log_message('error', $e->getMessage());
    return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
}
```

### 7.2 Service Level
```php
try {
    $this->db->transStart();
    // ... business logic ...
    $this->db->transComplete();
} catch (\Exception $e) {
    $this->db->transRollback();
    throw $e; // Re-throw ke controller
}
```

### 7.3 Error Pages
- `403 Forbidden` — Akses ditolak (view: `errors/html/error_403.php`)
- `404 Not Found` — Halaman tidak ditemukan
- `500 Server Error` — Internal server error

---

## 8. Testing Strategy

### 8.1 Unit Test (Service Layer)
```php
class KeuanganServiceTest extends \CodeIgniter\Test\CIUnitTestCase
{
    public function testCatatPemasukanMenambahSaldo()
    {
        $service = new KeuanganService();
        $saldoAwal = $service->getSaldoKasTerakhir();
        
        $service->catatPemasukan([
            'jumlah' => 100000,
            'deskripsi' => 'Test',
            'dibuat_oleh' => 1,
        ]);
        
        $saldoAkhir = $service->getSaldoKasTerakhir();
        $this->assertEquals($saldoAwal + 100000, $saldoAkhir);
    }
}
```

### 8.2 Integration Test (Controller)
```php
class KeuanganControllerTest extends \CodeIgniter\Test\FeatureTestCase
{
    public function testFormPemasukanButuhLogin()
    {
        $result = $this->get('admin/finance/create-income');
        $result->assertRedirect('/login');
    }
}
```

---

## 9. Deployment Checklist

- [ ] `ENVIRONMENT = 'production'` di `.env`
- [ ] `CI_DEBUG = false` di `.env`
- [ ] `baseURL` di `app/Config/App.php` sesuai domain
- [ ] Database migration sudah di-run
- [ ] Folder `writable/` writable oleh web server
- [ ] Folder `public/` sebagai document root
- [ ] CSRF token validation aktif
- [ ] Debug toolbar dimatikan
- [ ] Error logging aktif
- [ ] Backup database scheduled
