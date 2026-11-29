# Skema Database — TRYNAMMGH

## 1. Tabel Master (Reference Data)

### 1.1 `anggota` — Data Anggota
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | ID unik |
| `nama_lengkap` | VARCHAR(255) | NOT NULL | Nama lengkap |
| `nomor_telepon` | VARCHAR(20) | | Nomor HP untuk WhatsApp |
| `jabatan` | VARCHAR(50) | DEFAULT 'Anggota' | Kelian / Anggota |
| `tanggal_gabung` | DATE | | Tanggal bergabung |
| `date_joined` | DATE | | Alias (backward compat) |
| `status_aktif` | TINYINT | DEFAULT 1 | 1=aktif, 0=nonaktif |
| `status_pending` | TINYINT | DEFAULT 0 | 1=pending |
| `status_member` | ENUM | DEFAULT 'active' | active/pending/non_active/archived/resigned |
| `saldo` | DECIMAL(15,2) | DEFAULT 0 | Saldo anggota (deprecated, gunakan riwayat) |
| `sayye` | VARCHAR(255) | | Catatan khusus |
| `created_at` | DATETIME | | Timestamp |
| `updated_at` | DATETIME | | Timestamp |

**Index:** `idx_status_aktif`, `idx_jabatan`, `idx_status_member`

---

### 1.2 `pengguna_sistem` — User Login
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | ID unik |
| `nama_pengguna` | VARCHAR(100) | UNIQUE | Username login |
| `kata_sandi` | VARCHAR(255) | NOT NULL | Hash password |
| `peran` | ENUM | NOT NULL | superadmin/admin/petugas |
| `anggota_id` | INT | FK → anggota | Link ke anggota (opsional) |
| `aktif` | TINYINT | DEFAULT 1 | 1=aktif, 0=nonaktif |
| `created_at` | DATETIME | | |
| `updated_at` | DATETIME | | |

---

### 1.3 `kegiatan` — Master Kegiatan
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `kode_kegiatan` | VARCHAR(50) | UNIQUE | Auto-generate |
| `nama_kegiatan` | VARCHAR(255) | NOT NULL | |
| `tanggal_kegiatan` | DATE | NOT NULL | |
| `jenis_kegiatan` | VARCHAR(50) | | FK → master_jenis_kegiatan |
| `lokasi` | VARCHAR(255) | | |
| `denda_standar` | INT | DEFAULT 0 | Denda jika tidak hadir |
| `status` | ENUM | DEFAULT 'aktif' | aktif/nonaktif |
| `created_at` | DATETIME | | |

**Index:** `idx_tanggal_kegiatan`

---

### 1.4 `jenis_rotasi` — Master Jenis Rotasi
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `kode` | VARCHAR(50) | UNIQUE | mekemit/nunas/malang/etc |
| `nama` | VARCHAR(255) | NOT NULL | Nama tampilan |
| `denda_default` | INT | DEFAULT 0 | Denda jika tidak hadir |
| `status` | ENUM | DEFAULT 'aktif' | |
| `created_at` | DATETIME | | |

---

### 1.5 `master_jenis_kegiatan` — Master Jenis Kegiatan
| Kolom | Tipe | Constraints |
|---|---|---|
| `id` | INT | PK, AI |
| `nama` | VARCHAR(255) | NOT NULL |
| `denda_default` | INT | DEFAULT 0 |
| `status` | ENUM | DEFAULT 'aktif' |
| `created_at` | DATETIME | |

---

### 1.6 `master_kategori_keuangan` — Master Kategori Keuangan
| Kolom | Tipe | Constraints |
|---|---|---|
| `id` | INT | PK, AI |
| `nama` | VARCHAR(255) | NOT NULL |
| `tipe` | ENUM | pemasukan/pengeluaran |
| `status` | ENUM | DEFAULT 'aktif' |

---

### 1.7 `master_sumber_dana` — Master Sumber Dana
| Kolom | Tipe | Constraints |
|---|---|---|
| `id` | INT | PK, AI |
| `nama` | VARCHAR(255) | NOT NULL |
| `saldo_awal` | DECIMAL(15,2) | DEFAULT 0 |
| `status` | ENUM | DEFAULT 'aktif' |

---

## 2. Tabel Transaksi

### 2.1 `transaksi_keuangan` — Catatan Keuangan Kas Umum
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `kode_transaksi` | VARCHAR(50) | UNIQUE | Auto-generate |
| `tanggal_transaksi` | DATE | NOT NULL | |
| `deskripsi` | TEXT | | Keterangan |
| `kehadiran_rotasi_id` | INT | FK | Link ke denda rotasi |
| `anggota_id` | INT | FK → anggota | Jika transaksi terkait anggota |
| `pinjaman_id` | INT | FK → pinjaman | Jika cicilan |
| `jumlah_pemasukan` | DECIMAL(15,2) | DEFAULT 0 | |
| `jumlah_pengeluaran` | DECIMAL(15,2) | DEFAULT 0 | |
| `sisa_saldo` | DECIMAL(15,2) | NOT NULL | Running balance |
| `jenis_transaksi` | ENUM | | pemasukan/pengeluaran/pinjaman/cicilan |
| `status_bayar` | ENUM | DEFAULT 'lunas' | lunas/belum_bayar/sebagian |
| `dibuat_oleh` | INT | FK → pengguna_sistem | |
| `created_at` | DATETIME | | |

**Index:** `idx_tanggal_transaksi`, `idx_jenis_transaksi`, `idx_anggota_id`, `idx_status_bayar`

---

### 2.2 `pinjaman` — Data Pinjaman
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `kode_pinjaman` | VARCHAR(50) | UNIQUE | Auto-generate |
| `anggota_id` | INT | FK → anggota | |
| `jumlah_pinjaman` | DECIMAL(15,2) | NOT NULL | |
| `bunga` | DECIMAL(15,2) | DEFAULT 0 | |
| `total_pinjaman` | DECIMAL(15,2) | NOT NULL | = jumlah + bunga |
| `sisa_pinjaman` | DECIMAL(15,2) | NOT NULL | |
| `tenor` | INT | | Jumlah cicilan |
| `cicilan_per_bulan` | DECIMAL(15,2) | | |
| `status` | ENUM | DEFAULT 'aktif' | aktif/lunas |
| `tanggal_pinjam` | DATE | | |
| `created_at` | DATETIME | | |

**Index:** `idx_anggota_id`, `idx_status`

---

### 2.3 `nota` — Nota/Kwitansi
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `kode_nota` | VARCHAR(50) | UNIQUE | Auto-generate |
| `nomor_struk` | VARCHAR(50) | UNIQUE | Auto-generate |
| `jenis_nota` | ENUM | DEFAULT 'umum' | |
| `total_nominal` | DECIMAL(15,2) | | |
| `status` | ENUM | DEFAULT 'selesai' | |
| `anggota_id` | INT | FK | |
| `transaksi_keuangan_id` | INT | FK | |
| `pinjaman_id` | INT | FK | |
| `created_at` | DATETIME | | |

---

## 3. Tabel Kehadiran

### 3.1 `kehadiran_kegiatan` — Absensi Kegiatan
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `kegiatan_id` | INT | FK → kegiatan | |
| `anggota_id` | INT | FK → anggota | |
| `status_kehadiran` | ENUM | | Hadir/Tidak Hadir |
| `jumlah_denda` | INT | DEFAULT 0 | |
| `status_pembayaran` | ENUM | DEFAULT 'belum_bayar' | belum_bayar/sebagian/lunas |
| `jumlah_dibayar` | INT | DEFAULT 0 | Partial payment |
| `sisa` | INT | DEFAULT 0 | Sisa denda |
| `catatan` | TEXT | | |
| `created_at` | DATETIME | | |

**Index:** `idx_kegiatan_id`, `idx_anggota_id`, `idx_status_pembayaran`

---

### 3.2 `jadwal_rotasi` — Jadwal Rotasi
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `jenis_rotasi_kode` | VARCHAR(50) | FK → jenis_rotasi | |
| `tanggal_rotasi` | DATE | NOT NULL | |
| `status` | ENUM | DEFAULT 'aktif' | aktif/selesai/batal |
| `created_at` | DATETIME | | |

**Index:** `idx_jenis_rotasi_kode`, `idx_tanggal_rotasi`

---

### 3.3 `rotasi` — Penugasan Anggota per Jadwal
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `jadwal_rotasi_id` | INT | FK → jadwal_rotasi | |
| `anggota_id` | INT | FK → anggota | |
| `status` | ENUM | DEFAULT 'terjadwal' | terjadwal/selesai |
| `created_at` | DATETIME | | |

**Index:** `idx_jadwal_rotasi_id`, `idx_anggota_id`

---

### 3.4 `kehadiran_rotasi` — Absensi Rotasi
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `rotasi_id` | INT | FK → rotasi | |
| `anggota_id` | INT | FK → anggota | |
| `status_kehadiran` | ENUM | | Hadir/Tidak Hadir/Tidak Membawa |
| `jumlah_denda` | INT | DEFAULT 0 | |
| `status_pembayaran` | ENUM | DEFAULT 'belum_bayar' | belum_bayar/sebagian/lunas |
| `jumlah_dibayar` | INT | DEFAULT 0 | Partial payment |
| `sisa` | INT | DEFAULT 0 | Sisa denda |
| `catatan` | TEXT | | |
| `created_at` | DATETIME | | |

**Index:** `idx_rotasi_id`, `idx_anggota_id`, `idx_status_pembayaran`

---

## 4. Tabel Pengaturan

### 4.1 `pengaturan_sistem` — Key-Value Settings
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `kunci` | VARCHAR(100) | UNIQUE | Nama setting |
| `nilai` | TEXT | | Nilai |
| `deskripsi` | VARCHAR(255) | | |
| `created_at` | DATETIME | | |
| `updated_at` | DATETIME | | |

**Contoh data:**
| kunci | nilai |
|---|---|
| `whatsapp_gateway_enabled` | `1` |
| `whatsapp_gateway_url` | `https://api.whatsapp.com/...` |
| `whatsapp_gateway_token` | `abc123...` |
| `denda_default_kehadiran` | `10000` |

---

### 4.2 `pengaturan_rotasi` — Konfigurasi per Jenis Rotasi
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `jenis_rotasi_kode` | VARCHAR(50) | FK → jenis_rotasi | |
| `kuota` | INT | DEFAULT 1 | Jumlah anggota per jadwal |
| `denda_default` | INT | DEFAULT 0 | |
| `pointer` | INT | | ID anggota terakhir ditugaskan |
| `urutan` | INT | DEFAULT 0 | Prioritas |
| `created_at` | DATETIME | | |

---

## 5. Tabel Riwayat

### 5.1 `riwayat_transaksi_anggota` — History Transaksi per Anggota
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `anggota_id` | INT | FK → anggota | |
| `transaksi_keuangan_id` | INT | FK | |
| `nota_id` | INT | FK | |
| `jenis_transaksi` | VARCHAR(50) | | pemasukan/pengeluaran/denda |
| `nominal` | DECIMAL(15,2) | | |
| `saldo_sebelum` | DECIMAL(15,2) | | |
| `saldo_sesudah` | DECIMAL(15,2) | | |
| `denda_dibayar` | DECIMAL(15,2) | DEFAULT 0 | |
| `pinjaman_dibayar` | DECIMAL(15,2) | DEFAULT 0 | |
| `keterangan` | TEXT | | |
| `dibuat_oleh` | INT | FK → pengguna_sistem | |
| `created_at` | DATETIME | | |

---

### 5.2 `riwayat_sayye` — Riwayat Jabatan/Sayye
| Kolom | Tipe | Constraints | Deskripsi |
|---|---|---|---|
| `id` | INT | PK, AI | |
| `anggota_id` | INT | FK | |
| `sayye_lama` | VARCHAR(255) | | |
| `sayye_baru` | VARCHAR(255) | | |
| `dibuat_oleh` | INT | FK | |
| `created_at` | DATETIME | | |

---

## 6. Entity Relationship Diagram (Text)

```
anggota ||--o{ kehadiran_kegiatan : hadir
anggota ||--o{ kehadiran_rotasi : hadir
anggota ||--o{ rotasi : ditugaskan
anggota ||--o{ transaksi_keuangan : transaksi
anggota ||--o{ pinjaman : pinjam
anggota ||--o{ riwayat_transaksi_anggota : riwayat

kegiatan ||--o{ kehadiran_kegiatan : dihadiri

jenis_rotasi ||--o{ jadwal_rotasi : punya
jenis_rotasi ||--o{ pengaturan_rotasi : dikonfigurasi

jadwal_rotasi ||--o{ rotasi : memuat

rotasi ||--o{ kehadiran_rotasi : diabsen

pengguna_sistem ||--o{ transaksi_keuangan : membuat
pengguna_sistem ||--o{ nota : membuat

transaksi_keuangan ||--o{ nota : punya
pinjaman ||--o{ transaksi_keuangan : dicicil
```

---

## 7. Migration History

| File | Tanggal | Deskripsi |
|---|---|---|
| `2025-05-31-000001_AddPartialPaymentColumnsAndIndexes.php` | 2025-05-31 | Tambah kolom `jumlah_dibayar`, `sisa`, index performa |
