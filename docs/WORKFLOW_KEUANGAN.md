# Workflow Keuangan — Alur Bisnis Transaksi

## Diagram Alur

```
┌─────────────┐     ┌──────────────┐     ┌─────────────┐     ┌───────────┐
│   User      │────▶│  Controller  │────▶│   Service   │────▶│   Model   │
│ (Input form)│     │ (Validasi)   │     │ (Business)  │     │  (Data)   │
└─────────────┘     └──────────────┘     └─────────────┘     └─────┬─────┘
                                                                    │
                              ┌────────────────────────────────────┘
                              ▼
                       ┌──────────────┐
                       │  Database    │
                       │ (Atomic trx) │
                       └──────────────┘
```

---

## 1. Alur Pemasukan

### Input
- `kategori_transaksi` (dari master)
- `jumlah_pemasukan`
- `deskripsi`
- `tanggal_transaksi`
- `anggota_id` (opsional — jika pemasukan dari anggota)

### Proses (KeuanganService::catatPemasukan)
1. **Validasi input**
   - `jumlah > 0`
   - `kategori` valid (ada di master)

2. **Ambil saldo terakhir**
   ```sql
   SELECT sisa_saldo FROM transaksi_keuangan ORDER BY id DESC LIMIT 1
   ```

3. **Hitung saldo baru**
   ```
   saldo_baru = saldo_terakhir + jumlah_pemasukan
   ```

4. **Insert transaksi**
   ```sql
   INSERT INTO transaksi_keuangan (
     kode_transaksi, tanggal_transaksi, deskripsi,
     jumlah_pemasukan, jumlah_pengeluaran, sisa_saldo,
     jenis_transaksi, dibuat_oleh
   )
   ```

5. **Jika ada anggota_id**
   - Insert ke `riwayat_transaksi_anggota`
   - Update saldo anggota (jika ada mekanisme saldo anggota)

6. **Return**
   - ID transaksi
   - Kode transaksi
   - Saldo baru

---

## 2. Alur Pengeluaran

### Input
- `kategori_transaksi`
- `jumlah_pengeluaran`
- `deskripsi`
- `tanggal_transaksi`

### Proses (KeuanganService::catatPengeluaran)
1. **Validasi input**
   - `jumlah > 0`

2. **Validasi saldo cukup**
   ```
   IF saldo_terakhir < jumlah_pengeluaran THEN
     RETURN error: "Saldo kas tidak mencukupi"
   ```

3. **Hitung saldo baru**
   ```
   saldo_baru = saldo_terakhir - jumlah_pengeluaran
   ```

4. **Insert transaksi**
   ```sql
   INSERT INTO transaksi_keuangan (...)
   -- jumlah_pemasukan = 0
   -- jumlah_pengeluaran = input jumlah
   -- sisa_saldo = saldo_baru
   ```

---

## 3. Alur Pinjaman

### Input
- `anggota_id`
- `jumlah_pinjaman`
- `bunga_persen` (opsional)
- `tenor` (jumlah cicilan)

### Proses (KeuanganService::catatPinjaman)
1. **Validasi**
   - Anggota aktif
   - `jumlah_pinjaman > 0`
   - Saldo kas cukup
   - Anggota tidak sedang punya pinjaman aktif (opsional — bisa multiple)

2. **Hitung bunga (jika ada)**
   ```
   bunga = jumlah_pinjaman * (bunga_persen / 100)
   total_pinjaman = jumlah_pinjaman + bunga
   cicilan_per_bulan = total_pinjaman / tenor
   ```

3. **Transaksi atomik**
   ```sql
   START TRANSACTION;
   
   -- 1. Kurangi saldo kas
   INSERT INTO transaksi_keuangan (
     jenis_transaksi = 'pinjaman',
     jumlah_pengeluaran = jumlah_pinjaman,
     sisa_saldo = saldo_baru
   );
   
   -- 2. Insert pinjaman
   INSERT INTO pinjaman (
     anggota_id, jumlah_pinjaman, bunga, total_pinjaman,
     sisa_pinjaman, tenor, cicilan_per_bulan, status = 'aktif'
   );
   
   COMMIT;
   ```

---

## 4. Alur Cicilan

### Input
- `pinjaman_id`
- `jumlah_cicilan`

### Proses (KeuanganService::catatCicilan)
1. **Validasi**
   - Pinjaman aktif
   - `jumlah_cicilan > 0`
   - `jumlah_cicilan <= sisa_pinjaman`

2. **Transaksi atomik**
   ```sql
   START TRANSACTION;
   
   -- 1. Tambah saldo kas
   INSERT INTO transaksi_keuangan (
     jenis_transaksi = 'cicilan',
     jumlah_pemasukan = jumlah_cicilan,
     sisa_saldo = saldo_baru,
     pinjaman_id = pinjaman_id
   );
   
   -- 2. Update pinjaman
   UPDATE pinjaman SET
     sisa_pinjaman = sisa_pinjaman - jumlah_cicilan,
     status = CASE WHEN sisa_pinjaman - jumlah_cicilan <= 0 THEN 'lunas' ELSE 'aktif' END
   WHERE id = pinjaman_id;
   
   COMMIT;
   ```

---

## 5. Alur Pembayaran Denda

### Input
- `anggota_id`
- `jumlah_bayar`

### Proses (DendaService::bayarDenda)
1. **Ambil semua denda belum bayar**
   ```sql
   SELECT * FROM kehadiran_rotasi
   WHERE status_pembayaran IN ('belum_bayar', 'sebagian')
     AND jumlah_denda > 0
   ORDER BY created_at ASC;  -- FIFO
   
   UNION
   
   SELECT * FROM kehadiran_kegiatan
   WHERE status_pembayaran IN ('belum_bayar', 'sebagian')
     AND jumlah_denda > 0
   ORDER BY created_at ASC;  -- FIFO
   ```

2. **Distribusi FIFO**
   ```
   sisa_bayar = jumlah_bayar
   
   FOR each denda (urut dari yang paling lama):
     sisa_denda = jumlah_denda - jumlah_dibayar
     
     IF sisa_bayar >= sisa_denda:
       -- Lunasi penuh
       update status = 'lunas'
       update jumlah_dibayar += sisa_denda
       sisa_bayar -= sisa_denda
     ELSE:
       -- Bayar sebagian
       update status = 'sebagian'
       update jumlah_dibayar += sisa_bayar
       sisa_bayar = 0
       BREAK
   ```

3. **Catat transaksi**
   ```sql
   INSERT INTO transaksi_keuangan (
     jenis_transaksi = 'pemasukan',
     jumlah_pemasukan = jumlah_bayar_efektif,
     sisa_saldo = saldo_baru,
     deskripsi = 'Pembayaran denda [anggota]'
   );
   ```

4. **Buat nota**
   ```sql
   INSERT INTO nota (...)
   ```

5. **Kirim WhatsApp (opsional)**
   ```
   IF whatsapp_gateway_enabled:
     Kirim notifikasi ke nomor HP anggota
   ```

---

## 6. State Machine — Status Pembayaran Denda

```
┌─────────────┐    bayar parsial    ┌─────────────┐    bayar sisa    ┌─────────────┐
│  belum_     │────────────────────▶│  sebagian   │─────────────────▶│   lunas     │
│   bayar     │                       └─────────────┘                  └─────────────┘
└─────────────┘
     │
     │ bayar penuh
     ▼
┌─────────────┐
│   lunas     │
└─────────────┘
```

---

## 7. State Machine — Status Pinjaman

```
┌─────────────┐    cicilan berjalan    ┌─────────────┐
│    aktif    │────────────────────────│  aktif      │
└─────────────┘                        └─────────────┘
     │                                       ▲
     │ sisa_pinjaman <= 0                     │
     ▼                                       │
┌─────────────┐                              │
│   lunas     │──────────────────────────────┘
└─────────────┘         pinjaman baru
```

---

## 8. Aturan Kritis (Business Rules)

| No | Aturan | Enforcement |
|---|---|---|
| 1 | Saldo kas tidak boleh negatif | Validasi sebelum pengeluaran/pinjaman |
| 2 | Denda rotasi tidak boleh dihapus jika sudah ada transaksi | Foreign key constraint |
| 3 | Anggota yang resign tidak bisa ikut rotasi baru | Exempt logic di JabatanService |
| 4 | Pembayaran denda selalu FIFO | Implementasi di DendaService::bayarDenda |
| 5 | Setiap transaksi keuangan harus punya user creator | `dibuat_oleh` NOT NULL |
| 6 | Nota harus dibuat untuk setiap pembayaran denda | Trigger di DendaService |
| 7 | Saldo anggota tidak boleh negatif | Validasi di KeuanganAnggotaService |
