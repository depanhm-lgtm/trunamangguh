# Strategi Update Sistem Tanpa Menghapus Data Lama

## Prinsip Utama: Backward Compatibility

> **"Setiap perubahan database harus backward-compatible dengan code yang sedang berjalan."**

Artinya: aplikasi lama tetap bisa baca/tulis database meskipun ada schema baru.

---

## 1. Arsitektur yang Mendukung Update Mudah

### 1.1 Service Layer (Sudah Diterapkan)
Karena business logic sudah dipisah ke Service, update fitur = update Service saja, Controller tetap stabil.

```
Before: Controller (500 baris) → Model (300 baris)
After:  Controller (50 baris) → Service (300 baris) → Model (50 baris)

Update fitur = ganti Service saja ✓
```

### 1.2 Modular Architecture (Baru Diterapkan)

Struktur direktori sekarang mendukung modul:

```
modules/
├── KeuanganAdvanced/          ← Modul baru, tidak mengganggu app/
│   ├── Config/Routes.php
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   └── Database/Migrations/
│
└── [Modul lain...]            ← Tambah modul tanpa sentuh app/
```

**Cara menambah modul baru:**
1. Buat folder di `modules/NamaModul/`
2. Tambah namespace di `app/Config/Autoload.php` (sudah auto dengan `Modules`)
3. Buat `Config/Routes.php` → CI4 auto-discover
4. Modul aktif tanpa mengganggu code lama

### 1.3 Feature Toggle (Baru Diterapkan)

**File:** `app/Services/FeatureToggle.php`

Aktifkan/mati fitur tanpa deploy ulang:

```php
// Di Controller atau Service:
if (FeatureToggle::isEnabled('fitur_baru_2026')) {
    // Jalankan logic baru
} else {
    // Jalankan logic lama
}
```

**Cara aktifkan via database:**
```sql
INSERT INTO pengaturan_sistem (kunci, nilai) VALUES ('feature_fitur_baru_2026', '1');
```

**Cara aktifkan via .env:**
```env
FEATURE_FITUR_BARU_2026=1
```

**Percentage Rollout** (gradual activation):
```php
// Aktif untuk 10% user secara acak
FeatureToggle::setPercentage('fitur_baru_2026', 10);

// Cek per user:
if (FeatureToggle::isEnabledForUser('fitur_baru_2026', $userId)) {
    // Tampilkan fitur untuk user ini
}
```

---

## 2. Strategi Migrasi Database: Expand-Contract Pattern

**File Helper:** `app/Services/MigrationHelper.php`

### 2.1 Masalah: Rename Kolom Langsung = BREAKING CHANGE

```sql
-- SEBELUM (DANGER - breaking change):
ALTER TABLE anggota RENAME COLUMN nama_lengkap TO nama;
-- Aplikasi lama masih cari 'nama_lengkap' → ERROR!
```

### 2.2 Solusi: 4-Phase Expand-Contract

**Phase 1: EXPAND** — Tambah kolom baru (nullable)
```php
// Di migration file:
$helper = new \App\Services\MigrationHelper();
$helper->expandAddColumn('anggota', 'nama', [
    'type'       => 'VARCHAR',
    'constraint' => 255,
    'null'       => true,  // ← nullable = backward compatible
    'after'      => 'nama_lengkap',
]);
```

**Phase 2: MIGRATE** — Copy data lama → baru
```php
$helper->migrateCopyData('anggota', 'nama_lengkap', 'nama');
// atau untuk data besar (1000+ rows):
$helper->migrateBatchUpdate('anggota', 'nama_lengkap', 'nama', 500);
```

**Phase 3: DUAL-WRITE** — Update aplikasi baca/tulis ke kedua kolom
```php
// Di Model (sementara):
public function insert(array $data): bool
{
    $data['nama'] = $data['nama_lengkap']; // write ke kedua kolom
    return parent::insert($data);
}
```

**Phase 4: CONTRACT** — Hapus kolom lama (setelah semua code sudah switch)
```php
// PASTIKAN sudah tidak ada code yang pakai 'nama_lengkap'
$helper->contractDropColumn('anggota', 'nama_lengkap', true);
```

### 2.3 Aturan Emas Migrasi

| No | Aturan | Alasan |
|---|---|---|
| 1 | **JANGAN** hapus kolom sebelum ada yang baru | Aplikasi lama masih butuh |
| 2 | **JANGAN** rename kolom langsung | Breaking change |
| 3 | **SELALU** tambah kolom baru sebagai nullable | Backward compatible |
| 4 | **JANGAN** set NOT NULL baru sebelum semua data dimigrasi | Insert gagal |
| 5 | **Backup tabel** sebelum migrasi berbahaya | Safety net |
| 6 | **Gunakan transaksi** untuk migrasi multi-tabel | Atomicity |

---

## 3. Strategi Tambah Tabel Baru (Safest)

Tambah tabel baru adalah perubahan **paling aman** karena tidak mengganggu tabel lama:

```sql
-- Buat tabel baru (tidak mengganggu existing)
CREATE TABLE transaksi_keuangan_v2 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- struktur baru, lebih optimal
);

-- Aplikasi lama: tetap pakai transaksi_keuangan
-- Aplikasi baru: pakai transaksi_keuangan_v2

-- Dual-write: tulis ke kedua tabel
-- Setelah stabil, rename dan drop tabel lama
```

### 3.1 Tabel Log/Audit (Event Sourcing Lite)

```sql
-- Tabel log untuk tracking perubahan (tidak pernah dihapus)
CREATE TABLE event_log (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    event_type VARCHAR(50),      -- 'anggota.created', 'denda.paid'
    entity_type VARCHAR(50),     -- 'anggota', 'transaksi'
    entity_id INT,
    old_data JSON,               -- data sebelum perubahan
    new_data JSON,               -- data sesudah perubahan
    user_id INT,
    created_at DATETIME
);
```

**Keuntungan:**
- Data history tidak pernah hilang
- Bisa rebuild state kapan saja
- Audit trail otomatis

---

## 4. Cara Menambah Fitur Baru (Step-by-Step)

### Step 1: Rancang dengan Feature Toggle (Matikan Dulu)
```php
// Di pengaturan_sistem:
INSERT INTO pengaturan_sistem (kunci, nilai) 
VALUES ('feature_laporan_tahunan', '0');
```

### Step 2: Kembangkan Modul/Service Baru
```
modules/
└── LaporanTahunan/
    ├── Config/Routes.php
    ├── Controllers/LaporanController.php
    ├── Services/LaporanTahunanService.php
    └── Views/laporan_tahunan.php
```

### Step 3: Tambah Database (Expand Pattern)
```php
// Migration: hanya TAMBAH, tidak HAPUS/RENAME
class AddLaporanTahunanTables extends Migration {
    public function up() {
        $this->forge->addField([...]);
        $this->forge->createTable('laporan_tahunan');
        // TIDAK mengubah tabel lama
    }
}
```

### Step 4: Test di Staging
- Aktifkan toggle: `feature_laporan_tahunan = 1`
- Test fitur baru
- Pastikan fitur lama tetap normal

### Step 5: Deploy ke Production (Toggle OFF)
```
1. Deploy code baru (toggle masih OFF)
2. Run migration (tabel baru dibuat, tabel lama tetap)
3. Verifikasi aplikasi lama tetap jalan
4. Aktifkan toggle: feature_laporan_tahunan = 1
5. Monitor error log
```

### Step 6: Rollback Jika Bermasalah
```sql
-- Matikan toggle (instant, tanpa deploy ulang)
UPDATE pengaturan_sistem SET nilai = '0' 
WHERE kunci = 'feature_laporan_tahunan';
```

### Step 7: Hapus Code Lama (Setelah Stabil)
```
- Setelah 1-2 minggu stabil
- Hapus code lama yang sudah tidak dipakai
- Contract (hapus kolom/tabel yang deprecated)
```

---

## 5. Checklist Sebelum Update Production

- [ ] Backup database (mysqldump)
- [ ] Semua migrasi backward-compatible
- [ ] Feature toggle sudah siap (default: OFF)
- [ ] Rollback plan sudah siap
- [ ] Test di staging dengan data produksi (clone)
- [ ] Monitor error log aktif
- [ ] Team standby (siap rollback)

---

## 6. Rollback Strategy

### 6.1 Rollback Code (Fast)
```bash
# Git revert commit terakhir
git revert HEAD
# Deploy ulang
```

### 6.2 Rollback Database (Careful)
```php
// Jika pakai MigrationHelper:
$helper = new MigrationHelper();
$helper->restoreFromBackup('anggota', 'anggota_backup_20250601_120000');
```

### 6.3 Rollback Feature (Instant)
```sql
UPDATE pengaturan_sistem SET nilai = '0' 
WHERE kunci = 'feature_nama_fitur';
```

---

## 7. Contoh Kasus: Update Agresif

### Skenario: Refactor Tabel `transaksi_keuangan`

**Problem:** Tabel sudah 50.000+ rows, butuh restructure untuk performance.

**Solusi dengan Expand-Contract:**

```php
// FASE 1: Buat tabel baru (expand)
$this->forge->createTable('transaksi_keuangan_v2');

// FASE 2: Dual-write (aplikasi tulis ke kedua tabel)
// Di KeuanganService::catatPemasukan:
$modelV1->insert($data);  // tabel lama
$modelV2->insert($data);  // tabel baru

// FASE 3: Backfill data lama ke tabel baru (background)
$helper->migrateBatchUpdate('transaksi_keuangan', '...', '...', 500);

// FASE 4: Switch read ke tabel baru
// (ganti KeuanganService untuk baca dari v2)

// FASE 5: Stop dual-write, hanya tulis ke v2

// FASE 6: Rename dan hapus tabel lama (contract)
$this->forge->renameTable('transaksi_keuangan_v2', 'transaksi_keuangan');
```

**Keuntungan:**
- Tidak ada downtime
- Data tidak hilang
- Bisa rollback kapan saja

---

## 8. Tool yang Sudah Tersedia di Proyek Ini

| Tool | File | Fungsi |
|---|---|---|
| **Feature Toggle** | `app/Services/FeatureToggle.php` | Aktifkan fitur tanpa deploy |
| **Migration Helper** | `app/Services/MigrationHelper.php` | Expand-Contract pattern |
| **Modular Autoload** | `app/Config/Autoload.php` | Namespace `Modules\` |
| **Auto-Discovery** | `app/Config/Modules.php` | Auto-discover routes/migrations dari modul |
| **Database Transaction** | CI4 Native | `transStart()`, `transComplete()` |

---

## 9. Kesimpulan

Dengan arsitektur ini, sistem bisa:
- **Tambah fitur** → Buat modul baru, aktifkan via toggle
- **Update database** → Expand-Contract pattern, data lama aman
- **Rollback instan** → Matikan toggle atau restore backup
- **Scale tim** → Developer bisa kerja di modul masing-masing tanpa conflict
- **Zero downtime** → Database selalu backward-compatible

> **"Jangan pernah hapus sebelum menambah. Jangan pernah rename langsung. Selalu ada jalan mundur."**
