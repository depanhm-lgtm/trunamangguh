<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Dashboard Keuangan Anggota</h4>
            <div class="text-muted small">Ringkasan denda (kegiatan + rotasi), pinjaman, dan status keuangan</div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshNomorAbsen()" title="Refresh nomor absen aktif">
                <i class="bi bi-arrow-clockwise me-1"></i>Refresh No. Absen
            </button>
            <a href="<?= site_url('admin/fines') ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-list-ul me-1"></i>Ringkasan Denda
            </a>
        </div>
    </div>

    <!-- Tabs -->
    <style>
        #memberTab .nav-link {
            color: #495057;
            font-weight: 500;
        }
        #memberTab .nav-link:hover {
            color: #212529;
            border-color: #dee2e6 #dee2e6 #fff;
        }
        #memberTab .nav-link.active {
            color: #212529;
            font-weight: 600;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
        }
    </style>
    <ul class="nav nav-tabs mb-3" id="memberTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="aktif-tab" data-bs-toggle="tab" data-bs-target="#aktif-pane" type="button" role="tab">
                <i class="bi bi-people-fill me-1"></i>Anggota Aktif
                <span class="badge bg-primary ms-1"><?= count($anggotaAktif) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="arsip-tab" data-bs-toggle="tab" data-bs-target="#arsip-pane" type="button" role="tab">
                <i class="bi bi-archive me-1"></i>Anggota Arsip
                <span class="badge bg-secondary ms-1"><?= count($anggotaArsip) ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="memberTabContent">
        <!-- Anggota Aktif -->
        <div class="tab-pane fade show active" id="aktif-pane" role="tabpanel">
            <?= view('admin/pc/keuangan-anggota/_tabel_anggota', ['anggotaList' => $anggotaAktif, 'tipe' => 'aktif']) ?>
        </div>
        <!-- Anggota Arsip -->
        <div class="tab-pane fade" id="arsip-pane" role="tabpanel">
            <?= view('admin/pc/keuangan-anggota/_tabel_anggota', ['anggotaList' => $anggotaArsip, 'tipe' => 'arsip']) ?>
        </div>
    </div>
</div>

<script>
function refreshNomorAbsen() {
    if (!confirm('Refresh nomor absen untuk semua anggota aktif? Nomor akan diurutkan ulang dari 1.')) {
        return;
    }
    fetch('<?= site_url('admin/keuangan-anggota/refresh-nomor-absen') ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            '<?= esc(service('security')->getHeaderName()) ?>': '<?= esc(service('security')->getHash()) ?>'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Gagal refresh'));
        }
    })
    .catch(err => alert('Terjadi kesalahan: ' + err));
}
</script>
<?= $this->endSection() ?>
