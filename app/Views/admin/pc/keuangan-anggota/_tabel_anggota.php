<?php
$isArsip = ($tipe ?? '') === 'arsip';
$badgeClass = $isArsip ? 'bg-secondary' : 'bg-primary';
?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width:40px;">No</th>
                        <th class="text-center">No Absen</th>
                        <th>Nama</th>
                        <th class="text-end">Total Denda</th>
                        <th class="text-end">Sisa Pinjaman</th>
                        <th class="text-end">Total Dibayar</th>
                        <th class="text-center" style="width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($anggotaList)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada anggota <?= $isArsip ? 'arsip' : 'aktif' ?>.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($anggotaList as $i => $a): ?>
                    <?php
                        $dendaTotal = (int)($a['total_denda'] ?? 0);
                        $dendaKegiatan = (int)($a['denda_kegiatan'] ?? 0);
                        $dendaRotasi = (int)($a['denda_rotasi'] ?? 0);
                        $pinjaman = (int)($a['sisa_pinjaman'] ?? 0);
                        $noAbsen = (int)($a['nomor_absen'] ?? 0);
                    ?>
                    <tr class="<?= $isArsip ? 'text-muted' : '' ?>">
                        <td class="text-center text-muted"><?= $i + 1 ?></td>
                        <td class="text-center fw-bold <?= $isArsip ? 'text-secondary' : 'text-primary' ?>"><?= $noAbsen > 0 ? $noAbsen : '-' ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($a['nama_lengkap']) ?></div>
                            <div class="small text-muted"><?= esc($a['kode_anggota'] ?? '-') ?></div>
                            <?php if ($isArsip && !empty($a['alasan_nonaktif'])): ?>
                            <div class="small text-danger"><i class="bi bi-info-circle me-1"></i><?= esc($a['alasan_nonaktif']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($dendaTotal > 0): ?>
                            <span class="fw-bold text-danger" title="Kegiatan: Rp <?= number_format($dendaKegiatan, 0, ',', '.') ?> | Rotasi: Rp <?= number_format($dendaRotasi, 0, ',', '.') ?>">Rp <?= number_format($dendaTotal, 0, ',', '.') ?></span>
                            <div class="small text-muted">
                                <?php if ($dendaKegiatan > 0): ?><span class="me-2">K: Rp <?= number_format($dendaKegiatan, 0, ',', '.') ?></span><?php endif; ?>
                                <?php if ($dendaRotasi > 0): ?><span>R: Rp <?= number_format($dendaRotasi, 0, ',', '.') ?></span><?php endif; ?>
                            </div>
                            <?php else: ?>
                            <span class="fw-bold text-success">Rp 0</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($pinjaman > 0): ?>
                            <span class="fw-bold text-warning">Rp <?= number_format($pinjaman, 0, ',', '.') ?></span>
                            <?php else: ?>
                            <span class="text-muted">Rp 0</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <span class="text-muted fw-semibold">Rp <?= number_format((int)($a['total_denda_sudah_bayar'] ?? 0), 0, ',', '.') ?></span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a class="btn btn-outline-info" href="<?= site_url('admin/keuangan-anggota/riwayat?anggota_id=' . (int)$a['id']) ?>" title="Riwayat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if (!$isArsip && $dendaTotal > 0): ?>
                                <a class="btn btn-danger" href="<?= site_url('admin/keuangan-anggota/bayar-denda/' . (int)$a['id']) ?>" title="Bayar Denda">
                                    <i class="bi bi-cash"></i>
                                </a>
                                <?php elseif (!$isArsip): ?>
                                <button class="btn btn-outline-success" disabled title="Lunas">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                                <?php endif; ?>
                                <?php if (!$isArsip && $pinjaman > 0): ?>
                                <a class="btn btn-warning" href="<?= site_url('admin/keuangan-anggota/bayar-pinjaman/' . (int)$a['id']) ?>" title="Bayar Pinjaman">
                                    <i class="bi bi-wallet2"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
