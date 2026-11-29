<?= $this->extend('admin/pc/layouts/layout') ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center justify-content-between mb-4 fade-in">
    <div>
        <h4 class="mb-1 fw-bold">Daftar Anggota</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item text-muted">Admin</li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Anggota</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-filter me-1"></i> Filter
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="?status=aktif">Status: Aktif</a></li>
                <li><a class="dropdown-item" href="?status=pending">Status: Pending</a></li>
                <li><a class="dropdown-item" href="?status=non_aktif">Status: Non-Aktif</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="?jabatan=Kelian">Jabatan: Kelian</a></li>
                <li><a class="dropdown-item" href="?jabatan=Sayye">Jabatan: Sayye</a></li>
                <li><a class="dropdown-item" href="?">Reset Filter</a></li>
            </ul>
        </div>
        <a class="btn btn-dark btn-sm" href="<?= base_url('admin/members/archive') ?>">
            <i class="bi bi-archive me-1"></i> Arsip
        </a>
        <a class="btn btn-primary btn-sm" href="<?= base_url('admin/members/create') ?>">
            <i class="bi bi-plus-circle me-1"></i> Tambah Anggota
        </a>
    </div>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 fade-in">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Lengkap</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                            <th>Tanggal Bergabung</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftarAnggota as $m): ?>
                        <?php 
                            // Determine badge classes
                            $badgeClass = 'badge-secondary';
                            if ($m['jabatan'] == 'Kelian') $badgeClass = 'badge-danger';
                            elseif ($m['jabatan'] == 'Sayye') $badgeClass = 'badge-primary';
                            elseif ($m['jabatan'] == 'Anggota') $badgeClass = 'badge-primary';
                            elseif ($m['jabatan'] == 'Anggota Baru') $badgeClass = 'badge-info';
                            
                            $statusBadge = 'badge-success';
                            $statusText = 'Aktif';
                            if ($m['status_aktif'] == 0) {
                                $statusBadge = 'badge-secondary';
                                $statusText = 'Non-Aktif';
                            } elseif ($m['status_pending'] == 1) {
                                $statusBadge = 'badge-warning';
                                $statusText = 'Pending';
                            }
                        ?>
                        <tr>
                            <td class="ps-4 text-muted" data-label="No"><?= esc($m['nomor_absen']) ?></td>
                            <td class="fw-bold text-dark" data-label="Nama Lengkap">
                                <a href="<?= base_url('admin/members/'.$m['id'].'/detail') ?>" class="text-decoration-none text-dark">
                                    <?= esc($m['nama_lengkap']) ?>
                                    <div class="small text-muted"><?= esc($m['kode_anggota']) ?></div>
                                </a>
                            </td>
                            <td data-label="Jabatan">
                                <span class="badge <?= $badgeClass ?>"><?= esc($m['jabatan']) ?></span>
                            </td>
                            <td data-label="Status">
                                <span class="badge <?= $statusBadge ?>"><?= $statusText ?></span>
                            </td>
                            <td data-label="Tanggal Bergabung"><?= date('d M Y', strtotime($m['tanggal_gabung'])) ?></td>
                            <td class="text-end pe-4" data-label="Aksi">
                                <div class="btn-group btn-group-sm">
                                    <a class="btn btn-outline-info" href="<?= base_url('admin/members/'.$m['id'].'/detail') ?>" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a class="btn btn-outline-secondary" href="<?= base_url('admin/members/'.$m['id'].'/edit') ?>" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($m['status_aktif'] == 1 && $m['status_pending'] == 0): ?>
                                    <button class="btn btn-outline-warning" onclick="showResignModal(<?= $m['id'] ?>, '<?= esc($m['nama_lengkap']) ?>')" title="Resign/Archive">
                                        <i class="bi bi-archive"></i>
                                    </button>
                                    <?php endif; ?>
                                    <form method="post" action="<?= base_url('admin/members/'.$m['id'].'/delete') ?>" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($daftarAnggota)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="p-3 bg-light rounded-circle mb-3">
                                        <i class="bi bi-people fs-1 text-secondary"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1">Belum ada data anggota</h6>
                                    <p class="small text-muted mb-0">Silakan tambahkan anggota baru untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Resign/Archive -->
<div class="modal fade" id="resignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Resign/Archive Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="resignForm" action="<?= base_url('admin/members/resign') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="anggota_id" id="resign_anggota_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Anggota</label>
                        <input type="text" class="form-control" id="resign_nama" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Nonaktif</label>
                        <textarea class="form-control" name="alasan_nonaktif" rows="3" required minlength="5" placeholder="Masukkan alasan nonaktif..."></textarea>
                        <div class="form-text">Anggota akan diarsipkan dan tidak akan mendapatkan rotasi atau denda lagi. Semua riwayat transaksi dan denda tetap tersimpan.</div>
                    </div>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Anggota yang diarsipkan tidak akan dapat diaktifkan kembali secara otomatis. Pastikan data sudah benar.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="resignForm" class="btn btn-danger">Arsipkan</button>
            </div>
        </div>
    </div>
</div>

<script>
function showResignModal(anggotaId, nama) {
    document.getElementById('resign_anggota_id').value = anggotaId;
    document.getElementById('resign_nama').value = nama;
    new bootstrap.Modal(document.getElementById('resignModal')).show();
}
</script>

<?= $this->endSection() ?>
