<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<?php
// Default values if not provided
$jenisRotasi = $jenisRotasi ?? 'mekemit'; 
$title = $title ?? 'Jadwal Rotasi';
$selectedDate = $today ?? date('Y-m-d');

if (isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $_GET['date'])) {
    $selectedDate = (string) $_GET['date'];
}

// Map types to readable names if needed for breadcrumbs
$labelJenis = [
    'mekemit' => 'Mekemit',
    'nunas' => 'Nunas',
    'malang' => 'Malang',
    'pesuan-ambu' => 'Pesuan Ambu'
];
$labelSaatIni = $labelJenis[$jenisRotasi] ?? ucwords(str_replace('-', ' ', $jenisRotasi));
?>

<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1 fw-bold"><?= $title ?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="<?= site_url('admin') ?>" class="text-muted text-decoration-none">Admin</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('admin/sistem-rotasi') ?>" class="text-muted text-decoration-none">Sistem Rotasi</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page"><?= $labelSaatIni ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row g-4">
        <!-- Panel Kiri: Buat Jadwal -->
        <!-- Panel Kiri: Buat Jadwal -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-primary"><i class="bi bi-plus-circle me-2"></i>Buat Jadwal Baru</h6>
                </div>
                <div class="card-body">
                    <form id="scheduleForm">
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Tanggal Mulai Rotasi</label>
                            <input type="date" class="form-control" id="schedDate" name="rotation_date" value="<?= esc($selectedDate) ?>" onchange="loadSchedule()" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Sesi</label>
                            <select class="form-select" id="schedSesi" onchange="loadSchedule()">
                                <option value="0">Terbaru</option>
                            </select>
                        </div>
                        
                        <!-- Pilihan Pola Penugasan -->
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Pola Penugasan</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="mode_peserta" id="modeQuota" value="kuota" autocomplete="off" onchange="updateModeUI()">
                                <label class="btn btn-outline-primary btn-sm" for="modeQuota"><i class="bi bi-person-check me-1"></i>Kuota</label>

                                <input type="radio" class="btn-check" name="mode_peserta" id="modeAll" value="semua" autocomplete="off" onchange="updateModeUI()">
                                <label class="btn btn-outline-primary btn-sm" for="modeAll"><i class="bi bi-people-fill me-1"></i>Semua</label>

                                <input type="radio" class="btn-check" name="mode_peserta" id="modeGroup" value="grup" autocomplete="off" onchange="updateModeUI()" checked>
                                <label class="btn btn-outline-primary btn-sm" for="modeGroup"><i class="bi bi-grid-3x3-gap-fill me-1"></i>Grup</label>
                            </div>
                        </div>

                        <!-- Panel Mode Kuota -->
                        <div id="secKuota" class="mb-3" style="display: none;">
                            <label class="form-label small text-muted text-uppercase fw-bold">Jumlah Anggota per Pertemuan</label>
                            <input type="number" min="1" class="form-control" id="schedJumlah" name="jumlah_orang" value="3">
                            <div class="form-text small">Berapa orang yang bertugas per sesi?</div>
                        </div>

                        <!-- Panel Mode Semua Anggota -->
                        <div id="secSemua" class="mb-3" style="display: none;">
                            <div class="p-2 rounded bg-primary-subtle border border-primary-subtle text-primary small">
                                <i class="bi bi-info-circle me-1"></i> Seluruh anggota aktif (kecuali Kelian) akan langsung dijadwalkan bersama dalam sesi ini.
                            </div>
                        </div>

                        <!-- Panel Mode Grup -->
                        <div id="secGrup" class="mb-3">
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small text-muted text-uppercase fw-bold">Jumlah Grup</label>
                                    <input type="number" min="2" max="20" class="form-control" id="schedJumlahGrup" name="jumlah_grup" value="4" oninput="updateGroupDropdown()">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small text-muted text-uppercase fw-bold">Grup Bertugas</label>
                                    <select class="form-select" id="schedGrupPilihan" name="grup_ke">
                                        <option value="0">Otomatis (Bergiliran)</option>
                                        <option value="1">Grup 1</option>
                                        <option value="2">Grup 2</option>
                                        <option value="3">Grup 3</option>
                                        <option value="4">Grup 4</option>
                                    </select>
                                </div>
                            </div>
                            <div class="alert alert-info py-2 px-3 small mb-2" id="groupCalcInfo">
                                <i class="bi bi-info-circle me-1"></i> Truna dibagi menjadi <strong>4 grup</strong>. Setiap generate membuat <strong>1 jadwal</strong> untuk grup bertugas secara bergiliran.
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary w-100" onclick="openPreviewGrup()">
                                <i class="bi bi-people me-1"></i> Lihat Pembagian Grup
                            </button>
                        </div>

                        <!-- Status Awal Otomatis (Default Tidak Hadir dengan denda aktif) -->
                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <div class="form-check form-switch mb-1">
                                <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="schedStatusAwal" name="status_awal" value="Tidak Hadir" checked onchange="updateStatusAwalText()">
                                <label class="form-check-label fw-bold small text-dark" for="schedStatusAwal" id="lblStatusAwal">
                                    Status Awal: <span class="badge bg-danger">Tidak Hadir</span>
                                </label>
                            </div>
                            <div class="form-text small text-muted" id="descStatusAwal">
                                Anggota otomatis dikenakan denda dasar saat jadwal dibuat. Centang hadir di daftar absensi untuk yang hadir (denda Rp 0).
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Denda Dasar (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" min="0" class="form-control" id="schedDenda" name="denda_dasar" value="10000">
                            </div>
                        </div>

                        <div class="mb-3 form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="schedKelipatan" name="kelipatan" value="1" checked>
                            <label class="form-check-label" for="schedKelipatan">Denda Berlipat</label>
                            <div class="form-text small">Denda bertambah jika sering tidak hadir.</div>
                        </div>

                        <div class="mb-3 form-check form-switch" id="secAutoPenggantiWrapper">
                            <input type="checkbox" class="form-check-input" id="schedAutoFill" name="auto_fill_quota" value="1" checked>
                            <label class="form-check-label" for="schedAutoFill">Otomatis Cari Pengganti</label>
                            <div class="form-text small">Sistem akan mencari anggota berikutnya jika kuota kurang.</div>
                        </div>

                        <button type="button" class="btn btn-primary w-100 py-2 mt-2 fw-bold shadow-sm" onclick="createSchedule()">
                            <i class="bi bi-magic me-1"></i> Generate Jadwal
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Daftar Absensi -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h6 class="card-title mb-0 fw-bold text-primary"><i class="bi bi-list-check me-2"></i>Daftar Absensi</h6>
                        <div id="scheduleGroupBadge" class="mt-1" style="display:none;"></div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-sm btn-outline-success" onclick="bulkSetAttendance('Hadir')" title="Tandai semua anggota di sesi ini Hadir">
                            <i class="bi bi-check-all me-1"></i> Centang Semua Hadir
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="bulkSetAttendance('Tidak Hadir')" title="Tandai semua anggota di sesi ini Tidak Hadir">
                            <i class="bi bi-x-circle me-1"></i> Tandai Semua Tidak Hadir
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="loadSchedule()">
                            <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table table-modern w-100">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4" style="width: 50px">No</th>
                                    <th>Nama Anggota</th>
                                    <th class="text-center" style="width: 150px">Status</th>
                                    <th class="text-end" style="width: 120px">Denda</th>
                                    <th class="text-end pe-4" style="width: 80px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="scheduleBody">
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <div class="spinner-border spinner-border-sm text-secondary me-2" role="status"></div>
                                        Memuat data...
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-light fw-bold">
                                <tr>
                                    <td colspan="2" class="ps-4">Total</td>
                                    <td class="text-center" id="sumHadir">-</td>
                                    <td class="text-end" id="sumDenda">-</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="small text-muted">
                        <i class="bi bi-info-circle me-1"></i> Centang anggota yang hadir, lalu klik tombol simpan.
                    </div>
                    <button type="button" class="btn btn-success px-4 fw-bold shadow-sm" id="btnSimpanKehadiran" onclick="simpanKehadiran()">
                        <i class="bi bi-check-circle me-1"></i> Simpan Kehadiran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Bulanan -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="card-title mb-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>Riwayat & Rekap Bulanan</h6>
            <div class="d-flex gap-2">
                <select id="filterMonth" class="form-select form-select-sm" style="width: 120px;" onchange="loadMonthlyHistory()">
                    <?php for($m=1; $m<=12; $m++): ?>
                        <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                    <?php endfor; ?>
                </select>
                <select id="filterYear" class="form-select form-select-sm" style="width: 100px;" onchange="loadMonthlyHistory()">
                    <?php for($y=date('Y'); $y>=date('Y')-2; $y--): ?>
                        <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-modern w-100" id="historyTable">
                    <thead class="bg-light sticky-top" style="z-index: 10;">
                        <tr id="historyHeader">
                            <th class="ps-4" style="width: 50px;">No</th>
                            <th style="min-width: 200px;">Nama Anggota</th>
                            <th class="text-center bg-light" style="min-width: 100px;">Total Denda</th>
                        </tr>
                    </thead>
                    <tbody id="monthlyHistoryBody">
                        <tr><td colspan="100%" class="text-center py-4 text-muted">Muat data...</td></tr>
                    </tbody>
                    <tfoot class="bg-light fw-bold sticky-bottom" style="z-index: 10;" id="monthlyHistoryFoot">
                    </tfoot>
                </table>
            </div>
        </div>
    <!-- Modal Preview Pembagian Grup -->
    <div class="modal fade" id="modalPreviewGrup" tabindex="-1" aria-labelledby="modalPreviewGrupLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalPreviewGrupLabel"><i class="bi bi-people-fill me-2"></i>Pembagian Grup Truna <?= esc($labelSaatIni) ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="modalPreviewGrupBody">
                    <div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm me-2"></div>Memuat pembagian grup...</div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Pass PHP variables to JS
const ROTATION_TYPE = "<?= $jenisRotasi ?>";
const URLS = {
    create: "<?= site_url('admin/sistem-rotasi/buat-jadwal') ?>",
    get: "<?= site_url('admin/sistem-rotasi/ambil-jadwal') ?>",
    history: "<?= site_url('admin/sistem-rotasi/riwayat-bulanan') ?>",
    delete: "<?= site_url('admin/sistem-rotasi/hapus-jadwal') ?>",
    mark: "<?= site_url('admin/sistem-rotasi/tandai-kehadiran') ?>",
    saveAbsen: "<?= site_url('admin/sistem-rotasi/simpan-absen') ?>",
    swap: "<?= site_url('admin/sistem-rotasi/tukar-jadwal') ?>",
    swapPage: "<?= site_url('admin/sistem-rotasi/tukar') ?>",
    notePage: "<?= site_url('admin/sistem-rotasi/catatan') ?>/",
    previewGrup: "<?= site_url('admin/sistem-rotasi/preview-grup') ?>",
    bulkKehadiran: "<?= site_url('admin/sistem-rotasi/bulk-kehadiran') ?>"
};

let currentJadwalId = 0;

document.addEventListener('DOMContentLoaded', function() {
    updateModeUI();
    updateGroupDropdown();
    updateStatusAwalText();
    loadSchedule();
    loadMonthlyHistory();
});

function updateModeUI() {
    const mode = document.querySelector('input[name="mode_peserta"]:checked')?.value || 'grup';
    const secKuota = document.getElementById('secKuota');
    const secSemua = document.getElementById('secSemua');
    const secGrup = document.getElementById('secGrup');
    const secAutoPengganti = document.getElementById('secAutoPenggantiWrapper');

    if (secKuota) secKuota.style.display = (mode === 'kuota') ? 'block' : 'none';
    if (secSemua) secSemua.style.display = (mode === 'semua') ? 'block' : 'none';
    if (secGrup) secGrup.style.display = (mode === 'grup') ? 'block' : 'none';
    if (secAutoPengganti) secAutoPengganti.style.display = (mode === 'kuota') ? 'block' : 'none';

    updateGroupDropdown();
}

function updateGroupDropdown() {
    const jGrup = Math.max(2, parseInt(document.getElementById('schedJumlahGrup')?.value) || 4);
    const sel = document.getElementById('schedGrupPilihan');
    if (sel) {
        const currentVal = sel.value;
        let html = '<option value="0">Otomatis (Bergiliran)</option>';
        for (let i = 1; i <= jGrup; i++) {
            html += `<option value="${i}">Grup ${i}</option>`;
        }
        sel.innerHTML = html;
        if (parseInt(currentVal) <= jGrup && parseInt(currentVal) > 0) {
            sel.value = currentVal;
        } else {
            sel.value = "0";
        }
    }
    
    const infoEl = document.getElementById('groupCalcInfo');
    if (infoEl) {
        infoEl.innerHTML = `<i class="bi bi-info-circle me-1"></i> Truna dibagi menjadi <strong>${jGrup} grup</strong>. Setiap generate membuat <strong>1 jadwal</strong> untuk grup bertugas secara bergiliran.`;
    }
}

function updateStatusAwalText() {
    const sw = document.getElementById('schedStatusAwal');
    const lbl = document.getElementById('lblStatusAwal');
    const desc = document.getElementById('descStatusAwal');
    if (!sw || !lbl) return;

    if (sw.checked) {
        lbl.innerHTML = 'Status Awal: <span class="badge bg-danger">Tidak Hadir</span>';
        if (desc) desc.innerHTML = 'Anggota otomatis dikenakan denda dasar saat jadwal dibuat. Centang hadir di daftar absensi untuk yang hadir (denda Rp 0).';
    } else {
        lbl.innerHTML = 'Status Awal: <span class="badge bg-warning text-dark">Menunggu</span>';
        if (desc) desc.innerHTML = 'Anggota berstatus menunggu kehadiran (belum ada denda) sampai absensi ditandai.';
    }
}

function openPreviewGrup() {
    const jGrup = parseInt(document.getElementById('schedJumlahGrup')?.value) || 4;
    const modalEl = document.getElementById('modalPreviewGrup');
    const bodyEl = document.getElementById('modalPreviewGrupBody');
    if (!modalEl || !bodyEl) return;

    const modal = new bootstrap.Modal(modalEl);
    bodyEl.innerHTML = '<div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm me-2"></div>Memuat pembagian grup...</div>';
    modal.show();

    post(URLS.previewGrup, { jumlah_grup: jGrup })
    .then(res => {
        if (!res.success || !res.groups || res.groups.length === 0) {
            bodyEl.innerHTML = '<div class="alert alert-warning">Tidak dapat memuat pembagian grup. Pastikan ada anggota aktif yang eligible.</div>';
            return;
        }

        let html = `<div class="row g-3">`;
        res.groups.forEach(g => {
            html += `
                <div class="col-md-6">
                    <div class="card border border-primary-subtle shadow-none h-100">
                        <div class="card-header bg-primary-subtle py-2 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary"><i class="bi bi-people-fill me-1"></i> Grup ${g.grup_ke}</span>
                            <span class="badge bg-primary rounded-pill">${g.jumlah_anggota} Truna</span>
                        </div>
                        <div class="card-body p-2" style="max-height: 250px; overflow-y: auto;">
                            <ol class="list-group list-group-flush list-group-numbered mb-0">`;
            g.anggota.forEach(m => {
                html += `
                    <li class="list-group-item py-1 px-2 d-flex justify-content-between align-items-center small">
                        <div class="ms-2 me-auto">
                            <span class="fw-medium">${m.nama}</span>
                            <span class="text-muted ms-1">(${m.jabatan})</span>
                        </div>
                        <span class="badge bg-light text-dark border">Absen ${m.nomor_absen}</span>
                    </li>`;
            });
            html += `       </ol>
                        </div>
                    </div>
                </div>`;
        });
        html += `</div>`;
        bodyEl.innerHTML = html;
    })
    .catch(err => {
        console.error(err);
        bodyEl.innerHTML = '<div class="alert alert-danger">Gagal menghubungi server untuk memuat preview grup.</div>';
    });
}

function bulkSetAttendance(status) {
    const date = document.getElementById('schedDate').value;
    const sesi = document.getElementById('schedSesi') ? document.getElementById('schedSesi').value : '0';

    if (!confirm(`Tandai SEMUA anggota pada sesi ini sebagai ${status.toUpperCase()}?`)) return;

    post(URLS.bulkKehadiran, {
        rotation_type: ROTATION_TYPE,
        rotation_date: date,
        sesi: sesi,
        jadwal_id: currentJadwalId || 0,
        status: status
    })
    .then(res => {
        if (res.success) {
            showToast(res.message || `Semua anggota berhasil ditandai ${status}`, 'success');
            loadSchedule();
            loadMonthlyHistory();
        } else {
            showToast(res.message || 'Gagal mengubah kehadiran massal', 'danger');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Terjadi kesalahan koneksi', 'danger');
    });
}

function createSchedule() {
    const btn = document.querySelector('button[onclick="createSchedule()"]');
    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Proses...';

    const form = document.getElementById('scheduleForm');
    const formData = new FormData(form);
    formData.append('rotation_type', ROTATION_TYPE);

    const modePeserta = document.querySelector('input[name="mode_peserta"]:checked')?.value || 'grup';
    formData.set('mode_peserta', modePeserta);

    if (modePeserta === 'grup') {
        formData.set('mode_grup', '1');
    } else {
        formData.set('mode_grup', '0');
    }

    const swStatusAwal = document.getElementById('schedStatusAwal');
    if (swStatusAwal && swStatusAwal.checked) {
        formData.set('status_awal', 'Tidak Hadir');
    } else {
        formData.set('status_awal', 'Menunggu');
    }

    if (!document.getElementById('schedKelipatan').checked) formData.append('kelipatan', '0');
    if (document.getElementById('schedAutoFill') && !document.getElementById('schedAutoFill').checked) formData.append('auto_fill_quota', '0');

    const data = {};
    formData.forEach((value, key) => data[key] = value);

    if (typeof post === 'function') {
        post(URLS.create, data)
        .then(res => {
            if (res.success) {
                showToast(res.message || 'Jadwal berhasil dibuat!', 'success');
                const sesiEl = document.getElementById('schedSesi');
                if (sesiEl) sesiEl.value = '0';
                loadSchedule();
                loadMonthlyHistory();
            } else {
                showToast(res.message || 'Gagal membuat jadwal', 'danger');
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        });
    } else {
        console.error('Helper post() not found');
        btn.disabled = false;
    }
}

function loadSchedule() {
    const date = document.getElementById('schedDate').value;
    const sesi = document.getElementById('schedSesi') ? document.getElementById('schedSesi').value : '0';
    const tbody = document.getElementById('scheduleBody');
    
    // Simple GET fetch
    fetch(`${URLS.get}?rotation_type=${encodeURIComponent(ROTATION_TYPE)}&rotation_date=${encodeURIComponent(date)}&sesi=${encodeURIComponent(sesi)}`, {
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(r => r.json())
    .then(data => {
        if (data && data.schedule) {
            currentJadwalId = data.schedule.id || 0;
            if (document.getElementById('schedSesi')) {
                const sel = document.getElementById('schedSesi');
                const list = data.schedule.available_sessions || [];
                const chosen = Number(data.schedule.sesi || 1);
                sel.innerHTML = '<option value="0">Terbaru</option>' + list.map(s => `<option value="${s}">Sesi ${s}</option>`).join('');
                sel.value = String(chosen);
            }
            const grpBadge = document.getElementById('scheduleGroupBadge');
            if (grpBadge) {
                if (data.schedule.mode_grup == 1 && data.schedule.grup_ke > 0) {
                    grpBadge.innerHTML = `<span class="badge bg-primary-subtle text-primary border border-primary"><i class="bi bi-people-fill me-1"></i>Grup ${data.schedule.grup_ke} dari ${data.schedule.jumlah_grup} grup</span>`;
                    grpBadge.style.display = 'block';
                } else {
                    grpBadge.style.display = 'none';
                }
            }
        }
        if (!data.success) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${data.message || 'Gagal memuat data'}</td></tr>`;
            return;
        }

        const items = data.items || [];
        if (items.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-calendar-x d-block fs-3 mb-2"></i>Belum ada jadwal untuk tanggal ini.<br>Silakan buat jadwal baru di panel kiri.</td></tr>`;
            updateSummary(0, 0);
            return;
        }

        let html = '';
        items.forEach((it, idx) => {
            const isChecked = it.status === 'Hadir';
            const statusLabel = it.status === 'Menunggu' ? 'Menunggu' : (isChecked ? 'Hadir' : 'Tidak Hadir');
            const statusBadge = it.status === 'Menunggu' ? 'bg-warning text-dark' : (isChecked ? 'bg-success' : 'bg-danger');
            
            const fineVal = Number(it.fine);
            const fineHtml = isChecked 
                ? '<span class="text-success fw-bold">-</span>'
                : (fineVal > 0 ? `<span class="text-danger fw-bold">Rp ${fineVal.toLocaleString('id-ID')}</span>` : '<span class="text-muted">-</span>');
            
            let itemHtml = '';
            if (it.item_info) {
                const itemStatus = it.item_info.dibawa ? 
                    '<span class="badge bg-success-subtle text-success border border-success ms-2"><i class="bi bi-box-seam me-1"></i>Bawa ' + it.item_info.nama + '</span>' : 
                    '<span class="badge bg-danger-subtle text-danger border border-danger ms-2"><i class="bi bi-x-circle me-1"></i>Tidak Bawa ' + it.item_info.nama + '</span>';
                
                // If status is Menunggu, show neutral
                if (it.status === 'Menunggu') {
                    itemHtml = '<div class="small text-muted mt-1"><i class="bi bi-box-seam me-1"></i>Wajib: ' + it.item_info.nama + '</div>';
                } else {
                    itemHtml = '<div class="mt-1">' + itemStatus + '</div>';
                }
            }

            html += `
                <tr data-rotasi-id="${it.id}" data-member-id="${it.member_id}">
                    <td class="ps-4">${idx + 1}</td>
                    <td>
                        <div class="fw-medium">${it.full_name}</div>
                        ${itemHtml}
                        ${it.catatan ? '<div class="small text-muted fst-italic mt-1"><i class="bi bi-info-circle me-1"></i>' + it.catatan + '</div>' : ''}
                    </td>
                    <td class="text-center" style="cursor:pointer" onclick="toggleAttendanceCell(event, ${it.member_id})">
                        <div class="form-check form-switch d-inline-block">
                            <input class="form-check-input" type="checkbox" role="switch" 
                                   id="attSwitch_${it.member_id}" 
                                   ${isChecked ? 'checked' : ''}
                                   onchange="toggleAttendance(${it.member_id}, this.checked)">
                            <label class="form-check-label small ms-1" for="attSwitch_${it.member_id}">
                                <span class="badge ${statusBadge} rounded-pill">${statusLabel}</span>
                            </label>
                        </div>
                    </td>
                    <td class="text-end">
                        ${fineHtml}
                    </td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-danger border-0" onclick="deleteRotation(${it.id})" title="Tendang dari jadwal">
                            <i class="bi bi-person-x"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-secondary border-0" onclick="goSwap(${it.member_id})" title="Tukar jadwal">
                            <i class="bi bi-arrow-left-right"></i>
                        </button>
                        <a class="btn btn-sm btn-outline-primary border-0" href="${URLS.notePage + it.id}" title="Catatan kehadiran">
                            <i class="bi bi-journal-text"></i>
                        </a>
                    </td>
                </tr>
            `;
        });
        tbody.innerHTML = html;
        
        const sum = data.summary || {hadir: 0, total_denda: 0};
        updateSummary(sum.hadir, sum.total_denda);
    })
    .catch(err => {
        console.error(err);
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">Terjadi kesalahan koneksi.</td></tr>`;
    });
}

function updateSummary(hadir, denda) {
    document.getElementById('sumHadir').innerHTML = `<span class="badge bg-success rounded-pill px-3">Hadir: ${hadir}</span>`;
    document.getElementById('sumDenda').innerHTML = `<span class="badge bg-danger rounded-pill px-3">Rp ${Number(denda).toLocaleString('id-ID')}</span>`;
}

function toggleAttendance(memberId, isChecked) {
    const action = isChecked ? 'hadir' : 'denda';
    const date = document.getElementById('schedDate').value;
    const sesi = document.getElementById('schedSesi') ? document.getElementById('schedSesi').value : '0';
    const switchEl = document.getElementById(`attSwitch_${memberId}`);
    
    // Optimistic UI could be done here, but let's stick to safe server confirmation
    switchEl.disabled = true;

    const data = {
        rotation_type: ROTATION_TYPE,
        rotation_date: date,
        sesi: sesi,
        member_id: memberId,
        action: action
    };

    post(URLS.mark, data)
    .then(res => {
        if (res.success) {
            loadSchedule(); // Reload to update fines and totals
            loadMonthlyHistory(); // Reload history matrix
        } else {
            showToast(res.message || 'Gagal update kehadiran', 'danger');
            switchEl.checked = !isChecked; // Revert
            switchEl.disabled = false;
        }
    })
    .catch(() => {
        switchEl.checked = !isChecked;
        switchEl.disabled = false;
    });
}

function simpanKehadiran() {
    const btn = document.getElementById('btnSimpanKehadiran');
    const originalContent = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    }

    const rows = document.querySelectorAll('#scheduleBody tr[data-rotasi-id]');
    if (rows.length === 0) {
        showToast('Tidak ada data absensi untuk disimpan.', 'warning');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }
        return;
    }

    const attendance = [];
    rows.forEach(row => {
        const rotasiId = row.getAttribute('data-rotasi-id');
        const sw = row.querySelector('input[type="checkbox"][role="switch"]');
        const status = (sw && sw.checked) ? 'Hadir' : 'Tidak Hadir';
        attendance.push({
            rotation_id: parseInt(rotasiId),
            status: status
        });
    });

    post(URLS.saveAbsen, {
        rotation_type: ROTATION_TYPE,
        attendance: JSON.stringify(attendance)
    })
    .then(res => {
        if (res.success) {
            showToast(res.message || 'Semua kehadiran berhasil disimpan!', 'success');
            loadSchedule();
            loadMonthlyHistory();
        } else {
            showToast(res.message || 'Gagal menyimpan kehadiran', 'danger');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Terjadi kesalahan saat menyimpan kehadiran', 'danger');
    })
    .finally(() => {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }
    });
}

function toggleAttendanceCell(event, memberId) {
    if (event.target && (event.target.classList.contains('form-check-input') || event.target.closest('input'))) return;
    const sw = document.getElementById(`attSwitch_${memberId}`);
    if (!sw || sw.disabled) return;
    sw.checked = !sw.checked;
    toggleAttendance(memberId, sw.checked);
}

function deleteRotation(id) {
    if(!confirm('Yakin ingin menghapus anggota ini dari jadwal?')) return;

    post(URLS.delete + '/' + id, {})
    .then(res => {
        if(res.success) {
            showToast('Data dihapus', 'success');
            loadSchedule();
            loadMonthlyHistory();
        } else {
            showToast(res.message || 'Gagal menghapus', 'danger');
        }
    });
}

function loadMonthlyHistory() {
    const tbody = document.getElementById('monthlyHistoryBody');
    const thead = document.getElementById('historyHeader');
    const tfoot = document.getElementById('monthlyHistoryFoot');
    const year = document.getElementById('filterYear').value;
    const month = document.getElementById('filterMonth').value;

    fetch(`${URLS.history}?rotation_type=${encodeURIComponent(ROTATION_TYPE)}&year=${year}&month=${month}`, {
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) {
            tbody.innerHTML = `<tr><td colspan="100%" class="text-center text-danger py-4">${data.message || 'Gagal'}</td></tr>`;
            return;
        }

        const members = data.members || [];
        const dates = data.dates || [];
        const matrix = data.data || {};
        const totalFines = data.total_fines || {};

        if (dates.length === 0) {
            tbody.innerHTML = `<tr><td colspan="100%" class="text-center text-muted py-5">Tidak ada data jadwal pada periode ini.</td></tr>`;
            thead.innerHTML = '<th class="ps-4" style="width: 50px;">No</th><th style="min-width: 200px;">Nama Anggota</th><th class="text-center bg-light">Total Denda</th>';
            tfoot.innerHTML = '';
            return;
        }

        // 1. Build Header
        let headerHtml = '<th class="ps-4" style="width: 50px;">No</th><th style="min-width: 200px;">Nama Anggota</th>';
        let colTotalFine = {};
        let colTotalHadir = {};
        
        dates.forEach(d => {
            const dateStr = (typeof d === 'object') ? d.date : d;
            const key = (typeof d === 'object') ? d.key : d;
            const session = (typeof d === 'object') ? (d.session || 1) : 1;
            
            const dObj = new Date(dateStr);
            const dStr = dObj.toLocaleDateString('id-ID', {day: '2-digit', month: '2-digit'});
            const sessionBadge = (session > 1) ? `<span class="badge bg-secondary ms-1" style="font-size: 0.6em;">S${session}</span>` : '';

            headerHtml += `<th class="text-center align-middle" style="min-width: 80px;">
                <div class="fw-bold">${dStr}${sessionBadge}</div>
            </th>`;
            colTotalFine[key] = 0;
            colTotalHadir[key] = 0;
        });
        headerHtml += '<th class="text-center bg-light fw-bold align-middle" style="min-width: 120px;">Total Denda</th>';
        thead.innerHTML = headerHtml;

        // 2. Build Rows
        let bodyHtml = '';
        let grandTotalFine = 0;

        members.forEach((m, idx) => {
            let rowHtml = `<tr><td class="text-center">${idx + 1}</td><td class="fw-medium">${m.full_name}</td>`;
            
            dates.forEach(d => {
                const key = (typeof d === 'object') ? d.key : d;
                const cell = (matrix[m.id] && matrix[m.id][key]) ? matrix[m.id][key] : null;
                
                if (cell) {
                    let content = '-';
                    let cls = 'bg-light text-muted';
                    
                    if (cell.status === 'Hadir') {
                        cls = 'bg-success-subtle text-success';
                        content = '<i class="bi bi-check-lg"></i>';
                        colTotalHadir[key]++;
                    } else if (cell.status === 'Tidak Hadir') {
                        cls = 'bg-danger-subtle text-danger';
                        content = '<i class="bi bi-x-lg"></i>';
                        const f = Number(cell.fine);
                        if (f > 0) {
                            content += `<div style="font-size: 0.7em;">${(f/1000).toFixed(0)}k</div>`;
                            colTotalFine[key] += f;
                        }
                    } else {
                        cls = 'bg-warning-subtle text-warning';
                        content = '<i class="bi bi-hourglass"></i>';
                    }
                    rowHtml += `<td class="text-center ${cls} p-1 border">${content}</td>`;
                } else {
                    rowHtml += `<td class="text-center bg-light border text-muted">-</td>`;
                }
            });

            const tf = totalFines[m.id] || 0;
            grandTotalFine += tf;
            const tfStr = tf > 0 ? `Rp ${Number(tf).toLocaleString('id-ID')}` : '-';
            rowHtml += `<td class="text-end fw-bold pe-3 text-danger bg-light">${tfStr}</td></tr>`;
            bodyHtml += rowHtml;
        });
        tbody.innerHTML = bodyHtml;

        // 3. Build Footer
        let footHtml = '<tr class="bg-light"><td colspan="2" class="text-end pe-3 fw-bold">Total Denda Harian:</td>';
        dates.forEach(d => {
            const key = (typeof d === 'object') ? d.key : d;
            const val = colTotalFine[key];
            footHtml += `<td class="text-center text-danger small fw-bold">${val > 0 ? (val/1000).toFixed(0)+'k' : '-'}</td>`;
        });
        const gtfStr = grandTotalFine > 0 ? `Rp ${grandTotalFine.toLocaleString('id-ID')}` : '-';
        footHtml += `<td class="text-end fw-bold text-danger pe-3">${gtfStr}</td></tr>`;
        tfoot.innerHTML = footHtml;
    });
}

function goSwap(memberId) {
    const date = document.getElementById('schedDate').value;
    const sesi = document.getElementById('schedSesi') ? document.getElementById('schedSesi').value : '0';
    window.location.href = `${URLS.swapPage}?rotation_type=${encodeURIComponent(ROTATION_TYPE)}&rotation_date=${encodeURIComponent(date)}&sesi=${encodeURIComponent(sesi)}&member_id_a=${encodeURIComponent(memberId)}`;
}
</script>
<?= $this->endSection() ?>
