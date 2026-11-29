# 10 Referensi Penerapan CodeIgniter 4 Profesional

## 1. Repository Pattern — CI4 dengan Filtering Dinamis
- **URL:** https://github.com/agungsugiarto/codeigniter4-repository
- **Relevan:** Implementasi Repository Pattern di CI4 yang memungkinkan filtering data berdasarkan parameter request secara dinamis. Memberikan inspirasi untuk mengubah Model murni (data access) agar bisa di-query dengan Criteria/Scope pattern.
- **Poin Kunci:** Separation of concern antara data access dan business logic; reusable query criteria.

## 2. Sistem Koperasi Simpan Pinjam (SIKOSIPI)
- **URL:** https://github.com/bjn-squad/sikosipi
- **Relevan:** Sistem koperasi dengan modul simpan pinjam, anggota, dan transaksi keuangan. Mirip dengan domain bisnis proyek ini (anggota, pinjaman, pembayaran).
- **Poin Kunci:** Struktur modul anggota, peminjaman, dan pelunasan cicilan bisa jadi referensi alur bisnis.

## 3. Sistem Informasi Koperasi (SIKOPERASI)
- **URL:** https://github.com/Inogalwargan/sikoperasi
- **Relevan:** Sistem koperasi berbasis CI dengan AdminLTE, mengelola data anggota, simpan & pinjam, serta rekap keuangan.
- **Poin Kunci:** Multi-role access (admin vs user), laporan rekap keuangan, pengelolaan anggota.

## 4. Sistem Koperasi dengan Multi Auth (KSP-Codeigniter4)
- **URL:** https://github.com/ArsaLabs/KSP-Codeigniter4
- **Relevan:** Contoh penerapan multi-auth di CI4 untuk sistem koperasi. Relevan untuk peran superadmin/admin/petugas.
- **Poin Kunci:** Multi-authentication, role-based access control (RBAC), modul keuangan dasar.

## 5. Payment App dengan Midtrans — CI4
- **URL:** https://github.com/dzulfiardev/payment-app-midtrans-codeigniter4
- **Relevan:** Aplikasi pembayaran dengan gateway Midtrans di CI4, termasuk multi-user dan riwayat transaksi.
- **Poin Kunci:** Integrasi payment gateway, pencatatan transaksi, manajemen multi-user.

## 6. CodeIgniter 4 Accounts — Multi-Service
- **URL:** https://github.com/tattersoftware/codeigniter4-accounts
- **Relevan:** Library CI4 untuk manajemen akun multi-service, bisa jadi referensi arsitektur user management.
- **Poin Kunci:** Abstraksi user/account, reusable service layer.

## 7. DDD Album Module — CI4 dengan Tactical Pattern
- **URL:** https://github.com/samsonasik/ci4-album
- **Relevan:** Modul Album CI4 yang menerapkan Domain Driven Design (DDD) dengan Tactical Pattern (Repository, Service, Entity).
- **Poin Kunci:** Service Layer yang benar-benar terpisah dari Controller; Entity-Repository-Service pattern.

## 8. Expense Manager — CI3/CI4
- **URL:** https://sourceforge.net/projects/php-expense-manager/
- **Relevan:** Sistem manajemen pengeluaran multi-user dengan permission level. Mirip dengan tracking pemasukan/pengeluaran di modul keuangan.
- **Poin Kunci:** Multi-user level, permission-based action, laporan cash flow.

## 9. Web-Based Cashier & Accounting System (ResearchGate)
- **URL:** https://www.researchgate.net/publication/384473052
- **Relevan:** Penelitian akademik tentang sistem kasir & akuntansi berbasis web menggunakan CI4 dengan metode RAD.
- **Poin Kunci:** Arsitektur sistem akuntansi (pemasukan, pengeluaran, saldo), metodologi pengembangan RAD.

## 10. CI4 Official Documentation — Database Transactions
- **URL:** https://codeigniter.com/user_guide/database/transactions.html
- **Relevan:** Dokumentasi resmi CI4 tentang transaksi database. Fundamental untuk sistem keuangan, denda, dan rotasi yang harus atomic.
- **Poin Kunci:** `transStart()`, `transComplete()`, `transRollback()`; transaction nesting; manual vs automatic mode.

---

## Kesimpulan Arsitektur Umum dari Referensi

| Aspek | Praktik Terbaik |
|---|---|
| **Controller** | Thin — hanya validasi input, panggil Service, return view/JSON |
| **Service** | Business logic utama, transaksi DB, koordinasi antar model |
| **Model** | Pure data access — find, insert, update, delete; tidak ada logic bisnis |
| **Repository** | Layer antara Model dan Service (opsional, tapi direkomendasikan) |
| **Filter** | Auth & Role sebelum Controller; CSRF global dengan except API |
| **Routes** | HTTP verb yang benar (GET read, POST create/update, DELETE/POST delete) |
| **Transaction** | Selalu gunakan transaksi untuk operasi multi-tabel (keuangan, denda, rotasi) |
