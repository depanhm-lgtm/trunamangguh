<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<style>
    .sticky-col-1 {
        position: sticky;
        left: 0;
        z-index: 10;
        width: 50px;
        min-width: 50px;
    }
    .sticky-col-2 {
        position: sticky;
        left: 50px;
        z-index: 10;
        min-width: 200px;
        border-right: 2px solid #dee2e6;
    }
    thead th.sticky-col-1, thead th.sticky-col-2 {
        z-index: 20;
        background-color: #f8fafc;
    }
    tbody td.sticky-col-1, tbody td.sticky-col-2 {
        background-color: #fff;
    }
    td[data-member-id][data-activity-id] {
        cursor: pointer;
    }
    .attendance-checkbox {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        border: 2px solid #cbd5e1;
        cursor: pointer;
        transition: all 0.2s ease;
        appearance: none;
        -webkit-appearance: none;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .attendance-checkbox:checked {
        background: #10b981;
        border-color: #10b981;
    }
    .attendance-checkbox:checked::after {
        content: '✓';
        color: white;
        font-size: 14px;
        font-weight: bold;
    }
    .attendance-checkbox:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .bg-hadir {
        background-color: #ecfdf5 !important;
    }
    .bg-tidak-hadir {
        background-color: #fef2f2 !important;
    }
    .stat-card {
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        transition: all 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
</style>
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 fw-bold text-primary"><i class="bi bi-clipboard-check me-2"></i>Input Kehadiran</h5>
    </div>
    <div class="card-body">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div class="d-flex align-items-center gap-2">
                <a href="?month=<?= $month == 1 ? 12 : $month - 1 ?>&year=<?= $month == 1 ? $year - 1 : $year ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-chevron-left"></i></a>
                <span class="fw-bold fs-5 mx-2"><?= date('F Y', mktime(0, 0, 0, $month, 1, $year)) ?></span>
                <a href="?month=<?= $month == 12 ? 1 : $month + 1 ?>&year=<?= $month == 12 ? $year + 1 : $year ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-chevron-right"></i></a>
            </div>
            <div class="d-flex gap-2">
                <a class="btn btn-primary btn-sm" href="<?= site_url('admin/activities/create') ?>"><i class="bi bi-plus-lg me-1"></i> Tambah Kegiatan</a>
                <a class="btn btn-success btn-sm" href="<?= site_url('admin/attendance/export-excel') ?>"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
            </div>
        </div>

        <ul class="nav nav-pills mb-4">
            <li class="nav-item"><a class="nav-link active" href="<?= site_url('admin/attendance?year=' . (int)$year . '&month=' . (int)$month) ?>"><i class="bi bi-pencil-square me-1"></i> Input Kehadiran</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/attendance/notes?year=' . (int)$year . '&month=' . (int)$month) ?>"><i class="bi bi-journal-text me-1"></i> Catatan Kehadiran</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/attendance/fines') ?>"><i class="bi bi-currency-dollar me-1"></i> Denda Keseluruhan</a></li>
        </ul>

        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="p-3 rounded-3 bg-white stat-card">
                    <div class="small text-muted text-uppercase fw-semibold">Total Anggota</div>
                    <div class="fw-bold fs-4 text-primary"><?= number_format($totalMembers ?? 0) ?></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 rounded-3 bg-white stat-card">
                    <div class="small text-muted text-uppercase fw-semibold">Total Kegiatan</div>
                    <div class="fw-bold fs-4 text-info"><?= number_format($totalActivities ?? 0) ?></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 rounded-3 bg-white stat-card">
                    <div class="small text-muted text-uppercase fw-semibold">Total Hadir</div>
                    <div class="fw-bold fs-4 text-success" id="totalHadirKeseluruhan"><?= number_format($totalAttendanceCount ?? 0) ?></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 rounded-3 bg-white stat-card">
                    <div class="small text-muted text-uppercase fw-semibold">Total Denda</div>
                    <div class="fw-bold fs-4 text-danger" id="totalDendaKeseluruhan">Rp <?= number_format(array_sum($fineTotalPerMember ?? []), 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <?php if (empty($activities)): ?>
        <div class="alert alert-warning d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
            <div>
                <strong>Tidak ada kegiatan untuk bulan ini.</strong><br>
                Buat kegiatan baru di <a href="<?= site_url('admin/activities') ?>" class="alert-link">Daftar Kegiatan</a> atau pindah ke bulan lain menggunakan panah navigasi di atas.
            </div>
        </div>
        <?php else: ?>
        <div class="table-responsive table-responsive-custom">
            <table class="table table-modern w-100" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th rowspan="2" class="align-middle text-center sticky-col-1">No</th>
                        <th rowspan="2" class="align-middle text-center sticky-col-2">Nama Anggota</th>
                        <th colspan="<?= count($activities) ?>" class="text-center">Kegiatan</th>
                        <th rowspan="2" class="align-middle text-center">Total Denda</th>
                    </tr>
                    <tr>
                        <?php foreach ($activities as $act): ?>
                            <th class="text-center" style="min-width: 180px;">
                                <div class="d-flex flex-column align-items-center gap-1">
                                    <div class="d-flex justify-content-center align-items-center gap-1">
                                        <div class="text-truncate text-center fw-bold" style="max-width: 120px;" title="<?= esc($act['nama_kegiatan']) ?>"><?= esc($act['nama_kegiatan']) ?></div>
                                        <a href="<?= base_url('admin/activities/' . $act['id'] . '/edit') ?>" class="text-secondary small ms-1" title="Edit Kegiatan"><i class="bi bi-pencil"></i></a>
                                        <form method="post" action="<?= base_url('admin/activities/' . $act['id'] . '/delete') ?>" class="d-inline" onsubmit="return confirm('Yakin hapus kegiatan &quot;<?= esc($act['nama_kegiatan']) ?>&quot;?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-link text-danger p-0 border-0 ms-1 small" title="Hapus Kegiatan"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    <small class="d-block text-muted"><?= date('d/m', strtotime($act['tanggal_kegiatan'])) ?><?= !empty($act['dikunci']) ? ' • <span class="text-danger"><i class="bi bi-lock"></i></span>' : '' ?></small>
                                </div>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                        <tr><td colspan="<?= count($activities) + 3 ?>" class="text-center py-3">Tidak ada data anggota</td></tr>
                    <?php else: ?>
                        <?php foreach ($members as $i => $m): ?>
                            <tr>
                                <td class="text-center sticky-col-1"><?= $i + 1 ?></td>
                                <td class="sticky-col-2 fw-semibold"><?= esc($m['nama_lengkap']) ?></td>
                                <?php foreach ($activities as $act): ?>
                                    <?php
                                        $status = $attendance[$m['id']][$act['id']]['attendance_status'] ?? '';
                                        $fine = $attendance[$m['id']][$act['id']]['fine_amount'] ?? 0;

                                        if ($status === '') {
                                            $status = 'Tidak Hadir';
                                            $fine = (int) ($act['denda_standar'] ?? 0);
                                        }

                                        $bgClass = ($status === 'Hadir') ? 'bg-hadir' : 'bg-tidak-hadir';
                                        $checked = ($status === 'Hadir') ? 'checked' : '';
                                        $disabled = !empty($act['dikunci']) ? 'disabled' : '';
                                    ?>
                                    <?php $isExcluded = !empty($attendance[$m['id']][$act['id']]['_excluded']); ?>
                                    <?php if ($isExcluded): ?>
                                    <td class="text-center align-middle text-muted" title="Belum 1 bulan sejak bergabung">
                                        <span class="small">-</span>
                                    </td>
                                    <?php else: ?>
                                    <td class="text-center align-middle <?= $bgClass ?>" data-member-id="<?= (int) $m['id'] ?>" data-activity-id="<?= (int) $act['id'] ?>" data-fine-standard="<?= (int) ($act['denda_standar'] ?? 0) ?>" onclick="toggleCellAttendance(event, this)">
                                        <div class="d-flex flex-column align-items-center justify-content-center gap-1">
                                            <input class="attendance-checkbox" type="checkbox" <?= $checked ?> <?= $disabled ?>>
                                            <div class="fine-text text-danger small fw-semibold <?= ($status === 'Hadir') ? 'd-none' : '' ?>">Rp <?= number_format((int) $fine, 0, ',', '.') ?></div>
                                        </div>
                                    </td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <td class="text-center fw-bold text-danger" id="totalDendaAnggota-<?= (int) $m['id'] ?>">
                                    Rp <?= number_format($fineTotalPerMember[$m['id']] ?? 0, 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>

                <?php if (!empty($members) && !empty($activities)): ?>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="2" class="text-end">Total Denda Kegiatan</th>
                        <?php foreach ($activities as $act): ?>
                            <th class="text-end text-danger" id="footDendaKegiatan-<?= (int) $act['id'] ?>">Rp <?= number_format(($fineTotalPerActivity[$act['id']] ?? 0), 0, ',', '.') ?></th>
                        <?php endforeach; ?>
                        <th class="text-end text-danger" id="footTotalDenda">Rp <?= number_format(array_sum($fineTotalPerMember ?? []), 0, ',', '.') ?></th>
                    </tr>
                    <tr>
                        <th colspan="2" class="text-end">Total Hadir</th>
                        <?php foreach ($activities as $act): ?>
                            <th class="text-end" id="footHadirKegiatan-<?= (int) $act['id'] ?>"><?= (int) ($hadirCountPerActivity[$act['id']] ?? 0) ?> orang</th>
                        <?php endforeach; ?>
                        <th class="text-end" id="footTotalHadir"><?= (int) array_sum($hadirCountPerActivity ?? []) ?> orang</th>
                    </tr>
                    <tr>
                        <th colspan="2" class="text-end">Aksi</th>
                        <?php foreach ($activities as $act): ?>
                            <th class="text-end">
                                <div class="d-flex gap-2 justify-content-end">
                                    <button type="button" class="btn btn-primary btn-sm" data-aksi="simpan" data-activity-id="<?= (int) $act['id'] ?>" onclick="simpanKegiatan(<?= (int) $act['id'] ?>)" <?= !empty($act['dikunci']) ? 'disabled' : '' ?>><i class="bi bi-save me-1"></i> Simpan</button>
                                    <button type="button" class="btn btn-warning btn-sm" data-aksi="kunci" data-activity-id="<?= (int) $act['id'] ?>" onclick="kunciKegiatan(<?= (int) $act['id'] ?>)" <?= !empty($act['dikunci']) ? 'disabled' : '' ?>><i class="bi bi-lock me-1"></i> Kunci</button>
                                    <button type="button" class="btn btn-success btn-sm" data-aksi="edit" data-activity-id="<?= (int) $act['id'] ?>" onclick="bukaKunciKegiatan(<?= (int) $act['id'] ?>)" <?= empty($act['dikunci']) ? 'disabled' : '' ?>><i class="bi bi-unlock me-1"></i> Edit</button>
                                </div>
                            </th>
                        <?php endforeach; ?>
                        <th></th>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
const URLS = {
    simpanKegiatan: "<?= site_url('admin/attendance/save-activity') ?>",
    kunciKegiatan: "<?= site_url('admin/attendance/lock-activity') ?>",
    bukaKunciKegiatan: "<?= site_url('admin/attendance/unlock-activity') ?>"
};

function rupiah(n) {
    const num = Number(n || 0);
    return 'Rp ' + num.toLocaleString('id-ID');
}

function toggleAttendance(el) {
    const td = el.closest('td');
    if (!td) return;

    const fineStandard = Number(td.dataset.fineStandard || 0);
    const fineText = td.querySelector('.fine-text');

    if (el.checked) {
        td.classList.remove('bg-tidak-hadir');
        td.classList.add('bg-hadir');
        if (fineText) fineText.classList.add('d-none');
    } else {
        td.classList.remove('bg-hadir');
        td.classList.add('bg-tidak-hadir');
        if (fineText) {
            fineText.textContent = 'Rp ' + fineStandard.toLocaleString('id-ID');
            fineText.classList.remove('d-none');
        }
    }

    hitungUlangTotal();
}

function toggleCellAttendance(event, td) {
    if (!td) return;
    const checkbox = td.querySelector('.attendance-checkbox');
    if (!checkbox || checkbox.disabled) return;
    
    // Cegah double-toggle jika yang diklik adalah checkbox itu sendiri
    if (event.target !== checkbox) {
        checkbox.checked = !checkbox.checked;
    }
    
    toggleAttendance(checkbox);
}

function hitungUlangTotal() {
    const totalsMember = {};
    const totalsActivity = {};
    const hadirActivity = {};
    let totalDenda = 0;
    let totalHadir = 0;

    document.querySelectorAll('td[data-member-id][data-activity-id]').forEach(td => {
        const memberId = Number(td.dataset.memberId);
        const activityId = Number(td.dataset.activityId);
        const fineStandard = Number(td.dataset.fineStandard || 0);
        const checkbox = td.querySelector('.attendance-checkbox');
        const isHadir = checkbox && checkbox.checked;

        if (!totalsMember[memberId]) totalsMember[memberId] = 0;
        if (!totalsActivity[activityId]) totalsActivity[activityId] = 0;
        if (!hadirActivity[activityId]) hadirActivity[activityId] = 0;

        if (isHadir) {
            totalHadir += 1;
            hadirActivity[activityId] += 1;
        } else {
            totalsMember[memberId] += fineStandard;
            totalsActivity[activityId] += fineStandard;
            totalDenda += fineStandard;
        }
    });

    Object.keys(totalsMember).forEach(id => {
        const el = document.getElementById('totalDendaAnggota-' + id);
        if (el) el.textContent = rupiah(totalsMember[id]);
    });

    Object.keys(totalsActivity).forEach(id => {
        const head = document.getElementById('totalDendaKegiatan-' + id);
        const foot = document.getElementById('footDendaKegiatan-' + id);
        if (head) head.textContent = rupiah(totalsActivity[id]);
        if (foot) foot.textContent = rupiah(totalsActivity[id]);
    });

    Object.keys(hadirActivity).forEach(id => {
        const el = document.getElementById('footHadirKegiatan-' + id);
        if (el) el.textContent = String(hadirActivity[id]) + ' orang';
    });

    const totalEl = document.getElementById('totalDendaKeseluruhan');
    if (totalEl) totalEl.textContent = rupiah(totalDenda);

    const footTotal = document.getElementById('footTotalDenda');
    if (footTotal) footTotal.textContent = rupiah(totalDenda);

    const hadirEl = document.getElementById('totalHadirKeseluruhan');
    if (hadirEl) hadirEl.textContent = String(totalHadir);

    const footHadir = document.getElementById('footTotalHadir');
    if (footHadir) footHadir.textContent = String(totalHadir) + ' orang';
}

function getStatusMapForActivity(activityId) {
    const map = {};
    document.querySelectorAll('td[data-activity-id="' + activityId + '"] .attendance-checkbox').forEach(cb => {
        const td = cb.closest('td');
        const memberId = Number(td.dataset.memberId);
        map[memberId] = cb.checked;
    });
    return map;
}

function simpanKegiatan(activityId) {
    const members = getStatusMapForActivity(activityId);
    return post(URLS.simpanKegiatan, { activity_id: activityId, members: JSON.stringify(members) })
        .then(res => {
            if (res && res.success) {
                showToast(res.message || 'Berhasil disimpan', 'success');
            } else {
                showToast((res && res.message) ? res.message : 'Gagal menyimpan', 'danger');
            }
            return res;
        });
}

function simpanSemuaKegiatan() {
    const activityIds = Array.from(new Set(Array.from(document.querySelectorAll('td[data-activity-id]')).map(td => td.dataset.activityId)));
    const tasks = activityIds.map(id => {
        const btn = document.querySelector('button[data-aksi="simpan"][data-activity-id="' + id + '"]');
        if (btn && btn.disabled) return Promise.resolve(null);
        return simpanKegiatan(Number(id));
    });

    Promise.all(tasks).then(() => {
        hitungUlangTotal();
    });
}

function kunciKegiatan(activityId) {
    post(URLS.kunciKegiatan, { activity_id: activityId })
        .then(res => {
            if (res && res.success) {
                location.reload();
            } else {
                showToast((res && res.message) ? res.message : 'Gagal mengunci kegiatan', 'danger');
            }
        });
}

function bukaKunciKegiatan(activityId) {
    post(URLS.bukaKunciKegiatan, { activity_id: activityId })
        .then(res => {
            if (res && res.success) {
                location.reload();
            } else {
                showToast((res && res.message) ? res.message : 'Gagal membuka kunci kegiatan', 'danger');
            }
        });
}

document.addEventListener('DOMContentLoaded', hitungUlangTotal);
</script>
<?= $this->endSection() ?>
