# Pattern Migrasi Database — Zero Downtime

## Pattern 1: Add-Only Migration (Paling Aman)

**Kapan digunakan:** Menambah kolom, tabel, atau index.

```php
<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNewColumnToAnggota extends Migration
{
    public function up()
    {
        // SELALU nullable dulu → backward compatible
        $this->forge->addColumn('anggota', [
            'alamat_lengkap' => [
                'type'       => 'TEXT',
                'null'       => true,   // ← nullable = aman
                'after'      => 'nomor_telepon',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('anggota', 'alamat_lengkap');
    }
}
```

---

## Pattern 2: Expand-Contract (Rename/Split/Merge)

### Contoh: Rename Kolom `nama_lengkap` → `nama`

**Migration 1: Expand (Deploy Pertama)**
```php
<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use App\Services\MigrationHelper;

class ExpandAddNamaColumn extends Migration
{
    public function up()
    {
        $helper = new MigrationHelper();
        
        // 1. TAMBAH kolom baru (nullable)
        $helper->expandAddColumn('anggota', 'nama', [
            'type'       => 'VARCHAR',
            'constraint' => 255,
            'null'       => true,
        ]);
        
        // 2. COPY data lama → baru
        $helper->migrateCopyData('anggota', 'nama_lengkap', 'nama');
    }

    public function down()
    {
        $this->forge->dropColumn('anggota', 'nama');
    }
}
```

**Code Update: Dual-Write (Deploy Kedua)**
```php
// Di AnggotaModel (sementara, sampai semua switch):
public function insert(array $data): bool
{
    // Tulis ke kedua kolom
    $data['nama'] = $data['nama'] ?? $data['nama_lengkap'] ?? null;
    $data['nama_lengkap'] = $data['nama_lengkap'] ?? $data['nama'] ?? null;
    return parent::insert($data);
}
```

**Migration 2: Contract (Deploy Ketiga — Setelah Stabil)**
```php
<?php namespace App\Database\Migrations;

use App\Services\MigrationHelper;
use CodeIgniter\Database\Migration;

class ContractDropNamaLengkap extends Migration
{
    public function up()
    {
        $helper = new MigrationHelper();
        
        // PASTIKAN tidak ada code yang pakai nama_lengkap!
        $helper->contractDropColumn('anggota', 'nama_lengkap', true);
        
        // Sekarang bisa set NOT NULL
        $this->forge->modifyColumn('anggota', [
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
        ]);
    }
}
```

---

## Pattern 3: Tambah Tabel Baru (Safest)

```php
<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksiV2 extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_transaksi' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'unique'     => true,
            ],
            'jumlah' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('transaksi_keuangan_v2');
    }

    public function down()
    {
        $this->forge->dropTable('transaksi_keuangan_v2');
    }
}
```

---

## Pattern 4: Index Tanpa Locking (MySQL/MariaDB)

```php
<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use App\Services\MigrationHelper;

class AddIndexOnline extends Migration
{
    public function up()
    {
        $helper = new MigrationHelper();
        $helper->addIndexOnline('transaksi_keuangan', 'idx_tanggal_jenis', ['tanggal_transaksi', 'jenis_transaksi']);
    }

    public function down()
    {
        $this->forge->dropKey('transaksi_keuangan', 'idx_tanggal_jenis');
    }
}
```

---

## Pattern 5: Data Migration (Batch untuk Data Besar)

```php
<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use App\Services\MigrationHelper;

class MigrateDendaToNewFormat extends Migration
{
    public function up()
    {
        $helper = new MigrationHelper();
        
        // Batch update untuk tabel besar (anti memory exhausted)
        $helper->migrateBatchUpdate(
            'kehadiran_rotasi',
            'jumlah_denda',      // old column (source)
            'jumlah_denda_v2',   // new column (destination)
            500                  // batch size
        );
        
        // Verifikasi
        if (!$helper->isMigrationComplete('kehadiran_rotasi', 'jumlah_denda_v2')) {
            throw new \RuntimeException('Migration tidak lengkap!');
        }
    }
}
```

---

## Pattern 6: Backup Sebelum Migrasi Berbahaya

```php
<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use App\Services\MigrationHelper;

class RestructureAnggotaTable extends Migration
{
    public function up()
    {
        $helper = new MigrationHelper();
        
        // 1. Backup dulu!
        $backupName = $helper->backupTable('anggota');
        log_message('info', "Backup tabel anggota: {$backupName}");
        
        // 2. Lakukan migrasi
        // ...
    }

    public function down()
    {
        // Restore dari backup jika rollback
        // (manual via SQL atau helper)
    }
}
```

---

## Checklist Pattern

| Pattern | Kapan | Aman? | Downtime? |
|---|---|---|---|
| Add-Only | Tambah kolom/tabel/index | ✅ Sangat aman | ❌ Tidak ada |
| Expand-Contract | Rename/split/merge | ✅ Aman (4 phase) | ❌ Tidak ada |
| New Table | Restructure besar | ✅ Paling aman | ❌ Tidak ada |
| Online Index | Tambah index besar | ✅ Aman (InnoDB) | ❌ Minimal |
| Batch Update | Data 10rb+ rows | ✅ Aman | ⚠️ Monitor |
| Backup First | Operasi berbahaya | ✅ Safety net | ❌ Tidak ada |

---

## Anti-Pattern (JANGAN Dilakukan)

```php
// ❌ RENAME kolom langsung
$this->forge->renameColumn('anggota', 'nama_lengkap', 'nama');

// ❌ DROP kolom sebelum ada pengganti
$this->forge->dropColumn('anggota', 'saldo');

// ❌ SET NOT NULL tanpa default value
$this->forge->modifyColumn('anggota', [
    'email' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false]
]);

// ❌ Update data besar tanpa batch
$this->db->query("UPDATE anggota SET saldo = saldo + 100"); // 100rb rows?

// ❌ Hapus tabel sebelum backup
$this->forge->dropTable('transaksi_keuangan');
```
