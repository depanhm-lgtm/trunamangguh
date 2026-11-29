<?= $this->extend('admin/ponsel/layouts/layout') ?>

<?= $this->section('content') ?>

<!-- Filter & Activity Selection Card -->
<div class="ponsel-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0 text-primary">
            <i class="bi bi-clipboard-check me-1"></i> Input Kehadiran Ponsel
        </h6>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary rounded-pill dropdown-toggle px-3" type="button" data-bs-toggle="dropdown" style="font-size: 0.75rem;">
                <?= date('F Y', strtotime("$year-$month-01")) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <li>
                        <a class="dropdown-item <?= ($m == (int)$month) ? 'active' : '' ?>" href="<?= base_url('admin/attendance?year=' . $year . '&month=' . $m) ?>">
                            <?= date('F', mktime(0, 0, 0, $m, 1)) ?> <?= $year ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>
    </div>

    <!-- Pilih Kegiatan -->
    <?php if (empty($activities)): ?>
        <div class="alert alert-warning py-2 mb-0 small text-center rounded-3">
            <i class="bi bi-info-circle me-1"></i> Tidak ada kegiatan pada bulan ini.
        </div>
    <?php else: ?>
        <label class="form-label text-muted small fw-bold mb-1">PILIH KEGIATAN:</label>
        <select class="form-select form-select-sm rounded-3 fw-semibold mb-2" id="selectKegiatan" onchange="changeActivity(this.value)">
            <?php foreach ($activities as $idx => $act): ?>
                <option value="<?= $act['id'] ?>" <?= $idx === 0 ? 'selected' : '' ?>>
                    <?= esc($act['nama_kegiatan']) ?> (<?= date('d M', strtotime($act['tanggal'])) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        
        <!-- Summary pill -->
        <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded-3 mt-2" style="font-size: 0.75rem;">
            <span class="text-muted"><i class="bi bi-people me-1"></i> Total: <strong><?= count($members) ?> Anggota</strong></span>
            <span class="text-success fw-bold" id="badgeHadirCount">Siap Diabsen</span>
        </div>
    <?php endif; ?>
</div>

<!-- Search Member Box -->
<div class="mb-3">
    <div class="input-group input-group-sm">
        <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3 text-muted">
            <i class="bi bi-search"></i>
        </span>
        <input type="text" id="searchMember" class="form-control bg-white border-start-0 rounded-end-pill py-2" placeholder="Cari nama anggota..." onkeyup="filterMembers()">
    </div>
</div>

<!-- Member List for Attendance -->
<div id="memberAttendanceList">
    <?php if (!empty($activities)): ?>
        <?php foreach ($members as $m): ?>
            <?php 
                $mId = $m['id'];
                $initial = strtoupper(substr($m['nama'], 0, 1));
            ?>
            <div class="ponsel-member-card member-item" data-name="<?= strtolower(esc($m['nama'])) ?>" data-member-id="<?= $mId ?>">
                <div class="ponsel-member-info">
                    <div class="ponsel-avatar">
                        <?= $initial ?>
                    </div>
                    <div>
                        <div class="ponsel-member-name"><?= esc($m['nama']) ?></div>
                        <div class="ponsel-member-sub">Sayye: <?= esc($m['sayye'] ?? '-') ?></div>
                    </div>
                </div>
                
                <!-- 3 Big Touch Attendance Buttons -->
                <div class="ponsel-status-group">
                    <button type="button" class="ponsel-status-btn btn-h" title="Hadir" onclick="submitAttendance(<?= $mId ?>, 'hadir', this)">
                        H
                    </button>
                    <button type="button" class="ponsel-status-btn btn-i" title="Ijin / Dispensasi" onclick="submitAttendance(<?= $mId ?>, 'dispensasi', this)">
                        I
                    </button>
                    <button type="button" class="ponsel-status-btn btn-a" title="Alpha / Tidak Hadir" onclick="submitAttendance(<?= $mId ?>, 'tidak_hadir', this)">
                        A
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Attendance data preloaded from backend
const attendanceData = <?= json_encode($attendance ?? []) ?>;
let currentActivityId = <?= !empty($activities) ? (int)$activities[0]['id'] : 0 ?>;

document.addEventListener('DOMContentLoaded', function() {
    if (currentActivityId > 0) {
        refreshAttendanceUI(currentActivityId);
    }
});

function changeActivity(actId) {
    currentActivityId = parseInt(actId);
    refreshAttendanceUI(currentActivityId);
}

function refreshAttendanceUI(actId) {
    const memberCards = document.querySelectorAll('.member-item');
    let hadirTotal = 0;

    memberCards.forEach(card => {
        const memberId = card.getAttribute('data-member-id');
        const status = (attendanceData[memberId] && attendanceData[memberId][actId]) ? attendanceData[memberId][actId] : 'tidak_hadir';
        
        const btnH = card.querySelector('.btn-h');
        const btnI = card.querySelector('.btn-i');
        const btnA = card.querySelector('.btn-a');

        btnH.classList.remove('active');
        btnI.classList.remove('active');
        btnA.classList.remove('active');

        if (status === 'hadir') {
            btnH.classList.add('active');
            hadirTotal++;
        } else if (status === 'dispensasi') {
            btnI.classList.add('active');
        } else {
            btnA.classList.add('active');
        }
    });

    const badge = document.getElementById('badgeHadirCount');
    if (badge) {
        badge.textContent = hadirTotal + ' Hadir';
    }
}

function submitAttendance(memberId, status, btnClicked) {
    if (!currentActivityId) {
        alert('Silakan pilih kegiatan terlebih dahulu');
        return;
    }

    const card = btnClicked.closest('.member-item');
    const memberName = card.querySelector('.ponsel-member-name').textContent;
    const btnH = card.querySelector('.btn-h');
    const btnI = card.querySelector('.btn-i');
    const btnA = card.querySelector('.btn-a');

    // Optimistic UI update
    btnH.classList.remove('active');
    btnI.classList.remove('active');
    btnA.classList.remove('active');
    btnClicked.classList.add('active');

    // Update local state
    if (!attendanceData[memberId]) attendanceData[memberId] = {};
    attendanceData[memberId][currentActivityId] = status;

    // Send AJAX to server
    const csrfName = document.querySelector('meta[name="csrf-name"]').getAttribute('content');
    const csrfHash = document.querySelector('meta[name="csrf-hash"]').getAttribute('content');

    const formData = new URLSearchParams();
    formData.append('member_id', memberId);
    formData.append('activity_id', currentActivityId);
    formData.append('attendance_status', status);
    formData.append(csrfName, csrfHash);

    fetch('<?= base_url('admin/attendance/update') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData.toString()
    })
    .then(r => r.json())
    .then(res => {
        // Update CSRF token if returned
        if (res.csrf) {
            document.querySelector('meta[name="csrf-hash"]').setAttribute('content', res.csrf.hash);
        }
        
        let statusLabel = status === 'hadir' ? 'Hadir' : (status === 'dispensasi' ? 'Dispensasi' : 'Tidak Hadir');
        showPonselToast(`<b>${memberName}</b>: ${statusLabel}`, true);
        
        // Recalculate summary count
        refreshAttendanceUI(currentActivityId);
    })
    .catch(err => {
        showPonselToast('Gagal menyimpan absensi', false);
    });
}

function filterMembers() {
    const q = document.getElementById('searchMember').value.toLowerCase().trim();
    const items = document.querySelectorAll('.member-item');

    items.forEach(item => {
        const name = item.getAttribute('data-name');
        if (name.includes(q)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
<?= $this->endSection() ?>
