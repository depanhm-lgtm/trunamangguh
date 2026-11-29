# Dokumentasi Logika Sistem — TRYNAMMGH (CI4)

## 1. Gambaran Arsitektur

```
Request → Filter (Auth, Role, CSRF) → Route → Controller → Service → Model → DB
                                              ↓
                                         Response/View
```

- **Controller:** Thin layer — validasi input, delegasi ke Service, return view/JSON
- **Service:** Business logic, transaksi database, koordinasi antar model
- **Model:** Pure data access (CodeIgniter Model/Query Builder)
- **View:** Presentasi (Bootstrap 5, AdminLTE-style layout)

---

## 2. Modul Anggota (Member Management)

### 2.1. Status Keanggotaan
| Status | Deskripsi | Impact |
|---|---|---|
| `active` | Anggota aktif, bisa ikut rotasi & kegiatan | Denda berlaku normal |
| `pending` | Menunggu konfirmasi, belum aktif penuh | Exempt dari rotasi baru |
| `non_active` | Tidak aktif (tidak hadir sementara) | Exempt dari semua rotasi |
| `archived` | Diarsipkan (tidak terlibat sama sekali) | Tidak muncul di daftar aktif |
| `resigned` | Mengundurkan diri | Saldo dikembalikan, pinjaman dilunasi |

### 2.2. Logika Jabatan & Exempt Rotasi
**File:** `app/Services/JabatanService.php`

Exempt berarti anggota tidak dimasukkan dalam jadwal rotasi:
- `jabatan = 'Kelian'` → Exempt (selamanya)
- `status_pending = 1` → Exempt (sampai diaktifkan)
- `status_aktif = 0` → Exempt
- `status_member = 'archived'` atau `'non_active'` → Exempt

### 2.3. Resign Anggota
**File:** `app/Services/AnggotaService.php`

Langkah-langkah resign (dalam transaksi atomik):
1. Update `anggota.status_member = 'resigned'`
2. Update `anggota.status_aktif = 0`
3. Hapus semua `rotasi` yang belum dilaksanakan (tanggal rotasi > hari ini)
4. Hapus semua `kehadiran_kegiatan` yang belum dilaksanakan
5. **Jika saldo anggota > 0:** Buat transaksi keuangan `pengeluaran` untuk refund saldo ke kas umum
6. **Jika ada pinjaman aktif:** Lunasi otomatis dari saldo anggota, sisanya refund

---

## 3. Modul Kehadiran & Denda

### 3.1. Jenis Denda
| Sumber | Kondisi Denda | Model |
|---|---|---|
| **Rotasi** | Tidak hadir / Tidak membawa barang saat jadwal rotasi | `kehadiran_rotasi` |
| **Kegiatan** | Tidak hadir saat kegiatan | `kehadiran_kegiatan` |
| **Denda Khusus** | Denda tambahan yang diinput manual | `kehadiran_kegiatan` |

### 3.2. Status Pembayaran Denda
| Status | Arti |
|---|---|
| `belum_bayar` | Denda belum dibayar sama sekali |
| `sebagian` | Sudah bayar sebagian (partial payment), masih ada sisa |
| `lunas` | Sudah lunas |

### 3.3. Alur Pembayaran Denda (FIFO)
**File:** `app/Services/DendaService.php`

1. Ambil semua denda `belum_bayar` dan `sebagian` per anggota, urutkan by tanggal (FIFO — First In First Out)
2. Distribusikan jumlah pembayaran dari yang paling lama ke yang paling baru
3. Untuk setiap denda:
   - Jika bayaran cukup lunasi → status `lunas`
   - Jika tidak cukup → status `sebagian`, catat `jumlah_dibayar` dan `sisa`
4. Catat transaksi keuangan `pemasukan` ke kas umum
5. Kurangi saldo anggota (auto-deduct)
6. Buat nota pembayaran
7. Kirim WhatsApp notification (jika konfigurasi aktif)

### 3.4. Partial Payment
**File:** `app/Database/Migrations/2025-05-31-000001_AddPartialPaymentColumnsAndIndexes.php`

Dukungan partial payment memungkinkan anggota membayar denda secara bertahap:
- Kolom `jumlah_dibayar` — total yang sudah dibayar untuk denda ini
- Kolom `sisa` — sisa yang belum dibayar
- Enum `status_pembayaran` diperluas: `belum_bayar`, `sebagian`, `lunas`

---

## 4. Modul Keuangan

### 4.1. Jenis Transaksi Kas Umum
| Jenis | Arah | Deskripsi |
|---|---|---|
| `pemasukan` | Masuk ke kas | Simpanan, denda yang dibayar, cicilan |
| `pengeluaran` | Keluar dari kas | Biaya operasional, refund resign |
| `pinjaman` | Keluar dari kas | Pinjaman yang diberikan ke anggota |
| `cicilan` | Masuk ke kas | Pembayaran cicilan pinjaman |

### 4.2. Perhitungan Saldo Kas
**File:** `app/Services/KeuanganService.php`

Saldo kas dihitung secara running balance:
```
saldo_baru = saldo_sebelum + jumlah_pemasukan - jumlah_pengeluaran
```

**Critical:** Saldo kas harus selalu positif. Sebelum mencatat pengeluaran/pinjaman:
1. Ambil saldo terakhir via `getSaldoKasTerakhir()`
2. Validasi `saldo >= jumlah yang akan dikeluarkan`
3. Jika tidak cukup, tolak transaksi

### 4.3. Pinjaman & Cicilan
**File:** `app/Services/KeuanganService.php`

#### Pemberian Pinjaman:
1. Validasi saldo kas cukup
2. Insert ke `transaksi_keuangan` (jenis: `pinjaman`)
3. Insert ke `pinjaman` (status: `aktif`)
4. Update saldo kas

#### Pembayaran Cicilan:
1. Validasi pinjaman aktif
2. Insert ke `transaksi_keuangan` (jenis: `cicilan`)
3. Update `pinjaman.sisa_pinjaman -= jumlah_cicilan`
4. Jika `sisa_pinjaman <= 0`, update `pinjaman.status = 'lunas'`
5. Update saldo kas

---

## 5. Modul Sistem Rotasi

### 5.1. Jenis Rotasi
| Jenis (kode) | Deskripsi | Penugasan |
|---|---|---|
| `mekemit` | Piket penjaga | Bertugas jaga |
| `nunas` | Tugas pergi | Keluar untuk urusan |
| `malang` | Uang saku | Membawa uang kas |
| `pesuan-ambu` | Bawa barang | Membawa perlengkapan |
| `dudonan-banten` | Pengaturan banten | Menyiapkan banten |
| `dudonan-mendak` | Pengaturan mendak | Menyiapkan mendak |

### 5.2. Alur Pembuatan Jadwal Rotasi
**File:** `app/Services/SistemRotasi.php`

1. Pilih jenis rotasi (dari `pengaturan_rotasi`)
2. Ambil daftar anggota yang aktif dan **tidak exempt**
3. Hitung kuota (jumlah anggota per jadwal)
4. Generate jadwal dengan sistem penunjuk (pointer) — round-robin
5. Insert ke `jadwal_rotasi`
6. Insert ke `rotasi` (anggota yang ditugaskan per jadwal)

### 5.3. Sistem Penunjuk (Pointer)
Pointer menunjuk posisi anggota terakhir yang ditugaskan. Saat membuat jadwal baru:
1. Baca `pengaturan_rotasi.pointer` (anggota_id)
2. Mulai dari anggota setelah pointer
3. Setelah penugasan selesai, update pointer ke anggota terakhir yang ditugaskan

### 5.4. Kehadiran Rotasi & Denda
**File:** `app/Services/SistemRotasi.php`

Saat absensi rotasi di-input:
1. `status_kehadiran` bisa: `Hadir`, `Tidak Hadir`, `Tidak Membawa`
2. Jika `Tidak Hadir` atau `Tidak Membawa`:
   - Hitung denda via `KalkulatorDenda`
   - Insert/update `kehadiran_rotasi.jumlah_denda`
   - Update `kehadiran_rotasi.status_pembayaran = 'belum_bayar'`
3. Denda otomatis terhitung di saldo kas sebagai pemasukan (saat dibayar)

---

## 6. Modul Kegiatan

### 6.1. Alur Input Kehadiran Kegiatan
**File:** `app/Services/AbsensiService.php`

1. Pilih kegiatan dari `kegiatan` (berdasarkan tanggal)
2. Tampilkan semua anggota aktif
3. Input status kehadiran per anggota: `Hadir` / `Tidak Hadir`
4. Jika `Tidak Hadir`:
   - Hitung denda = `kegiatan.denda_standar`
   - Insert `kehadiran_kegiatan` dengan `jumlah_denda`
5. Denda bisa dibayar via modul Ringkasan/Denda

### 6.2. Denda Standar vs Denda Khusus
- **Denda Standar:** Diambil dari `kegiatan.denda_standar`
- **Denda Khusus:** Bisa diinput manual saat input kehadiran

---

## 7. Modul Nota

### 7.1. Alur Pembuatan Nota
**File:** `app/Services/NotaService.php`

1. Setiap transaksi keuangan yang melibatkan uang fisik membuat nota
2. Kode nota auto-generate: `NOTA-{timestamp}-{random}`
3. Nomor struk auto-generate via `PembuatKode::generateStruk()`
4. Nota bisa diakses publik via `/nota/{kode_nota}` (tanpa login)

### 7.2. Integrasi WhatsApp
**File:** `app/Services/WhatsAppService.php`

1. Baca konfigurasi dari `pengaturan_sistem`:
   - `whatsapp_gateway_enabled`
   - `whatsapp_gateway_url`
   - `whatsapp_gateway_token`
2. Jika aktif, kirim notifikasi pembayaran ke nomor HP anggota
3. Format pesan: detail pembayaran + link nota publik

---

## 8. Modul Laporan

### 8.1. Ringkasan Keuangan
**File:** `app/Services/LaporanService.php`

Query menggunakan `SUM()` langsung di database (bukan `findAll()`):
```sql
SELECT SUM(jumlah_pemasukan) as total_income,
       SUM(jumlah_pengeluaran) as total_expense
FROM transaksi_keuangan
```

### 8.2. Rincian Denda per Anggota
Efisiensi query: **2 query total** (bukan N+1):
1. Query 1: Semua denda rotasi `belum_bayar` (JOIN ke rotasi & jadwal_rotasi)
2. Query 2: Semua denda kegiatan `belum_bayar` (JOIN ke kegiatan)
3. Aggregasi di PHP — map by `anggota_id`

### 8.3. Tingkat Kehadiran Bulan Ini
```
tingkat_kehadiran = (jumlah_hadir / (jumlah_kegiatan * jumlah_anggota)) * 100
```

---

## 9. Keamanan & Authorization

### 9.1. Role-Based Access Control
| Role | Akses |
|---|---|
| `superadmin` | Full access — termasuk manajemen user, setup database |
| `admin` | Semua modul kecuali manajemen user |
| `petugas` | Input kehadiran, input keuangan, baca laporan |

### 9.2. Filter Chain
```
Request → CSRF (global) → AuthFilter (cek login) → RoleFilter (cek role) → Controller
```

### 9.3. CSRF Protection
- CSRF token divalidasi untuk semua request POST
- API routes (`api/*`) di-exclude dari CSRF
- Token di-refresh setelah setiap request

---

## 10. Database Transactions (Atomicity)

### 10.1. Operasi yang WAJIB dalam Transaksi
1. **Pembayaran denda** (RingkasanController::prosesBayarDenda)
   - Update denda → Insert transaksi keuangan → Update saldo → Insert nota
2. **Resign anggota** (AnggotaService::prosesResign)
   - Update anggota → Hapus rotasi future → Hapus kehadiran future → Refund saldo
3. **Simpan pengaturan denda/kuota** (PengaturanService::simpanDenda)
   - Update pengaturan_sistem → Sinkronisasi jenis_rotasi → Update pengaturan_rotasi
4. **Simpan absen batch** (AbsensiService::simpanKegiatanBatch)
   - Insert kehadiran per anggota → Hitung denda → Insert denda ke keuangan_anggota

### 10.2. Transaction Pattern
```php
$db->transStart();
try {
    // ... business logic ...
    $db->transComplete();
} catch (\Exception $e) {
    $db->transRollback();
    throw $e;
}
```

---

## 11. Auto-Generate Kode

**File:** `app/Services/PembuatKode.php`

| Prefix | Untuk | Contoh |
|---|---|---|
| `TRX` | Transaksi keuangan | `TRX-20250601-001` |
| `NOTA` | Nota | `NOTA-20250601-001` |
| `KGT` | Kegiatan | `KGT-001` |
| `STRK` | Nomor struk | `STRK-20250601-001` |

---

## 12. Best Practices yang Diterapkan

1. **Thin Controllers** — Controller < 200 lines, delegasi ke Service
2. **Service Layer** — Semua business logic di Service
3. **Pure Models** — Model hanya data access, tidak ada logic bisnis
4. **Database Transactions** — Semua operasi multi-tabel dalam transaksi
5. **CSRF Protection** — Semua POST request
6. **HTTP Verbs** — GET untuk read, POST untuk write/delete
7. **Efficient Queries** — SUM/aggregate di DB, bukan findAll()
8. **DI Pattern** — Service di-inject via constructor, bukan `new` inline
9. **Null Safety** — Guard clause untuk null/empty
10. **Type Safety** — Type hints di Service (PHP 8.1+)
