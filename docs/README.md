# Dokumentasi Sistem TRYNAMMGH

## Daftar Dokumentasi

### 1. Referensi & Arsitektur
- **[REFERENCES.md](REFERENCES.md)** — 10 referensi penerapan CI4 profesional dari GitHub & dokumentasi resmi
- **[ARSITEKTUR.md](ARSITEKTUR.md)** — Arsitektur layered (Controller-Service-Model-View), security, data flow, testing strategy

### 2. Logika Bisnis
- **[LOGIKA_SISTEM.md](LOGIKA_SISTEM.md)** — Dokumentasi logika detail semua modul (Anggota, Kehadiran, Denda, Keuangan, Rotasi, Nota, Laporan)
- **[WORKFLOW_KEUANGAN.md](WORKFLOW_KEUANGAN.md)** — Alur bisnis transaksi: pemasukan, pengeluaran, pinjaman, cicilan, pembayaran denda FIFO, state machine
- **[WORKFLOW_ROTASI.md](WORKFLOW_ROTASI.md)** — Alur penjadwalan rotasi, sistem pointer round-robin, perhitungan denda, tukar jadwal

### 3. Update & Maintenance
- **[STRATEGI_UPDATE.md](STRATEGI_UPDATE.md)** — Panduan lengkap update sistem tanpa menghapus data lama (Feature Toggle, Expand-Contract, Modular Architecture)
- **[MIGRATION_PATTERNS.md](MIGRATION_PATTERNS.md)** — Pattern migrasi database zero-downtime: Add-Only, Expand-Contract, New Table, Online Index, Batch Update
- **[MODULAR_ARCHITECTURE.md](MODULAR_ARCHITECTURE.md)** — Cara menambah modul baru tanpa sentuh code lama, auto-discovery CI4 Modules

### 4. Teknis
- **[DATABASE_SCHEMA.md](DATABASE_SCHEMA.md)** — Skema lengkap semua tabel, kolom, constraints, index, relationship diagram
- **[API_DOKUMENTASI.md](API_DOKUMENTASI.md)** — Dokumentasi endpoint AJAX dan form POST dengan request/response format

### 5. Workflow (Windsurf)
- **[.windsurf/workflows/aturan-manajemen.md](../.windsurf/workflows/aturan-manajemen.md)** — Step-by-step workflow CRUD, Kehadiran, Denda, Keuangan, Rotasi, Pengaturan

---

## Quick Start untuk Developer

### Menambah Fitur Baru
1. Baca **[STRATEGI_UPDATE.md](STRATEGI_UPDATE.md)**
2. Buat Feature Toggle (matikan dulu)
3. Kembangkan di `modules/NamaModul/` (jika modular) atau `app/Services/` (jika core)
4. Test di staging → aktifkan toggle → monitor → stabil → hapus code lama

### Migrasi Database
1. Baca **[MIGRATION_PATTERNS.md](MIGRATION_PATTERNS.md)**
2. Gunakan `app/Services/MigrationHelper.php` untuk expand-contract
3. Selalu backup sebelum migrasi berbahaya
4. Jalankan `php spark migrate` atau `php spark migrate --namespace Modules\NamaModul`

### Arsitektur
- **Controller:** Thin, hanya validasi & delegasi
- **Service:** Business logic, transactions, coordination
- **Model:** Pure data access (CRUD only)
- **View:** Presentation dengan CSRF token

---

## File Service yang Tersedia

| Service | Fungsi |
|---|---|
| `FeatureToggle` | Aktifkan/mati fitur tanpa deploy |
| `MigrationHelper` | Expand-Contract, batch update, backup/restore |
| `KeuanganService` | Catat pemasukan, pengeluaran, pinjaman, cicilan |
| `DendaService` | Bayar denda FIFO, ringkasan denda |
| `LaporanService` | Query efisien, eliminasi N+1 |
| `SistemRotasi` | Generate jadwal, absensi rotasi, pointer |
| `PengaturanService` | Sinkronisasi pengaturan multi-tabel |
| `AnggotaService` | Detail anggota, resign dengan transaksi |
| `AbsensiService` | Input kehadiran batch, hitung denda |
| `WhatsAppService` | Kirim notifikasi WhatsApp |

---

## Update Log

| Tanggal | Perubahan |
|---|---|
| 2025-05-31 | Phase 0: Fix config, DB indexes, partial payment bug, duplicate income bug |
| 2025-05-31 | Phase 1: Extract KeuanganService, DendaService, LaporanService, AbsensiService |
| 2025-05-31 | Phase 2: Extract SistemRotasi service, rename obfuscated methods |
| 2025-05-31 | Phase 3: Extract PengaturanService, AnggotaService, fix N+1 queries |
| 2025-06-01 | Phase 4: Fix RoleFilter 403, GET→POST delete routes, CSRF forms, Indonesian locale, Feature Toggle, Migration Helper, Modular Architecture, Full documentation |
