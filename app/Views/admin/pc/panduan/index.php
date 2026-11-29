<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="bi bi-book-half me-2"></i>Panduan Pengguna Admin</h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="row">
        <!-- Sidebar Nav -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow position-sticky" style="top:20px;">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold"><i class="bi bi-list-nested me-2"></i>Daftar Isi</h6>
                </div>
                <div class="list-group list-group-flush" id="manual-nav">
                    <a href="#pendahuluan" class="list-group-item list-group-item-action active">1. Pendahuluan</a>
                    <a href="#login" class="list-group-item list-group-item-action">2. Login & Dashboard</a>
                    <a href="#anggota" class="list-group-item list-group-item-action">3. Manajemen Anggota</a>
                    <a href="#kegiatan" class="list-group-item list-group-item-action">4. Manajemen Kegiatan</a>
                    <a href="#kehadiran" class="list-group-item list-group-item-action">5. Kehadiran</a>
                    <a href="#rotasi" class="list-group-item list-group-item-action">6. Sistem Rotasi</a>
                    <a href="#keuangan" class="list-group-item list-group-item-action">7. Manajemen Keuangan</a>
                    <a href="#keuangan-anggota" class="list-group-item list-group-item-action">8. Keuangan Anggota</a>
                    <a href="#laporan" class="list-group-item list-group-item-action">9. Laporan & Ekspor</a>
                    <a href="#pengaturan" class="list-group-item list-group-item-action">10. Pengaturan</a>
                    <a href="#tips" class="list-group-item list-group-item-action">11. Tips & Troubleshooting</a>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="col-lg-9">
            <!-- 1. Pendahuluan -->
            <div class="card shadow mb-4 manual-section" id="pendahuluan">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-info-circle-fill me-2"></i>1. Pendahuluan</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Selamat datang di Panduan Pengguna Admin Absen Truna!</strong> Panduan ini akan membantu Anda memahami setiap fitur dan cara penggunaan sistem secara optimal.
                    </div>
                    <h6 class="font-weight-bold text-primary">Tentang Sistem</h6>
                    <p>Absen Truna adalah sistem manajemen organisasi terintegrasi yang dirancang khusus untuk organisasi Truna. Sistem ini mencakup:</p>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Manajemen Data Anggota</li>
                                <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Pencatatan Kehadiran</li>
                                <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Sistem Rotasi Tugas</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Manajemen Keuangan</li>
                                <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Pengelolaan Denda & Pinjaman</li>
                                <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Laporan & Ekspor Data</li>
                            </ul>
                        </div>
                    </div>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Perhatian:</strong> Pastikan Anda memiliki hak akses admin sebelum mengakses menu tertentu. Beberapa fitur mungkin terbatas berdasarkan peran pengguna.
                    </div>
                </div>
            </div>

            <!-- 2. Login & Dashboard -->
            <div class="card shadow mb-4 manual-section" id="login">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-box-arrow-in-right me-2"></i>2. Login & Dashboard</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Proses Login</h6>
                    <ol class="mb-3">
                        <li>Buka halaman login melalui URL <code><?= base_url('login') ?></code></li>
                        <li>Masukkan <strong>Username</strong> dan <strong>Password</strong> yang telah diberikan</li>
                        <li>Klik tombol <span class="badge bg-primary">Login</span></li>
                        <li>Jika berhasil, Anda akan diarahkan ke halaman Dashboard Admin</li>
                    </ol>
                    <div class="alert alert-danger">
                        <i class="bi bi-shield-lock me-2"></i><strong>Keamanan:</strong> Jangan bagikan password Anda kepada siapapun. Ganti password secara berkala melalui menu Pengaturan.
                    </div>

                    <h6 class="font-weight-bold text-primary mt-4">B. Tampilan Dashboard</h6>
                    <p>Dashboard utama menampilkan ringkasan data organisasi secara real-time:</p>
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr><th>Komponen</th><th>Keterangan</th></tr>
                        </thead>
                        <tbody>
                            <tr><td><i class="bi bi-people text-primary"></i> Total Anggota</td><td>Jumlah anggota aktif dalam organisasi</td></tr>
                            <tr><td><i class="bi bi-calendar-check text-success"></i> Kegiatan</td><td>Total kegiatan yang telah tercatat</td></tr>
                            <tr><td><i class="bi bi-cash-coin text-warning"></i> Transaksi</td><td>Jumlah transaksi keuangan yang tercatat</td></tr>
                            <tr><td><i class="bi bi-graph-up text-info"></i> Kehadiran</td><td>Persentase kehadiran anggota bulan ini</td></tr>
                        </tbody>
                    </table>

                    <h6 class="font-weight-bold text-primary mt-4">C. Navigasi Sidebar</h6>
                    <p>Menu navigasi terletak di sisi kiri dengan struktur:</p>
                    <ul>
                        <li><strong>Dashboard</strong> - Halaman utama ringkasan</li>
                        <li><strong>Anggota</strong> - Kelola data anggota</li>
                        <li><strong>Kegiatan</strong> - Kelola kegiatan organisasi</li>
                        <li><strong>Kehadiran</strong> - Submenu: Kehadiran & Rotasi</li>
                        <li><strong>Keuangan</strong> - Submenu: Kas, Anggota, Laporan</li>
                        <li><strong>Pengaturan</strong> - Konfigurasi sistem</li>
                    </ul>
                </div>
            </div>

            <!-- 3. Manajemen Anggota -->
            <div class="card shadow mb-4 manual-section" id="anggota">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-people-fill me-2"></i>3. Manajemen Anggota</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Menambah Anggota Baru</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Anggota</strong> di sidebar, pilih <strong>Daftar Anggota</strong></li>
                        <li>Klik tombol <span class="badge bg-success"><i class="bi bi-plus-lg"></i> Tambah Anggota</span></li>
                        <li>Isi formulir dengan data lengkap anggota:
                            <ul>
                                <li><strong>Nama Lengkap</strong> - Nama sesuai KTP</li>
                                <li><strong>Nomor Absen</strong> - Nomor unik anggota</li>
                                <li><strong>Status</strong> - Aktif, Pending, atau Arsip</li>
                                <li><strong>Kontak</strong> - Nomor telepon dan email</li>
                                <li><strong>Alamat</strong> - Alamat lengkap anggota</li>
                            </ul>
                        </li>
                        <li>Klik <span class="badge bg-primary">Simpan</span></li>
                    </ol>
                    <div class="alert alert-info">
                        <i class="bi bi-lightbulb me-2"></i><strong>Tip:</strong> Nomor absen harus unik. Sistem akan memberi peringatan jika nomor absen sudah digunakan.
                    </div>

                    <h6 class="font-weight-bold text-primary mt-4">B. Mengubah Data Anggota</h6>
                    <ol class="mb-3">
                        <li>Buka daftar anggota melalui menu <strong>Anggota</strong></li>
                        <li>Cari anggota yang ingin diubah menggunakan kolom pencarian</li>
                        <li>Klik tombol <span class="badge bg-warning text-dark"><i class="bi bi-pencil"></i></span> pada baris anggota</li>
                        <li>Ubah data yang diperlukan di formulir edit</li>
                        <li>Klik <span class="badge bg-primary">Update</span></li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">C. Mengarsipkan / Menonaktifkan Anggota</h6>
                    <ol class="mb-3">
                        <li>Buka daftar anggota</li>
                        <li>Klik tombol <span class="badge bg-secondary"><i class="bi bi-archive"></i></span> untuk mengarsipkan</li>
                        <li>Anggota yang diarsipkan tidak akan muncul di daftar aktif tetapi datanya tetap tersimpan</li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">D. Status Anggota</h6>
                    <table class="table table-bordered table-sm">
                        <thead class="table-light"><tr><th>Status</th><th>Arti</th><th>Icon</th></tr></thead>
                        <tbody>
                            <tr><td><span class="badge bg-success">Aktif</span></td><td>Anggota aktif berpartisipasi dalam organisasi</td><td><i class="bi bi-check-circle-fill text-success"></i></td></tr>
                            <tr><td><span class="badge bg-warning text-dark">Pending</span></td><td>Anggota menunggu persetujuan</td><td><i class="bi bi-clock-fill text-warning"></i></td></tr>
                            <tr><td><span class="badge bg-secondary">Arsip</span></td><td>Anggota tidak aktif, data tersimpan</td><td><i class="bi bi-archive-fill text-secondary"></i></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 4. Manajemen Kegiatan -->
            <div class="card shadow mb-4 manual-section" id="kegiatan">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-calendar-event-fill me-2"></i>4. Manajemen Kegiatan</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Membuat Kegiatan Baru</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Kegiatan</strong> di sidebar</li>
                        <li>Klik tombol <span class="badge bg-success"><i class="bi bi-plus-lg"></i> Tambah Kegiatan</span></li>
                        <li>Isi detail kegiatan:
                            <ul>
                                <li><strong>Nama Kegiatan</strong> - Nama lengkap kegiatan</li>
                                <li><strong>Jenis Kegiatan</strong> - Pilih jenis dari dropdown</li>
                                <li><strong>Tanggal Kegiatan</strong> - Pilih tanggal pelaksanaan</li>
                                <li><strong>Keterangan</strong> - Deskripsi kegiatan (opsional)</li>
                            </ul>
                        </li>
                        <li>Klik <span class="badge bg-primary">Simpan Kegiatan</span></li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">B. Jenis-Jenis Kegiatan</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light"><tr><th>Jenis</th><th>Keterangan</th></tr></thead>
                            <tbody>
                                <tr><td><span class="badge bg-info">Rapat Rutin</span></td><td>Pertemuan rutin organisasi</td></tr>
                                <tr><td><span class="badge bg-primary">Kegiatan Khusus</span></td><td>Acara atau kegiatan khusus organisasi</td></tr>
                                <tr><td><span class="badge bg-warning text-dark">Dudonan Banten</span></td><td>Jadwal rotasi jaga/banten</td></tr>
                                <tr><td><span class="badge bg-success">Dudonan Mendak</span></td><td>Jadwal rotasi tugas lainnya</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>Setiap kegiatan yang dibuat akan otomatis muncul di menu Kehadiran untuk dicatat kehadiran anggota.
                    </div>

                    <h6 class="font-weight-bold text-primary mt-4">C. Mengelola Kegiatan</h6>
                    <ul>
                        <li><strong>Edit:</strong> Klik tombol <i class="bi bi-pencil text-warning"></i> untuk mengubah data kegiatan</li>
                        <li><strong>Hapus:</strong> Klik tombol <i class="bi bi-trash text-danger"></i> untuk menghapus kegiatan. Data kehadiran terkait juga akan terhapus.</li>
                        <li><strong>Filter:</strong> Gunakan filter tanggal untuk mencari kegiatan pada periode tertentu</li>
                    </ul>
                </div>
            </div>

            <!-- 5. Kehadiran -->
            <div class="card shadow mb-4 manual-section" id="kehadiran">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-clipboard-check me-2"></i>5. Kehadiran</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Kehadiran Kegiatan</h6>
                    <p>Menu ini digunakan untuk mencatat kehadiran anggota pada setiap kegiatan yang telah dibuat.</p>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Kehadiran</strong> - <strong>Kehadiran Kegiatan</strong></li>
                        <li>Pilih <strong>Kegiatan</strong> dari dropdown</li>
                        <li>Pilih <strong>Tanggal</strong> kehadiran</li>
                        <li>Untuk setiap anggota, pilih status:
                            <ul>
                                <li><span class="badge bg-success">Hadir</span> - Anggota hadir</li>
                                <li><span class="badge bg-danger">Tidak Hadir</span> - Anggota tidak hadir (denda berlaku)</li>
                                <li><span class="badge bg-warning text-dark">Izin</span> - Anggota izin (denda mungkin berlaku)</li>
                                <li><span class="badge bg-secondary">Sakit</span> - Anggota sakit</li>
                            </ul>
                        </li>
                        <li>Klik <span class="badge bg-primary">Simpan Kehadiran</span></li>
                    </ol>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i><strong>Penting:</strong> Denda akan otomatis dihitung berdasarkan jenis kegiatan dan status kehadiran. Pastikan data tersimpan dengan benar.
                    </div>

                    <h6 class="font-weight-bold text-primary mt-4">B. Kehadiran Rotasi</h6>
                    <p>Catat kehadiran anggota pada jadwal rotasi tugas:</p>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Kehadiran</strong> - <strong>Kehadiran Rotasi</strong></li>
                        <li>Pilih <strong>Jadwal Rotasi</strong> yang tersedia</li>
                        <li>Tandai anggota yang hadir dan yang tidak hadir</li>
                        <li>Sistem akan menghitung denda otomatis untuk yang tidak hadir</li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">C. Denda Kehadiran</h6>
                    <p>Denda dihitung berdasarkan aturan organisasi:</p>
                    <ul>
                        <li><strong>Denda Kegiatan:</strong> Jumlah tetap per kegiatan untuk yang tidak hadir tanpa keterangan</li>
                        <li><strong>Denda Rotasi:</strong> Sesuai jenis rotasi (Mekemit, Nunas, Malang, dll.)</li>
                        <li><strong>Denda Ambu:</strong> Khusus untuk Pesuan Ambu yang tidak membawa perlengkapan</li>
                    </ul>
                </div>
            </div>

            <!-- 6. Sistem Rotasi -->
            <div class="card shadow mb-4 manual-section" id="rotasi">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-arrow-repeat me-2"></i>6. Sistem Rotasi</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Jenis-Jenis Rotasi</h6>
                    <p>Sistem rotasi mengatur penugasan anggota secara bergilir. Berikut jenis rotasi yang tersedia:</p>
                    <table class="table table-bordered table-sm">
                        <thead class="table-light"><tr><th>Jenis Rotasi</th><th>Keterangan</th></tr></thead>
                        <tbody>
                            <tr><td><span class="badge bg-primary">Mekemit</span></td><td>Penjagaan atau tugas keamanan organisasi</td></tr>
                            <tr><td><span class="badge bg-info">Nunas</span></td><td>Tugas mengumpulkan atau meminta sesuatu</td></tr>
                            <tr><td><span class="badge bg-warning text-dark">Malang</span></td><td>Tugas kebersihan atau maintenance</td></tr>
                            <tr><td><span class="badge bg-success">Pesuan Ambu</span></td><td>Penugasan membawa perlengkapan/ambu</td></tr>
                            <tr><td><span class="badge bg-secondary">Dudonan Banten</span></td><td>Jadwal jaga banten atau altar</td></tr>
                            <tr><td><span class="badge bg-dark">Dudonan Mendak</span></td><td>Jadwal tugas lainnya</td></tr>
                        </tbody>
                    </table>

                    <h6 class="font-weight-bold text-primary mt-4">B. Membuat Jadwal Rotasi</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Kehadiran</strong> - <strong>Sistem Rotasi</strong></li>
                        <li>Klik tombol <span class="badge bg-success"><i class="bi bi-plus-lg"></i> Tambah Jadwal</span></li>
                        <li>Pilih <strong>Jenis Rotasi</strong> dari dropdown</li>
                        <li>Pilih <strong>Tanggal Mulai</strong> dan <strong>Tanggal Selesai</strong></li>
                        <li>Pilih anggota yang akan ditugaskan (bisa multiple)</li>
                        <li>Klik <span class="badge bg-primary">Simpan Jadwal</span></li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">C. Mengelola Jadwal Rotasi</h6>
                    <ul>
                        <li><strong>Lihat Jadwal:</strong> Tampilkan dalam mode kalender atau tabel</li>
                        <li><strong>Edit:</strong> Ubah anggota atau tanggal jadwal yang sudah dibuat</li>
                        <li><strong>Hapus:</strong> Hapus jadwal yang sudah tidak relevan</li>
                        <li><strong>Filter:</strong> Filter berdasarkan jenis rotasi atau periode tanggal</li>
                    </ul>
                    <div class="alert alert-info">
                        <i class="bi bi-lightbulb me-2"></i><strong>Tip:</strong> Sistem akan memberi peringatan jika ada anggota yang ditugaskan pada dua rotasi bersamaan.
                    </div>
                </div>
            </div>

            <!-- 7. Manajemen Keuangan -->
            <div class="card shadow mb-4 manual-section" id="keuangan">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-wallet2 me-2"></i>7. Manajemen Keuangan</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Kas Umum (Dana Kas)</h6>
                    <p>Menu ini mencatat semua transaksi keuangan organisasi secara keseluruhan.</p>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Keuangan</strong> - <strong>Kas Umum</strong></li>
                        <li>Lihat ringkasan saldo kas terkini</li>
                        <li>Untuk mencatat transaksi baru, klik tombol yang sesuai:
                            <ul>
                                <li><span class="badge bg-success"><i class="bi bi-plus-lg"></i> Pemasukan</span> - Catat uang masuk</li>
                                <li><span class="badge bg-danger"><i class="bi bi-dash-lg"></i> Pengeluaran</span> - Catat uang keluar</li>
                            </ul>
                        </li>
                        <li>Isi detail transaksi: tanggal, jumlah, keterangan, dan kategori</li>
                        <li>Klik <span class="badge bg-primary">Simpan</span></li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">B. Kategori Transaksi</h6>
                    <table class="table table-bordered table-sm">
                        <thead class="table-light"><tr><th>Kategori</th><th>Jenis</th><th>Contoh</th></tr></thead>
                        <tbody>
                            <tr><td><span class="badge bg-success">Iuran</span></td><td>Pemasukan</td><td>Iuran bulanan anggota</td></tr>
                            <tr><td><span class="badge bg-success">Sumbangan</span></td><td>Pemasukan</td><td>Sumbangan acara</td></tr>
                            <tr><td><span class="badge bg-success">Denda</span></td><td>Pemasukan</td><td>Denda kehadiran & rotasi</td></tr>
                            <tr><td><span class="badge bg-danger">Operasional</span></td><td>Pengeluaran</td><td>Biaya rapat, konsumsi</td></tr>
                            <tr><td><span class="badge bg-danger">Inventaris</span></td><td>Pengeluaran</td><td>Pembelian peralatan</td></tr>
                            <tr><td><span class="badge bg-danger">Acara</span></td><td>Pengeluaran</td><td>Biaya kegiatan organisasi</td></tr>
                        </tbody>
                    </table>

                    <h6 class="font-weight-bold text-primary mt-4">C. Riwayat Transaksi</h6>
                    <ul>
                        <li>Lihat semua transaksi dalam tabel yang terurut berdasarkan tanggal</li>
                        <li>Gunakan <strong>filter tanggal</strong> untuk melihat transaksi per periode</li>
                        <li>Gunakan <strong>pencarian</strong> untuk mencari transaksi tertentu</li>
                        <li>Klik detail untuk melihat informasi lengkap transaksi</li>
                    </ul>
                </div>
            </div>

            <!-- 8. Keuangan Anggota -->
            <div class="card shadow mb-4 manual-section" id="keuangan-anggota">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-person-wallet me-2"></i>8. Keuangan Anggota</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Saldo Anggota</h6>
                    <p>Setiap anggota memiliki saldo keuangan pribadi yang terintegrasi dengan sistem kas umum.</p>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Keuangan</strong> - <strong>Keuangan Anggota</strong></li>
                        <li>Pilih <strong>Anggota</strong> dari dropdown atau cari nama anggota</li>
                        <li>Lihat ringkasan:
                            <ul>
                                <li><strong>Saldo Awal</strong> - Saldo sebelumnya</li>
                                <li><strong>Total Pemasukan</strong> - Uang masuk ke saldo anggota</li>
                                <li><strong>Total Pengeluaran</strong> - Uang keluar dari saldo anggota</li>
                                <li><strong>Saldo Akhir</strong> - Saldo terkini</li>
                            </ul>
                        </li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">B. Pembayaran Denda</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Keuangan</strong> - <strong>Pembayaran Denda</strong></li>
                        <li>Pilih <strong>Anggota</strong> yang akan membayar denda</li>
                        <li>Sistem akan menampilkan <strong>daftar denda belum lunas</strong>:
                            <ul>
                                <li>Denda kehadiran kegiatan</li>
                                <li>Denda rotasi (Mekemit, Nunas, Malang, dll.)</li>
                                <li>Denda Pesuan Ambu</li>
                            </ul>
                        </li>
                        <li>Masukkan <strong>Jumlah Dibayar</strong></li>
                        <li>Klik <span class="badge bg-primary">Bayar Denda</span></li>
                    </ol>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i><strong>Penting:</strong> Sistem mendukung pembayaran parsial (sebagian). Jika jumlah dibayar kurang dari total denda, sisa akan tetap tercatat sebagai belum lunas.
                    </div>

                    <h6 class="font-weight-bold text-primary mt-4">C. Pembayaran Pinjaman</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Keuangan</strong> - <strong>Pembayaran Pinjaman</strong></li>
                        <li>Pilih <strong>Anggota</strong> yang memiliki pinjaman</li>
                        <li>Sistem akan menampilkan <strong>detail pinjaman</strong>:
                            <ul>
                                <li>Jumlah pinjaman awal</li>
                                <li>Total sudah dibayar</li>
                                <li>Sisa pinjaman</li>
                            </ul>
                        </li>
                        <li>Masukkan <strong>Jumlah Cicilan</strong> yang ingin dibayar</li>
                        <li>Klik <span class="badge bg-primary">Bayar Cicilan</span></li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">D. Riwayat Pembayaran</h6>
                    <p>Untuk melihat semua riwayat pembayaran denda dan pinjaman:</p>
                    <ol>
                        <li>Klik menu <strong>Keuangan</strong> - <strong>Riwayat Pembayaran</strong></li>
                        <li>Pilih filter: <strong>Semua</strong>, <strong>Denda</strong>, atau <strong>Pinjaman</strong></li>
                        <li>Lihat detail setiap transaksi dengan tanggal, jumlah, dan status</li>
                    </ol>
                </div>
            </div>

            <!-- 9. Laporan & Ekspor -->
            <div class="card shadow mb-4 manual-section" id="laporan">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-file-earmark-bar-graph me-2"></i>9. Laporan & Ekspor</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Laporan Kehadiran</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Laporan</strong> - <strong>Kehadiran</strong></li>
                        <li>Pilih <strong>periode laporan</strong> (bulan/tahun)</li>
                        <li>Lihat ringkasan:
                            <ul>
                                <li>Total kehadiran per anggota</li>
                                <li>Persentase kehadiran</li>
                                <li>Detail status (Hadir, Izin, Sakit, Tidak Hadir)</li>
                            </ul>
                        </li>
                        <li>Klik <span class="badge bg-success"><i class="bi bi-file-earmark-pdf"></i> Export PDF</span> untuk mencetak laporan</li>
                        <li>Klik <span class="badge bg-success"><i class="bi bi-file-earmark-excel"></i> Export Excel</span> untuk spreadsheet</li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">B. Laporan Keuangan</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Laporan</strong> - <strong>Keuangan</strong></li>
                        <li>Pilih <strong>periode</strong> dan <strong>jenis laporan</strong>:
                            <ul>
                                <li><strong>Laporan Arus Kas</strong> - Pemasukan dan pengeluaran</li>
                                <li><strong>Laporan Denda</strong> - Ringkasan denda per anggota</li>
                                <li><strong>Laporan Pinjaman</strong> - Status pinjaman anggota</li>
                            </ul>
                        </li>
                        <li>Lihat grafik visual untuk memahami tren keuangan</li>
                        <li>Export ke PDF atau Excel sesuai kebutuhan</li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">C. Laporan Rotasi</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Laporan</strong> - <strong>Rotasi</strong></li>
                        <li>Pilih <strong>periode</strong> dan <strong>jenis rotasi</strong></li>
                        <li>Lihat jadwal rotasi dalam format kalender atau tabel</li>
                        <li>Export ke PDF untuk dokumentasi</li>
                    </ol>
                </div>
            </div>

            <!-- 10. Pengaturan -->
            <div class="card shadow mb-4 manual-section" id="pengaturan">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-gear-fill me-2"></i>10. Pengaturan</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Profil Pengguna</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Pengaturan</strong> - <strong>Profil</strong></li>
                        <li>Ubah data profil:
                            <ul>
                                <li><strong>Nama Lengkap</strong></li>
                                <li><strong>Username</strong></li>
                                <li><strong>Email</strong></li>
                                <li><strong>Nomor Telepon</strong></li>
                            </ul>
                        </li>
                        <li>Klik <span class="badge bg-primary">Simpan Perubahan</span></li>
                    </ol>

                    <h6 class="font-weight-bold text-primary mt-4">B. Ganti Password</h6>
                    <ol class="mb-3">
                        <li>Klik menu <strong>Pengaturan</strong> - <strong>Ganti Password</strong></li>
                        <li>Masukkan <strong>Password Lama</strong></li>
                        <li>Masukkan <strong>Password Baru</strong> (minimal 8 karakter)</li>
                        <li>Konfirmasi <strong>Password Baru</strong></li>
                        <li>Klik <span class="badge bg-primary">Update Password</span></li>
                    </ol>
                    <div class="alert alert-danger">
                        <i class="bi bi-shield-lock me-2"></i><strong>Keamanan:</strong> Gunakan password yang kuat dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.
                    </div>

                    <h6 class="font-weight-bold text-primary mt-4">C. Pengaturan Sistem (Admin Only)</h6>
                    <p>Menu ini hanya dapat diakses oleh admin dengan hak akses penuh:</p>
                    <ul>
                        <li><strong>Pengaturan Denda:</strong> Atur nominal denda untuk setiap jenis pelanggaran</li>
                        <li><strong>Pengaturan Rotasi:</strong> Konfigurasi jadwal dan aturan rotasi</li>
                        <li><strong>Backup Data:</strong> Lakukan backup database secara berkala</li>
                        <li><strong>Manajemen Pengguna:</strong> Tambah, ubah, atau hapus akun pengguna sistem</li>
                    </ul>
                </div>
            </div>

            <!-- 11. Tips & Troubleshooting -->
            <div class="card shadow mb-4 manual-section" id="tips">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h5 class="m-0 font-weight-bold"><i class="bi bi-lightbulb-fill me-2"></i>11. Tips & Troubleshooting</h5>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary">A. Tips Penggunaan</h6>
                    <div class="accordion" id="tipsAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#tip1">Tip 1: Backup Data Berkala</button></h2>
                            <div id="tip1" class="accordion-collapse collapse show" data-bs-parent="#tipsAccordion">
                                <div class="accordion-body">Lakukan backup database secara berkala (mingguan/bulanan) untuk menghindari kehilangan data. Hubungi admin sistem untuk proses backup.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#tip2">Tip 2: Cek Data Sebelum Menyimpan</button></h2>
                            <div id="tip2" class="accordion-collapse collapse" data-bs-parent="#tipsAccordion">
                                <div class="accordion-body">Selalu periksa kembali data yang diinput sebelum klik tombol Simpan. Data yang sudah tersimpan akan tercatat dalam laporan dan mempengaruhi perhitungan keuangan.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#tip3">Tip 3: Gunakan Filter untuk Pencarian Cepat</button></h2>
                            <div id="tip3" class="accordion-collapse collapse" data-bs-parent="#tipsAccordion">
                                <div class="accordion-body">Gunakan fitur filter dan pencarian pada setiap halaman untuk menemukan data dengan cepat tanpa harus menggulir banyak halaman.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#tip4">Tip 4: Perbarui Kehadiran Setiap Hari</button></h2>
                            <div id="tip4" class="accordion-collapse collapse" data-bs-parent="#tipsAccordion">
                                <div class="accordion-body">Catat kehadiran anggota segera setelah kegiatan selesai untuk menghindari lupa atau data yang tidak akurat.</div>
                            </div>
                        </div>
                    </div>

                    <h6 class="font-weight-bold text-primary mt-4">B. Troubleshooting Umum</h6>
                    <table class="table table-bordered">
                        <thead class="table-light"><tr><th>Masalah</th><th>Solusi</th></tr></thead>
                        <tbody>
                            <tr><td>Tidak bisa login</td><td>Periksa username dan password. Jika lupa password, hubungi admin untuk reset.</td></tr>
                            <tr><td>Data tidak tersimpan</td><td>Periksa koneksi internet. Pastikan semua field wajib sudah diisi.</td></tr>
                            <tr><td>Halaman loading lambat</td><td>Refresh halaman (F5). Bersihkan cache browser. Gunakan browser Chrome atau Firefox terbaru.</td></tr>
                            <tr><td>Error saat export PDF/Excel</td><td>Pastikan popup blocker dinonaktifkan untuk domain ini. Coba export ulang.</td></tr>
                            <tr><td>Data anggota tidak muncul</td><td>Periksa filter status. Anggota dengan status "Arsip" tidak akan muncul di daftar aktif.</td></tr>
                            <tr><td>Denda tidak terhitung otomatis</td><td>Pastikan kehadiran sudah tersimpan. Denda dihitung saat penyimpanan kehadiran.</td></tr>
                        </tbody>
                    </table>

                    <h6 class="font-weight-bold text-primary mt-4">C. Kontak Bantuan</h6>
                    <div class="alert alert-info">
                        <i class="bi bi-headset me-2"></i><strong>Butuh bantuan lebih lanjut?</strong> Hubungi pengembang sistem:
                        <ul class="mt-2 mb-0">
                            <li><strong>Developer:</strong> I Putu Deva Juliawan</li>
                            <li><strong>WhatsApp:</strong> Hubungi admin organisasi</li>
                            <li><strong>Email:</strong> Hubungi admin organisasi</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Active nav link on scroll
    const sections = document.querySelectorAll('.manual-section');
    const navLinks = document.querySelectorAll('#manual-nav a');
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (scrollY >= sectionTop - 200) current = section.getAttribute('id');
        });
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) link.classList.add('active');
        });
    });
    // Smooth scroll for nav links
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
</script>

<?= $this->endSection() ?>
