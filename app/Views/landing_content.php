<?= $this->extend('landing_layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section id="beranda" class="hero">
    <div class="container text-center">
        <div class="hero-pill">
            <span class="dot"></span>
            <span>Sistem Informasi Organisasi Truna Terpadu</span>
        </div>

        <h1 class="hero-title mx-auto" style="max-width: 820px;">
            Manajemen Organisasi Truna <span>yang Transparan &amp; Akurat</span>
        </h1>

        <p class="hero-desc">
            Kelola presensi kegiatan, jadwal rotasi tugas adat, rekap denda, dan laporan kas organisasi dalam satu platform modern yang cepat, tertib, dan terbuka.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?= base_url('login') ?>" class="btn-launch-primary" style="padding: 0.78rem 1.65rem; font-size: 0.94rem;">
                Masuk ke Dasbor <i class="bi bi-arrow-right"></i>
            </a>
            <a href="#cek-status" class="btn-launch-secondary">
                <i class="bi bi-table"></i> Cek Status Anggota
            </a>
        </div>

        <!-- Dashboard Preview Frame (Launch UI style) -->
        <div class="dashboard-frame">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3" style="border-bottom: 1px solid var(--border-subtle);">
                <div class="d-flex align-items-center gap-2">
                    <span class="brand-mark" style="width: 30px; height: 30px; font-size: 0.9rem;">
                        <i class="bi bi-speedometer2"></i>
                    </span>
                    <span class="fw-semibold" style="font-size: 0.92rem; color: #fafafa;">Dashboard Ringkasan Organisasi</span>
                </div>
                <span class="badge rounded-pill px-3 py-1" style="background: rgba(245, 158, 11, 0.14); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.25); font-size: 0.74rem;">
                    Data Live Server
                </span>
            </div>

            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="frame-stat-box">
                        <div class="frame-stat-label">Anggota Aktif</div>
                        <div class="frame-stat-value"><?= number_format((int)($stats['total_anggota'] ?? 0)) ?></div>
                        <div class="mt-1" style="font-size: 0.74rem; color: #34d399;">Terdaftar aktif</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="frame-stat-box">
                        <div class="frame-stat-label">Total Kegiatan</div>
                        <div class="frame-stat-value"><?= number_format((int)($stats['total_kegiatan'] ?? 0)) ?></div>
                        <div class="mt-1" style="font-size: 0.74rem; color: #a1a1aa;">Agenda tercatat</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="frame-stat-box">
                        <div class="frame-stat-label">Kehadiran Bulan Ini</div>
                        <div class="frame-stat-value"><?= number_format((float)($stats['persen_kehadiran'] ?? 0), 1) ?>%</div>
                        <div class="mt-1" style="font-size: 0.74rem; color: #fbbf24;">Partisipasi aktif</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="frame-stat-box">
                        <div class="frame-stat-label">Transaksi Kas</div>
                        <div class="frame-stat-value"><?= number_format((int)($stats['total_transaksi'] ?? 0)) ?></div>
                        <div class="mt-1" style="font-size: 0.74rem; color: #a1a1aa;">Buku kas utama</div>
                    </div>
                </div>
            </div>

            <!-- Balinese Cultural & Graffiti Slideshow -->
            <div id="baliShowcaseCarousel" class="carousel slide carousel-fade bali-carousel" data-bs-ride="carousel" data-bs-interval="4500">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#baliShowcaseCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Truna Mangguh"></button>
                    <button type="button" data-bs-target="#baliShowcaseCarousel" data-bs-slide-to="1" aria-label="Barong Ket"></button>
                    <button type="button" data-bs-target="#baliShowcaseCarousel" data-bs-slide-to="2" aria-label="Rangda"></button>
                </div>

                <div class="carousel-inner">
                    <!-- Slide 1: Graffiti & Logo Truna Mangguh -->
                    <div class="carousel-item active">
                        <div class="bali-slide-item">
                            <div class="graffiti-stage">
                                <!-- Balinese Ukiran Corner Ornaments -->
                                <?php foreach (['ornament-tl', 'ornament-tr', 'ornament-bl', 'ornament-br'] as $cornerClass): ?>
                                    <svg class="ornament-corner <?= $cornerClass ?>" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 6 H58 C42 18 28 24 22 40 C16 24 12 18 6 6 Z" stroke="#fbbf24" stroke-width="2" fill="rgba(245,158,11,0.12)"/>
                                        <path d="M6 6 V58 C18 42 24 28 40 22" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
                                        <circle cx="18" cy="18" r="4" fill="#fbbf24"/>
                                    </svg>
                                <?php endforeach; ?>

                                <div class="graffiti-logo-badge">
                                    <img src="<?= base_url('assets/images/bali/truna_logo.jpg') ?>" alt="Logo Truna Mangguh">
                                </div>
                                <h2 class="graffiti-title">TRUNA MANGGUH</h2>
                                <div class="graffiti-sub">St. Yowana Karya Truna &bull; Desa Mangguh</div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2: Barong Ket & Ornamen Bali -->
                    <div class="carousel-item">
                        <div class="bali-slide-item">
                            <img class="slide-photo" src="<?= base_url('assets/images/bali/slide_barong.jpg') ?>" alt="Barong Ket Truna Mangguh">
                            <div class="slide-overlay">
                                <span class="badge rounded-pill mb-2 px-3 py-1" style="width: fit-content; background: rgba(245, 158, 11, 0.2); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.35); font-size: 0.72rem;">Karakter &amp; Ornamen Bali</span>
                                <h4 class="fw-bold mb-1" style="color: #fafafa;">Barong Ket — Simbol Dharma &amp; Kebajikan</h4>
                                <p class="mb-0" style="color: #d4d4d8; font-size: 0.88rem; max-width: 560px;">Menjaga keharmonisan, persatuan, dan semangat gotong royong yowana Desa Mangguh.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3: Rangda & Ornamen Bali -->
                    <div class="carousel-item">
                        <div class="bali-slide-item">
                            <img class="slide-photo" src="<?= base_url('assets/images/bali/slide_rangda.jpg') ?>" alt="Rangda Bali Truna Mangguh">
                            <div class="slide-overlay">
                                <span class="badge rounded-pill mb-2 px-3 py-1" style="width: fit-content; background: rgba(245, 158, 11, 0.2); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.35); font-size: 0.72rem;">Warisan Budaya Adiluhung</span>
                                <h4 class="fw-bold mb-1" style="color: #fafafa;">Rangda — Keseimbangan Rwa Bhineda</h4>
                                <p class="mb-0" style="color: #d4d4d8; font-size: 0.88rem; max-width: 560px;">Filosofi keseimbangan tradisi Bali yang menuntun ketertiban dan tanggung jawab organisasi.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#baliShowcaseCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#baliShowcaseCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Data Kehadiran & Tugas Anggota Section -->
<section id="cek-status" style="padding: 88px 0; background-color: var(--bg-base); border-top: 1px solid var(--border-subtle); border-bottom: 1px solid var(--border-subtle);">
    <div class="container-fluid px-md-5">
        <div class="text-center mb-5">
            <span class="badge rounded-pill mb-2 px-3 py-2" style="background: rgba(245, 158, 11, 0.12); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.25); font-size: 0.78rem;">Transparansi Data</span>
            <h2 class="fw-bold" style="color: var(--text-primary); font-size: clamp(1.75rem, 3vw, 2.35rem); letter-spacing: -0.025em;">Catatan Kehadiran &amp; Giliran Tugas</h2>
            <p class="mx-auto" style="max-width: 600px; font-size: 0.98rem; color: var(--text-muted);">Tabel informasi lengkap denda absensi, denda rotasi, serta jadwal penugasan truna secara terbuka.</p>
        </div>

        <div class="surface-card shadow-lg overflow-hidden">
            <div class="p-4" style="border-bottom: 1px solid var(--border-subtle);">
                <div class="row align-items-center g-3">
                    <div class="col-md-6">
                        <h5 class="fw-bold m-0" style="color: var(--text-primary);"><i class="bi bi-people-fill me-2" style="color: var(--amber-400);"></i>Daftar Anggota Aktif</h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="input-group ms-auto" style="max-width: 340px;">
                            <span class="input-group-text" style="background: var(--bg-elevated); border-color: var(--border-subtle); color: var(--text-muted); border-radius: 10px 0 0 10px;"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="filterTable" placeholder="Cari nama atau nomor absen..." style="background: var(--bg-elevated); border-color: var(--border-subtle); color: var(--text-primary); border-left: 0; border-radius: 0 10px 10px 0; box-shadow: none;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-dark-custom table-hover align-middle m-0" id="anggotaTable">
                    <thead class="text-uppercase" style="font-size: 0.76rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="px-4 py-3 text-center" style="width: 80px;">Absen</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">Jabatan</th>
                            <th class="py-3 text-end" style="color: #fbbf24;">Denda Hadir</th>
                            <th class="py-3 text-end" style="color: #38bdf8;">Denda Rotasi</th>
                            <th class="py-3 text-end fw-bold" style="color: #f87171;">Total Denda</th>
                            <th class="py-3 text-center">Mekemit</th>
                            <th class="py-3 text-center">Nunas</th>
                            <th class="py-3 text-center">Malang</th>
                            <th class="py-3 text-center">Pesuan Ambu</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 0.92rem;">
                        <?php if (!empty($membersList)): ?>
                            <?php foreach ($membersList as $m): ?>
                                <tr class="member-row">
                                    <td class="text-center fw-bold px-4 tabular-nums" data-search-absen="<?= esc($m['nomor_absen']) ?>"><?= esc($m['nomor_absen']) ?></td>
                                    <td class="fw-semibold" style="color: #fafafa;" data-search-nama="<?= strtolower(esc($m['nama_lengkap'])) ?>"><?= esc($m['nama_lengkap']) ?></td>
                                    <td>
                                        <span class="badge px-2 py-1" style="background: rgba(255, 255, 255, 0.06); color: #d4d4d8; border: 1px solid var(--border-subtle); font-size: 0.76rem; border-radius: 6px; font-weight: 500;">
                                            <?= esc($m['jabatan']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end tabular-nums" style="color: #fbbf24;">Rp <?= number_format($m['denda_kegiatan'], 0, ',', '.') ?></td>
                                    <td class="text-end tabular-nums" style="color: #38bdf8;">Rp <?= number_format($m['denda_rotasi'], 0, ',', '.') ?></td>
                                    <td class="text-end fw-bold tabular-nums" style="color: #f87171;">Rp <?= number_format($m['total_denda'], 0, ',', '.') ?></td>
                                    <td class="text-center small" style="color: var(--text-muted);"><?= esc($m['tugas']['mekemit']) ?></td>
                                    <td class="text-center small" style="color: var(--text-muted);"><?= esc($m['tugas']['nunas']) ?></td>
                                    <td class="text-center small" style="color: var(--text-muted);"><?= esc($m['tugas']['malang']) ?></td>
                                    <td class="text-center small" style="color: var(--text-muted);"><?= esc($m['tugas']['pesuan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center py-5" style="color: var(--text-muted);">Belum ada data anggota truna aktif.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daftar Anggota Diarsipkan -->
        <div class="surface-card shadow-lg overflow-hidden mt-5">
            <div class="p-4" style="border-bottom: 1px solid var(--border-subtle);">
                <div class="row align-items-center g-3">
                    <div class="col-md-6 d-flex align-items-center gap-2 flex-wrap">
                        <h5 class="fw-bold m-0" style="color: var(--text-primary);">
                            <i class="bi bi-archive-fill me-2" style="color: var(--text-muted);"></i>Daftar Anggota Diarsipkan
                        </h5>
                        <span class="badge rounded-pill px-2 py-1" style="background: rgba(255, 255, 255, 0.06); color: var(--text-muted); border: 1px solid var(--border-subtle); font-size: 0.74rem;">
                            <?= count($archivedMembersList ?? []) ?> Anggota
                        </span>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="input-group ms-auto" style="max-width: 340px;">
                            <span class="input-group-text" style="background: var(--bg-elevated); border-color: var(--border-subtle); color: var(--text-muted); border-radius: 10px 0 0 10px;"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="filterArchiveTable" placeholder="Cari anggota arsip..." style="background: var(--bg-elevated); border-color: var(--border-subtle); color: var(--text-primary); border-left: 0; border-radius: 0 10px 10px 0; box-shadow: none;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-dark-custom table-hover align-middle m-0" id="arsipTable">
                    <thead class="text-uppercase" style="font-size: 0.76rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="px-4 py-3 text-center" style="width: 80px;">Absen</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-end" style="color: #fbbf24;">Denda Hadir</th>
                            <th class="py-3 text-end" style="color: #38bdf8;">Denda Rotasi</th>
                            <th class="py-3 text-end fw-bold" style="color: #f87171;">Total Denda</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 0.92rem;">
                        <?php if (!empty($archivedMembersList)): ?>
                            <?php foreach ($archivedMembersList as $am): ?>
                                <tr class="archive-row">
                                    <td class="text-center fw-bold px-4 tabular-nums" style="color: var(--text-muted);" data-search-absen="<?= esc($am['nomor_absen']) ?>"><?= esc($am['nomor_absen']) ?></td>
                                    <td class="fw-semibold" style="color: #e4e4e7;" data-search-nama="<?= strtolower(esc($am['nama_lengkap'])) ?>"><?= esc($am['nama_lengkap']) ?></td>
                                    <td>
                                        <span class="badge px-2 py-1" style="background: rgba(113, 113, 122, 0.2); color: #a1a1aa; border: 1px solid var(--border-subtle); font-size: 0.76rem; border-radius: 6px; font-weight: 500;">
                                            Diarsipkan
                                        </span>
                                    </td>
                                    <td class="text-end tabular-nums" style="color: #fbbf24;">Rp <?= number_format($am['denda_kegiatan'], 0, ',', '.') ?></td>
                                    <td class="text-end tabular-nums" style="color: #38bdf8;">Rp <?= number_format($am['denda_rotasi'], 0, ',', '.') ?></td>
                                    <td class="text-end fw-bold tabular-nums" style="color: #f87171;">Rp <?= number_format($am['total_denda'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4" style="color: var(--text-muted);">Tidak ada data anggota yang diarsipkan.</td>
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
    function bindTableFilter(inputId, rowSelector) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.addEventListener('keyup', function() {
            const val = this.value.toLowerCase().trim();
            document.querySelectorAll(rowSelector).forEach(row => {
                const name = row.querySelector('[data-search-nama]')?.getAttribute('data-search-nama') || '';
                const absen = row.querySelector('[data-search-absen]')?.getAttribute('data-search-absen') || '';
                row.style.display = (name.includes(val) || absen.includes(val)) ? '' : 'none';
            });
        });
    }
    bindTableFilter('filterTable', '#anggotaTable tbody tr.member-row');
    bindTableFilter('filterArchiveTable', '#arsipTable tbody tr.archive-row');
});
</script>

<!-- Fitur Section -->
<section id="fitur" style="padding: 88px 0; background-color: var(--bg-base);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge rounded-pill mb-2 px-3 py-2" style="background: rgba(255, 255, 255, 0.05); color: var(--text-muted); border: 1px solid var(--border-subtle); font-size: 0.78rem;">Keunggulan Sistem</span>
            <h2 class="fw-bold" style="color: var(--text-primary); font-size: clamp(1.75rem, 3vw, 2.35rem); letter-spacing: -0.025em;">Fitur Unggulan</h2>
            <p class="mx-auto" style="max-width: 580px; font-size: 0.98rem; color: var(--text-muted);">Modul terintegrasi untuk mendukung tertib administrasi, transparansi keuangan, dan rotasi tugas organisasi.</p>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-md-4">
                <div class="card h-100 feature-card">
                    <div class="card-body p-4">
                        <div class="mb-3 icon-box-amber">
                            <i class="bi bi-calendar2-check"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: var(--text-primary);">Absensi Real-time</h5>
                        <p class="mb-0" style="font-size: 0.92rem; line-height: 1.65; color: var(--text-muted);">Catat dan pantau kehadiran anggota dalam setiap kegiatan organisasi secara akurat, cepat, dan transparan.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 feature-card">
                    <div class="card-body p-4">
                        <div class="mb-3 icon-box-amber">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: var(--text-primary);">Manajemen Keuangan</h5>
                        <p class="mb-0" style="font-size: 0.92rem; line-height: 1.65; color: var(--text-muted);">Kelola arus kas, denda, iuran, pinjaman, dan laporan keuangan organisasi dengan pencatatan yang detail.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 feature-card">
                    <div class="card-body p-4">
                        <div class="mb-3 icon-box-amber">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: var(--text-primary);">Sistem Rotasi Tugas</h5>
                        <p class="mb-0" style="font-size: 0.92rem; line-height: 1.65; color: var(--text-muted);">Atur jadwal rotasi tugas anggota seperti mekemit, nunas, malang, dan pesuan secara adil dan terstruktur.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 92px 0; background: radial-gradient(ellipse 65% 70% at 50% 100%, rgba(217, 119, 6, 0.25) 0%, transparent 70%), linear-gradient(180deg, var(--bg-base) 0%, rgba(9, 9, 11, 0.65) 45%, rgba(9, 9, 11, 0.9) 100%), url('<?= base_url('assets/images/bali/slide_rangda.jpg') ?>') center/cover no-repeat; border-top: 1px solid var(--border-subtle);">
    <div class="container text-center">
        <h2 class="fw-bold mb-3" style="color: var(--text-primary); letter-spacing: -0.025em;">Tingkatkan Profesionalisme Organisasi Anda</h2>
        <p class="mb-4 mx-auto" style="max-width: 560px; font-size: 0.98rem; color: var(--text-muted);">
            Tinggalkan cara manual dan kelola seluruh administrasi, kehadiran, serta keuangan organisasi dalam satu dasbor terpadu.
        </p>
        <a href="<?= base_url('login') ?>" class="btn-launch-primary" style="padding: 0.82rem 1.85rem; font-size: 0.96rem;">
            Masuk ke Dasbor <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

<?= $this->endSection() ?>
