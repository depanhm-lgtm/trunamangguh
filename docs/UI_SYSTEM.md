# Sistem UI Profesional — Pure CSS

## Prinsip

- **No bloated framework** — Hanya Bootstrap CSS untuk JS functionality (collapse, modal), semua styling custom
- **CSS Variables** — Semua warna, spacing, shadows diatur di satu file (`variables.css`)
- **Split per page** — Setiap halaman punya CSS sendiri (`keuangan.css`, `kehadiran.css`, dll.)
- **Consistent components** — Table, card, button, form, badge, alert pakai style sama di seluruh aplikasi

---

## Struktur CSS

```
public/assets/css/
├── core/
│   ├── variables.css     ← Design tokens (warna, spacing, shadow, radius)
│   └── reset.css         ← Minimal CSS reset + scrollbar styling
│
├── layout/
│   ├── base.css          ← App shell, header, content wrapper, grid
│   └── sidebar.css       ← Sidebar navigation, user profile, nav links
│
├── components/
│   ├── tables.css        ← Data table, badge, status, amount, pagination
│   ├── cards.css         ← Card, stat card, info card
│   ├── buttons.css       ← Primary, secondary, outline, ghost, danger, icon
│   ├── forms.css         ← Input, select, textarea, checkbox, search
│   └── alerts.css        ← Alert, toast, empty state
│
└── pages/
    ├── dashboard.css     ← Stats grid, activity list, chart container
    ├── keuangan.css      ← Finance stat cards, dana tabs, transaction table
    ├── kehadiran.css     ← Attendance matrix, fine summary, sticky column
    ├── rotasi.css        ← Schedule card, assignment list, rotation type colors
    └── anggota.css       ← Member profile, status badge, quick stats
```

---

## Color Scheme (Consistent)

```css
:root {
  --color-primary:     #2563eb;  /* Blue */
  --color-secondary:     #059669;  /* Green */
  --color-accent:        #f59e0b;  /* Amber */
  --color-danger:        #dc2626;  /* Red */
  --color-info:          #0284c7;  /* Sky Blue */
}
```

| Warna | Digunakan Untuk |
|---|---|
| **Primary (Blue)** | Link aktif, tombol utama, sidebar active, info |
| **Secondary (Green)** | Income, hadir, success, active status |
| **Accent (Amber)** | Warning, pending, denda |
| **Danger (Red)** | Expense, tidak hadir, delete, error |
| **Info (Sky)** | Notification, hint |

---

## Cara Pakai di View

### 1. Layout utama sudah include semua CSS global
File: `app/Views/admin/layouts/layout.php`

```html
<link href="assets/css/core/variables.css" rel="stylesheet">
<link href="assets/css/core/reset.css" rel="stylesheet">
<link href="assets/css/layout/base.css" rel="stylesheet">
<link href="assets/css/layout/sidebar.css" rel="stylesheet">
<link href="assets/css/components/...css" rel="stylesheet">
```

### 2. Tambah CSS per page di section view

```php
<?= $this->section('css') ?>
<link href="<?= base_url('assets/css/pages/keuangan.css') ?>" rel="stylesheet">
<?= $this->endSection() ?>
```

### 3. Gunakan class yang sudah tersedia

#### Table
```html
<div class="table-container">
  <div class="table-header">
    <h3 class="table-title">Daftar Transaksi</h3>
    <div class="table-actions">
      <button class="btn btn-primary"><i class="bi bi-plus"></i> Tambah</button>
    </div>
  </div>
  <table class="data-table">
    <thead>
      <tr>
        <th>Tanggal</th>
        <th>Keterangan</th>
        <th class="cell-number">Jumlah</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>01/06/2025</td>
        <td class="cell-name">Sumbangan Bulanan</td>
        <td class="amount amount-positive">Rp 500.000</td>
        <td><span class="badge badge-success">Lunas</span></td>
      </tr>
    </tbody>
  </table>
</div>
```

#### Card / Stat
```html
<div class="card">
  <div class="stat-card">
    <div class="stat-icon green"><i class="bi bi-arrow-down-circle"></i></div>
    <div class="stat-content">
      <div class="stat-value">Rp 2.500.000</div>
      <div class="stat-label">Total Pemasukan</div>
      <div class="stat-change up">+12% dari bulan lalu</div>
    </div>
  </div>
</div>
```

#### Form
```html
<div class="form-group">
  <label class="form-label">Nama Anggota <span class="required"></span></label>
  <input type="text" class="form-input" placeholder="Masukkan nama">
  <span class="form-error">Nama wajib diisi</span>
</div>
```

#### Button
```html
<button class="btn btn-primary">Simpan</button>
<button class="btn btn-outline">Batal</button>
<button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
```

#### Alert
```html
<div class="alert alert-success">
  <i class="bi bi-check-circle alert-icon"></i>
  <div class="alert-content">
    <div class="alert-title">Berhasil!</div>
    <div class="alert-message">Data telah disimpan.</div>
  </div>
</div>
```

---

## Perubahan dari Sistem Lama

| Sebelum | Sesudah |
|---|---|
| 1 file CSS besar (`desktop-layout.css`) | Split ke 12+ file terorganisir |
| Warna hardcoded di CSS | CSS Variables di `variables.css` |
| Table styling tidak konsisten | 1 component `tables.css` untuk semua tabel |
| Tidak ada page-specific CSS | Ada `pages/*.css` per domain |
| CSS di folder `ui/css/` | CSS di `public/assets/css/` (standard) |

---

## Keuntungan

1. **Mudah ganti tema** — Edit `variables.css` saja, semua halaman ikut berubah
2. **Mudah maintenance** — Cari style table = buka `tables.css`
3. **No conflict** — Page CSS tidak saling tumpang tindih
4. **Caching efisien** — Core CSS di-cache lama, page CSS bisa di-update terpisah
5. **Professional look** — Shadow halus, border tipis, radius konsisten, typography clean
