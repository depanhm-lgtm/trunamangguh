<?php /* Laporan Komprehensif Tahunan: Kehadiran Kegiatan, Giliran Rotasi & Rekapitulasi Global */
if (!function_exists('esc')) {
    function esc($v) {
        return htmlspecialchars((string)($v ?? '-'), ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran & Rotasi <?= $year ?></title>
    <style>
        @page { 
            margin: 0.8cm 1cm 0.8cm 1cm; 
            size: A4 landscape; 
        }
        body { 
            font-family: "DejaVu Sans", sans-serif; 
            font-size: 8.5px; 
            color: #1e293b; 
            line-height: 1.25; 
        }
        
        .page-break { page-break-after: always; }
        
        /* Typography */
        h1, h2, h3, h4, h5 { margin: 0; padding: 0; font-weight: 700; }
        .muted { color: #64748b; font-size: 8.5px; }
        .fw-bold { font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        
        /* Chapter Banners */
        .chapter-banner {
            padding: 8px 14px;
            margin-bottom: 12px;
            border-radius: 4px;
            color: #ffffff;
        }
        .chapter-banner h2 {
            font-size: 14px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .chapter-banner p {
            margin: 2px 0 0 0;
            font-size: 9px;
            opacity: 0.9;
        }
        .banner-kehadiran { background: #1e40af; }
        .banner-rotasi { background: #b91c1c; }
        .banner-global { background: #0f172a; }
        
        /* Section Subheaders */
        .sub-header {
            padding: 5px 10px;
            margin-top: 10px;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: bold;
            border-radius: 3px;
        }
        .sub-kehadiran {
            background: #eff6ff;
            color: #1e40af;
            border-left: 4px solid #2563eb;
        }
        .sub-rotasi {
            background: #fef2f2;
            color: #b91c1c;
            border-left: 4px solid #dc2626;
        }
        .sub-global {
            background: #f1f5f9;
            color: #0f172a;
            border-left: 4px solid #0f172a;
        }
        
        /* Tables Core */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .table thead { display: table-header-group; }
        .table tfoot { display: table-footer-group; }
        .table tr { page-break-inside: avoid; }
        .table th, .table td {
            border: 1px solid #cbd5e1;
            padding: 3px 4px;
            font-size: 8px;
            word-wrap: break-word;
        }
        .table th {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        /* 1. Theme BIRU (Kehadiran Kegiatan) */
        .table-kehadiran thead th {
            background: #1e40af;
            color: #ffffff;
            border-color: #93c5fd;
        }
        .table-kehadiran thead th.sub-th {
            background: #2563eb;
            font-size: 8px;
        }
        .table-kehadiran tbody tr:nth-child(even) { background: #f0f7ff; }
        .table-kehadiran tfoot th {
            background: #dbeafe;
            color: #1e40af;
            border-top: 2px solid #2563eb;
            font-weight: bold;
        }
        
        /* 2. Theme MERAH (Giliran Rotasi) */
        .table-rotasi thead th {
            background: #b91c1c;
            color: #ffffff;
            border-color: #fca5a5;
        }
        .table-rotasi thead th.sub-th {
            background: #dc2626;
            font-size: 8px;
        }
        .table-rotasi tbody tr:nth-child(even) { background: #fef2f2; }
        .table-rotasi tfoot th {
            background: #fee2e2;
            color: #b91c1c;
            border-top: 2px solid #dc2626;
            font-weight: bold;
        }
        
        /* 3. Theme HITAM (Total Global / Grand Rekap) */
        .table-global thead th {
            background: #0f172a;
            color: #ffffff;
            border-color: #475569;
        }
        .table-global thead th.th-blue {
            background: #1e40af;
            border-color: #93c5fd;
        }
        .table-global thead th.th-red {
            background: #b91c1c;
            border-color: #fca5a5;
        }
        .table-global tbody tr:nth-child(even) { background: #f8fafc; }
        .table-global tfoot th {
            background: #e2e8f0;
            color: #0f172a;
            border-top: 2px solid #0f172a;
            font-weight: bold;
        }
        
        /* Cell Indicators */
        .check { color: #16a34a; font-weight: bold; font-size: 10px; }
        .rp { color: #dc2626; font-weight: 600; font-size: 8.5px; }
        .zero { color: #94a3b8; }
        .badge-status {
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            display: inline-block;
        }
        .badge-lunas { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
        .badge-belum { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

        /* Cover Styles */
        .cover-wrapper {
            height: 100%;
            padding: 30px;
            position: relative;
        }
        .cover-bar {
            position: absolute;
            top: 0; left: 0; bottom: 0;
            width: 20px;
            background: #1e40af;
        }
        .cover-body { margin-left: 35px; margin-top: 50px; }
        .cover-doc { font-size: 11px; font-weight: bold; color: #64748b; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 20px; }
        .cover-subtitle { font-size: 20px; color: #2563eb; font-weight: 300; letter-spacing: 4px; text-transform: uppercase; margin-bottom: 6px; }
        .cover-title { font-size: 50px; color: #0f172a; font-weight: 800; letter-spacing: -0.5px; text-transform: uppercase; line-height: 1.1; margin-bottom: 15px; }
        .cover-meta { font-size: 12px; color: #475569; padding-top: 15px; border-top: 1px solid #cbd5e1; display: inline-block; }
        .cover-kelian-section { margin-top: 80px; }
        .cover-kelian-label { font-size: 13px; font-weight: bold; color: #64748b; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px; }
        .cover-kelian-name { font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
        .cover-period-box { position: absolute; right: 30px; bottom: 30px; text-align: right; }
        .cover-period-box span { font-size: 12px; color: #64748b; display: block; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 3px; }
        .cover-period-box h2 { font-size: 26px; color: #1e40af; }
    </style>
</head>
<body>
    <?php
        $year = (int)($year ?? date('Y'));
        $members = $members ?? [];
        $months = $months ?? [];
        $kelian = $kelian ?? [];
        $cover = $cover ?? [];
        $monthNames = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $financeMonthly = $financeMonthly ?? [];
        $financeGlobal = $financeGlobal ?? ['income' => 0, 'expense' => 0, 'count' => 0];
        $transactions = $transactions ?? [];
        
        $nomorDokumen = trim((string)($cover['nomor_dokumen'] ?? ''));
        if ($nomorDokumen === '') {
            $nomorDokumen = 'ABSEN-TM-' . $year . '-' . date('md-His');
        }
        $namaKelian = !empty($kelian) ? array_map(static fn($k) => $k['nama_lengkap'] ?? '-', $kelian) : ['-'];
        $judulKomunitas = trim((string)($cover['judul_komunitas'] ?? 'TRUNA MANGGUH'));

        $annualActivityFine = $annualActivityFinePerMember ?? [];
        $annualRotationFine = $annualRotationFinePerMember ?? [];
        $annualTotalFine = $annualFinePerMember ?? [];
        $annualActHadir = $annualActivityHadirCount ?? [];
        $annualRotTugas = $annualRotationTugasCount ?? [];
        $annualRotHadir = $annualRotationHadirCount ?? [];
        $sisaMap = $sisaDendaMap ?? [];

        // Helper split array for pagination
        $chunkActivities = static function(array $acts, int $size = 7): array {
            if (empty($acts)) return [];
            return array_chunk(array_values($acts), $size);
        };
        $chunkRotations = static function(array $cols, int $size = 6): array {
            if (empty($cols)) return [];
            return array_chunk(array_values($cols), $size);
        };
    ?>

    <!-- ============================================================= -->
    <!-- COVER PAGE                                                    -->
    <!-- ============================================================= -->
    <div class="cover-wrapper">
        <div class="cover-bar"></div>
        <div class="cover-body">
            <div class="cover-doc">No. Dokumen: <?= htmlspecialchars($nomorDokumen) ?></div>
            <div class="cover-subtitle">Laporan Kehadiran & Giliran Rotasi</div>
            <div class="cover-title"><?= htmlspecialchars($judulKomunitas) ?></div>
            <div class="cover-meta">
                Tanggal Cetak: <?= date('d F Y • H:i') ?> WITA &nbsp; | &nbsp; Dokumen Arsip Resmi Tahunan
            </div>

            <div class="cover-kelian-section">
                <div class="cover-kelian-label">Kelian Adat / Pengurus Bertugas</div>
                <?php foreach ($namaKelian as $nm): ?>
                    <div class="cover-kelian-name"><?= htmlspecialchars($nm) ?></div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="cover-period-box">
            <span>Tahun Pembukuan</span>
            <h2><?= htmlspecialchars((string)($cover['masa_jabatan'] ?? ('Tahun ' . $year))) ?></h2>
        </div>
    </div>

    <div class="page-break"></div>

    <!-- ============================================================= -->
    <!-- BAGIAN 1: DATA BULANAN KEHADIRAN (KEGIATAN) - WARNA BIRU      -->
    <!-- ============================================================= -->
    <div class="chapter-banner banner-kehadiran">
        <h2>Bagian I: Data Bulanan Kehadiran Kegiatan</h2>
        <p>Rekapitulasi absensi pertemuan & kegiatan adat truna per bulan (Januari - Desember <?= $year ?>)</p>
    </div>

    <?php 
        $hasAnyActivity = false;
        $actChunkCounter = 0;
        foreach ($months as $mData): 
            $acts = $mData['activities'] ?? [];
            if (empty($acts)) continue;
            $hasAnyActivity = true;
            $mNum = (int)$mData['month'];
            $mName = $monthNames[$mNum] ?? ('Bulan ' . $mNum);
            $actChunks = $chunkActivities($acts, 7);
    ?>
        <?php foreach ($actChunks as $cIdx => $actChunk): 
            $isLastChunk = ($cIdx === count($actChunks) - 1);
            $actChunkCounter++;
        ?>
            <?php if ($actChunkCounter > 1): ?>
                <div class="page-break"></div>
            <?php endif; ?>

            <div class="sub-header sub-kehadiran">
                <?= $mName ?> <?= $year ?> • Kehadiran Kegiatan <?= count($actChunks) > 1 ? ('(Bagian ' . ($cIdx + 1) . ' dari ' . count($actChunks) . ')') : '' ?>
            </div>

            <table class="table table-kehadiran">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th class="text-center" style="width: 5%;">Absen</th>
                        <th class="text-left" style="width: 22%;">Nama Anggota</th>
                        <?php foreach ($actChunk as $a): ?>
                            <th class="text-center" style="min-width: 55px;">
                                <?= htmlspecialchars($a['nama_kegiatan']) ?><br>
                                <span class="muted"><?= date('d/m', strtotime($a['tanggal_kegiatan'])) ?></span>
                            </th>
                        <?php endforeach; ?>
                        <?php if ($isLastChunk): ?>
                            <th class="text-center" style="width: 6%;">Hadir</th>
                            <th class="text-right" style="width: 10%;">Denda Kegiatan</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $chunkFineTotals = array_fill(0, count($actChunk), 0);
                        $chunkHadirTotals = array_fill(0, count($actChunk), 0);
                        $totalMonthFineSum = 0;
                        $totalMonthHadirSum = 0;

                        foreach ($members as $i => $mem): 
                            $mid = (int)$mem['id'];
                            $rowHadir = 0;
                    ?>
                        <tr>
                            <td class="text-center"><?= $i + 1 ?></td>
                            <td class="text-center"><?= esc($mem['nomor_absen'] ?? '-') ?></td>
                            <td class="text-left fw-bold"><?= htmlspecialchars($mem['nama_lengkap']) ?></td>
                            <?php foreach ($actChunk as $kIdx => $a): 
                                $aid = (int)$a['id'];
                                $rec = $mData['attendance'][$mid][$aid] ?? null;
                                $isExcluded = !empty($rec['_excluded']);
                                $status = $rec['attendance_status'] ?? '';
                                $hadir = ($status === 'Hadir');
                                $fine = 0;

                                if ($isExcluded) {
                                    $cellHtml = '<span class="muted">Free</span>';
                                } elseif ($hadir) {
                                    $cellHtml = '<span class="check">&#10003;</span>';
                                    $rowHadir++;
                                    $chunkHadirTotals[$kIdx]++;
                                } else {
                                    $fine = ($rec && isset($rec['fine_amount'])) ? (int)$rec['fine_amount'] : (int)($a['denda_standar'] ?? 0);
                                    $cellHtml = '<span class="rp">Rp ' . number_format($fine, 0, ',', '.') . '</span>';
                                    $chunkFineTotals[$kIdx] += $fine;
                                }
                            ?>
                                <td class="text-center"><?= $cellHtml ?></td>
                            <?php endforeach; ?>

                            <?php if ($isLastChunk): 
                                $actFineVal = (int)($mData['activityFinePerMember'][$mid] ?? 0);
                                $totalMonthFineSum += $actFineVal;
                                $mHadirVal = (int)($mData['hadirCountPerMember'][$mid] ?? 0);
                                $totalMonthHadirSum += $mHadirVal;
                            ?>
                                <td class="text-center fw-bold"><?= $mHadirVal ?></td>
                                <td class="text-right fw-bold <?= $actFineVal > 0 ? 'rp' : 'check' ?>">
                                    <?= $actFineVal > 0 ? ('Rp ' . number_format($actFineVal, 0, ',', '.')) : '-' ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total Denda Kegiatan:</th>
                        <?php foreach ($chunkFineTotals as $fVal): ?>
                            <th class="text-right"><?= $fVal > 0 ? ('Rp ' . number_format($fVal, 0, ',', '.')) : '-' ?></th>
                        <?php endforeach; ?>
                        <?php if ($isLastChunk): ?>
                            <th class="text-center">-</th>
                            <th class="text-right">Rp <?= number_format($totalMonthFineSum, 0, ',', '.') ?></th>
                        <?php endif; ?>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right">Jumlah Truna Hadir:</th>
                        <?php foreach ($chunkHadirTotals as $hVal): ?>
                            <th class="text-center"><?= $hVal ?> org</th>
                        <?php endforeach; ?>
                        <?php if ($isLastChunk): ?>
                            <th class="text-center"><?= $totalMonthHadirSum ?></th>
                            <th class="text-right">-</th>
                        <?php endif; ?>
                    </tr>
                </tfoot>
            </table>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <?php if (!$hasAnyActivity): ?>
        <p class="muted text-center" style="padding: 20px;">Tidak ada agenda kegiatan tercatat pada tahun <?= $year ?>.</p>
    <?php endif; ?>

    <div class="page-break"></div>

    <!-- ============================================================= -->
    <!-- BAGIAN 2: DATA BULANAN ROTASI - WARNA MERAH                   -->
    <!-- ============================================================= -->
    <div class="chapter-banner banner-rotasi">
        <h2>Bagian II: Data Bulanan Giliran Rotasi</h2>
        <p>Rekapitulasi penugasan & denda giliran rotasi (Mekemit, Nunas, Malang, Pesuan Ambu, Dudonan) per bulan</p>
    </div>

    <?php 
        $hasAnyRotation = false;
        $rotChunkCounter = 0;
        foreach ($months as $mData): 
            $rotCols = $mData['rotationColumns'] ?? [];
            if (empty($rotCols)) continue;
            $hasAnyRotation = true;
            $mNum = (int)$mData['month'];
            $mName = $monthNames[$mNum] ?? ('Bulan ' . $mNum);
            $cells = $mData['rotationCells'] ?? [];

            // Group rotation columns by rotation type
            $rotTypes = [];
            foreach ($rotCols as $col) {
                $jType = $col['jenis_rotasi'] ?? 'rotasi';
                $rotTypes[$jType][] = $col;
            }
    ?>
        <?php foreach ($rotTypes as $jType => $colsForType): 
            $rotChunks = $chunkRotations($colsForType, 6);
            $jenisTitle = ucwords(str_replace('-', ' ', $jType));

            // Pre-calculate totals for this rotation type across all chunks in this month
            $typeTugas = [];
            $typeHadir = [];
            $typeFine = [];
            foreach ($members as $mem) {
                $mid = (int)$mem['id'];
                $typeTugas[$mid] = 0;
                $typeHadir[$mid] = 0;
                $typeFine[$mid] = 0;
                foreach ($colsForType as $cCol) {
                    $cKey = $cCol['key'] ?? (($cCol['jenis_rotasi'] ?? '') . '|' . ($cCol['rotation_date'] ?? ''));
                    if (isset($cells[$mid][$cKey])) {
                        $typeTugas[$mid]++;
                        if (($cells[$mid][$cKey]['attendance_status'] ?? '') === 'Hadir') {
                            $typeHadir[$mid]++;
                        } else {
                            $typeFine[$mid] += (int)($cells[$mid][$cKey]['jumlah_denda'] ?? 0);
                        }
                    }
                }
            }
        ?>
            <?php foreach ($rotChunks as $rIdx => $rChunk): 
                $isLastRChunk = ($rIdx === count($rotChunks) - 1);
                $rotChunkCounter++;
            ?>
                <?php if ($rotChunkCounter > 1): ?>
                    <div class="page-break"></div>
                <?php endif; ?>

                <div class="sub-header sub-rotasi">
                    <?= $mName ?> <?= $year ?> • Giliran <?= htmlspecialchars($jenisTitle) ?> <?= count($rotChunks) > 1 ? ('(Bagian ' . ($rIdx + 1) . ' dari ' . count($rotChunks) . ')') : '' ?>
                </div>

                <table class="table table-rotasi">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 4%;">No</th>
                            <th class="text-center" style="width: 5%;">Absen</th>
                            <th class="text-left" style="width: 22%;">Nama Anggota</th>
                            <?php foreach ($rChunk as $col): ?>
                                <th class="text-center" style="min-width: 65px;">
                                    <?= strtoupper(htmlspecialchars($col['jenis_rotasi'])) ?><br>
                                    <span class="muted">
                                        <?= date('d/m', strtotime($col['rotation_date'])) ?>
                                        <?= !empty($col['sesi_ke']) ? (' • S' . $col['sesi_ke']) : '' ?>
                                    </span>
                                </th>
                            <?php endforeach; ?>
                            <?php if ($isLastRChunk): ?>
                                <th class="text-center" style="width: 6%;">Tugas</th>
                                <th class="text-center" style="width: 6%;">Hadir</th>
                                <th class="text-right" style="width: 10%;">Denda Rotasi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $rChunkFineTotals = array_fill(0, count($rChunk), 0);
                            $rChunkHadirTotals = array_fill(0, count($rChunk), 0);

                            foreach ($members as $i => $mem): 
                                $mid = (int)$mem['id'];
                        ?>
                            <tr>
                                <td class="text-center"><?= $i + 1 ?></td>
                                <td class="text-center"><?= esc($mem['nomor_absen'] ?? '-') ?></td>
                                <td class="text-left fw-bold"><?= htmlspecialchars($mem['nama_lengkap']) ?></td>
                                <?php foreach ($rChunk as $cKey => $col): 
                                    $key = $col['key'] ?? (($col['jenis_rotasi'] ?? '') . '|' . ($col['rotation_date'] ?? ''));
                                    $cell = $cells[$mid][$key] ?? null;
                                    $isAssigned = !empty($cell);
                                    $status = $cell['attendance_status'] ?? '';
                                    $hadir = ($status === 'Hadir');
                                    $denda = (int)($cell['jumlah_denda'] ?? 0);

                                    if (!$isAssigned) {
                                        $cellHtml = '<span class="zero">-</span>';
                                    } elseif ($hadir) {
                                        $cellHtml = '<span class="check">&#10003;</span>';
                                        $rChunkHadirTotals[$cKey]++;
                                    } else {
                                        $cellHtml = '<span class="rp">Rp ' . number_format($denda, 0, ',', '.') . '</span>';
                                        $rChunkFineTotals[$cKey] += $denda;
                                    }
                                ?>
                                    <td class="text-center"><?= $cellHtml ?></td>
                                <?php endforeach; ?>

                                <?php if ($isLastRChunk): 
                                    $mRotTugas = $typeTugas[$mid];
                                    $mRotHadir = $typeHadir[$mid];
                                    $mRotFine = $typeFine[$mid];
                                ?>
                                    <td class="text-center"><?= $mRotTugas > 0 ? $mRotTugas : '-' ?></td>
                                    <td class="text-center"><?= $mRotHadir > 0 ? $mRotHadir : '-' ?></td>
                                    <td class="text-right fw-bold <?= $mRotFine > 0 ? 'rp' : 'zero' ?>">
                                        <?= $mRotFine > 0 ? ('Rp ' . number_format($mRotFine, 0, ',', '.')) : '-' ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total Denda:</th>
                            <?php foreach ($rChunkFineTotals as $fVal): ?>
                                <th class="text-right"><?= $fVal > 0 ? ('Rp ' . number_format($fVal, 0, ',', '.')) : '-' ?></th>
                            <?php endforeach; ?>
                            <?php if ($isLastRChunk): ?>
                                <th class="text-center">-</th>
                                <th class="text-center">-</th>
                                <th class="text-right">Rp <?= number_format(array_sum($typeFine), 0, ',', '.') ?></th>
                            <?php endif; ?>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-right">Total Truna Hadir:</th>
                            <?php foreach ($rChunkHadirTotals as $hVal): ?>
                                <th class="text-center"><?= $hVal ?> org</th>
                            <?php endforeach; ?>
                            <?php if ($isLastRChunk): ?>
                                <th class="text-center">-</th>
                                <th class="text-center"><?= array_sum($typeHadir) ?></th>
                                <th class="text-right">-</th>
                            <?php endif; ?>
                        </tr>
                    </tfoot>
                </table>
            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <?php if (!$hasAnyRotation): ?>
        <p class="muted text-center" style="padding: 20px;">Tidak ada penugasan rotasi tercatat pada tahun <?= $year ?>.</p>
    <?php endif; ?>

    <div class="page-break"></div>

    <!-- ============================================================= -->
    <!-- BAGIAN 3: DATA TAHUNAN KEHADIRAN (KEGIATAN) - WARNA BIRU      -->
    <!-- ============================================================= -->
    <div class="chapter-banner banner-kehadiran">
        <h2>Bagian III: Rekapitulasi Tahunan Kehadiran Kegiatan (12 Bulan)</h2>
        <p>Rekap denda kegiatan per bulan (Januari s.d. Desember <?= $year ?>) untuk seluruh anggota Truna Mangguh</p>
    </div>

    <table class="table table-kehadiran">
        <thead>
            <tr>
                <th class="text-center" style="width: 3.5%;">No</th>
                <th class="text-center" style="width: 4.5%;">Absen</th>
                <th class="text-left" style="width: 20%;">Nama Anggota</th>
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <th class="text-center" style="width: 5%;"><?= substr($monthNames[$m], 0, 3) ?></th>
                <?php endfor; ?>
                <th class="text-center" style="width: 5%;">Total Hadir</th>
                <th class="text-right" style="width: 8%;">Total Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $monthActFineTotals = array_fill(1, 12, 0);
                $grandTotalActFine = 0;
                $grandTotalActHadir = 0;

                foreach ($members as $i => $mem): 
                    $mid = (int)$mem['id'];
                    $totHadir = (int)($annualActHadir[$mid] ?? 0);
                    $totFine = (int)($annualActivityFine[$mid] ?? 0);
                    $grandTotalActHadir += $totHadir;
                    $grandTotalActFine += $totFine;
            ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td class="text-center"><?= esc($mem['nomor_absen'] ?? '-') ?></td>
                    <td class="text-left fw-bold"><?= htmlspecialchars($mem['nama_lengkap']) ?></td>
                    <?php for ($m = 1; $m <= 12; $m++): 
                        $mActFine = (int)($months[$m-1]['activityFinePerMember'][$mid] ?? 0);
                        $monthActFineTotals[$m] += $mActFine;
                        $hasActsInMonth = !empty($months[$m-1]['activities']);
                    ?>
                        <td class="text-center <?= $mActFine > 0 ? 'rp' : 'zero' ?>">
                            <?php if (!$hasActsInMonth): ?>
                                -
                            <?php elseif ($mActFine > 0): ?>
                                <?= ($mActFine >= 1000) ? ((int)($mActFine / 1000) . 'k') : $mActFine ?>
                            <?php else: ?>
                                <span class="check">✓</span>
                            <?php endif; ?>
                        </td>
                    <?php endfor; ?>
                    <td class="text-center fw-bold"><?= $totHadir ?></td>
                    <td class="text-right fw-bold <?= $totFine > 0 ? 'rp' : 'zero' ?>">
                        <?= $totFine > 0 ? ('Rp ' . number_format($totFine, 0, ',', '.')) : '-' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Denda Kegiatan Bulanan:</th>
                <?php for ($m = 1; $m <= 12; $m++): 
                    $val = $monthActFineTotals[$m];
                ?>
                    <th class="text-center"><?= $val > 0 ? ((int)($val / 1000) . 'k') : '-' ?></th>
                <?php endfor; ?>
                <th class="text-center"><?= $grandTotalActHadir ?></th>
                <th class="text-right">Rp <?= number_format($grandTotalActFine, 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="page-break"></div>

    <!-- ============================================================= -->
    <!-- BAGIAN 4: DATA TAHUNAN GILIRAN ROTASI - WARNA MERAH           -->
    <!-- ============================================================= -->
    <div class="chapter-banner banner-rotasi">
        <h2>Bagian IV: Rekapitulasi Tahunan Giliran Rotasi (12 Bulan)</h2>
        <p>Rekapitulasi denda penugasan rotasi (Mekemit, Nunas, Malang, Pesuan Ambu, Dudonan) sepanjang tahun <?= $year ?></p>
    </div>

    <table class="table table-rotasi">
        <thead>
            <tr>
                <th class="text-center" style="width: 3.5%;">No</th>
                <th class="text-center" style="width: 4.5%;">Absen</th>
                <th class="text-left" style="width: 20%;">Nama Anggota</th>
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <th class="text-center" style="width: 5%;"><?= substr($monthNames[$m], 0, 3) ?></th>
                <?php endfor; ?>
                <th class="text-center" style="width: 5%;">Tugas</th>
                <th class="text-center" style="width: 5%;">Hadir</th>
                <th class="text-right" style="width: 8%;">Total Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $monthRotFineTotals = array_fill(1, 12, 0);
                $grandTotalRotFine = 0;
                $grandTotalRotTugas = 0;
                $grandTotalRotHadir = 0;

                foreach ($members as $i => $mem): 
                    $mid = (int)$mem['id'];
                    $totTugas = (int)($annualRotTugas[$mid] ?? 0);
                    $totHadir = (int)($annualRotHadir[$mid] ?? 0);
                    $totFine = (int)($annualRotationFine[$mid] ?? 0);
                    $grandTotalRotTugas += $totTugas;
                    $grandTotalRotHadir += $totHadir;
                    $grandTotalRotFine += $totFine;
            ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td class="text-center"><?= esc($mem['nomor_absen'] ?? '-') ?></td>
                    <td class="text-left fw-bold"><?= htmlspecialchars($mem['nama_lengkap']) ?></td>
                    <?php for ($m = 1; $m <= 12; $m++): 
                        $mRotFine = (int)($months[$m-1]['rotationFinePerMember'][$mid] ?? 0);
                        $monthRotFineTotals[$m] += $mRotFine;
                        $hasRotInMonth = !empty($months[$m-1]['rotationColumns']);
                    ?>
                        <td class="text-center <?= $mRotFine > 0 ? 'rp' : 'zero' ?>">
                            <?php if (!$hasRotInMonth): ?>
                                -
                            <?php elseif ($mRotFine > 0): ?>
                                <?= ($mRotFine >= 1000) ? ((int)($mRotFine / 1000) . 'k') : $mRotFine ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    <?php endfor; ?>
                    <td class="text-center"><?= $totTugas > 0 ? $totTugas : '-' ?></td>
                    <td class="text-center"><?= $totHadir > 0 ? $totHadir : '-' ?></td>
                    <td class="text-right fw-bold <?= $totFine > 0 ? 'rp' : 'zero' ?>">
                        <?= $totFine > 0 ? ('Rp ' . number_format($totFine, 0, ',', '.')) : '-' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Denda Rotasi Bulanan:</th>
                <?php for ($m = 1; $m <= 12; $m++): 
                    $val = $monthRotFineTotals[$m];
                ?>
                    <th class="text-center"><?= $val > 0 ? ((int)($val / 1000) . 'k') : '-' ?></th>
                <?php endfor; ?>
                <th class="text-center"><?= $grandTotalRotTugas ?></th>
                <th class="text-center"><?= $grandTotalRotHadir ?></th>
                <th class="text-right">Rp <?= number_format($grandTotalRotFine, 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="page-break"></div>

    <!-- ============================================================= -->
    <!-- BAGIAN 5: DATA GLOBAL KEHADIRAN & ROTASI - WARNA HITAM        -->
    <!-- ============================================================= -->
    <div class="chapter-banner banner-global">
        <h2>Bagian V: Rekapitulasi Global Denda & Keuangan (Total Keseluruhan)</h2>
        <p>Integrasi total denda kehadiran kegiatan, total denda rotasi, status pembayaran, serta ringkasan kas tahun <?= $year ?></p>
    </div>

    <div class="sub-header sub-global">
        Tabel 1: Grand Total Denda Akumulasi per Anggota (Kegiatan + Giliran Rotasi)
    </div>

    <table class="table table-global">
        <thead>
            <tr>
                <th rowspan="2" class="text-center" style="width: 3.5%;">No</th>
                <th rowspan="2" class="text-center" style="width: 4.5%;">Absen</th>
                <th rowspan="2" class="text-left" style="width: 21%;">Nama Anggota</th>
                <th rowspan="2" class="text-center" style="width: 9%;">Jabatan</th>
                <th colspan="2" class="text-center th-blue" style="width: 17%;">Kehadiran Kegiatan (Biru)</th>
                <th colspan="2" class="text-center th-red" style="width: 17%;">Giliran Rotasi (Merah)</th>
                <th colspan="3" class="text-center" style="width: 28%;">Total Global Akhir (Hitam)</th>
            </tr>
            <tr>
                <th class="text-center th-blue" style="width: 6%;">Hadir</th>
                <th class="text-right th-blue" style="width: 11%;">Denda Kegiatan</th>
                <th class="text-center th-red" style="width: 6%;">Tugas</th>
                <th class="text-right th-red" style="width: 11%;">Denda Rotasi</th>
                <th class="text-right" style="width: 11%;">Grand Total Denda</th>
                <th class="text-right" style="width: 11%;">Sisa Tagihan</th>
                <th class="text-center" style="width: 6%;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $sumGlobalActFine = 0;
                $sumGlobalRotFine = 0;
                $sumGrandTotalFine = 0;
                $sumGlobalSisa = 0;

                foreach ($members as $i => $mem): 
                    $mid = (int)$mem['id'];
                    $actHadir = (int)($annualActHadir[$mid] ?? 0);
                    $actFine = (int)($annualActivityFine[$mid] ?? 0);
                    $rotTugas = (int)($annualRotTugas[$mid] ?? 0);
                    $rotFine = (int)($annualRotationFine[$mid] ?? 0);
                    $grandTotal = $actFine + $rotFine;
                    $sisa = (int)($sisaMap[$mid] ?? $grandTotal);

                    $sumGlobalActFine += $actFine;
                    $sumGlobalRotFine += $rotFine;
                    $sumGrandTotalFine += $grandTotal;
                    $sumGlobalSisa += $sisa;

                    $isLunas = ($sisa <= 0);
            ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td class="text-center"><?= esc($mem['nomor_absen'] ?? '-') ?></td>
                    <td class="text-left fw-bold"><?= htmlspecialchars($mem['nama_lengkap']) ?></td>
                    <td class="text-center"><?= esc($mem['jabatan'] ?? 'Anggota') ?></td>
                    
                    <!-- Kegiatan (Biru) -->
                    <td class="text-center"><?= $actHadir ?></td>
                    <td class="text-right <?= $actFine > 0 ? 'rp' : 'zero' ?>">
                        <?= $actFine > 0 ? ('Rp ' . number_format($actFine, 0, ',', '.')) : '-' ?>
                    </td>

                    <!-- Rotasi (Merah) -->
                    <td class="text-center"><?= $rotTugas > 0 ? $rotTugas : '-' ?></td>
                    <td class="text-right <?= $rotFine > 0 ? 'rp' : 'zero' ?>">
                        <?= $rotFine > 0 ? ('Rp ' . number_format($rotFine, 0, ',', '.')) : '-' ?>
                    </td>

                    <!-- Global (Hitam) -->
                    <td class="text-right fw-bold" style="background: #f1f5f9;">
                        <?= $grandTotal > 0 ? ('Rp ' . number_format($grandTotal, 0, ',', '.')) : '<span class="check">Rp 0</span>' ?>
                    </td>
                    <td class="text-right fw-bold <?= $sisa > 0 ? 'rp' : 'check' ?>">
                        <?= $sisa > 0 ? ('Rp ' . number_format($sisa, 0, ',', '.')) : 'Rp 0' ?>
                    </td>
                    <td class="text-center">
                        <?php if ($isLunas): ?>
                            <span class="badge-status badge-lunas">Lunas</span>
                        <?php else: ?>
                            <span class="badge-status badge-belum">Belum</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">TOTAL KESELURUHAN ANGGOTA:</th>
                <th class="text-center"><?= array_sum($annualActHadir) ?></th>
                <th class="text-right" style="color: #1e40af;">Rp <?= number_format($sumGlobalActFine, 0, ',', '.') ?></th>
                <th class="text-center"><?= array_sum($annualRotTugas) ?></th>
                <th class="text-right" style="color: #b91c1c;">Rp <?= number_format($sumGlobalRotFine, 0, ',', '.') ?></th>
                <th class="text-right" style="color: #0f172a; font-size: 10px;">Rp <?= number_format($sumGrandTotalFine, 0, ',', '.') ?></th>
                <th class="text-right" style="color: #dc2626; font-size: 10px;">Rp <?= number_format($sumGlobalSisa, 0, ',', '.') ?></th>
                <th class="text-center">-</th>
            </tr>
        </tfoot>
    </table>

    <div class="sub-header sub-global" style="margin-top: 15px;">
        Tabel 2: Rekapitulasi Arus Kas Bulanan • Tahun <?= $year ?>
    </div>

    <table class="table table-global" style="margin-bottom: 20px;">
        <thead>
            <tr>
                <th>Bulan</th>
                <th class="text-right">Total Pemasukan (Rp)</th>
                <th class="text-right">Total Pengeluaran (Rp)</th>
                <th class="text-right">Surplus / Defisit (Rp)</th>
                <th class="text-right">Jumlah Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($mi = 1; $mi <= 12; $mi++): 
                $inc = (int)($financeMonthly[$mi]['income'] ?? 0);
                $exp = (int)($financeMonthly[$mi]['expense'] ?? 0);
                $cnt = (int)($financeMonthly[$mi]['count'] ?? 0);
                $net = $inc - $exp;
            ?>
                <tr>
                    <td class="fw-bold"><?= $monthNames[$mi] ?></td>
                    <td class="text-right"><?= number_format($inc, 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($exp, 0, ',', '.') ?></td>
                    <td class="text-right fw-bold <?= $net >= 0 ? 'text-success' : 'rp' ?>">
                        <?= number_format($net, 0, ',', '.') ?>
                    </td>
                    <td class="text-right"><?= $cnt ?> transaksi</td>
                </tr>
            <?php endfor; ?>
        </tbody>
        <tfoot>
            <tr>
                <th>TOTAL KAS TAHUNAN:</th>
                <th class="text-right">Rp <?= number_format((int)($financeGlobal['income'] ?? 0), 0, ',', '.') ?></th>
                <th class="text-right">Rp <?= number_format((int)($financeGlobal['expense'] ?? 0), 0, ',', '.') ?></th>
                <th class="text-right">Rp <?= number_format((int)(($financeGlobal['income'] ?? 0) - ($financeGlobal['expense'] ?? 0)), 0, ',', '.') ?></th>
                <th class="text-right"><?= (int)($financeGlobal['count'] ?? 0) ?> transaksi</th>
            </tr>
        </tfoot>
    </table>

    <?php if (!empty($transactions)): ?>
        <div class="sub-header sub-global">
            Tabel 3: Buku Transaksi Keuangan Lengkap • Tahun <?= $year ?>
        </div>

        <table class="table table-global">
            <thead>
                <tr>
                    <th style="width: 10%;">Tanggal</th>
                    <th style="width: 12%;">Kode</th>
                    <th style="width: 28%;">Deskripsi</th>
                    <th style="width: 12%;">Jenis</th>
                    <th style="width: 12%;">Dana Kas</th>
                    <th class="text-right" style="width: 13%;">Masuk (Rp)</th>
                    <th class="text-right" style="width: 13%;">Keluar (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $trx): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)($trx['tanggal_transaksi'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string)($trx['kode_transaksi'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string)($trx['deskripsi'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string)($trx['jenis_transaksi'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string)($trx['dana_kas'] ?? '')) ?></td>
                        <td class="text-right"><?= number_format((int)($trx['jumlah_pemasukan'] ?? 0), 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format((int)($trx['jumlah_pengeluaran'] ?? 0), 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>
