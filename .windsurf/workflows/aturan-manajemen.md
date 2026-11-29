---
description: Aturan Manajemen Sistem — CRUD, Kehadiran, Denda, Keuangan, Rotasi
---

# Aturan Manajemen Sistem TRYNAMMGH

## 1. CRUD Anggota

### 1.1 Menambah Anggota Baru
// turbo
1. Masuk ke menu **Anggota → Tambah**
2. Isi form: nama lengkap, nomor telepon, jabatan, tanggal gabung
3. Klik **Simpan**
4. Sistem otomatis generate ID dan status `active`
5. Anggota baru exempt dari rotasi selama 1 bulan pertama (free period)

### 1.2 Mengubah Status Anggota
- **Set Pending:** Anggota tidak dimasukkan dalam jadwal rotasi baru (tetap ikut yang sudah ada)
- **Set Nonaktif:** Anggota tidak ikut semua rotasi & kegiatan
- **Resign:** Proses lengkap — lihat section 1.4

### 1.3 Mengubah Data Anggota
1. Klik tombol Edit (ikon pensil)
2. Ubah data yang diperlukan
3. Klik **Simpan Perubahan**

### 1.4 Resign Anggota
// turbo
1. Klik tombol Archive (ikon kotak arsip)
2. Konfirmasi resign
3. Sistem otomatis:
   - Ubah status ke `resigned`
   - Hapus semua jadwal rotasi di masa depan
   - Hapus semua kehadiran kegiatan di masa depan
   - Kembalikan saldo anggota ke kas umum (jika ada)
   - Lunasi pinjaman dari saldo anggota (jika ada)
4. Anggota tidak lagi muncul di daftar aktif

### 1.5 Menghapus Anggota (Hard Delete)
1. Klik tombol Hapus (ikon sampah) — **FORM POST** (bukan link)
2. Konfirmasi penghapusan
3. Data anggota dihapus permanen dari database

---

## 2. CRUD Kegiatan

### 2.1 Menambah Kegiatan
// turbo
1. Masuk ke menu **Kegiatan → Tambah**
2. Isi: nama kegiatan, tanggal, jenis, lokasi, denda standar
3. Sistem auto-generate kode kegiatan (`KGT-###`)
4. Klik **Simpan**

### 2.2 Mengubah Kegiatan
1. Klik Edit
2. Ubah data
3. Klik **Perbarui**

### 2.3 Menghapus Kegiatan
1. Klik tombol Hapus — **FORM POST**
2. Konfirmasi
3. Kegiatan dihapus (soft delete jika Model pakai `$useSoftDeletes = true`)

---

## 3. Input Kehadiran

### 3.1 Input Kehadiran Kegiatan
// turbo
1. Masuk ke menu **Absensi → Input Kehadiran**
2. Pilih kegiatan dari dropdown
3. Tampil semua anggota aktif
4. Pilih status per anggota:
   - **Hadir** — tidak ada denda
   - **Tidak Hadir** — denda = denda standar kegiatan
5. Klik **Simpan Absen**
6. Sistem otomatis:
   - Insert `kehadiran_kegiatan` per anggota
   - Hitung denda untuk yang tidak hadir
   - Status denda: `belum_bayar`

### 3.2 Input Kehadiran Rotasi
// turbo
1. Masuk ke menu **Sistem Rotasi → [Jenis Rotasi]**
2. Pilih tanggal jadwal
3. Tandai kehadiran per anggota:
   - **Hadir**
   - **Tidak Hadir** — denda sesuai jenis rotasi
   - **Tidak Membawa** — denda khusus (misal: tidak bawa barang)
4. Klik **Simpan Absen**
5. Sistem hitung denda dan update pointer jika perlu

---

## 4. Manajemen Denda

### 4.1 Melihat Ringkasan Denda
// turbo
1. Masuk menu **Denda Keseluruhan**
2. Tampil semua anggota dengan total denda belum bayar
3. Klik tombol **Bayar** untuk memproses pembayaran

### 4.2 Membayar Denda
// turbo
1. Pilih anggota yang akan bayar denda
2. Masukkan jumlah pembayaran
3. Sistem otomatis distribusi **FIFO** (dari yang paling lama):
   - Jika jumlah >= total denda → semua lunas
   - Jika jumlah < total denda → bayar yang paling lama dulu, sisanya `sebagian`
4. Klik **Proses & Buat Nota**
5. Sistem:
   - Update status denda
   - Insert transaksi keuangan (pemasukan)
   - Update saldo kas
   - Buat nota
   - Kirim WhatsApp (jika aktif)

### 4.3 Melihat Rincian Denda
- **Denda Kehadiran:** Menu → Rincian Denda Kehadiran
- **Denda Rotasi:** Menu → Rincian Denda Rotasi

---

## 5. Manajemen Keuangan

### 5.1 Catat Pemasukan
// turbo
1. Menu **Keuangan → Catat Pemasukan**
2. Isi: kategori, jumlah, deskripsi, tanggal
3. Sistem auto-generate kode transaksi (`TRX-###`)
4. Klik **Simpan**

### 5.2 Catat Pengeluaran
// turbo
1. Menu **Keuangan → Catat Pengeluaran**
2. Isi: kategori, jumlah, deskripsi, tanggal
3. Sistem validasi: **saldo kas harus cukup**
4. Jika saldo tidak cukup → transaksi ditolak
5. Klik **Simpan**

### 5.3 Catat Pinjaman
// turbo
1. Menu **Keuangan → Catat Pinjaman**
2. Pilih anggota
3. Isi jumlah pinjaman
4. Sistem validasi: **saldo kas harus >= jumlah pinjaman**
5. Klik **Simpan**
6. Sistem:
   - Kurangi saldo kas
   - Insert record pinjaman (status: `aktif`)
   - Catat transaksi keuangan

### 5.4 Catat Cicilan
// turbo
1. Menu **Keuangan → Catat Cicilan**
2. Pilih pinjaman aktif
3. Isi jumlah cicilan
4. Klik **Simpan**
5. Sistem:
   - Tambah saldo kas
   - Kurangi `sisa_pinjaman`
   - Jika `sisa_pinjaman <= 0` → status `lunas`

### 5.5 Melihat Riwayat Transaksi
- Menu **Keuangan → Riwayat Transaksi**
- Bisa filter berdasarkan tanggal
- Bisa edit transaksi (superadmin/admin)

---

## 6. Sistem Rotasi

### 6.1 Membuat Jadwal Rotasi
// turbo
1. Pilih jenis rotasi (mekemit, nunas, malang, dll.)
2. Pilih tanggal
3. Sistem auto-generate anggota yang ditugaskan (berdasarkan pointer/penunjuk)
4. Klik **Simpan Jadwal**

### 6.2 Tukar Jadwal
1. Pilih anggota yang ingin ditukar
2. Pilih anggota pengganti
3. Klik **Proses Tukar**

### 6.3 Update Pointer
1. Superadmin bisa mengubah pointer (anggota terakhir yang ditugaskan)
2. Pointer digunakan untuk penugasan berikutnya

---

## 7. Pengaturan Sistem

### 7.1 Pengaturan Denda
// turbo
1. Menu **Pengaturan**
2. Tab **Denda**
3. Atur denda default per jenis rotasi
4. Klik **Simpan**
5. Sistem sinkronisasi ke tabel `jenis_rotasi` (dalam transaksi)

### 7.2 Pengaturan Kuota
1. Tab **Kuota**
2. Atur jumlah anggota per jenis rotasi
3. Klik **Simpan**

### 7.3 Pengaturan General & Membership
1. Tab **General** — pengaturan umum aplikasi
2. Tab **Membership** — pengaturan keanggotaan

### 7.4 Master Data
- **Jenis Kegiatan:** CRUD jenis kegiatan
- **Kategori Keuangan:** CRUD kategori transaksi
- **Sumber Dana:** CRUD sumber dana

---

## 8. Manajemen Pengguna

### 8.1 Menambah Pengguna
// turbo
1. Menu **Manajemen Pengguna**
2. Klik **Tambah**
3. Isi: username, password, role, anggota (opsional)
4. Klik **Simpan**

### 8.2 Role Access
| Role | Akses |
|---|---|
| superadmin | Full access — semua modul + manajemen user |
| admin | Semua modul kecuali manajemen user |
| petugas | Input kehadiran, input keuangan, baca laporan |

---

## 9. Aturan Penting (Rules)

### 9.1 Keamanan
- **JANGAN** gunakan GET untuk operasi delete — selalu POST dengan CSRF
- **JANGAN** hard-delete data transaksi keuangan (gunakan soft delete atau void)
- **WAJIB** validasi saldo sebelum transaksi pengeluaran

### 9.2 Data Integrity
- Semua transaksi multi-tabel **WAJIB** dalam database transaction
- Resign anggota **WAJIB** bersihkan jadwal masa depan
- Pembayaran denda **WAJIB** update status dan saldo secara bersamaan

### 9.3 Audit Trail
- Setiap transaksi keuangan dicatat dengan `dibuat_oleh` (user ID)
- Nota dibuat untuk setiap pembayaran
- Riwayat transaksi anggota dicatat di `riwayat_transaksi_anggota`
