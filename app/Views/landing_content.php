<?= $this->extend('landing_layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section id="beranda" class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="pe-lg-5">
                    <h1 class="hero-title">Sistem Manajemen <br><span>Organisasi Truna</span></h1>
                    <p class="hero-desc">
                        Platform profesional yang terintegrasi untuk mengelola administrasi, kehadiran, rotasi tugas, dan keuangan organisasi Truna secara mudah, cepat, dan transparan.
                    </p>
                    <a href="<?= base_url('login') ?>" class="btn-login btn-lg" style="padding: 0.8rem 2rem; font-size: 1.1rem;">
                        Mulai Kelola Organisasi <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    
                    <div class="hero-stats mt-5">
                        <div class="stat-item">
                            <h3><?= number_format((int)($stats['total_anggota'] ?? 0)) ?></h3>
                            <p>Anggota Aktif</p>
                        </div>
                        <div class="stat-item">
                            <h3><?= number_format((int)($stats['total_kegiatan'] ?? 0)) ?></h3>
                            <p>Kegiatan</p>
                        </div>
                        <div class="stat-item">
                            <h3><?= number_format((float)($stats['persen_kehadiran'] ?? 0), 1) ?>%</h3>
                            <p>Tingkat Kehadiran</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image-container">
                    <div class="hero-image text-center py-5">
                        <i class="bi bi-laptop" style="font-size: 8rem; color: var(--primary-blue);"></i>
                        <h4 class="mt-4 mb-2 fw-bold" style="color: var(--primary-blue-dark);">Dashboard Profesional</h4>
                        <p class="text-muted px-4">Pantau aktivitas, keuangan, dan absensi anggota dalam satu layar yang mudah dipahami.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Data Kehadiran & Tugas Anggota Section -->
<section id="cek-status" style="padding: 100px 0; background-color: var(--gray-50); border-top: 1px solid var(--gray-200); border-bottom: 1px solid var(--gray-200);">
    <div class="container-fluid px-md-5">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2" style="font-size: 0.9rem;">Transparansi Data</span>
            <h2 class="fw-bold" style="color: var(--gray-900); font-size: 2.5rem;">Catatan Kehadiran & Giliran Tugas</h2>
            <p class="text-muted mx-auto" style="max-width: 600px; font-size: 1.1rem;">Tabel informasi lengkap denda absensi, denda rotasi, serta jadwal penugasan truna secara terbuka.</p>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden; background: var(--white);">
            <div class="card-header bg-white border-0 p-4">
                <div class="row align-items-center g-3">
                    <div class="col-md-6">
                        <h5 class="fw-bold m-0 text-dark"><i class="bi bi-people-fill me-2 text-primary"></i>Daftar Anggota Aktif</h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="input-group ms-auto" style="max-width: 350px;">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" id="filterTable" placeholder="Cari nama atau nomor absen..." style="border-radius: 0 12px 12px 0; outline: none; box-shadow: none;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0" id="anggotaTable">
                    <thead class="table-light text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                        <tr>
                            <th class="px-4 py-3 text-center" style="width: 80px;">Absen</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">Jabatan</th>
                            <th class="py-3 text-end text-warning">Denda Hadir</th>
                            <th class="py-3 text-end text-primary">Denda Rotasi</th>
                            <th class="py-3 text-end text-danger fw-bold">Total Denda</th>
                            <th class="py-3 text-center">Mekemit</th>
                            <th class="py-3 text-center">Nunas</th>
                            <th class="py-3 text-center">Malang</th>
                            <th class="py-3 text-center">Pesuan Ambu</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 0.95rem;">
                        <?php if (!empty($membersList)): ?>
                            <?php foreach ($membersList as $m): ?>
                                <tr class="member-row">
                                    <td class="text-center fw-bold px-4" data-search-absen="<?= esc($m['nomor_absen']) ?>"><?= esc($m['nomor_absen']) ?></td>
                                    <td class="fw-semibold text-dark" data-search-nama="<?= strtolower(esc($m['nama_lengkap'])) ?>"><?= esc($m['nama_lengkap']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1.5" style="font-size: 0.8rem; border-radius: 6px; font-weight: 500;">
                                            <?= esc($m['jabatan']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end text-warning">Rp <?= number_format($m['denda_kegiatan'], 0, ',', '.') ?></td>
                                    <td class="text-end text-primary">Rp <?= number_format($m['denda_rotasi'], 0, ',', '.') ?></td>
                                    <td class="text-end text-danger fw-bold">Rp <?= number_format($m['total_denda'], 0, ',', '.') ?></td>
                                    <td class="text-center text-secondary small"><?= esc($m['tugas']['mekemit']) ?></td>
                                    <td class="text-center text-secondary small"><?= esc($m['tugas']['nunas']) ?></td>
                                    <td class="text-center text-secondary small"><?= esc($m['tugas']['malang']) ?></td>
                                    <td class="text-center text-secondary small"><?= esc($m['tugas']['pesuan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">Belum ada data anggota truna aktif.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterInput = document.getElementById('filterTable');
    if (filterInput) {
        filterInput.addEventListener('keyup', function() {
            const val = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('#anggotaTable tbody tr.member-row');
            
            rows.forEach(row => {
                const nameNode = row.querySelector('[data-search-nama]');
                const absenNode = row.querySelector('[data-search-absen]');
                const name = nameNode ? nameNode.getAttribute('data-search-nama') : '';
                const absen = absenNode ? absenNode.getAttribute('data-search-absen') : '';

                if (name.includes(val) || absen.includes(val)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>


<!-- Fitur Section -->
<section id="fitur" style="padding: 100px 0; background-color: var(--white);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2" style="font-size: 0.9rem;">Keunggulan Sistem</span>
            <h2 class="fw-bold" style="color: var(--gray-900); font-size: 2.5rem;">Fitur Unggulan</h2>
            <p class="text-muted mx-auto" style="max-width: 600px; font-size: 1.1rem;">Sistem kami menyediakan berbagai modul profesional untuk mendukung kemajuan organisasi Anda.</p>
        </div>

        <div class="row g-4 mt-2">
            <!-- Fitur 1 -->
            <div class="col-md-4">
                <div class="card h-100 border-0" style="background-color: var(--gray-50); border-radius: 20px; transition: transform 0.3s ease;">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px; border-radius: 50%; background-color: var(--primary-blue-light); color: var(--primary-blue);">
                            <i class="bi bi-calendar2-check fs-3"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--gray-800);">Absensi Real-time</h4>
                        <p class="text-muted mb-0">Catat dan pantau kehadiran anggota dalam setiap kegiatan organisasi secara akurat dan transparan.</p>
                    </div>
                </div>
            </div>
            
            <!-- Fitur 2 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm" style="background-color: var(--white); border-radius: 20px; transform: translateY(-10px);">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px; border-radius: 50%; background-color: var(--primary-blue); color: var(--white); box-shadow: 0 10px 20px rgba(14, 165, 233, 0.3);">
                            <i class="bi bi-wallet2 fs-3"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--gray-800);">Manajemen Keuangan</h4>
                        <p class="text-muted mb-0">Kelola arus kas, denda, iuran, dan laporan keuangan organisasi dengan pencatatan yang detail dan aman.</p>
                    </div>
                </div>
            </div>

            <!-- Fitur 3 -->
            <div class="col-md-4">
                <div class="card h-100 border-0" style="background-color: var(--gray-50); border-radius: 20px; transition: transform 0.3s ease;">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px; border-radius: 50%; background-color: var(--primary-blue-light); color: var(--primary-blue);">
                            <i class="bi bi-arrow-repeat fs-3"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--gray-800);">Sistem Rotasi</h4>
                        <p class="text-muted mb-0">Atur jadwal rotasi tugas anggota seperti mekemit atau nunas secara adil, terstruktur, dan otomatis.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 80px 0; background-color: var(--primary-blue-dark); color: var(--white);">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Tingkatkan Profesionalisme Organisasi Anda</h2>
        <p class="mb-5 mx-auto" style="max-width: 600px; font-size: 1.1rem; color: var(--primary-blue-light);">
            Tinggalkan cara manual dan beralihlah ke sistem manajemen modern untuk meningkatkan efisiensi administrasi organisasi.
        </p>
        <a href="<?= base_url('login') ?>" class="btn btn-light btn-lg text-primary fw-bold px-5" style="border-radius: 50px; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
            Masuk ke Dasbor
        </a>
    </div>
</section>

<?= $this->endSection() ?>
