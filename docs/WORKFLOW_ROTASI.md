# Workflow Sistem Rotasi — Penjadwalan & Absensi

## Diagram Alur Sistem Rotasi

```
┌─────────────────┐
│  Pengaturan     │
│  Rotasi         │
│  (jenis, kuota) │
└────────┬────────┘
         │
         ▼
┌─────────────────┐     ┌──────────────────┐
│  Generate       │────▶│  Jadwal Rotasi   │
│  Jadwal         │     │  (jadwal_rotasi) │
│  (auto/super)   │     └────────┬─────────┘
└─────────────────┘              │
                                 ▼
                        ┌──────────────────┐
                        │  Penugasan       │
                        │  Anggota       │
                        │  (rotasi)      │
                        └────────┬─────────┘
                                 │
                                 ▼
                        ┌──────────────────┐
                        │  Input Absensi   │
                        │  (kehadiran_)    │
                        └────────┬─────────┘
                                 │
                                 ▼
                        ┌──────────────────┐
                        │  Denda (jika     │
                        │  tidak hadir)    │
                        └──────────────────┘
```

---

## 1. Struktur Data Rotasi

### 1.1 Tabel `pengaturan_rotasi`
| Kolom | Deskripsi |
|---|---|
| `id` | Primary key |
| `jenis_rotasi_kode` | FK ke `jenis_rotasi` (mekemit, nunas, malang, dll.) |
| `kuota` | Jumlah anggota yang ditugaskan per jadwal |
| `denda_default` | Denda default jika tidak hadir |
| `pointer` | ID anggota terakhir yang ditugaskan |
| `urutan` | Urutan prioritas jenis rotasi |

### 1.2 Tabel `jadwal_rotasi`
| Kolom | Deskripsi |
|---|---|
| `id` | Primary key |
| `jenis_rotasi_kode` | Jenis rotasi |
| `tanggal_rotasi` | Tanggal pelaksanaan |
| `status` | `aktif` / `selesai` / `batal` |

### 1.3 Tabel `rotasi`
| Kolom | Deskripsi |
|---|---|
| `id` | Primary key |
| `jadwal_rotasi_id` | FK ke jadwal |
| `anggota_id` | Anggota yang ditugaskan |
| `status` | `terjadwal` / `selesai` |

### 1.4 Tabel `kehadiran_rotasi`
| Kolom | Deskripsi |
|---|---|
| `id` | Primary key |
| `rotasi_id` | FK ke rotasi |
| `anggota_id` | Anggota yang dinilai |
| `status_kehadiran` | `Hadir` / `Tidak Hadir` / `Tidak Membawa` |
| `jumlah_denda` | Nominal denda |
| `status_pembayaran` | `belum_bayar` / `sebagian` / `lunas` |
| `catatan` | Catatan khusus |

---

## 2. Alur Generate Jadwal Rotasi

### 2.1 Input
- `jenis_rotasi_kode`
- `tanggal_rotasi`
- `jumlah_jadwal` (berapa jadwal yang mau dibuat)

### 2.2 Proses (SistemRotasi::generateJadwal)
1. **Ambil pengaturan rotasi**
   ```sql
   SELECT kuota, denda_default, pointer FROM pengaturan_rotasi
   WHERE jenis_rotasi_kode = ?
   ```

2. **Ambil daftar anggota yang bisa ditugaskan**
   ```sql
   SELECT id FROM anggota
   WHERE status_aktif = 1
     AND status_pending = 0
     AND jabatan != 'Kelian'
     AND status_member = 'active'
   ORDER BY id ASC
   ```

3. **Tentukan starting position**
   - Cari index anggota dengan `id = pointer`
   - Jika tidak ditemukan, mulai dari index 0
   - Mulai dari index berikutnya (round-robin)

4. **Generate penugasan**
   ```
   FOR i = 1 TO jumlah_jadwal:
     -- Buat jadwal
     INSERT INTO jadwal_rotasi (jenis_rotasi_kode, tanggal_rotasi, status = 'aktif');
     jadwal_id = LAST_INSERT_ID();
     
     -- Tugaskan anggota (kuota orang)
     FOR j = 1 TO kuota:
       anggota_id = daftar_anggota[(start_index + offset) % total_anggota]
       INSERT INTO rotasi (jadwal_rotasi_id, anggota_id, status = 'terjadwal');
       offset++;
     END FOR
     
     start_index = (start_index + kuota) % total_anggota;
   END FOR
   
   -- Update pointer
   UPDATE pengaturan_rotasi SET pointer = daftar_anggota[start_index];
   ```

---

## 3. Alur Input Absensi Rotasi

### 3.1 Input
- `jadwal_rotasi_id`
- Array of `{anggota_id, status_kehadiran, catatan}`

### 3.2 Proses (SistemRotasi::simpanAbsenRotasi)
1. **Validasi jadwal aktif**

2. **Untuk setiap anggota:**
   ```
   IF status_kehadiran == 'Hadir':
     denda = 0
   ELSE IF status_kehadiran == 'Tidak Hadir':
     denda = pengaturan_rotasi.denda_default
   ELSE IF status_kehadiran == 'Tidak Membawa':
     denda = KalkulatorDenda::hitungDendaTidakMembawa(anggota_id)
   ```

3. **Insert/update kehadiran**
   ```sql
   INSERT INTO kehadiran_rotasi (
     rotasi_id, anggota_id, status_kehadiran,
     jumlah_denda, status_pembayaran = 'belum_bayar',
     catatan
   )
   ON DUPLICATE KEY UPDATE
     status_kehadiran = VALUES(status_kehadiran),
     jumlah_denda = VALUES(jumlah_denda),
     catatan = VALUES(catatan);
   ```

4. **Update status jadwal**
   ```sql
   UPDATE jadwal_rotasi SET status = 'selesai' WHERE id = ?;
   ```

---

## 4. Alur Tukar Jadwal

### 4.1 Input
- `rotasi_id` (anggota A yang ingin ditukar)
- `anggota_pengganti_id` (anggota B)

### 4.2 Proses
1. **Validasi**
   - Kedua anggota aktif
   - Anggota B tidak exempt
   - Jadwal belum lewat

2. **Update rotasi**
   ```sql
   UPDATE rotasi SET anggota_id = anggota_pengganti_id WHERE id = rotasi_id;
   ```

3. **Notifikasi (opsional)**
   - Catat log perubahan

---

## 5. Alur Hapus Jadwal

### 5.1 Soft Delete vs Hard Delete
- **Soft delete:** Update `status = 'batal'` — data tetap ada untuk riwayat
- **Hard delete:** Hapus record jadwal + rotasi + kehadiran

### 5.2 Proses Hard Delete
```sql
START TRANSACTION;

-- 1. Hapus kehadiran rotasi
DELETE FROM kehadiran_rotasi WHERE rotasi_id IN (
  SELECT id FROM rotasi WHERE jadwal_rotasi_id = ?
);

-- 2. Hapus rotasi
DELETE FROM rotasi WHERE jadwal_rotasi_id = ?;

-- 3. Hapus jadwal
DELETE FROM jadwal_rotasi WHERE id = ?;

COMMIT;
```

---

## 6. Perhitungan Denda Rotasi

### 6.1 Denda Tidak Hadir
```
denda = pengaturan_rotasi.denda_default
```

### 6.2 Denda Tidak Membawa (Khusus Pesuan-Ambu)
**File:** `app/Services/KalkulatorDenda.php`

```
IF free_period (anggota baru < 1 bulan):
  denda = 0
ELSE IF anggota exempt:
  denda = 0
ELSE IF status_member == 'non_active' OR 'archived':
  denda = 0
ELSE:
  denda = denda_normal * jabatan_multiplier
  
  -- Jika ini pelanggaran berulang dalam bulan yang sama:
  -- denda bisa berlipat
```

### 6.3 Tracking Denda Ambu (Pesuan)
**File:** `app/Services/KalkulatorDenda.php`

Track jumlah kali anggota tidak membawa barang dalam satu bulan:
```
IF pelanggaran == 1: denda = denda_normal
IF pelanggaran == 2: denda = denda_normal * 2
IF pelanggaran >= 3: denda = denda_normal * 3
```

---

## 7. Pointer System (Round-Robin)

### 7.1 Konsep
Pointer adalah mekanisme untuk memastikan distribusi tugas merata (fair rotation):
- Setiap jenis rotasi punya pointer sendiri
- Pointer menunjuk anggota terakhir yang ditugaskan
- Penugasan berikutnya dimulai dari anggota berikutnya

### 7.2 Contoh
```
Daftar anggota: [A, B, C, D, E, F] (6 orang)
Kuota per jadwal: 2 orang
Pointer awal: A

Jadwal 1: tanggal 2025-06-01 → tugaskan B, C
Pointer sekarang: C

Jadwal 2: tanggal 2025-06-02 → tugaskan D, E
Pointer sekarang: E

Jadwal 3: tanggal 2025-06-03 → tugaskan F, A
Pointer sekarang: A (wrap around)

Jadwal 4: tanggal 2025-06-04 → tugaskan B, C
Pointer sekarang: C
```

### 7.3 Reset Pointer
Superadmin bisa mereset pointer jika diperlukan:
```sql
UPDATE pengaturan_rotasi SET pointer = NULL WHERE jenis_rotasi_kode = ?;
```
Pointer NULL berarti mulai dari anggota pertama lagi.

---

## 8. Business Rules Rotasi

| No | Aturan | Implementasi |
|---|---|---|
| 1 | Anggota baru exempt 1 bulan pertama | `KalkulatorDenda::isFreeDendaPeriod()` |
| 2 | Kelian tidak ikut rotasi | `JabatanService::isExemptFromRotasi()` |
| 3 | Anggota pending tidak masuk jadwal baru | `JabatanService::isExemptFromRotasi()` |
| 4 | Anggota non-aktif tidak masuk jadwal | `JabatanService::isExemptFromRotasi()` |
| 5 | Denda tidak hadir = denda default | `pengaturan_rotasi.denda_default` |
| 6 | Denda tidak membawa bisa berlipat | `KalkulatorDenda::hitungDendaAmbu()` |
| 7 | Pointer diupdate setelah generate jadwal | `SistemRotasi::generateJadwal()` |
| 8 | Jadwal yang sudah lewat tidak bisa dihapus | Validasi tanggal di controller |
