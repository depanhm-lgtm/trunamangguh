# Analisis Masalah Serius dalam Sistem TRYNAMMGH

> Dokumen ini adalah audit jujur terhadap codebase. Tujuannya bukan untuk menyalahkan, tetapi untuk memastikan sistem stabil sebelum production.

---

## Kategori A: MASALAH KRITIS (WAJIB Diperbaiki Sebelum Production)

### A1. Denormalisasi Data Berlebihan di Tabel `anggota`
**File:** `app/Models/AnggotaModel.php`
**Baris:** 18-28

**Masalah:** Tabel `anggota` menyimpan 11 kolom yang seharusnya dihitung on-the-fly atau disimpan di tabel terpisah:
```php
'total_ketidakhadiran', 'total_denda',
'saldo_kredit', 'total_hadir',
'total_denda_belum_bayar', 'total_denda_sudah_bayar',
'sisa_pinjaman', 'saldo_total', 'last_transaction_date',
'balance_credit'
```

**Risiko:**
- **Data inconsistency** — jika transaksi berhasil tapi update kolom ini gagal, data tidak sinkron
- **Update berantai** — setiap transaksi harus update 5-10 kolom di `anggota`
- **Phantom data** — angka yang ditampilkan mungkin tidak sesuai dengan riwayat transaksi

**Solusi:**
- Hapus kolom-kolom tersebut dari tabel `anggota`
- Hitung on-the-fly di Service Layer (pakai SUM/ COUNT query)
- Atau buat tabel `anggota_summary` yang di-refresh periodik (materialized view)

---

### A2. Session `isAdmin = true` untuk SEMUA User yang Login
**File:** `app/Controllers/AuthController.php`
**Baris:** 49

```php
'session->set([
    'isLoggedIn'=> true,
    'isAdmin'   => true,  // ← SEMUA user jadi admin!
]);
```

**Risiko:**
- BerandaController menggunakan `session('isAdmin')` untuk proteksi AJAX endpoint
- User dengan role `petugas` bisa bypass check dan akses semua data dashboard
- Ini adalah **security hole** — role-based filter di-route tidak cukup karena API endpoint juga di-proteksi via session

**Solusi:**
```php
'isAdmin' => in_array($user['peran'], ['admin', 'superadmin'], true),
```

---

### A3. `allowedFields` Model Tidak Sinkron dengan Migrasi Terbaru
**File:** `app/Models/KehadiranKegiatanModel.php`
**Baris:** 14-17

```php
protected $allowedFields = [
    'kode_kehadiran', 'anggota_id', 'kegiatan_id', 
    'status_kehadiran', 'jumlah_denda', 'status_pembayaran'
];
```

**Masalah:** Migrasi `2025-05-31-000001_AddPartialPaymentColumnsAndIndexes.php` menambah kolom `jumlah_dibayar` dan `sisa`, tapi tidak ada di `allowedFields`.

**Risiko:**
- Update partial payment akan **gagal silently** — kolom tidak ter-update karena Model mem-protect field
- Data `jumlah_dibayar` dan `sisa` tidak pernah tersimpan

**Solusi:**
```php
protected $allowedFields = [
    'kode_kehadiran', 'anggota_id', 'kegiatan_id', 
    'status_kehadiran', 'jumlah_denda', 'status_pembayaran',
    'jumlah_dibayar', 'sisa',  // ← TAMBAH INI
];
```

> **Note:** Saya perlu cek model lain juga untuk memastikan sinkron.

---

### A4. Soft Deletes Aktif tapi Tidak Konsisten
**File:** Berbagai Model

**Model dengan soft delete aktif:**
- `AnggotaModel` (`useSoftDeletes = true`)
- `PenggunaSistemModel` (`useSoftDeletes = true`)
- `MasterJenisKegiatanModel` (`useSoftDeletes = true`)
- `MasterKategoriKeuanganModel` (`useSoftDeletes = true`)
- `MasterSumberDanaModel` (`useSoftDeletes = true`)

**Model TANPA soft delete:**
- `TransaksiKeuanganModel` (tidak ada)
- `KehadiranKegiatanModel` (tidak ada)
- `KehadiranRotasiModel` (tidak ada)
- `PinjamanModel` (tidak ada)
- `KegiatanModel` (tidak ada)

**Risiko:**
- Data transaksi keuangan yang dihapus = **hilang permanen** (tidak bisa audit)
- Data kehadiran yang salah hapus = **history lenyap**
- Di sisi lain, `AnggotaModel` pakai soft delete tapi ada juga `status_member = 'archived'` — **duplikasi konsep**

**Solusi:**
- Transaksi keuangan WAJIB soft delete (audit requirement)
- Kehadiran WAJIB soft delete (history requirement)
- Hapus kolom `status_member = 'archived'` — gunakan soft delete saja

---

### A5. Nota Publik Tanpa Rate Limiting
**File:** `app/Controllers/NotaPublicController.php`

```php
public function show($kode)
{
    $nota = $notaModel->where('kode_nota', (string) $kode)->first();
```

**Risiko:**
- Kode nota formatnya prediktable (`NOTA-{timestamp}-{random}`)
- Attacker bisa brute-force kode nota untuk mengakses data orang lain
- Tidak ada rate limiting, IP blocking, atau CAPTCHA

**Solusi:**
- Tambah hash/UUID yang tidak prediktable untuk public access
- Atau tambah `anggota_id` verification via query parameter
- Atau gunakan signed URL dengan expiration

---

## Kategori B: MASALAH SERIUS (Perlu Perhatian Segera)

### B1. Model `AnggotaModel` Punya Business Logic (generateCodes)
**File:** `app/Models/AnggotaModel.php`
**Baris:** 30-44

```php
protected $beforeInsert = ['generateCodes'];

protected function generateCodes(array $data)
{
    $data['data']['kode_anggota'] = PembuatKode::generate('TM', 'anggota', 'kode_anggota');
    $data['data']['pin_unik'] = substr(str_shuffle("0123456789"), 0, 6);
    ...
}
```

**Masalah:** Model seharusnya pure data access. Logika generate kode dan PIN harusnya di Service.

**Risiko:**
- Jika ada 2 transaksi bersamaan, `PembuatKode::generate()` mungkin generate kode yang sama (race condition)
- PIN unik dengan `str_shuffle` — hanya 1 juta kombinasi (6 digit), bisa collision

**Solusi:**
- Pindahkan generateCodes ke `AnggotaService::tambahAnggota()`
- Gunakan UUID atau auto-increment untuk kode
- Tambah unique constraint di database

---

### B2. `PengaturanSistemModel::setVal()` Belum Ada!
**File:** `app/Services/FeatureToggle.php`
**Baris:** 83-84

```php
self::getModel()->setVal('feature_' . $featureName, '1');
```

**Masalah:** `PengaturanSistemModel` tidak punya method `setVal()`. Hanya punya `getVal()`.

**Risiko:**
- FeatureToggle::enable() akan **fatal error** — method tidak ditemukan
- Semua fitur toggle tidak bisa diaktifkan via code

**Solusi:**
Tambahkan ke `PengaturanSistemModel`:
```php
public function setVal(string $key, $value): bool
{
    $existing = $this->where('kunci', $key)->first();
    if ($existing) {
        return $this->update($existing['id'], ['nilai' => $value]);
    }
    return (bool) $this->insert(['kunci' => $key, 'nilai' => $value]);
}
```

---

### B3. `BaseController::getCurrentUserId()` Menggunakan `header()` + `exit`
**File:** `app/Controllers/BaseController.php`
**Baris:** 78-80

```php
header('Location: ' . base_url('/login'));
exit;
```

**Masalah:** Ini bukan pattern CI4 yang baik. Seharusnya menggunakan framework's Response object.

**Risiko:**
- Unit testing sulit (karena exit)
- Middleware/filter tidak bisa intercept
- CSRF/session mungkin tidak di-flush dengan benar

**Solusi:**
```php
// Tidak bisa return response dari protected method
// Solusi: throw exception yang di-handle oleh filter
throw new \CodeIgniter\Exceptions\PageNotFoundException('Login required');
// Atau: simpan di session flash dan redirect di controller
```

---

### B4. `SetupController` — Raw SQL + `echo` Langsung
**File:** `app/Controllers/SetupController.php`

**Masalah:**
1. Controller mengandung raw SQL `CREATE TABLE` yang mungkin tidak sinkron dengan migrasi CI4
2. Menggunakan `echo` langsung (bukan return view/response)
3. Raw SQL tidak pakai Query Builder — SQL injection risk meski di controller internal

**Risiko:**
- Schema di SetupController ≠ schema di Migration = inkonsistensi
- Tidak bisa rollback Setup (tidak ada down migration)
- Kalau DB crash di tengah setup, tabel bisa setengah jadi

**Solusi:**
- Hapus SetupController — gunakan `php spark migrate` + `php spark db:seed` saja
- Atau: pindahkan semua SQL ke Migration file yang proper

---

### B5. Controller Masih Punya Terlalu Banyak Dependency
**File:** `app/Controllers/RingkasanController.php`, `KeuanganAnggotaController.php`, `KehadiranController.php`

**RingkasanController masih punya:**
```php
protected $anggotaModel;
protected $kehadiranKegiatanModel;
protected $kehadiranRotasiModel;
protected $pinjamanModel;
protected $keuanganModel;
protected $kegiatanModel;
protected $notaModel;
```

**Masalah:** Setelah refactoring ke Service, controller seharusnya tidak perlu langsung akses Model. Tapi beberapa controller masih menyimpan 7+ model property.

**Risiko:**
- Developer lain bisa tergoda untuk query langsung di controller (bypass Service)
- Maintenance susah — tidak jelas mana yang seharusnya via Service, mana langsung

**Solusi:**
- RingkasanController hanya butuh `$laporanService`, `$dendaService`, `$anggotaModel` (untuk find)
- Hapus property model yang tidak perlu

---

### B6. Debug Code Masih Ada di Production
**File:** `app/Controllers/KehadiranController.php`
**Baris:** 549

```php
log_message('error', 'Col widths: ' . json_encode($colWidths));
```

**Masalah:** Ini adalah debug code yang seharusnya dihapus sebelum production. Log level `error` untuk info debug = polusi log.

---

## Kategori C: MASALAH MENENGAH (Technical Debt)

### C1. `PengaturanSistemModel::getVal()` Casting Tidak Lengkap
**File:** `app/Models/PengaturanSistemModel.php`
**Baris:** 28-40

```php
public function getVal($key, $default = null)
{
    $item = $this->where('kunci', $key)->first();
    if (!$item) return $default;  // ← Tidak ada type cast untuk default
    switch ($item['tipe']) {
        case 'number': return (float)$item['nilai'];
        case 'boolean': return filter_var(...);
        case 'json': return json_decode(...);
        default: return $item['nilai'];
    }
}
```

**Masalah:** Jika `$item['tipe']` null atau tidak di-set, selalu return string.

---

### C2. `KehadiranKegiatanModel` Tidak Punya `useSoftDeletes`
**File:** `app/Models/KehadiranKegiatanModel.php`

```php
class KehadiranKegiatanModel extends Model
{
    protected $table = 'kehadiran_kegiatan';
    // Tidak ada useSoftDeletes!
```

**Masalah:** Data absensi yang salah hapus = lenyap permanen. Padahal ini data audit yang penting.

---

### C3. `AnggotaModel` — `generateNomorAbsen()` Tidak Thread-Safe
**File:** `app/Models/AnggotaModel.php`
**Baris:** 46-50

```php
public function generateNomorAbsen()
{
    $last = $this->orderBy('CAST(nomor_absen AS UNSIGNED)', 'DESC')->first();
    return ($last ? $last['nomor_absen'] : 0) + 1;
}
```

**Masalah:** Race condition — 2 user insert bersamaan bisa dapat nomor yang sama.

**Solusi:** Gunakan auto-increment atau row-level locking.

---

### C4. View Layout duplikat (`layout.php` dan `footer.php`)
**File:** `app/Views/admin/layouts/`

Ada 2 file layout yang isinya mirip:
- `layout.php`
- `footer.php`

**Masalah:** Perubahan menu harus di-update di 2 tempat. Risk inkonsistensi.

---

## Kategori D: MASALAH MINOR (Polishing)

### D1. Beberapa Controller tidak pakai `use` namespace untuk Models
Contoh: `KeuanganController.php` line 28:
```php
$this->anggotaModel = new \App\Models\AnggotaModel();
```
Tapi di controller lain pakai `use App\Models\AnggotaModel;` di atas.

### D2. `KegiatanController` tidak punya soft delete
Padahal controller ada method `hapus($id)` yang bisa menghapus data kegiatan permanen.

### D3. `NotaService::generate()` punya 25+ kolom default
Ini acceptable tapi bisa dibuat lebih clean dengan array helper.

---

## Ringkasan Severity

| Severity | Jumlah | Item |
|---|---|---|
| **Kritis (A)** | 5 | Denormalisasi, Session isAdmin, allowedFields, Soft Deletes inconsistency, Nota public brute force |
| **Serius (B)** | 6 | generateCodes di Model, setVal missing, header/exit, SetupController raw SQL, Controller dependencies, Debug code |
| **Menengah (C)** | 4 | Casting, No soft deletes, Race condition, Layout duplikat |
| **Minor (D)** | 3 | Namespace inconsistency, No soft delete kegiatan, NotaService verbosity |

---

## Rekomendasi Prioritas Perbaikan

### Sprint 1 (Minggu Ini)
1. **A2** — Fix `isAdmin` di AuthController (1 baris)
2. **A3** — Tambah `jumlah_dibayar` dan `sisa` ke allowedFields (2 baris)
3. **B2** — Tambah `setVal()` ke PengaturanSistemModel (10 baris)
4. **B6** — Hapus debug log_message (1 baris)

### Sprint 2 (Minggu Depan)
5. **A4** — Audit semua Model, aktifkan soft delete untuk transaksi & kehadiran
6. **B1** — Pindahkan generateCodes dari Model ke Service
7. **B5** — Bersihkan dependency Model yang tidak perlu di Controller

### Sprint 3 (Bulan Depan)
8. **A1** — Hapus kolom denormalized dari tabel anggota, hitung on-the-fly
9. **A5** — Tambah rate limiting / signed URL untuk nota publik
10. **B3** — Fix BaseController redirect pattern
