<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pengaturan Sistem</h1>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach(session()->getFlashdata('errors') as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Nav Tabs -->
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow mb-4">
                <div class="card-body p-0">
                    <div class="nav flex-column nav-pills" id="settingsTab" role="tablist" aria-orientation="vertical">
                        <a class="nav-link rounded-0 active" id="general-tab" data-bs-toggle="pill" href="#general" role="tab"><i class="bi bi-gear me-2"></i>Umum</a>
                        <a class="nav-link rounded-0" id="membership-tab" data-bs-toggle="pill" href="#membership" role="tab"><i class="bi bi-person-badge me-2"></i>Keanggotaan</a>
                        <a class="nav-link rounded-0" id="rotation-tab" data-bs-toggle="pill" href="#rotation" role="tab"><i class="bi bi-arrow-repeat me-2"></i>Rotasi & Denda</a>
                        <a class="nav-link rounded-0" id="kegiatan-tab" data-bs-toggle="pill" href="#kegiatan" role="tab"><i class="bi bi-list-task me-2"></i>Jenis Kegiatan</a>
                        <a class="nav-link rounded-0" id="keuangan-tab" data-bs-toggle="pill" href="#keuangan" role="tab"><i class="bi bi-wallet2 me-2"></i>Kategori Keuangan</a>
                        <a class="nav-link rounded-0" id="sumberdana-tab" data-bs-toggle="pill" href="#sumberdana" role="tab"><i class="bi bi-bank me-2"></i>Sumber Dana</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="tab-content" id="settingsTabContent">
                
                <!-- TAB: UMUM -->
                <div class="tab-pane fade show active" id="general" role="tabpanel">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Identitas Organisasi</h6>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('admin/settings/save-general') ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <label class="form-label">Nama Organisasi</label>
                                    <input type="text" class="form-control" name="app_name" value="<?= $pengaturan['app_name'] ?? 'Sistem Rotasi & Absensi' ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <textarea class="form-control" name="app_address" rows="3"><?= $pengaturan['app_address'] ?? '' ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nomor Telepon / Kontak</label>
                                    <input type="text" class="form-control" name="app_phone" value="<?= $pengaturan['app_phone'] ?? '-' ?>">
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan Identitas</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- TAB: KEANGGOTAAN -->
                <div class="tab-pane fade" id="membership" role="tabpanel">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Aturan Keanggotaan</h6>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('admin/settings/save-membership') ?>" method="post">
                                <?= csrf_field() ?>
                                <h6 class="fw-bold mb-3">Anggota Baru</h6>
                                <div class="mb-3 row">
                                    <label class="col-sm-4 col-form-label">Masa Tenggang (Grace Period)</label>
                                    <div class="col-sm-8">
                                        <div class="input-group">
                                            <input type="number" class="form-control" name="member_grace_period" value="<?= $pengaturan['member_grace_period'] ?? '30' ?>">
                                            <span class="input-group-text">Hari</span>
                                        </div>
                                        <div class="form-text">Bebas denda selama masa ini setelah bergabung.</div>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-4 col-form-label">Uang Pangkal</label>
                                    <div class="col-sm-8">
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" class="form-control" name="member_initial_fee" value="<?= $pengaturan['member_initial_fee'] ?? '0' ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <h6 class="fw-bold mb-3">Anggota Keluar / Nonaktif</h6>
                                <div class="mb-3 row">
                                    <label class="col-sm-4 col-form-label">Pemberitahuan Sebelum Keluar</label>
                                    <div class="col-sm-8">
                                        <div class="input-group">
                                            <input type="number" class="form-control" name="member_resignation_notice" value="<?= $pengaturan['member_resignation_notice'] ?? '7' ?>">
                                            <span class="input-group-text">Hari</span>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan Aturan Keanggotaan</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- TAB: ROTASI -->
                <div class="tab-pane fade" id="rotation" role="tabpanel">
                    <div class="row">
                        <!-- Pengaturan Denda -->
                        <div class="col-lg-12 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-cash-coin me-2"></i>Pengaturan Denda Rotasi</h6>
                                </div>
                                <div class="card-body">
                                    <form action="<?= base_url('admin/settings/save-denda') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Denda Mekemit</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" class="form-control" name="denda_mekemit" value="<?= $pengaturan['denda_mekemit'] ?? '10000' ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Denda Nunas</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" class="form-control" name="denda_nunas" value="<?= $pengaturan['denda_nunas'] ?? '2000' ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Denda Malang</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" class="form-control" name="denda_malang" value="<?= $pengaturan['denda_malang'] ?? '0' ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Denda Pesuan Ambu</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" class="form-control" name="denda_pesuan" value="<?= $pengaturan['denda_pesuan'] ?? '5000' ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Maksimal Kelipatan</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">x</span>
                                                    <input type="number" class="form-control" name="maksimal_kelipatan" value="<?= $pengaturan['maksimal_kelipatan'] ?? '10' ?>" required>
                                                </div>
                                                <div class="form-text small">Batas maksimal penggandaan denda.</div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan Pengaturan Denda</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Pengaturan Kuota -->
                        <div class="col-lg-12 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-people me-2"></i>Pengaturan Kuota Rotasi</h6>
                                </div>
                                <div class="card-body">
                                    <form action="<?= base_url('admin/settings/save-kuota') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Kuota Mekemit</label>
                                                <input type="number" class="form-control" name="kuota_mekemit" value="<?= $pengaturan['kuota_mekemit'] ?? '3' ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Kuota Nunas</label>
                                                <input type="number" class="form-control" name="kuota_nunas" value="<?= $pengaturan['kuota_nunas'] ?? '1' ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Kuota Malang</label>
                                                <input type="number" class="form-control" name="kuota_malang" value="<?= $pengaturan['kuota_malang'] ?? '2' ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Kuota Pesuan Ambu</label>
                                                <input type="number" class="form-control" name="kuota_pesuan" value="<?= $pengaturan['kuota_pesuan'] ?? '1' ?>" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan Pengaturan Kuota</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB: KEGIATAN -->
                <div class="tab-pane fade" id="kegiatan" role="tabpanel">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Master Jenis Kegiatan</h6>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddKegiatan">
                                <i class="bi bi-plus-lg"></i> Tambah
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-responsive-custom">
                                <table class="table table-modern w-100" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Nama Kegiatan</th>
                                            <th>Keterangan</th>
                                            <th>Denda Default</th>
                                            <th>Status</th>
                                            <th width="15%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($masterJenisKegiatan as $idx => $item): ?>
                                        <tr>
                                            <td><?= $idx + 1 ?></td>
                                            <td><?= esc($item['nama']) ?></td>
                                            <td><?= esc($item['keterangan']) ?></td>
                                            <td>Rp <?= number_format($item['denda_default'] ?? 0, 0, ',', '.') ?></td>
                                            <td>
                                                <span class="badge bg-<?= $item['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                                    <?= $item['status'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-warning" onclick="editKegiatan(<?= htmlspecialchars(json_encode($item)) ?>)">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="post" action="<?= base_url('admin/settings/master/jenis-kegiatan/delete/'.$item['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


        <!-- TAB 3: KATEGORI KEUANGAN -->
        <div class="tab-pane fade" id="keuangan" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Master Kategori Keuangan</h6>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddKeuangan">
                        <i class="bi bi-plus-lg"></i> Tambah
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table table-modern w-100" width="100%">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Kategori</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($masterKategoriKeuangan as $idx => $item): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td><?= esc($item['nama']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $item['jenis'] == 'pemasukan' ? 'success' : 'danger' ?>">
                                            <?= ucfirst($item['jenis']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $item['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                            <?= $item['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="editKeuangan(<?= htmlspecialchars(json_encode($item)) ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form method="post" action="<?= base_url('admin/settings/master/kategori-keuangan/delete/'.$item['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: SUMBER DANA -->
        <div class="tab-pane fade" id="sumberdana" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Master Sumber Dana</h6>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddSumberDana">
                        <i class="bi bi-plus-lg"></i> Tambah
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table table-modern w-100" width="100%">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Sumber Dana</th>
                                    <th>Nomor Rekening</th>
                                    <th>Saldo Awal</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($masterSumberDana as $idx => $item): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td><?= esc($item['nama']) ?></td>
                                    <td><?= esc($item['nomor_rekening'] ?? '-') ?></td>
                                    <td>Rp <?= number_format($item['saldo_awal'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge bg-<?= $item['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                            <?= $item['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="editSumberDana(<?= htmlspecialchars(json_encode($item)) ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form method="post" action="<?= base_url('admin/settings/master/sumber-dana/delete/'.$item['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- MODALS -->

<!-- Modal Jenis Kegiatan -->
<div class="modal fade" id="modalAddKegiatan" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/settings/master/jenis-kegiatan/store') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jenis Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kegiatan</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" name="keterangan"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Denda Default (Rp)</label>
                        <input type="number" class="form-control" name="denda_default" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEditKegiatan" tabindex="-1">
    <div class="modal-dialog">
        <form id="formEditKegiatan" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Jenis Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kegiatan</label>
                        <input type="text" class="form-control" name="nama" id="edit_kegiatan_nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" name="keterangan" id="edit_kegiatan_keterangan"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Denda Default (Rp)</label>
                        <input type="number" class="form-control" name="denda_default" id="edit_kegiatan_denda" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="edit_kegiatan_status">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Kategori Keuangan -->
<div class="modal fade" id="modalAddKeuangan" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/settings/master/kategori-keuangan/store') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori Keuangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select class="form-select" name="jenis" required>
                            <option value="pemasukan">Pemasukan</option>
                            <option value="pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEditKeuangan" tabindex="-1">
    <div class="modal-dialog">
        <form id="formEditKeuangan" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori Keuangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama" id="edit_keuangan_nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select class="form-select" name="jenis" id="edit_keuangan_jenis" required>
                            <option value="pemasukan">Pemasukan</option>
                            <option value="pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="edit_keuangan_status">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sumber Dana -->
<div class="modal fade" id="modalAddSumberDana" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/settings/master/sumber-dana/store') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sumber Dana</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Sumber Dana</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Rekening</label>
                        <input type="text" class="form-control" name="nomor_rekening">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Saldo Awal</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" name="saldo_awal" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEditSumberDana" tabindex="-1">
    <div class="modal-dialog">
        <form id="formEditSumberDana" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Sumber Dana</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Sumber Dana</label>
                        <input type="text" class="form-control" name="nama" id="edit_sumber_nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Rekening</label>
                        <input type="text" class="form-control" name="nomor_rekening" id="edit_sumber_rekening">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Saldo Awal</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" name="saldo_awal" id="edit_sumber_saldo" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="edit_sumber_status">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function editKegiatan(item) {
    document.getElementById('edit_kegiatan_nama').value = item.nama;
    document.getElementById('edit_kegiatan_keterangan').value = item.keterangan;
    document.getElementById('edit_kegiatan_denda').value = item.denda_default || 0;
    document.getElementById('edit_kegiatan_status').value = item.status;
    document.getElementById('formEditKegiatan').action = '<?= base_url('admin/settings/master/jenis-kegiatan/update') ?>/' + item.id;
    new bootstrap.Modal(document.getElementById('modalEditKegiatan')).show();
}

function editKeuangan(item) {
    document.getElementById('edit_keuangan_nama').value = item.nama;
    document.getElementById('edit_keuangan_jenis').value = item.jenis;
    document.getElementById('edit_keuangan_status').value = item.status;
    document.getElementById('formEditKeuangan').action = '<?= base_url('admin/settings/master/kategori-keuangan/update') ?>/' + item.id;
    new bootstrap.Modal(document.getElementById('modalEditKeuangan')).show();
}

function editSumberDana(item) {
    document.getElementById('edit_sumber_nama').value = item.nama;
    document.getElementById('edit_sumber_rekening').value = item.nomor_rekening;
    document.getElementById('edit_sumber_saldo').value = item.saldo_awal;
    document.getElementById('edit_sumber_status').value = item.status;
    document.getElementById('formEditSumberDana').action = '<?= base_url('admin/settings/master/sumber-dana/update') ?>/' + item.id;
    new bootstrap.Modal(document.getElementById('modalEditSumberDana')).show();
}
</script>

<?= $this->endSection() ?>
