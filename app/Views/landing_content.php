<?= $this->extend('landing_layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section id="beranda" class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="bi bi-check-circle-fill"></i>
                    Sistem Informasi Organisasi Terpadu
                </div>
                <h1 class="hero-title">
                    Manajemen <span>Organisasi Truna</span> yang Transparan &amp; Akurat
                </h1>
                <p class="hero-desc">
                    Kelola presensi kegiatan, jadwal rotasi tugas adat, rekap denda, dan laporan kas organisasi dalam satu platform digital yang cepat, tertib, dan dapat dipantau secara terbuka.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('login') ?>" class="btn-login" style="padding: 0.85rem 1.75rem; font-size: 0.98rem;">
                        Masuk ke Dasbor <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#cek-status" class="btn-outline-hero">
                        <i class="bi bi-table"></i> Cek Status Anggota
                    </a>
                </div>

                <div class="hero-stats-grid">
                    <div class="hero-stat-card">
                        <h3><?= number_format((int)($stats['total_anggota'] ?? 0)) ?></h3>
                        <p>Anggota Aktif</p>
                    </div>
                    <div class="hero-stat-card">
                        <h3><?= number_format((int)($stats['total_kegiatan'] ?? 0)) ?></h3>
                        <p>Total Kegiatan</p>
                    </div>
                    <div class="hero-stat-card">
                        <h3><?= number_format((float)($stats['persen_kehadiran'] ?? 0), 1) ?>%</h3>
                        <p>Kehadiran Bulan Ini</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-preview-card">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="brand-mark" style="width: 34px; height: 34px; font-size: 1rem;">
                                <i class="bi bi-speedometer2"></i>
                            </span>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 0.98rem;">Ringkasan Operasional</div>
                                <div class="text-muted" style="font-size: 0.78rem;">Data sinkron langsung dari server</div>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success px-2 py-1" style="font-size: 0.75rem;">
                            <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem; vertical-align: middle;"></i> Aktif
                        </span>
                    </div>

                    <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold text-secondary" style="font-size: 0.85rem;">Tingkat Partisipasi Kehadiran</span>
                            <span class="fw-bold text-primary tabular-nums"><?= number_format((float)($stats['persen_kehadiran'] ?? 0), 1) ?>%</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 999px; background-color: #e2e8f0;">
                            <div class="progress-bar" role="progressbar"
                                 style="width: <?= min(100, max(0, (float)($stats['persen_kehadiran'] ?? 0))) ?>%; background: linear-gradient(90deg, #0ea5e9, #0284c7); border-radius: 999px;">
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="preview-pill">
                                <div class="preview-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-calendar2-check"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.88rem;">Absensi Kegiatan</div>
                                    <div class="text-muted" style="font-size: 0.76rem;">Rekap hadir &amp; denda otomatis</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="preview-pill">
                                <div class="preview-icon bg-info-subtle text-info">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.88rem;">Rotasi Tugas Adat</div>
                                    <div class="text-muted" style="font-size: 0.76rem;">Mekemit, Nunas, Malang, Pesuan</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="preview-pill">
                                <div class="preview-icon bg-success-subtle text-success">
                                    <i class="bi bi-wallet2"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.88rem;">Kas &amp; Rekening</div>
                                    <div class="text-muted" style="font-size: 0.76rem;"><?= number_format((int)($stats['total_transaksi'] ?? 0)) ?> transaksi tercatat</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="preview-pill">
                                <div class="preview-icon bg-warning-subtle text-warning">
                                    <i class="bi bi-file-earmark-spreadsheet"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.88rem;">Ekspor Laporan</div>
                                    <div class="text-muted" style="font-size: 0.76rem;">Format PDF &amp; Excel siap cetak</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Data Kehadiran & Tugas Anggota Section -->
<section id="cek-status" style="padding: 88px 0; background-color: var(--gray-50); border-bottom: 1px solid var(--gray-200);">
    <div class="container-fluid px-md-5">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2" style="font-size: 0.82rem; font-weight: 600;">Transparansi Data</span>
            <h2 class="fw-bold" style="color: var(--gray-900); font-size: clamp(1.75rem, 3vw, 2.35rem); letter-spacing: -0.02em;">Catatan Kehadiran &amp; Giliran Tugas</h2>
            <p class="text-muted mx-auto" style="max-width: 620px; font-size: 1rem;">Tabel informasi lengkap denda absensi, denda rotasi, serta jadwal penugasan truna secara terbuka.</p>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 18px; overflow: hidden; background: var(--white); border: 1px solid var(--gray-200) !important;">
            <div class="card-header bg-white border-bottom p-4">
                <div class="row align-items-center g-3">
                    <div class="col-md-6">
                        <h5 class="fw-bold m-0 text-dark"><i class="bi bi-people-fill me-2 text-primary"></i>Daftar Anggota Aktif</h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="input-group ms-auto" style="max-width: 340px;">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 10px 0 0 10px;"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" id="filterTable" placeholder="Cari nama atau nomor absen..." style="border-radius: 0 10px 10px 0; outline: none; box-shadow: none;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0" id="anggotaTable">
                    <thead class="table-light text-uppercase" style="font-size: 0.78rem; letter-spacing: 0.5px;">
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
                    <tbody style="font-size: 0.94rem;">
                        <?php if (!empty($membersList)): ?>
                            <?php foreach ($membersList as $m): ?>
                                <tr class="member-row">
                                    <td class="text-center fw-bold px-4 tabular-nums" data-search-absen="<?= esc($m['nomor_absen']) ?>"><?= esc($m['nomor_absen']) ?></td>
                                    <td class="fw-semibold text-dark" data-search-nama="<?= strtolower(esc($m['nama_lengkap'])) ?>"><?= esc($m['nama_lengkap']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1" style="font-size: 0.78rem; border-radius: 6px; font-weight: 500;">
                                            <?= esc($m['jabatan']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end text-warning tabular-nums">Rp <?= number_format($m['denda_kegiatan'], 0, ',', '.') ?></td>
                                    <td class="text-end text-primary tabular-nums">Rp <?= number_format($m['denda_rotasi'], 0, ',', '.') ?></td>
                                    <td class="text-end text-danger fw-bold tabular-nums">Rp <?= number_format($m['total_denda'], 0, ',', '.') ?></td>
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
<section id="fitur" style="padding: 88px 0; background-color: var(--white);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2" style="font-size: 0.82rem; font-weight: 600;">Keunggulan Sistem</span>
            <h2 class="fw-bold" style="color: var(--gray-900); font-size: clamp(1.75rem, 3vw, 2.35rem); letter-spacing: -0.02em;">Fitur Unggulan</h2>
            <p class="text-muted mx-auto" style="max-width: 600px; font-size: 1rem;">Modul terintegrasi untuk mendukung tertib administrasi, transparansi keuangan, dan rotasi tugas organisasi.</p>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-md-4">
                <div class="card h-100 feature-card">
                    <div class="card-body p-4">
                        <div class="mb-3 preview-icon bg-primary-subtle text-primary" style="width: 52px; height: 52px; font-size: 1.4rem;">
                            <i class="bi bi-calendar2-check"></i>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">Absensi Real-time</h5>
                        <p class="text-muted mb-0" style="font-size: 0.94rem; line-height: 1.65;">Catat dan pantau kehadiran anggota dalam setiap kegiatan organisasi secara akurat, cepat, dan transparan.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 feature-card">
                    <div class="card-body p-4">
                        <div class="mb-3 preview-icon bg-success-subtle text-success" style="width: 52px; height: 52px; font-size: 1.4rem;">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">Manajemen Keuangan</h5>
                        <p class="text-muted mb-0" style="font-size: 0.94rem; line-height: 1.65;">Kelola arus kas, denda, iuran, pinjaman, dan laporan keuangan organisasi dengan pencatatan yang detail.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 feature-card">
                    <div class="card-body p-4">
                        <div class="mb-3 preview-icon bg-info-subtle text-info" style="width: 52px; height: 52px; font-size: 1.4rem;">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">Sistem Rotasi Tugas</h5>
                        <p class="text-muted mb-0" style="font-size: 0.94rem; line-height: 1.65;">Atur jadwal rotasi tugas anggota seperti mekemit, nunas, malang, dan pesuan secara adil dan terstruktur.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 76px 0; background: linear-gradient(135deg, var(--navy-900) 0%, #0c3b5e 100%); color: var(--white);">
    <div class="container text-center">
        <h2 class="fw-bold mb-3" style="letter-spacing: -0.02em;">Tingkatkan Profesionalisme Organisasi Anda</h2>
        <p class="mb-4 mx-auto" style="max-width: 580px; font-size: 1rem; color: #cbd5e1;">
            Tinggalkan cara manual dan kelola seluruh administrasi, kehadiran, serta keuangan organisasi dalam satu dasbor terpadu.
        </p>
        <a href="<?= base_url('login') ?>" class="btn-login" style="padding: 0.85rem 2rem; font-size: 1rem;">
            Masuk ke Dasbor <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

<?= $this->endSection() ?>
