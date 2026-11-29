<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<?php
$selectedDate = date('Y-m-d');
if (isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $_GET['date'])) {
    $selectedDate = (string) $_GET['date'];
}
?>

<div class="d-flex align-items-center justify-content-between mb-4 fade-in">
    <div>
        <h4 class="mb-1 fw-bold">Giliran Pesuan Ambu</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= site_url('admin') ?>" class="text-muted text-decoration-none">Admin</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('admin/sistem-rotasi') ?>" class="text-muted text-decoration-none">Rotasi</a></li>
                <li class="breadcrumb-item active text-info" aria-current="page">Giliran Pesuan Ambu</li>
            </ol>
        </nav>
    </div>
</div>

<style>
.layout-split {
    display: grid;
    grid-template-columns: 350px 1fr;
    gap: 1.5rem;
}
@media (max-width: 992px) {
    .layout-split { grid-template-columns: 1fr; }
}
</style>

<div class="layout-split fade-in">
    <!-- Buat Jadwal -->
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-info text-white py-3">
            <h5 class="card-title mb-0 fw-bold"><i class="bi bi-calendar-plus me-2"></i>Buat Jadwal</h5>
        </div>
        <div class="card-body">
            <form id="scheduleForm">
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="schedDate" name="rotation_date" value="<?= esc($selectedDate) ?>" required onchange="loadSchedule()">
                </div>

                <div class="mb-3">
                    <label class="form-label">Sesi</label>
                    <select class="form-select" id="schedSesi" onchange="loadSchedule()">
                        <option value="0">Terbaru</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Jumlah Orang</label>
                    <input type="number" min="1" class="form-control" id="schedJumlah" name="jumlah_orang" value="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" class="form-control" name="keterangan" placeholder="Contoh: Barang kebutuhan minggu ini">
                    <div class="form-text small">Detail barang diisi di halaman Catatan.</div>
                </div>

                <button type="button" class="btn btn-info w-100 fw-bold text-white" onclick="createSchedule()">
                    Generate Jadwal
                </button>
            </form>

            <div class="mt-4 p-3 bg-light rounded small">
                <strong>Aturan:</strong>
                <ul class="ps-3 mb-0 text-muted">
                    <li>Urutan ID tetap (Round Robin).</li>
                    <li>Tidak ada auto-replace.</li>
                    <li>Pointer selalu maju.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Daftar Jadwal -->
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold"><i class="bi bi-list-check me-2"></i>Daftar Absensi</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-secondary" onclick="loadSchedule()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4" style="width: 5%">No</th>
                            <th style="width: 35%">Nama Anggota</th>
                            <th class="text-center" style="width: 25%">Status</th>
                            <th class="text-end pe-4" style="width: 20%">Denda</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="scheduleBody">
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Muat data...
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-light fw-bold">
                        <tr>
                            <td colspan="2" class="ps-4">Total</td>
                            <td class="text-center" id="sumHadir">-</td>
                            <td class="text-end pe-4" id="sumDenda">-</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <!-- Tombol Simpan -->
            <div class="p-3 border-top text-end bg-light">
                <button class="btn btn-primary" onclick="saveAttendance()" id="btnSimpan">
                    <i class="bi bi-save me-1"></i> Simpan Absensi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Bulan Ini -->
<div class="card border-0 shadow-sm mt-4 fade-in">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Bulan Ini</h5>
        <div class="d-flex gap-2">
            <select id="filterMonth" class="form-select form-select-sm" onchange="loadMonthlyHistory()">
                <?php for($m=1; $m<=12; $m++): ?>
                    <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                <?php endfor; ?>
            </select>
            <select id="filterYear" class="form-select form-select-sm" onchange="loadMonthlyHistory()">
                <?php for($y=date('Y'); $y>=date('Y')-2; $y--): ?>
                    <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-custom">
            <table class="table table-modern w-100" id="historyTable">
                <thead class="bg-light sticky-top">
                    <tr id="historyHeader">
                        <th class="ps-4" style="width: 50px;">No</th>
                        <th style="min-width: 200px;">Nama Anggota</th>
                        <th class="text-center bg-light" style="min-width: 100px;">Total Denda</th>
                    </tr>
                </thead>
                <tbody id="monthlyHistoryBody">
                    <tr><td colspan="100%" class="text-center py-4 text-muted">Muat data...</td></tr>
                </tbody>
                <tfoot class="bg-light fw-bold" id="monthlyHistoryFoot">
                    <!-- Totals will be inserted here -->
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
const rotationType = "<?= esc($jenisRotasi ?? 'pesuan-ambu') ?>";
const ROTASI = {
  create: "<?= site_url('admin/sistem-rotasi/buat-jadwal') ?>",
  get: "<?= site_url('admin/sistem-rotasi/ambil-jadwal') ?>",
  delete: "<?= site_url('admin/sistem-rotasi/hapus-jadwal') ?>",
  mark: "<?= site_url('admin/sistem-rotasi/tandai-kehadiran') ?>",
  monthly: "<?= site_url('admin/sistem-rotasi/riwayat-bulanan') ?>",
  notePage: "<?= site_url('admin/sistem-rotasi/catatan') ?>/"
};

async function jsonOrThrow(r) {
  const ct = r.headers.get('content-type') || '';
  if (!ct.includes('application/json')) {
    const txt = await r.text();
    throw new Error('Response bukan JSON: ' + txt.slice(0, 120));
  }
  const data = await r.json();
  if (data && data.csrf && data.csrf.hash) {
      const h = document.querySelector('meta[name="csrf-hash"]');
      if (h) h.setAttribute('content', data.csrf.hash);
  }
  if (data && data.csrf && data.csrf.name) {
      const n = document.querySelector('meta[name="csrf-name"]');
      if (n) n.setAttribute('content', data.csrf.name);
  }
  return data;
}

document.addEventListener('DOMContentLoaded', function() {
    loadSchedule();
    document.getElementById('schedDate').addEventListener('change', function() {
        loadSchedule();
        const catatanBtn = document.getElementById('btnCatatan');
        if(catatanBtn) {
            catatanBtn.href = "<?= site_url('admin/sistem-rotasi/pesuan-ambu') ?>?date=" + encodeURIComponent(this.value);
        }
    });
});

function createSchedule() {
    const btn = document.querySelector('button[onclick="createSchedule()"]');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

    const formData = new FormData(document.getElementById('scheduleForm'));
    formData.append('rotation_type', rotationType);
    formData.append('denda_dasar', '0');
    formData.append('kelipatan', '0');

    const csrf = getCSRF();
    formData.append(csrf.name, csrf.hash);

    fetch(ROTASI.create, {
        method: 'POST',
        headers: {'X-Requested-With': 'XMLHttpRequest'},
        body: formData
    })
    .then(jsonOrThrow)
    .then(data => {
        if (data.success) {
            alert('Jadwal berhasil dibuat!');
            const sesiEl = document.getElementById('schedSesi');
            if (sesiEl) sesiEl.value = '0';
            loadSchedule();
        } else {
            alert('Gagal: ' + data.message);
        }
    })
    .catch(err => alert('Error: ' + err.message))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalText;
    });
}

function loadSchedule() {
    const date = document.getElementById('schedDate').value;
    const sesi = document.getElementById('schedSesi') ? document.getElementById('schedSesi').value : '0';
    const tbody = document.getElementById('scheduleBody');
    
    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Loading...</td></tr>';

    fetch(`${ROTASI.get}?rotation_type=${encodeURIComponent(rotationType)}&rotation_date=${encodeURIComponent(date)}&sesi=${encodeURIComponent(sesi)}`, {
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(jsonOrThrow)
    .then(data => {
        if (data && data.schedule && document.getElementById('schedSesi')) {
            const sel = document.getElementById('schedSesi');
            const list = data.schedule.available_sessions || [];
            const chosen = Number(data.schedule.sesi || 1);
            sel.innerHTML = '<option value="0">Terbaru</option>' + list.map(s => `<option value="${s}">Sesi ${s}</option>`).join('');
            sel.value = String(chosen);
        }
        tbody.innerHTML = '';
        
        if (!data.success) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${data.message || 'Gagal memuat data'}</td></tr>`;
            return;
        }

        const items = data.items || [];
        if (items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada jadwal untuk tanggal ini.</td></tr>';
            return;
        }

        items.forEach((it, idx) => {
            const note = it.catatan ? String(it.catatan) : '-';
            const currentStatus = it.status === 'Hadir' ? 'Hadir' : 'Tidak Hadir';
            
            const row = `
                <tr data-id="${it.id}" data-member="${it.member_id}">
                    <td class="ps-4">${idx + 1}</td>
                    <td>
                        <div class="fw-bold text-dark">${it.full_name}</div>
                        <small class="text-muted">ID: ${it.member_id}</small>
                    </td>
                    <td>
                        <select class="form-select form-select-sm status-select" onchange="updateRowStatus(${it.id}, this.value)">
                            <option value="Hadir" ${currentStatus === 'Hadir' ? 'selected' : ''}>Hadir</option>
                            <option value="Tidak Hadir" ${currentStatus === 'Tidak Hadir' ? 'selected' : ''}>Tidak Hadir</option>
                        </select>
                    </td>
                    <td class="text-end pe-4">-</td>
                    <td>
                         <button class="btn btn-sm btn-danger" onclick="deleteRotation(${it.id})" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                        <a class="btn btn-sm btn-primary" href="${ROTASI.notePage + it.id}" title="Catatan kehadiran">
                            <i class="bi bi-journal-text"></i>
                        </a>
                    </td>
                </tr>
            `;
            tbody.innerHTML += row;
        });

        document.getElementById('sumHadir').innerHTML = `Giliran: ${items.length}`;
        document.getElementById('sumDenda').innerHTML = `Denda: -`;
        loadMonthlyHistory();
    })
    .catch(err => {
        console.error(err);
        tbody.innerHTML = `<tr><td colspan="5" class="text-danger text-center py-4">Terjadi kesalahan koneksi.</td></tr>`;
    });
}

function loadMonthlyHistory() {
    const tableHeadRow = document.querySelector('#historyHeader');
    const tableFoot = document.getElementById('monthlyHistoryFoot');
    const tbody = document.getElementById('monthlyHistoryBody');
    const year = document.getElementById('filterYear').value;
    const month = document.getElementById('filterMonth').value;

    fetch(`${ROTASI.monthly}?rotation_type=${encodeURIComponent(rotationType)}&year=${year}&month=${month}`, {
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(jsonOrThrow)
    .then(data => {
        if (!data.success) {
            tbody.innerHTML = `<tr><td colspan="100%" class="text-center text-danger py-3">${data.message || 'Gagal'}</td></tr>`;
            return;
        }

        const members = data.members || [];
        const dates = data.dates || [];
        const matrix = data.data || {};
        const totalFines = data.total_fines || {};

        if (dates.length === 0) {
            tbody.innerHTML = `<tr><td colspan="100%" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td></tr>`;
            tableHeadRow.innerHTML = '<th class="ps-4" style="width: 50px;">No</th><th style="min-width: 200px;">Nama Anggota</th><th class="text-center bg-light" style="min-width: 100px;">Total Denda</th>';
            tableFoot.innerHTML = '';
            return;
        }

        // 1. Build Header & Initialize Column Totals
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
            
            headerHtml += `<th class="text-center text-nowrap align-top" style="min-width: 140px;">
                <div class="small text-muted mb-1" style="font-size: 0.7em; line-height: 1;">${rotationType.replace('_', ' ').toUpperCase()}</div>
                <div class="fw-bold mb-2">${dStr}${sessionBadge}</div>
                <div class="btn-group btn-group-sm w-100" role="group">
                    <button type="button" class="btn btn-outline-primary py-0" style="font-size: 0.7rem;" title="Simpan" onclick="alert('Simpan tanggal ${dStr}')"><i class="bi bi-save"></i></button>
                    <button type="button" class="btn btn-outline-warning py-0" style="font-size: 0.7rem;" title="Kunci" onclick="alert('Kunci tanggal ${dStr}')"><i class="bi bi-lock"></i></button>
                    <button type="button" class="btn btn-outline-secondary py-0" style="font-size: 0.7rem;" title="Edit" onclick="alert('Edit tanggal ${dStr}')"><i class="bi bi-pencil"></i></button>
                </div>
            </th>`;
            
            colTotalFine[key] = 0;
            colTotalHadir[key] = 0;
        });
        headerHtml += '<th class="text-center bg-light fw-bold align-middle" style="min-width: 120px;">Total Denda<br><small class="fw-normal">(Kegiatan + Rotasi)</small></th>';
        tableHeadRow.innerHTML = headerHtml;

        // 2. Build Rows
        let bodyHtml = '';
        let grandTotalFine = 0;

        members.forEach((m, idx) => {
            let rowHtml = `
                <tr>
                    <td class="text-center">${idx + 1}</td>
                    <td class="fw-medium">${m.full_name}</td>
            `;

            dates.forEach(d => {
                const key = (typeof d === 'object') ? d.key : d;
                const cellData = (matrix[m.id] && matrix[m.id][key]) ? matrix[m.id][key] : null;
                
                if (cellData) {
                    let bgClass = 'bg-light text-muted';
                    let text = '-';
                    let fineText = '';
                    
                    // Bawa Barang logic
                    if (cellData.brought_status === 'Membawa') {
                        bgClass = 'bg-success text-white';
                        text = '<i class="bi bi-bag-check-fill"></i>';
                        colTotalHadir[key]++;
                    } else if (cellData.brought_status === 'Tidak Membawa') {
                        bgClass = 'bg-danger text-white';
                        text = '<i class="bi bi-bag-x-fill"></i>';
                        const f = Number(cellData.fine);
                        if (f > 0) {
                            fineText = `<div style="font-size: 0.7em;">Rp ${f.toLocaleString('id-ID')}</div>`;
                            colTotalFine[key] += f;
                        }
                    } else {
                        // Fallback
                        if (cellData.status === 'Hadir') {
                            bgClass = 'bg-success text-white';
                            text = '<i class="bi bi-check-lg"></i>';
                             colTotalHadir[key]++;
                        } else if (cellData.status === 'Tidak Hadir') {
                            bgClass = 'bg-danger text-white';
                            text = '<i class="bi bi-x-lg"></i>';
                            const f = Number(cellData.fine);
                             if (f > 0) {
                                fineText = `<div style="font-size: 0.7em;">Rp ${f.toLocaleString('id-ID')}</div>`;
                                colTotalFine[key] += f;
                            }
                        } else if (cellData.status === 'Menunggu') {
                             bgClass = 'bg-warning text-dark';
                             text = '<i class="bi bi-hourglass-split"></i>';
                        }
                    }

                    rowHtml += `
                        <td class="text-center ${bgClass} p-2 border" title="${cellData.status}">
                            <div class="fw-bold">${text}</div>
                            ${fineText}
                        </td>
                    `;
                } else {
                    rowHtml += `<td class="text-center text-muted bg-light border">-</td>`;
                }
            });

            const totalFine = totalFines[m.id] || 0;
            grandTotalFine += totalFine;
            const totalFineStr = totalFine > 0 ? `Rp ${Number(totalFine).toLocaleString('id-ID')}` : '-';
            rowHtml += `<td class="text-end fw-bold pe-3 text-danger bg-light">${totalFineStr}</td>`;

            rowHtml += `</tr>`;
            bodyHtml += rowHtml;
        });

        tbody.innerHTML = bodyHtml;

        // 3. Build Footer (Totals)
        let footerHtml = `
            <tr class="bg-light">
                <td colspan="2" class="text-end pe-3">Total Membawa:</td>
        `;
        dates.forEach(d => {
            const key = (typeof d === 'object') ? d.key : d;
            footerHtml += `<td class="text-center text-success fw-bold">${colTotalHadir[key]}</td>`;
        });
        footerHtml += `<td class="bg-light"></td></tr>`;

        footerHtml += `
            <tr class="bg-light">
                <td colspan="2" class="text-end pe-3">Total Denda:</td>
        `;
        dates.forEach(d => {
            const key = (typeof d === 'object') ? d.key : d;
            const val = colTotalFine[key];
            const str = val > 0 ? `Rp ${val.toLocaleString('id-ID')}` : '-';
            footerHtml += `<td class="text-center text-danger small">${str}</td>`;
        });
        
        const grandTotalStr = grandTotalFine > 0 ? `Rp ${grandTotalFine.toLocaleString('id-ID')}` : '-';
        footerHtml += `<td class="text-end fw-bold text-danger pe-3 fs-6">${grandTotalStr}</td></tr>`;

        tableFoot.innerHTML = footerHtml;
    })
    .catch(console.error);
}

function deleteRotation(id) {
    if(!confirm('Yakin ingin menghapus jadwal ini?')) return;

    const formData = new FormData();
    const csrf = getCSRF();
    formData.append(csrf.name, csrf.hash);

    fetch(`${ROTASI.delete}/${id}`, {
        method: 'POST',
        headers: {'X-Requested-With': 'XMLHttpRequest'},
        body: formData
    })
    .then(jsonOrThrow)
    .then(data => {
        if(data.success) {
            loadSchedule();
        } else {
            alert('Gagal: ' + data.message);
        }
    })
    .catch(e => alert('Error: ' + e.message));
}

function archiveSchedule() {
    alert('Fitur arsip sudah dihapus. Data tersimpan secara permanen berdasarkan tanggal.');
}

// Store temporary status changes before saving
const pendingStatusChanges = {};

function updateRowStatus(rotationId, newStatus) {
    pendingStatusChanges[rotationId] = newStatus;
}

async function saveAttendance() {
    const btn = document.getElementById('btnSimpan');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

    const items = [];
    const rows = document.querySelectorAll('#scheduleBody tr[data-id]');

    rows.forEach(row => {
        const rotationId = parseInt(row.getAttribute('data-id'));
        const memberId = parseInt(row.getAttribute('data-member'));
        const name = row.querySelector('.fw-bold')?.textContent || '';
        const statusSelect = row.querySelector('.status-select');
        const status = statusSelect ? statusSelect.value : 'Hadir';

        items.push({
            rotation_id: rotationId,
            member_id: memberId,
            member_name: name,
            status: status
        });
    });

    if (items.length === 0) {
        alert('Tidak ada data untuk disimpan.');
        btn.disabled = false;
        btn.innerHTML = originalText;
        return;
    }

    const payload = {
        rotation_type: rotationType,
        attendance: items
    };

    try {
        const csrf = getCSRF();
        const response = await fetch('<?= site_url('admin/sistem-rotasi/simpan-absen') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf.hash
            },
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (data.success) {
            Object.keys(pendingStatusChanges).forEach(key => delete pendingStatusChanges[key]);

            // Generate templated text for Pesuan Ambu
            generatePesuanAmbuTemplate(items);

            showToast('Absensi berhasil disimpan!', 'success');
            loadSchedule();
        } else {
            showToast('Gagal menyimpan: ' + (data.message || 'Unknown error'), 'danger');
        }
    } catch (err) {
        showToast('Error: ' + err.message, 'danger');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

function generatePesuanAmbuTemplate(items) {
    const hadirCount = items.filter(i => i.status === 'Hadir').length;
    const tidakHadir = items.filter(i => i.status === 'Tidak Hadir');
    let templateText = `Pesuan Ambu adalah:\n`;

    items.forEach((item, idx) => {
        const statusText = item.status === 'Hadir' ? 'Hadir' : 'Tidak Hadir';
        templateText += `${idx + 1}. ${item.member_name} - ${statusText}`;
        if (item.status === 'Tidak Hadir') {
            templateText += ` (Mendapat 2x Pesuan Ambu di giliran berikutnya)`;
        }
        templateText += `\n`;
    });

    // Show in a nice modal or textarea
    const modalHtml = `
    <div class="modal fade" id="templateModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="bi bi-clipboard-text me-2"></i>Template Pesuan Ambu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Teks Template:</label>
                        <textarea class="form-control" rows="8" readonly>${templateText}</textarea>
                    </div>
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Catatan:</strong> Anggota yang tidak hadir akan mendapatkan <strong>2x Pesuan Ambu</strong> di giliran berikutnya.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="copyTemplateToClipboard()">
                        <i class="bi bi-clipboard me-2"></i>Salin Teks
                    </button>
                </div>
            </div>
        </div>
    </div>
    `;

    // Remove existing modal if any
    const existingModal = document.getElementById('templateModal');
    if (existingModal) existingModal.remove();

    // Insert modal
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Store template text for copying
    window.currentTemplateText = templateText;

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('templateModal'));
    modal.show();
}

function deleteRotation(id) {
    if (!confirm('Yakin ingin menghapus data anggota ini dari jadwal?')) return;
    const csrf = getCSRF();
    const data = {};
    if (csrf.name && csrf.hash) data[csrf.name] = csrf.hash;

    fetch(ROTASI.delete + '/' + id, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: new URLSearchParams(data)
    })
    .then(jsonOrThrow)
    .then(res => {
        if (res.success) {
            showToast('Data berhasil dihapus', 'success');
            loadSchedule();
        } else {
            alert('Gagal menghapus: ' + (res.message || 'Error'));
        }
    })
    .catch(e => alert('Error: ' + e.message));
}

function goSwap(memberId) {
    const date = document.getElementById('schedDate').value;
    const sesi = document.getElementById('schedSesi') ? document.getElementById('schedSesi').value : '0';
    window.location.href = `${ROTASI.swapPage}?rotation_type=${encodeURIComponent(rotationType)}&rotation_date=${encodeURIComponent(date)}&sesi=${encodeURIComponent(sesi)}&member_id_a=${encodeURIComponent(memberId)}`;
}
</script>
<?= $this->endSection() ?>
