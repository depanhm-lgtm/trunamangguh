# Rancangan Database: keuangan_anggota

## Tujuan
Tabel ini menjadi **single source of truth** untuk status keuangan anggota (saldo, total denda, sisa pinjaman) agar dashboard tidak perlu melakukan JOIN berat setiap kali load.

---

## Schema

```sql
CREATE TABLE keuangan_anggota (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    anggota_id          INT NOT NULL,
    saldo_total         INT DEFAULT 0 COMMENT 'Saldo kas anggota',
    total_denda         INT DEFAULT 0 COMMENT 'Total denda (kegiatan + rotasi)',
    denda_kegiatan      INT DEFAULT 0 COMMENT 'Breakdown denda kehadiran kegiatan',
    denda_rotasi        INT DEFAULT 0 COMMENT 'Breakdown denda rotasi',
    sisa_pinjaman       INT DEFAULT 0 COMMENT 'Sisa tagihan pinjaman aktif',
    total_dibayar       INT DEFAULT 0 COMMENT 'Total pembayaran denda yang sudah masuk',
    last_calculated_at  DATETIME DEFAULT NULL COMMENT 'Timestamp perhitungan terakhir',
    created_at          DATETIME DEFAULT NOW(),
    updated_at          DATETIME DEFAULT NOW(),

    UNIQUE KEY uk_anggota (anggota_id),
    INDEX idx_last_calculated (last_calculated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Field Detail

| Field | Tipe | Default | Deskripsi |
|-------|------|---------|-----------|
| `id` | INT PK AI | - | ID unik |
| `anggota_id` | INT FK | - | Referensi ke `anggota.id` |
| `saldo_total` | INT | 0 | Saldo kas anggota (dari transaksi_keuangan anggota) |
| `total_denda` | INT | 0 | `denda_kegiatan` + `denda_rotasi` |
| `denda_kegiatan` | INT | 0 | SUM denda dari `kehadiran_kegiatan` (jumlah_denda) |
| `denda_rotasi` | INT | 0 | SUM denda dari `kehadiran_rotasi` (jumlah_denda) |
| `sisa_pinjaman` | INT | 0 | SUM `sisa_tagihan` dari `pinjaman` WHERE status='aktif' |
| `total_dibayar` | INT | 0 | SUM `jumlah_dibayar` dari semua denda |
| `last_calculated_at` | DATETIME | NULL | Waktu recalculate terakhir |

---

## Flow Sinkronisasi

### Trigger Recalculate
`KeuanganAnggotaCacheService::recalculate($anggota_id)` dipanggil setelah:

1. **Pembayaran denda** — `DendaService::bayarDenda()`
2. **Input kehadiran kegiatan** — `AbsensiService::perbaruiStatusKegiatan()`
3. **Tandai kehadiran rotasi** — `RotasiService::tandaiKehadiranRotasi()`
4. **Perubahan pinjaman** — `KeuanganAnggotaService::bayarPinjaman()` atau cicilan
5. **Backfill rotasi** — `SinkronisasiRotasiService::backfillKehadiranRotasi()`

### Logika Recalculate

```php
public function recalculate(int $anggotaId): void
{
    $db = \Config\Database::connect();

    // 1. Denda kegiatan
    $dendaKegiatan = (int) ($db->table('kehadiran_kegiatan')
        ->selectSum('jumlah_denda')
        ->where('anggota_id', $anggotaId)
        ->first()['jumlah_denda'] ?? 0);

    // 2. Denda rotasi
    $dendaRotasi = (int) ($db->table('kehadiran_rotasi')
        ->selectSum('kehadiran_rotasi.jumlah_denda')
        ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
        ->where('rotasi.anggota_id', $anggotaId)
        ->first()['jumlah_denda'] ?? 0);

    // 3. Pinjaman aktif
    $pinjaman = (int) ($db->table('pinjaman')
        ->selectSum('sisa_tagihan')
        ->where('anggota_id', $anggotaId)
        ->where('status', 'aktif')
        ->first()['sisa_tagihan'] ?? 0);

    // 4. Total dibayar
    $dibayar = (int) ($db->table('kehadiran_kegiatan')
        ->selectSum('jumlah_dibayar')
        ->where('anggota_id', $anggotaId)
        ->first()['jumlah_dibayar'] ?? 0);
    $dibayar += (int) ($db->table('kehadiran_rotasi')
        ->selectSum('jumlah_dibayar')
        ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
        ->where('rotasi.anggota_id', $anggotaId)
        ->first()['jumlah_dibayar'] ?? 0);

    // 5. Update / Insert
    $existing = $db->table('keuangan_anggota')->where('anggota_id', $anggotaId)->first();
    $data = [
        'total_denda' => $dendaKegiatan + $dendaRotasi,
        'denda_kegiatan' => $dendaKegiatan,
        'denda_rotasi' => $dendaRotasi,
        'sisa_pinjaman' => $pinjaman,
        'total_dibayar' => $dibayar,
        'last_calculated_at' => date('Y-m-d H:i:s'),
    ];

    if ($existing) {
        $db->table('keuangan_anggota')->where('anggota_id', $anggotaId)->update($data);
    } else {
        $data['anggota_id'] = $anggotaId;
        $data['saldo_total'] = 0; // TODO: hitung dari ledger
        $data['created_at'] = date('Y-m-d H:i:s');
        $db->table('keuangan_anggota')->insert($data);
    }
}
```

---

## Keuntungan Arsitektur

| Sebelum | Sesudah |
|---------|---------|
| Dashboard query 3-4 JOIN tiap load | Dashboard read 1 row O(1) |
| Ringkasan denda hitung real-time | Ringkasan denda read cached |
| Risk N+1 query | Single point update |
| Tidak ada history saldo | `last_calculated_at` tracking |

---

## Catatan Implementasi

- **Tidak wajib immediate create.** Bisa diimplementasikan nanti ketika data > 10.000 record.
- Jika tabel ini dibuat, `KeuanganAnggotaModel` yang existing (merujuk ke tabel `keuangan_anggota`) akan otomatis berfungsi.
- Service `KeuanganAnggotaCacheService` belum ada dan perlu dibuat.
