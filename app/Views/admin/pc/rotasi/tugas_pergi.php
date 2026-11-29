<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<?php
$selectedDate = $today ?? date('Y-m-d');
if (isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $_GET['date'])) {
    $selectedDate = (string) $_GET['date'];
}
?>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="fw-bold text-success mb-0">
                    <i class="bi bi-briefcase me-2"></i>Giliran Nunas
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= site_url('admin') ?>">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('admin/sistem-rotasi') ?>">Rotasi & Piket</a></li>
                        <li class="breadcrumb-item active">Giliran Nunas</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Buat Jadwal -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Buat Jadwal</h5>
                </div>
                <div class="card-body">
                    <form id="scheduleForm">
                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="schedDate" name="rotation_date" value="<?= esc($selectedDate) ?>" onchange="loadSchedule()" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sesi</label>
                            <select class="form-select" id="schedSesi" onchange="loadSchedule()">
                                <option value="0">Terbaru</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Maksimal Dicari (Pengganti)</label>
                            <input type="number" min="0" class="form-control" id="schedJumlah" name="maks_pengganti" value="0" required>
                            <div class="form-text">0 = tanpa batas, sistem akan terus mencari sampai ada yang hadir.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Denda Dasar (Rp)</label>
                            <input type="number" min="0" class="form-control" id="schedDenda" name="denda_dasar" value="2000">
                            <div class="form-text">Denda per ketidakhadiran</div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="schedKelipatan" name="kelipatan" value="1" checked>
                            <label class="form-check-label" for="schedKelipatan">Denda Kelipatan (x1, x2, ...)</label>
                        </div>
                        <div class="mb-3 form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="schedAutoPengganti" name="auto_pengganti" value="1" checked>
                            <label class="form-check-label" for="schedAutoPengganti">Otomatis Cari Pengganti</label>
                        </div>
                        <input type="hidden" name="jumlah_orang" value="1">
                        <button type="button" class="btn btn-success w-100" onclick="createSchedule()">
                            Generate Jadwal
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Jadwal -->
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title mb-0 fw-bold"><i class="bi bi-list-check me-2"></i>Daftar Absensi</h5>
                    <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-primary" onclick="saveAllAttendance()">
                        <i class="bi bi-save"></i> Simpan Semua
                    </button>
                        <button class="btn btn-sm btn-secondary" onclick="loadSchedule()">
                            <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table table-modern w-100">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="width: 5%">No</th>
                                    <th style="width: 35%">Nama Anggota</th>
                                    <th class="text-center" style="width: 25%">Status</th>
                            <th class="text-end pe-4" style="width: 15%">Denda</th>
                            <th style="width: 30%">Keterangan Tugas</th>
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
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="ps-4">Nama Anggota</th>
                            <th>Tanggal</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4">Denda</th>
                            <th>Catatan</th>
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
</div>

<script>
const rotationType = "<?= esc($jenisRotasi ?? 'nunas') ?>";
const ROTASI = {
  create: "<?= site_url('admin/sistem-rotasi/buat-jadwal') ?>",
  get: "<?= site_url('admin/sistem-rotasi/ambil-jadwal') ?>",
  delete: "<?= site_url('admin/sistem-rotasi/hapus-jadwal') ?>",
  mark: "<?= site_url('admin/sistem-rotasi/tandai-kehadiran') ?>",
  saveAll: "<?= site_url('admin/sistem-rotasi/simpan-absen') ?>",
  monthly: "<?= site_url('admin/sistem-rotasi/riwayat-bulanan') ?>",
  swap: "<?= site_url('admin/sistem-rotasi/tukar-jadwal') ?>",
  swapPage: "<?= site_url('admin/sistem-rotasi/tukar') ?>",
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

document.addEventListener('DOMContentLoaded', () => {
    loadSchedule();
});

function createSchedule() {
    const btn = document.querySelector('#scheduleForm button');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Proses...';

    const formData = new FormData(document.getElementById('scheduleForm'));
    formData.append('rotation_type', rotationType);
    const maks = Number(document.getElementById('schedJumlah').value || 0);
    formData.set('maks_pengganti', String(maks));
    formData.set('jumlah_orang', '1');
    
    if(!document.getElementById('schedKelipatan').checked) {
        formData.append('kelipatan', '0');
    }
    if(!document.getElementById('schedAutoPengganti').checked) {
        formData.append('auto_pengganti', '0');
        formData.set('maks_pengganti', '0');
    }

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
            // alert('Jadwal berhasil dibuat');
            const sesiEl = document.getElementById('schedSesi');
            if (sesiEl) sesiEl.value = '0';
            loadSchedule();
        } else {
            alert('Gagal: ' + data.message);
        }
    })
    .catch(e => alert('Error: ' + e.message))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalText;
    });
}

function loadSchedule() {
    const date = document.getElementById('schedDate').value;
    const sesi = document.getElementById('schedSesi') ? document.getElementById('schedSesi').value : '0';
    const tbody = document.getElementById('scheduleBody');
    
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
        if (!data.success) {
            if (tbody) tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${data.message || 'Gagal memuat data'}</td></tr>`;
            return;
        }
        
        if (!tbody) return;

        if (data.items.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada jadwal untuk tanggal ini. Silakan buat jadwal baru.</td></tr>`;
            updateSummary(0, 0, 0);
            return;
        }

let html = '';
        data.items.forEach((it, idx) => {
            const isChecked = it.status === 'Hadir';
            const statusLabel = it.status === 'Menunggu' ? 'Menunggu' : (isChecked ? 'Hadir' : 'Tidak Hadir');
            const statusClass = it.status === 'Menunggu' ? 'text-warning' : (isChecked ? 'text-success' : 'text-danger');
            const fineText = it.status === 'Hadir'
                ? 'Rp 0'
                : (Number(it.fine) > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(it.fine) : '-');
            html += `
            <tr>
                <td class="ps-4">${idx + 1}</td>
                <td class="fw-medium">${it.full_name}</td>
                <td class="text-center" style="cursor:pointer" onclick="toggleAttendanceCell(event, ${it.member_id})">
                    <div class="form-check form-switch d-inline-block">
                        <input class="form-check-input" type="checkbox" role="switch" 
                               id="attSwitch_${it.member_id}" 
                               ${isChecked ? 'checked' : ''}
                               onchange="toggleAttendance(${it.member_id}, this.checked)">
                        <label class="form-check-label small ${statusClass}" for="attSwitch_${it.member_id}">
                            ${statusLabel}
                        </label>
                    </div>
                </td>
                <td class="text-end pe-4 ${it.status === 'Hadir' ? 'text-success' : 'text-danger'} fw-bold">
                    ${fineText}
                </td>
                <td>
                    ${it.catatan ? '<div class="small text-muted fst-italic"><i class="bi bi-info-circle me-1"></i>' + it.catatan + '</div>' : '<span class="text-muted small">-</span>'}
                </td>
                <td>
                    <button class="btn btn-sm btn-danger" onclick="deleteRotation(${it.id})" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                    <button class="btn btn-sm btn-secondary" onclick="goSwap(${it.member_id})" title="Tukar Jadwal">
                        <i class="bi bi-arrow-left-right"></i>
                    </button>
                    <a class="btn btn-sm btn-primary" href="${ROTASI.notePage + it.id}" title="Catatan kehadiran">
                        <i class="bi bi-journal-text"></i>
                    </a>
                </td>
            </tr>
            `;
        });
        tbody.innerHTML = html;
        window.currentItems = data.items;
        updateSummary(data.summary.hadir, data.summary.tidak_hadir, data.summary.total_denda);
        loadMonthlyHistory();
    })
    .catch(e => {
        console.error(e);
        if (tbody) tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-3">Terjadi kesalahan koneksi: ${e.message}. Coba refresh halaman.</td></tr>`;
    });
}

function loadMonthlyHistory() {
    const tableHeadRow = document.querySelector('#historyTable thead tr');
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
            // Check if d is object (new format) or string (old format fallback)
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
                <td colspan="2" class="text-end pe-3">Total Hadir:</td>
        `;
        dates.forEach(d => {
            const key = (typeof d === 'object') ? d.key : d;
            footerHtml += `<td class="text-center text-success">${colTotalHadir[key]}</td>`;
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

function toggleAttendance(memberId, isChecked) {
    const action = isChecked ? 'hadir' : 'denda';
    const date = document.getElementById('schedDate').value;
    const sesi = document.getElementById('schedSesi') ? document.getElementById('schedSesi').value : '0';
    
    // Disable switch temporarily
    const switchEl = document.getElementById(`attSwitch_${memberId}`);
    switchEl.disabled = true;

    const formData = new FormData();
    formData.append('rotation_type', rotationType);
    formData.append('rotation_date', date);
    formData.append('sesi', sesi);
    formData.append('member_id', memberId);
    formData.append('action', action);

    const csrf = getCSRF();
    formData.append(csrf.name, csrf.hash);

    fetch(ROTASI.mark, {
        method: 'POST',
        headers: {'X-Requested-With': 'XMLHttpRequest'},
        body: formData
    })
    .then(jsonOrThrow)
    .then(data => {
        if (data.success) {
            loadSchedule(); // Reload to see updates (fines, replacements)
        } else {
            alert('Gagal: ' + data.message);
            switchEl.checked = !isChecked; // Revert
            switchEl.disabled = false;
        }
    })
    .catch(err => {
        alert('Error: ' + err.message);
        switchEl.checked = !isChecked;
        switchEl.disabled = false;
    });
}

function toggleAttendanceCell(event, memberId) {
    if (event.target && (event.target.classList.contains('form-check-input') || event.target.closest('input'))) return;
    const sw = document.getElementById(`attSwitch_${memberId}`);
    if (!sw || sw.disabled) return;
    sw.checked = !sw.checked;
    toggleAttendance(memberId, sw.checked);
}

function updateSummary(hadir, tidak, denda) {
    const sumHadirEl = document.getElementById('sumHadir');
    const sumDendaEl = document.getElementById('sumDenda');
    
    if (sumHadirEl) {
        sumHadirEl.innerHTML = 
            `<span class="badge bg-success me-1">${hadir} Hadir</span>` +
            `<span class="badge bg-danger">${tidak} Absen</span>`;
    }
    
    if (sumDendaEl) {
        sumDendaEl.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(denda);
    }
}
function saveAllAttendance(){
    const date = document.getElementById('schedDate').value;
    const items = (window.currentItems || []).map(it=>{
        const sw = document.getElementById('attSwitch_' + it.member_id);
        const noteEl = document.getElementById('note_' + it.id);
        const status = (sw && sw.checked) ? 'Hadir' : 'Tidak Hadir';
        const notes = noteEl ? noteEl.value : '';
        return { rotation_id: it.id, member_id: it.member_id, status, notes };
    });
    const payload = {
        rotation_type: rotationType,
        rotation_date: date,
        attendance: items
    };
    const csrf = getCSRF();
    payload[csrf.name] = csrf.hash;
    const btn = document.querySelector('.card-header .btn.btn-primary');
    const original = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    fetch(ROTASI.saveAll, {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-Requested-With':'XMLHttpRequest'},
        body: JSON.stringify(payload)
    })
    .then(jsonOrThrow)
    .then(res=>{
        if (res.success){
            loadSchedule();
        } else {
            alert('Gagal menyimpan: ' + (res.message || ''));
        }
    })
    .catch(e=>alert('Error: ' + e.message))
    .finally(()=>{
        btn.disabled = false;
        btn.innerHTML = original;
    });
}
function archiveSchedule() {
    if(!confirm('Apakah Anda yakin ingin mengarsipkan jadwal hari ini? Pastikan semua status kehadiran sudah benar.')) return;

    const date = document.getElementById('schedDate').value;
    const formData = new FormData();
    formData.append('rotation_type', rotationType);
    formData.append('rotation_date', date);

    const csrf = getCSRF();
    formData.append(csrf.name, csrf.hash);

    fetch(ROTASI.archive, {
        method: 'POST',
        headers: {'X-Requested-With': 'XMLHttpRequest'},
        body: formData
    })
    .then(jsonOrThrow)
    .then(data => {
        if (data.success) {
            alert('Berhasil diarsipkan!');
            loadSchedule();
        } else {
            alert('Gagal: ' + data.message);
        }
    })
    .catch(e => alert('Error: ' + e.message));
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
