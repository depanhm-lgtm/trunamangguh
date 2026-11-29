# DATABASE SCHEMA vs MODEL COMPARISON REPORT

## Database: orgsys (34 tables)

### CRITICAL MISMATCHES FOUND:

---

## 1. transaksi_keuangan TABLE

**Database Fields:**
- dana_kas: enum('denda','sumbangan','pendapatan')
- pemberi_id (as foreign key ID)
- penerima_id (as foreign key ID)
- saldo_sebelum
- sisa_saldo
- dibuat_oleh

**Model allowedFields Issues:**
- My whitelist whitelist is CORRECT: removed `saldo_sebelum`, `sisa_saldo`, `dibuat_oleh` for mass assignment protection
- Database uses `dana_kas` enum values: 'denda','sumbangan','pendapatan'
- My whitelist has 'pendapatan' which should be 'pendapatan'

**ACTION: Update DANA_KAS_WHITELIST in KeuanganService to match DB enum values:**

```php
public const DANA_KAS_WHITELIST = [
    'denda',
    'sumbangan',
    'pendapatan'
];
```

---

## 2. mutasi_rekening TABLE

**Database Fields:**
- jenis: enum('setor','tarik','transfer_masuk','transfer_keluar')
- saldo_setelah
- No saldo_sebelum field!

**Model expects:**
- jenis_transaksi
- saldo_sesudah (not saldo_setelah)

**ACTION: Update MutasiRekeningModel to match DB:**
- Rename `jenis_transaksi` -> `jenis`
- Rename `saldo_sesudah` -> `saldo_setelah`
- Remove `saldo_sebelum` (doesn't exist in DB)

---

## 3. nota TABLE

**Database Fields (partial):**
- jenis_transaksi: enum('Pembayaran Denda','Pinjaman','Cicilan','Pemasukan','Pengeluaran')
- kode_nota
- jumlah (not total_nominal)

**Issues:**
- Table has `jumlah` field, not `total_nominal`
- Validation should match the actual enum values

---

## 4. kehadiran_rotasi TABLE

**Database Fields:**
- No `deleted_at` column (needs migration)
- Has `status_pembayaran` enum

**Missing in Model:**
- Need to verify soft deletes configuration

---

## 5. CATATAN TABLES

All catatan_kehadiran_* tables MISSING `deleted_at` column

---

## SUMMARY OF FIXES NEEDED:

1. ✅ Mass Assignment Protection - ALREADY FIXED
2. Update DANA_KAS_WHITELIST enum values
3. Fix mutasi_rekening field names
4. Run migrations for soft deletes
5. Verify foreign key relationships

---
