# Dokumentasi API Internal & Endpoints

## 1. Dashboard AJAX Endpoints

### 1.1 GET `admin/dashboard/getStatistics`
**Response:**
```json
{
  "totalIncome": 5000000,
  "totalExpense": 2000000,
  "balance": 3000000,
  "outstandingFines": 150000
}
```

### 1.2 GET `admin/dashboard/getFinanceChart?months=6`
**Response:**
```json
{
  "labels": ["Jan 2025", "Feb 2025", "Mar 2025", "Apr 2025", "May 2025", "Jun 2025"],
  "income": [1000000, 1200000, 900000, 1500000, 1100000, 1300000],
  "expense": [500000, 600000, 400000, 700000, 550000, 650000]
}
```

### 1.3 GET `admin/dashboard/getAttendanceByMonth?year=2025&month=6`
**Response:**
```json
{
  "present": 45,
  "absent": 5,
  "totalFines": 50000
}
```

### 1.4 GET `admin/dashboard/getRecentTransactions`
**Response:**
```json
{
  "transactions": [
    {
      "id": 123,
      "date": "2025-06-01",
      "description": "Pemasukan kas",
      "amount": 500000,
      "type": "income"
    }
  ]
}
```

---

## 2. Sistem Rotasi API

### 2.1 POST `admin/sistem-rotasi/buat-jadwal`
**Body (form):**
```
jenis_rotasi_kode: mekemit
tanggal_rotasi: 2025-06-15
```
**Response:**
```json
{
  "success": true,
  "jadwal_id": 42,
  "message": "Jadwal berhasil dibuat"
}
```

### 2.2 GET `admin/sistem-rotasi/ambil-jadwal`
**Query:**
```
jenis_rotasi_kode: mekemit
bulan: 6
tahun: 2025
```
**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 42,
      "tanggal_rotasi": "2025-06-15",
      "anggota": [
        {"id": 1, "nama": "Budi", "jabatan": "Anggota"}
      ]
    }
  ]
}
```

### 2.3 POST `admin/sistem-rotasi/tandai-kehadiran`
**Body (form):**
```
rotasi_id: 1
anggota_id: 5
status_kehadiran: Hadir
```
**Response:**
```json
{
  "success": true,
  "message": "Kehadiran berhasil dicatat"
}
```

### 2.4 POST `admin/sistem-rotasi/simpan-absen`
**Body (JSON):**
```json
{
  "jadwal_rotasi_id": 42,
  "absensi": [
    {"anggota_id": 1, "status": "Hadir"},
    {"anggota_id": 2, "status": "Tidak Hadir"}
  ]
}
```

### 2.5 GET `admin/sistem-rotasi/riwayat-bulanan`
**Query:**
```
jenis_rotasi_kode: mekemit
bulan: 6
tahun: 2025
```
**Response:**
```json
{
  "success": true,
  "data": {
    "hadir": 30,
    "tidak_hadir": 5,
    "denda_total": 50000
  }
}
```

### 2.6 POST `admin/sistem-rotasi/hapus-jadwal/:id`
**Response:**
```json
{
  "success": true,
  "message": "Jadwal berhasil dihapus"
}
```

---

## 3. Kehadiran API

### 3.1 POST `admin/attendance/update`
**Body (form):**
```
kehadiran_id: 1
status_kehadiran: Hadir
```

### 3.2 POST `admin/attendance/save-activity`
**Body (form):**
```
kegiatan_id: 1
absensi[1][status]: Hadir
absensi[2][status]: Tidak Hadir
```

### 3.3 POST `admin/attendance/lock-activity`
**Body:**
```
kegiatan_id: 1
```

### 3.4 POST `admin/attendance/unlock-activity`
**Body:**
```
kegiatan_id: 1
```

---

## 4. Keuangan API

### 4.1 POST `admin/finance/save-income`
**Body (form):**
```
category_id: 1
amount: 1000000
description: Sumbangan
```

### 4.2 POST `admin/finance/save-expense`
**Body (form):**
```
category_id: 2
amount: 500000
description: Beli perlengkapan
```

### 4.3 POST `admin/finance/save-loan`
**Body (form):**
```
anggota_id: 1
amount: 2000000
tenor: 6
```

### 4.4 POST `admin/finance/save-installment`
**Body (form):**
```
pinjaman_id: 1
amount: 400000
```

### 4.5 POST `admin/finance/update/:id`
**Body (form):**
```
category_id: 1
amount: 1200000
description: Updated
```

---

## 5. Ringkasan (Denda) API

### 5.1 POST `admin/summary/pay-fine`
**Body (form):**
```
anggota_id: 1
jumlah_bayar: 50000
```
**Response:**
```json
{
  "success": true,
  "message": "Pembayaran berhasil",
  "nota_id": 123,
  "kode_nota": "NOTA-20250601-001"
}
```

### 5.2 POST `admin/summary/bayar-denda-api`
**Body (JSON):**
```json
{
  "anggota_id": 1,
  "jumlah_bayar": 50000
}
```

---

## 6. Anggota API

### 6.1 POST `admin/members/store`
**Body (form):**
```
nama_lengkap: Budi Santoso
nomor_telepon: 08123456789
jabatan: Anggota
tanggal_gabung: 2025-01-01
```

### 6.2 POST `admin/members/:id/update`
**Body (form):**
```
nama_lengkap: Budi Santoso (Updated)
nomor_telepon: 08123456789
```

### 6.3 POST `admin/members/:id/delete`
**Body (form):**
```
_csrf: <token>
```

### 6.4 POST `admin/members/set-pending`
**Body:**
```
anggota_id: 1
```

### 6.5 POST `admin/members/set-nonaktif`
**Body:**
```
anggota_id: 1
```

### 6.6 POST `admin/members/resign`
**Body:**
```
anggota_id: 1
```

---

## 7. Pengaturan API

### 7.1 POST `admin/settings/save-denda`
**Body:**
```
jenis_rotasi[]: mekemit
denda_default[]: 20000
```

### 7.2 POST `admin/settings/save-kuota`
**Body:**
```
jenis_rotasi[]: mekemit
kuota[]: 2
```

### 7.3 POST `admin/settings/save-general`
**Body:**
```
key[]: whatsapp_gateway_enabled
value[]: 1
```

### 7.4 POST `admin/settings/save-membership`
**Body:**
```
key[]: denda_default_kehadiran
value[]: 10000
```

### 7.5 POST `admin/settings/master/:segment/store`
**Body:**
```
nama: Rapat Bulanan
denda_default: 10000
```

### 7.6 POST `admin/settings/master/:segment/delete/:id`
**Body:**
```
_csrf: <token>
```

---

## 8. Public API (Tanpa Auth)

### 8.1 GET `nota/:kode`
**Response:** HTML halaman nota publik

---

## 9. Response Format

### Success Response
```json
{
  "success": true,
  "data": { ... },
  "message": "Operasi berhasil"
}
```

### Error Response
```json
{
  "success": false,
  "error": "validation",
  "message": "Jumlah harus lebih dari 0",
  "errors": {
    "amount": "Jumlah harus lebih dari 0"
  }
}
```

### Auth Error
```json
{
  "success": false,
  "error": "unauthorized",
  "message": "Sesi telah berakhir"
}
```

---

## 10. HTTP Status Codes

| Status | Kondisi |
|---|---|
| 200 | OK — Request berhasil |
| 302 | Redirect — Redirect ke login atau halaman lain |
| 400 | Bad Request — Validasi gagal |
| 401 | Unauthorized — Belum login |
| 403 | Forbidden — Role tidak diizinkan |
| 404 | Not Found — Data tidak ditemukan |
| 500 | Server Error — Exception tidak terhandle |
