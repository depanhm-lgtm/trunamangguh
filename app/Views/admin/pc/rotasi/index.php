<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<style>
    .rotation-card {
        border-radius: 16px;
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }
    .rotation-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.05) !important;
        border-color: #e2e8f0;
    }
    .icon-badge {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
</style>

<div class="container-fluid p-4 fade-in">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <h2 class="mb-1 fw-bold" style="color: #1e293b; letter-spacing: -0.5px;">Dashboard Rotasi</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small" style="font-weight: 500;">
                    <li class="breadcrumb-item"><a href="<?= site_url('admin') ?>" class="text-muted text-decoration-none">Sistem</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Manajemen Rotasi</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm" style="font-weight: 500;" onclick="syncKehadiranRotasi()" title="Sinkronisasi data kehadiran rotasi ke tabel kehadiran_rotasi">
                <i class="bi bi-arrow-repeat me-2"></i> Sinkronisasi Kehadiran
            </button>
            <a href="<?= site_url('admin/sistem-rotasi/kegiatan') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm" style="font-weight: 500;">
                <i class="bi bi-grid-fill me-2"></i> Master Kegiatan
            </a>
        </div>
    </div>

    <!-- Rotation Grid -->
    <div class="row g-4">
        <?php foreach ($statistikRotasi as $stat): ?>
        <div class="col-xl-6 col-lg-6">
            <div class="card rotation-card shadow-sm h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-badge bg-<?= esc($stat['color']) ?> bg-opacity-10 text-<?= esc($stat['color']) ?>">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark"><?= esc($stat['label']) ?></h5>
                                <span class="badge bg-light text-muted border mt-1">Status: Aktif</span>
                            </div>
                        </div>
                        <a href="<?= site_url('admin/sistem-rotasi/' . $stat['type']) ?>" class="btn btn-<?= esc($stat['color']) ?> btn-sm rounded-pill px-3 shadow-sm text-white">
                            <i class="bi bi-box-arrow-in-up-right me-1"></i> Buka Jadwal
                        </a>
                    </div>
                    
                    <div class="row g-3 bg-light rounded-3 p-3 mx-0">
                        <div class="col-sm-7 border-end border-light-subtle">
                            <div class="small text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Terakhir Bertugas</div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="fw-bold text-dark fs-6 text-truncate pe-2" title="<?= esc($stat['last_member_name']) ?>">
                                    <i class="bi bi-person-circle text-<?= esc($stat['color']) ?> me-1"></i> <?= esc($stat['last_member_name']) ?>
                                </div>
                                <a class="btn btn-sm btn-white text-muted border shadow-sm rounded-circle p-1" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;" href="<?= site_url('admin/sistem-rotasi/pointer/' . $stat['type']) ?>" title="Edit Pointer">
                                    <i class="bi bi-pencil" style="font-size: 0.75rem;"></i>
                                </a>
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div class="small text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Jadwal Hari Ini</div>
                            <div class="fw-bold text-dark fs-6 d-flex align-items-center">
                                <i class="bi bi-calendar-event text-<?= esc($stat['color']) ?> me-2"></i> 
                                <?= (int) $stat['active_count'] ?> <span class="fw-normal text-muted ms-1 small">Anggota</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Quick Info Banner -->
    <div class="card border-0 shadow-sm mt-5 bg-primary text-white" style="border-radius: 16px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-info-circle fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Pusat Informasi Rotasi</h5>
                    <p class="mb-0 text-white-50 small">Sistem rotasi mengelola urutan tugas anggota secara otomatis berdasarkan pointer terakhir. Pastikan untuk selalu memperbarui kehadiran agar siklus berjalan lancar.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function syncKehadiranRotasi() {
    if (!confirm('Sinkronisasi kehadiran rotasi?\n\nIni akan generate record kehadiran_rotasi untuk semua jadwal rotasi yang belum tersinkronisasi.')) {
        return;
    }
    fetch('<?= site_url('admin/sistem-rotasi/backfill-kehadiran') ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            '<?= esc(service('security')->getHeaderName()) ?>': '<?= esc(service('security')->getHash()) ?>'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            let msg = data.message;
            if (data.detail && data.detail.length > 0) {
                msg += '\n\nRincian:\n' + data.detail.join('\n');
            }
            alert(msg);
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Gagal sinkronisasi'));
        }
    })
    .catch(err => alert('Terjadi kesalahan: ' + err));
}
</script>
<?= $this->endSection() ?>
