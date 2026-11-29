# Panduan Update Sistem: ZERO TOUCH pada Sistem Lama

> **Prinsip Utama:** Tidak satu baris pun dari sistem lama (Kehadiran, Rotasi, Denda, Keuangan, Anggota, Database) boleh diubah. Semua update dilakukan dengan cara "tumpuk di atas" (overlay), bukan "ganti dari bawah".

---

## 1. Peraturan Besi (HARUS Dipatuhi)

| No | Peraturan | Konsekuensi Jika Dilanggar |
|---|---|---|
| 1 | **JANGAN** ubah file di `app/Controllers/` (kecuali BaseController) | Route lama error, fitur lama mati |
| 2 | **JANGAN** ubah file di `app/Services/` yang sudah ada | Logic bisnis lama rusak, denda/keuangan salah hitung |
| 3 | **JANGAN** ubah file di `app/Models/` yang sudah ada | Query lama error, data tidak tersimpan |
| 4 | **JANGAN** hapus/rename tabel atau kolom di database | Aplikasi lama crash, data hilang |
| 5 | **JANGAN** ubah type kolom yang sudah ada | Data existing corrupt |
| 6 | **JANGAN** ubah route yang sudah ada | Link lama broken |
| 7 | **JANGAN** set kolom baru menjadi `NOT NULL` tanpa default | Insert lama gagal |
| 8 | **JANGAN** hapus file view yang sudah ada | Halaman lama error |

---

## 2. Cara Menambah Fitur Baru (100% Aman)

### Opsi A: Tambah Modul Baru (Paling Aman)

Semua fitur baru di `modules/` — tidak sentuh `app/` sama sekali.

```
modules/
├── FiturBaru2026/              ← Folder baru
│   ├── Config/
│   │   └── Routes.php          ← Route baru, tidak overlap dengan lama
│   ├── Controllers/
│   ├── Services/
│   ├── Models/
│   ├── Views/
│   └── Database/Migrations/
```

**Contoh: Tambah fitur "Export PDF Laporan Tahunan"**

1. **Buat modul:**
   ```bash
   mkdir -p modules/ExportTahunan/Config
   mkdir -p modules/ExportTahunan/Controllers
   mkdir -p modules/ExportTahunan/Services
   mkdir -p modules/ExportTahunan/Views
   ```

2. **Buat Route (baru, tidak overlap):**
   ```php
   // modules/ExportTahunan/Config/Routes.php
   $routes->get('admin/export/tahunan', 'Modules\ExportTahunan\Controllers\ExportController::index');
   ```

3. **Buat Controller (extends BaseController):**
   ```php
   // modules/ExportTahunan/Controllers/ExportController.php
   namespace Modules\ExportTahunan\Controllers;
   use App\Controllers\BaseController;
   
   class ExportController extends BaseController {
       public function index() {
           // Panggil Service yang sudah ada (read-only)
           $laporanService = new \App\Services\LaporanService();
           $data = $laporanService->ringkasanKeuangan();
           
           // Render PDF atau view baru
           return view('Modules\ExportTahunan\Views\export', $data);
       }
   }
   ```

4. **Tambah menu (dengan Feature Toggle):**
   ```php
   // Di layout.php — tambah ini saja:
   <?php if (\App\Services\FeatureToggle::isEnabled('export_tahunan')): ?>
   <a href="<?= base_url('admin/export/tahunan') ?>">Export Tahunan</a>
   <?php endif; ?>
   ```

**Hasil:** Sistem lama 100% tidak tersentuh.

---

### Opsi B: Tambah Kolom Baru (Tanpa Ganggu)

**Aturan:**
- Kolom baru = `NULL` (nullable)
- Kolom baru = di akhir tabel (`AFTER kolom_terakhir`)
- Tidak ada `NOT NULL` tanpa `DEFAULT`

**Contoh: Tambah kolom `catatan_khusus` ke tabel `anggota`**

```php
<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCatatanKhususToAnggota extends Migration
{
    public function up()
    {
        // ✅ BENAR: Tambah kolom, nullable, tidak ubah yang ada
        $this->forge->addColumn('anggota', [
            'catatan_khusus' => [
                'type'       => 'TEXT',
                'null'       => true,        // ← nullable = aman
                'after'      => 'status_member',
            ],
        ]);
    }

    public function down()
    {
        // Hapus kolom baru jika rollback
        $this->forge->dropColumn('anggota', 'catatan_khusus');
    }
}
```

**❌ SALAH:**
```php
// JANGAN lakukan ini:
$this->forge->modifyColumn('anggota', [
    'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 100]  // ← ubah existing!
]);
```

---

### Opsi C: Tambah Tabel Baru (Paling Aman)

Tabel baru tidak pernah mengganggu tabel lama.

**Contoh: Buat tabel `notifikasi` untuk fitur reminder**

```php
<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotifikasiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'anggota_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'pesan' => ['type' => 'TEXT'],
            'dibaca' => ['type' => 'TINYINT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('notifikasi');
        // ↑ Tabel baru, tabel lama tidak tersentuh
    }

    public function down()
    {
        $this->forge->dropTable('notifikasi');
    }
}
```

---

### Opsi D: Feature Toggle (Aktifkan/Matikan Tanpa Deploy)

Semua fitur baru **WAJIB** pakai Feature Toggle, default = **MATI**.

```php
// Di Controller/Service baru:
public function fiturBaru()
{
    // Safety check: jika toggle mati, jangan jalankan
    if (!\App\Services\FeatureToggle::isEnabled('fitur_baru_2026')) {
        throw new \Exception('Fitur belum diaktifkan');
    }
    
    // Jalankan fitur baru...
}
```

**Aktifkan via admin panel (tanpa deploy):**
```sql
INSERT INTO pengaturan_sistem (kunci, nilai, tipe) 
VALUES ('feature_fitur_baru_2026', '1', 'boolean')
ON DUPLICATE KEY UPDATE nilai = '1';
```

**Matikan jika bermasalah (instant):**
```sql
UPDATE pengaturan_sistem SET nilai = '0' WHERE kunci = 'feature_fitur_baru_2026';
```

---

## 3. Checklist Sebelum Update

Sebelum deploy apapun, jawab pertanyaan ini:

- [ ] Apakah ada file di `app/Controllers/` yang saya ubah? → **HARUS TIDAK**
- [ ] Apakah ada file di `app/Services/` yang saya ubah? → **HARUS TIDAK**
- [ ] Apakah ada file di `app/Models/` yang saya ubah? → **HARUS TIDAK**
- [ ] Apakah ada tabel yang saya hapus/rename? → **HARUS TIDAK**
- [ ] Apakah ada kolom yang saya hapus/rename/ubah type? → **HARUS TIDAK**
- [ ] Apakah ada kolom baru yang `NOT NULL` tanpa `DEFAULT`? → **HARUS TIDAK**
- [ ] Apakah route baru overlap dengan route lama? → **HARUS TIDAK**
- [ ] Apakah fitur baru punya toggle (default OFF)? → **HARUS YA**
- [ ] Apakah backup database sudah dibuat? → **HARUS YA**

---

## 4. Alur Update yang Aman

```
┌─────────────────┐
│ 1. Backup DB    │
│    (mysqldump)  │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ 2. Deploy Code  │
│    (git pull)   │
│    Toggle: OFF  │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ 3. Run Migration│
│    (tabel/kolom │
│     BARU saja)  │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ 4. Test Fitur   │
│    (staging)    │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ 5. Aktifkan     │
│    Toggle: ON   │
│    (via DB)     │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ 6. Monitor      │
│    (error log)   │
└────────┬────────┘
         │
         ▼
┌─────────────────┐     ┌─────────────────┐
│ 7a. Jika OK     │     │ 7b. Jika Error │
│    Biarkan ON   │     │    Toggle OFF   │
│                 │     │    (instant)    │
└─────────────────┘     └─────────────────┘
```

---

## 5. Contoh: Update Skenario Nyata

### Skenario: "Tambah Fitur Reminder WhatsApp Otomatis"

**Yang Boleh Dilakukan:**
1. ✅ Buat modul baru: `modules/ReminderWhatsapp/`
2. ✅ Buat tabel baru: `reminder_jadwal`
3. ✅ Buat migration baru (hanya tabel baru)
4. ✅ Buat route baru: `/admin/reminder-whatsapp`
5. ✅ Tambah Feature Toggle: `feature_reminder_whatsapp` (default OFF)
6. ✅ Tambah menu di layout.php (dengan pengecekan toggle)

**Yang TIDAK BOLEH Dilakukan:**
1. ❌ Ubah `KehadiranController.php`
2. ❌ Ubah `SistemRotasi.php`
3. ❌ Ubah `AnggotaModel.php`
4. ❌ Hapus kolom di tabel `anggota`
5. ❌ Rename tabel `kehadiran_kegiatan`
6. ❌ Ubah route `/admin/attendance`
7. ❌ Set `NOT NULL` pada kolom baru tanpa default

---

## 6. Jika Terjadi Kesalahan

### 6.1 Fitur Baru Bermasalah
```sql
-- Matikan toggle (instant, 1 detik, tanpa deploy ulang)
UPDATE pengaturan_sistem SET nilai = '0' 
WHERE kunci = 'feature_nama_fitur';
```

### 6.2 Migration Bermasalah
```bash
# Rollback migration terakhir
php spark migrate:rollback

# Atau restore dari backup
mysql -u root -p dbname < backup_2025.sql
```

### 6.3 Modul Bermasalah
```bash
# Hapus modul (folder saja, tidak sentuh app/)
rm -rf modules/NamaModul
# Selesai. Sistem lama tetap jalan.
```

---

## 7. Ringkasan File yang BOLEH dan TIDAK BOLEH Diubah

### TIDAK BOLEH DIUBAH (Sistem Lama)
```
app/Controllers/AuthController.php
app/Controllers/AnggotaController.php
app/Controllers/KegiatanController.php
app/Controllers/KehadiranController.php
app/Controllers/KeuanganController.php
app/Controllers/KeuanganAnggotaController.php
app/Controllers/RingkasanController.php
app/Controllers/SistemRotasiController.php
app/Controllers/PengaturanController.php
app/Controllers/PenggunaController.php
app/Controllers/BerandaController.php

app/Services/KeuanganService.php
app/Services/DendaService.php
app/Services/LaporanService.php
app/Services/SistemRotasi.php
app/Services/AbsensiService.php
app/Services/KeuanganAnggotaService.php
app/Services/KalkulatorDenda.php
app/Services/JabatanService.php
app/Services/PengaturanService.php
app/Services/AnggotaService.php

app/Models/AnggotaModel.php
app/Models/KegiatanModel.php
app/Models/KehadiranKegiatanModel.php
app/Models/KehadiranRotasiModel.php
app/Models/TransaksiKeuanganModel.php
app/Models/PinjamanModel.php
app/Models/JadwalRotasiModel.php
app/Models/RotasiModel.php

app/Config/Routes.php         ← JANGAN ubah route existing
app/Views/admin/kehadiran/    ← JANGAN ubah view lama
app/Views/admin/keuangan/     ← JANGAN ubah view lama
app/Views/admin/anggota/      ← JANGAN ubah view lama
app/Views/admin/rotasi/       ← JANGAN ubah view lama
```

### BOLEH DIUBAH / TAMBAH (Sistem Baru)
```
modules/                          ← Tambah folder modul baru
app/Services/FeatureToggle.php    ← Sudah ada, boleh dipakai
app/Services/MigrationHelper.php  ← Sudah ada, boleh dipakai
app/Database/Migrations/          ← Tambah migration BARU saja
app/Config/Autoload.php           ← Sudah disetup untuk modul
app/Config/Modules.php            ← Sudah disetup untuk auto-discover
```

---

## 8. Kesimpulan

| Aspek | Cara Update yang Aman |
|---|---|
| **Controller** | Tambah di `modules/`, jangan ubah `app/Controllers/` |
| **Service** | Tambah di `modules/` atau file baru di `app/Services/`, jangan ubah yang ada |
| **Model** | Tambah di `modules/` atau file baru, jangan ubah `allowedFields` yang ada |
| **Database** | Hanya TAMBAH tabel/kolom (nullable), jangan HAPUS/RENAME/UBAH TYPE |
| **Route** | Tambah baru di `modules/Config/Routes.php`, jangan ubah `app/Config/Routes.php` |
| **View** | Tambah baru di `modules/Views/`, jangan ubah `app/Views/admin/` |
| **Toggle** | Semua fitur baru pakai FeatureToggle (default OFF) |
| **Rollback** | Toggle OFF = instant rollback tanpa deploy ulang |

> **"Kalau ragu, jangan diubah. Tambah saja yang baru."**
