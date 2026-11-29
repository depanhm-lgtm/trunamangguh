<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid fade-in">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan & Denda Keseluruhan</h1>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Tunggakan Denda</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($dendaBelumBayar, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tingkat Kehadiran (Bulan Ini)
                            </div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $tingkatKehadiran ?>%</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-info" role="progressbar"
                                            style="width: <?= $tingkatKehadiran ?>%" aria-valuenow="<?= $tingkatKehadiran ?>" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clipboard-data fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Saldo Kas Saat Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($saldoSaatIni, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-wallet2 fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Tabs -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <ul class="nav nav-tabs card-header-tabs" id="reportTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold" id="rekap-tab" data-bs-toggle="tab" data-bs-target="#rekap" type="button" role="tab">
                        <i class="bi bi-table me-2"></i>Rekap Total
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail" type="button" role="tab">
                        <i class="bi bi-list-nested me-2"></i>Detail Rincian
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="reportTabsContent">
                
                <!-- Tab 1: Rekap Total -->
                <div class="tab-pane fade show active" id="rekap" role="tabpanel">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table table-modern w-100" id="tableRekap" width="100%" cellspacing="0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">No Absen</th>
                                    <th>Nama Anggota</th>
                                    <th>Jabatan</th>
                                    <th>Total Denda</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dendaAnggota as $id => $data): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= esc($data['info']['nomor_absen'] ?? '-') ?></td>
                                    <td class="fw-medium"><?= esc($data['info']['nama_lengkap']) ?></td>
                                    <td><?= esc($data['info']['jabatan']) ?></td>
                                    <td class="fw-bold <?= $data['total_denda'] > 0 ? 'text-danger' : 'text-success' ?>">
                                        Rp <?= number_format($data['total_denda'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <?php if ($data['total_denda'] > 0): ?>
                                            <span class="badge bg-danger">Menunggak</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Lunas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a class="btn btn-outline-info" href="<?= site_url('admin/keuangan-anggota/riwayat?anggota_id=' . $id) ?>" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <?php if ($data['total_denda'] > 0): ?>
                                            <a class="btn btn-primary" href="<?= site_url('admin/keuangan-anggota') ?>" title="Bayar via Dashboard">
                                                <i class="bi bi-cash"></i>
                                            </a>
                                            <?php else: ?>
                                            <button class="btn btn-outline-success" disabled title="Lunas">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 2: Detail Rincian -->
                <div class="tab-pane fade" id="detail" role="tabpanel">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table table-modern w-100" id="tableDetail" width="100%">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">No Absen</th>
                                    <th>Tanggal</th>
                                    <th>Nama Anggota</th>
                                    <th>Jenis</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $hasData = false;
                                foreach ($dendaAnggota as $id => $data): 
                                    if(empty($data['rincian'])) continue;
                                    $hasData = true;
                                    foreach($data['rincian'] as $det):
                                ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= esc($data['info']['nomor_absen'] ?? '-') ?></td>
                                    <td><?= date('d/m/Y', strtotime($det['date'])) ?></td>
                                    <td><?= esc($data['info']['nama_lengkap']) ?></td>
                                    <td>
                                        <?php if($det['source'] == 'rotasi'): ?>
                                            <span class="badge bg-info">Rotasi</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Kegiatan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($det['desc']) ?></td>
                                    <td class="text-end text-danger fw-bold">Rp <?= number_format($det['amount'], 0, ',', '.') ?></td>
                                </tr>
                                <?php 
                                    endforeach;
                                endforeach; 
                                
                                if(!$hasData):
                                ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada tunggakan denda.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
