<?= $this->extend('admin/pc/layouts/layout') ?>

<?= $this->section('content') ?>
<style>
    .bg-hadir { background-color: #ecfdf5 !important; }
    .bg-tidak-hadir { background-color: #fef2f2 !important; }
    .table-modern thead th {
        background: #f8fafc;
        font-weight: 600;
        color: #334155;
        font-size: 0.85rem;
    }
</style>
<div class="container-fluid fade-in">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Catatan Kehadiran</h4>
            <div class="text-muted small">Tampilan rekap per bulan - Tahun <?= (int)$year ?></div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= site_url('admin/attendance/notes?year=' . ((int)$year - 1)) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-chevron-left"></i></a>
            <span class="fw-bold mx-2"><?= (int)$year ?></span>
            <a href="<?= site_url('admin/attendance/notes?year=' . ((int)$year + 1)) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-chevron-right"></i></a>
        </div>
    </div>

    <ul class="nav nav-pills mb-4">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/attendance?year=' . (int)$year . '&month=' . date('m')) ?>">Input Kehadiran</a></li>
        <li class="nav-item"><a class="nav-link active" href="<?= site_url('admin/attendance/notes?year=' . (int)$year) ?>">Catatan Kehadiran</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/attendance/fines') ?>">Denda Keseluruhan</a></li>
    </ul>

    <div class="d-flex gap-2 mb-3">
        <a class="btn btn-success btn-sm" href="<?= site_url('admin/attendance/export-excel?year=' . (int)$year) ?>"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
        <a class="btn btn-danger btn-sm" href="<?= site_url('admin/attendance/export-pdf?year=' . (int)$year) ?>"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
    </div>

    <?php
        $monthNames = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    ?>

    <?php foreach (($months ?? []) as $mData): ?>
        <?php $acts = $mData['activities'] ?? []; if (empty($acts)) continue; ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div class="fw-bold fs-5 text-primary"><?= $monthNames[(int)$mData['month']] ?? ('Bulan ' . (int)$mData['month']) ?> <?= (int)$year ?></div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2"><?= count($acts) ?> kegiatan</span>
            </div>
            <div class="card-body">
                <div class="table-responsive table-responsive-custom">
                    <table class="table table-modern w-100" style="font-size: 0.85rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="position:sticky;left:0;z-index:2;min-width:50px;background:#f8f9fa;">No</th>
                                <th style="position:sticky;left:50px;z-index:2;min-width:200px;background:#f8f9fa;">Nama Anggota</th>
                                <?php foreach ($acts as $act): ?>
                                    <th class="text-center" style="min-width: 160px;">
                                        <div class="d-flex flex-column align-items-center gap-1">
                                            <div class="text-truncate text-center fw-bold" style="max-width: 160px;" title="<?= esc($act['nama_kegiatan'] ?? '') ?>"><?= esc($act['nama_kegiatan'] ?? '') ?></div>
                                            <small class="d-block text-muted"><?= date('d/m', strtotime($act['tanggal_kegiatan'] ?? date('Y-m-d'))) ?></small>
                                        </div>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($members ?? [])): ?>
                                <tr><td colspan="<?= 2 + count($acts) ?>" class="text-center py-3">Tidak ada data anggota</td></tr>
                            <?php else: ?>
                                <?php foreach ($members ?? [] as $i => $mem): ?>
                                    <tr>
                                        <td class="text-center" style="position:sticky;left:0;z-index:1;background:#fff;"><?= $i + 1 ?></td>
                                        <td style="position:sticky;left:50px;z-index:1;background:#fff;"><?= esc($mem['nama_lengkap'] ?? '') ?></td>
                                        <?php foreach ($acts as $act): ?>
                                            <?php
                                                $rec = $mData['attendance'][$mem['id']][$act['id']] ?? null;
                                                $status = $rec['attendance_status'] ?? '';
                                                $isHadir = $status === 'Hadir';
                                                $fineVal = 0;
                                                if (!$isHadir) {
                                                    if ($rec && isset($rec['fine_amount'])) {
                                                        $fineVal = (int) ($rec['fine_amount'] ?? 0);
                                                    } else {
                                                        $fineVal = (int) ($act['denda_standar'] ?? 0);
                                                    }
                                                }
                                                $cls = $isHadir ? 'bg-hadir' : 'bg-tidak-hadir';
                                            ?>
                                            <td class="text-center align-middle <?= $cls ?>">
                                                <?php if ($isHadir): ?>
                                                    <span class="fw-bold text-success">H</span>
                                                <?php else: ?>
                                                    <span class="text-danger fw-bold">Rp <?= number_format($fineVal, 0, ',', '.') ?></span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($acts)): ?>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2" class="text-end">Total Denda</th>
                                <?php foreach ($acts as $act): ?>
                                    <th class="text-end text-danger">Rp <?= number_format((int) ($mData['fineTotalPerActivity'][$act['id']] ?? 0), 0, ',', '.') ?></th>
                                <?php endforeach; ?>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-end">Total Hadir</th>
                                <?php foreach ($acts as $act): ?>
                                    <th class="text-end"><?= (int) ($mData['hadirCountPerActivity'][$act['id']] ?? 0) ?> orang</th>
                                <?php endforeach; ?>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <div class="fw-bold">Rangkuman Tahunan - Total Denda per Anggota (<?= (int)$year ?>)</div>
        </div>
        <div class="card-body">
            <div class="table-responsive table-responsive-custom">
                <table class="table table-modern w-100" style="font-size: 0.9rem;">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Nama Anggota</th>
                            <th class="text-end">Total Denda (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $rows = [];
                            foreach ($members ?? [] as $mem) {
                                $tot = (int) ($annualFinePerMember[$mem['id']] ?? 0);
                                $rows[] = ['m' => $mem, 't' => $tot];
                            }
                            usort($rows, static fn($a, $b) => $b['t'] <=> $a['t']);
                        ?>
                        <?php foreach ($rows as $i => $r): ?>
                            <tr>
                                <td class="text-center"><?= $i + 1 ?></td>
                                <td><?= esc($r['m']['nama_lengkap'] ?? '') ?></td>
                                <td class="text-end text-danger fw-bold">Rp <?= number_format($r['t'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
