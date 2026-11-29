<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan & Rekapitulasi Organisasi</title>
    <style>
        @page {
            margin: 15mm 12mm 15mm 12mm;
            size: A4 landscape;
        }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #1e293b;
            line-height: 1.35;
        }
        
        /* Kop Surat Resmi */
        .kop-wrapper {
            text-align: center;
            border-bottom: 2.5px solid #1e3a8a;
            padding-bottom: 8px;
            margin-bottom: 12px;
            position: relative;
        }
        .kop-title-sub {
            font-size: 11px;
            font-weight: bold;
            color: #475569;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 0;
        }
        .kop-title-main {
            font-size: 16px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 2px 0;
        }
        .kop-address {
            font-size: 9px;
            color: #64748b;
            margin: 0;
        }
        .kop-doc-title {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            display: inline-block;
            padding: 3px 14px;
            font-size: 10px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 6px;
            border-radius: 4px;
        }

        /* Executive Summary Grid via Table */
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
            margin-bottom: 14px;
        }
        .summary-card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 10px;
            background: #ffffff;
            vertical-align: top;
            width: 25%;
        }
        .summary-card-primary { border-top: 3px solid #2563eb; background: #f8fafc; }
        .summary-card-danger  { border-top: 3px solid #dc2626; background: #fffaf0; }
        .summary-card-warning { border-top: 3px solid #d97706; background: #fefce8; }
        .summary-card-success { border-top: 3px solid #16a34a; background: #f0fdf4; }
        
        .card-label {
            font-size: 8px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .card-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 3px;
        }
        .card-desc {
            font-size: 7.5px;
            color: #64748b;
            line-height: 1.25;
        }

        /* Section Headings */
        .section-header {
            background: #1e3a8a;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            padding: 5px 8px;
            margin-top: 14px;
            margin-bottom: 6px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Tables */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            page-break-inside: auto;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        table.data-table th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-size: 8.5px;
            font-weight: bold;
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        table.data-table td {
            font-size: 8.5px;
            padding: 4.5px 6px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        
        /* Total row */
        .total-row td {
            background-color: #e2e8f0 !important;
            font-weight: bold;
            border-top: 2px solid #94a3b8 !important;
            border-bottom: 2px solid #94a3b8 !important;
            font-size: 9px;
        }

        /* Utilities */
        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .text-left   { text-align: left; }
        .fw-bold     { font-weight: bold; }
        .text-success { color: #16a34a; font-weight: bold; }
        .text-danger  { color: #dc2626; font-weight: bold; }
        .text-primary { color: #2563eb; font-weight: bold; }
        .text-muted   { color: #64748b; }
        .badge {
            display: inline-block;
            padding: 1.5px 4px;
            font-size: 7.5px;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger  { background: #fee2e2; color: #b91c1c; }
        .badge-warning { background: #fef3c7; color: #b45309; }

        /* Signature block */
        .signature-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            font-size: 9px;
            vertical-align: top;
        }
        .signature-space {
            height: 48px;
        }

        .footer {
            margin-top: 15px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 5px;
            font-size: 8px;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- KOP RESMI ORGANISASI -->
    <div class="kop-wrapper">
        <p class="kop-title-sub">Organisasi Pemuda & Pemudi</p>
        <h1 class="kop-title-main">Sekaa Truna Yowana Karya</h1>
        <p class="kop-address">Banjar Dinas Mangguh, Desa Mangguh, Kec. Kintamani, Kab. Bangli - Bali</p>
        <div class="kop-doc-title">Laporan Keuangan Komprehensif: Pembukuan Kas, Denda & Pinjaman Anggota</div>
        <p style="margin: 4px 0 0 0; font-size: 8px; color: #64748b;">
            Dicetak pada: <strong><?= date('d F Y, H:i') ?> WITA</strong> &bull; Status Kas: <span class="badge badge-success">Aktif & Sinkron</span>
        </p>
    </div>

    <!-- RINGKASAN EKSEKUTIF FINANSIAL -->
    <?php
        $sum = $summary ?? [];
        $totalIn = (float)($sum['total_pemasukan'] ?? 0);
        $totalOut = (float)($sum['total_pengeluaran'] ?? 0);
        $saldoKas = (float)($sum['saldo_kas'] ?? 0);
        
        $dendaTotal = (float)($sum['total_denda_akumulasi'] ?? 0);
        $dendaDisetor = (float)($sum['total_denda_disetor'] ?? 0);
        $dendaDipotong = (float)($sum['total_denda_dibayar'] ?? 0);
        $dendaKredit = (float)($sum['total_saldo_kredit'] ?? 0);
        $dendaSisa = (float)($sum['total_denda_sisa'] ?? 0);

        $pinjamTotal = (float)($sum['total_pinjaman'] ?? 0);
        $pinjamBayar = (float)($sum['total_pinjaman_bayar'] ?? 0);
        $pinjamSisa = (float)($sum['total_pinjaman_sisa'] ?? 0);

        $totalAset = $saldoKas + $dendaSisa + $pinjamSisa;
    ?>
    <table class="summary-table">
        <tr>
            <td class="summary-card summary-card-primary">
                <div class="card-label">Kas & Likuiditas Tunai</div>
                <div class="card-value text-primary">Rp <?= number_format($saldoKas, 0, ',', '.') ?></div>
                <div class="card-desc">
                    Total Masuk: Rp <?= number_format($totalIn, 0, ',', '.') ?><br>
                    Total Keluar: Rp <?= number_format($totalOut, 0, ',', '.') ?>
                </div>
            </td>
            <td class="summary-card summary-card-danger">
                <div class="card-label">Rekapitulasi Denda Anggota</div>
                <div class="card-value text-danger">Rp <?= number_format($dendaSisa, 0, ',', '.') ?></div>
                <div class="card-desc">
                    Total Denda: Rp <?= number_format($dendaTotal, 0, ',', '.') ?><br>
                    Disetor: Rp <?= number_format($dendaDisetor, 0, ',', '.') ?> &bull; Dipotong: Rp <?= number_format($dendaDipotong, 0, ',', '.') ?><br>
                    Kelebihan (Saldo Kredit): Rp <?= number_format($dendaKredit, 0, ',', '.') ?>
                </div>
            </td>
            <td class="summary-card summary-card-warning">
                <div class="card-label">Piutang Pinjaman Anggota</div>
                <div class="card-value" style="color: #b45309;">Rp <?= number_format($pinjamSisa, 0, ',', '.') ?></div>
                <div class="card-desc">
                    Plafon Pinjaman: Rp <?= number_format($pinjamTotal, 0, ',', '.') ?><br>
                    Sudah Dicicil: Rp <?= number_format($pinjamBayar, 0, ',', '.') ?>
                </div>
            </td>
            <td class="summary-card summary-card-success">
                <div class="card-label">Estimasi Total Kekayaan Kas</div>
                <div class="card-value text-success">Rp <?= number_format($totalAset, 0, ',', '.') ?></div>
                <div class="card-desc">
                    Saldo Kas Tunai + Piutang Denda + Piutang Pinjaman yang Masih Berjalan
                </div>
            </td>
        </tr>
    </table>

    <!-- BAGIAN 1: BUKU KAS UMUM (SEMUA MUTASI UANG MASUK & KELUAR) -->
    <div class="section-header">Bagian I &bull; Buku Kas Umum (Mutasi Lengkap Uang Masuk & Keluar)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">No</th>
                <th style="width: 110px;">Kode Transaksi</th>
                <th class="text-center" style="width: 65px;">Tanggal</th>
                <th>Keterangan Transaksi</th>
                <th class="text-right" style="width: 85px;">Uang Masuk (In)</th>
                <th class="text-right" style="width: 85px;">Uang Keluar (Out)</th>
                <th class="text-right" style="width: 90px;">Saldo Kas</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $tInTotal = 0;
            $tOutTotal = 0;
            if (!empty($transaksiList)):
                foreach ($transaksiList as $idx => $t):
                    $in = (float)($t['jumlah_pemasukan'] ?? 0);
                    $out = (float)($t['jumlah_pengeluaran'] ?? 0);
                    $saldo = (float)($t['sisa_saldo'] ?? 0);
                    $tInTotal += $in;
                    $tOutTotal += $out;
            ?>
            <tr>
                <td class="text-center"><?= $idx + 1 ?></td>
                <td class="fw-bold" style="font-size: 8px;"><?= esc($t['kode_transaksi']) ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($t['tanggal_transaksi'])) ?></td>
                <td>
                    <?= esc($t['deskripsi']) ?>
                    <?php if(!empty($t['nama_anggota'])): ?>
                        <span class="text-muted">(<?= esc($t['nama_anggota']) ?> No. <?= esc($t['nomor_absen'] ?? '-') ?>)</span>
                    <?php endif; ?>
                </td>
                <td class="text-right <?= $in > 0 ? 'text-success' : '' ?>">
                    <?= $in > 0 ? 'Rp ' . number_format($in, 0, ',', '.') : '-' ?>
                </td>
                <td class="text-right <?= $out > 0 ? 'text-danger' : '' ?>">
                    <?= $out > 0 ? 'Rp ' . number_format($out, 0, ',', '.') : '-' ?>
                </td>
                <td class="text-right fw-bold">Rp <?= number_format($saldo, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL MUTASI KAS UMUM</td>
                <td class="text-right text-success">Rp <?= number_format($tInTotal, 0, ',', '.') ?></td>
                <td class="text-right text-danger">Rp <?= number_format($tOutTotal, 0, ',', '.') ?></td>
                <td class="text-right text-primary">Rp <?= number_format($saldoKas, 0, ',', '.') ?></td>
            </tr>
            <?php else: ?>
            <tr>
                <td colspan="7" class="text-center text-muted">Belum ada catatan mutasi kas.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="page-break-after: always;"></div>

    <!-- BAGIAN 2: REKAPITULASI DENDA, PEMOTONGAN & PEMBAYARAN PER ANGGOTA -->
    <div class="section-header">Bagian II &bull; Rekapitulasi Denda, Pemotongan & Pembayaran Anggota Aktif</div>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 20px;">No</th>
                <th class="text-center" style="width: 35px;">No Abs</th>
                <th>Nama Anggota</th>
                <th class="text-right" style="width: 62px;">Kegiatan</th>
                <th class="text-right" style="width: 62px;">Rotasi</th>
                <th class="text-right" style="width: 68px;">Total Denda</th>
                <th class="text-right" style="width: 68px;">Jml Disetor</th>
                <th class="text-right" style="width: 72px;">Pemotongan</th>
                <th class="text-right" style="width: 65px;">Kredit / Lebih</th>
                <th class="text-right" style="width: 68px;">Sisa Denda</th>
                <th class="text-center" style="width: 48px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grandKegiatan = 0;
            $grandRotasi = 0;
            $grandTotalDenda = 0;
            $grandDisetor = 0;
            $grandDipotong = 0;
            $grandKredit = 0;
            $grandSisaDenda = 0;

            if (!empty($anggotaList)):
                foreach ($anggotaList as $i => $a):
                    $keg = (int)($a['denda_kegiatan_total'] ?? 0);
                    $rot = (int)($a['denda_rotasi_total'] ?? 0);
                    $tot = (int)($a['total_denda'] ?? 0);
                    $setor = (int)($a['jumlah_bayar_disetor'] ?? 0);
                    $potong = (int)($a['pemotongan_denda'] ?? ($a['total_denda_sudah_bayar'] ?? 0));
                    $kred = (int)($a['saldo_kredit'] ?? 0);
                    $sis = (int)($a['total_denda_belum_bayar'] ?? 0);

                    $grandKegiatan += $keg;
                    $grandRotasi += $rot;
                    $grandTotalDenda += $tot;
                    $grandDisetor += $setor;
                    $grandDipotong += $potong;
                    $grandKredit += $kred;
                    $grandSisaDenda += $sis;

                    $status = 'Lunas';
                    $badgeClass = 'badge-success';
                    if ($tot == 0) {
                        $status = 'Bebas';
                        $badgeClass = 'badge-success';
                    } elseif ($sis > 0 && $potong > 0) {
                        $status = 'Sebagian';
                        $badgeClass = 'badge-warning';
                    } elseif ($sis > 0 && $potong == 0) {
                        $status = 'Belum';
                        $badgeClass = 'badge-danger';
                    }
            ?>
            <tr>
                <td class="text-center"><?= $i + 1 ?></td>
                <td class="text-center fw-bold"><?= esc($a['nomor_absen'] ?? '-') ?></td>
                <td><?= esc($a['nama_lengkap']) ?></td>
                <td class="text-right">Rp <?= number_format($keg, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($rot, 0, ',', '.') ?></td>
                <td class="text-right fw-bold">Rp <?= number_format($tot, 0, ',', '.') ?></td>
                <td class="text-right <?= $setor > 0 ? 'text-primary' : 'text-muted' ?>">
                    <?= $setor > 0 ? 'Rp ' . number_format($setor, 0, ',', '.') : '-' ?>
                </td>
                <td class="text-right <?= $potong > 0 ? 'text-success fw-bold' : 'text-muted' ?>">
                    <?= $potong > 0 ? 'Rp ' . number_format($potong, 0, ',', '.') : '-' ?>
                </td>
                <td class="text-right <?= $kred > 0 ? 'fw-bold' : 'text-muted' ?>" style="<?= $kred > 0 ? 'color: #0284c7;' : '' ?>">
                    <?= $kred > 0 ? 'Rp ' . number_format($kred, 0, ',', '.') : '-' ?>
                </td>
                <td class="text-right <?= $sis > 0 ? 'text-danger fw-bold' : 'text-success' ?>">
                    Rp <?= number_format($sis, 0, ',', '.') ?>
                </td>
                <td class="text-center">
                    <span class="badge <?= $badgeClass ?>"><?= $status ?></span>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL ANGGOTA AKTIF</td>
                <td class="text-right">Rp <?= number_format($grandKegiatan, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($grandRotasi, 0, ',', '.') ?></td>
                <td class="text-right text-primary">Rp <?= number_format($grandTotalDenda, 0, ',', '.') ?></td>
                <td class="text-right text-primary">Rp <?= number_format($grandDisetor, 0, ',', '.') ?></td>
                <td class="text-right text-success">Rp <?= number_format($grandDipotong, 0, ',', '.') ?></td>
                <td class="text-right" style="color: #0284c7;">Rp <?= number_format($grandKredit, 0, ',', '.') ?></td>
                <td class="text-right text-danger">Rp <?= number_format($grandSisaDenda, 0, ',', '.') ?></td>
                <td class="text-center">-</td>
            </tr>
            <?php else: ?>
            <tr>
                <td colspan="11" class="text-center text-muted">Tidak ada data anggota aktif.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- BAGIAN 3: ANGGOTA ARSIP (JIKA ADA SISA DENDA) -->
    <?php if (!empty($anggotaArsipList)): ?>
    <div class="section-header" style="background: #475569;">Bagian III &bull; Rekapitulasi Denda Anggota Non-Aktif / Arsip</div>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 20px;">No</th>
                <th class="text-center" style="width: 35px;">No Abs</th>
                <th>Nama Anggota</th>
                <th class="text-right" style="width: 62px;">Kegiatan</th>
                <th class="text-right" style="width: 62px;">Rotasi</th>
                <th class="text-right" style="width: 68px;">Total Denda</th>
                <th class="text-right" style="width: 68px;">Jml Disetor</th>
                <th class="text-right" style="width: 72px;">Pemotongan</th>
                <th class="text-right" style="width: 65px;">Kredit / Lebih</th>
                <th class="text-right" style="width: 68px;">Sisa Denda</th>
                <th class="text-center" style="width: 48px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $arsipKeg = 0; $arsipRot = 0; $arsipTot = 0; $arsipSetor = 0; $arsipPotong = 0; $arsipKred = 0; $arsipSis = 0;
            foreach ($anggotaArsipList as $idx => $a):
                $keg = (int)($a['denda_kegiatan_total'] ?? 0);
                $rot = (int)($a['denda_rotasi_total'] ?? 0);
                $tot = (int)($a['total_denda'] ?? 0);
                $setor = (int)($a['jumlah_bayar_disetor'] ?? 0);
                $potong = (int)($a['pemotongan_denda'] ?? ($a['total_denda_sudah_bayar'] ?? 0));
                $kred = (int)($a['saldo_kredit'] ?? 0);
                $sis = (int)($a['total_denda_belum_bayar'] ?? 0);

                $arsipKeg += $keg; $arsipRot += $rot; $arsipTot += $tot; $arsipSetor += $setor; $arsipPotong += $potong; $arsipKred += $kred; $arsipSis += $sis;

                $status = 'Lunas';
                $badgeClass = 'badge-success';
                if ($tot == 0) {
                    $status = 'Bebas';
                    $badgeClass = 'badge-success';
                } elseif ($sis > 0 && $potong > 0) {
                    $status = 'Sebagian';
                    $badgeClass = 'badge-warning';
                } elseif ($sis > 0 && $potong == 0) {
                    $status = 'Belum';
                    $badgeClass = 'badge-danger';
                }
            ?>
            <tr>
                <td class="text-center"><?= $idx + 1 ?></td>
                <td class="text-center text-muted"><?= esc($a['nomor_absen'] ?? '-') ?></td>
                <td><?= esc($a['nama_lengkap']) ?></td>
                <td class="text-right">Rp <?= number_format($keg, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($rot, 0, ',', '.') ?></td>
                <td class="text-right fw-bold">Rp <?= number_format($tot, 0, ',', '.') ?></td>
                <td class="text-right <?= $setor > 0 ? 'text-primary' : 'text-muted' ?>">
                    <?= $setor > 0 ? 'Rp ' . number_format($setor, 0, ',', '.') : '-' ?>
                </td>
                <td class="text-right <?= $potong > 0 ? 'text-success fw-bold' : 'text-muted' ?>">
                    <?= $potong > 0 ? 'Rp ' . number_format($potong, 0, ',', '.') : '-' ?>
                </td>
                <td class="text-right <?= $kred > 0 ? 'fw-bold' : 'text-muted' ?>" style="<?= $kred > 0 ? 'color: #0284c7;' : '' ?>">
                    <?= $kred > 0 ? 'Rp ' . number_format($kred, 0, ',', '.') : '-' ?>
                </td>
                <td class="text-right <?= $sis > 0 ? 'text-danger fw-bold' : 'text-success' ?>">
                    Rp <?= number_format($sis, 0, ',', '.') ?>
                </td>
                <td class="text-center"><span class="badge <?= $badgeClass ?>"><?= $status ?></span></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL ANGGOTA ARSIP</td>
                <td class="text-right">Rp <?= number_format($arsipKeg, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($arsipRot, 0, ',', '.') ?></td>
                <td class="text-right text-primary">Rp <?= number_format($arsipTot, 0, ',', '.') ?></td>
                <td class="text-right text-primary">Rp <?= number_format($arsipSetor, 0, ',', '.') ?></td>
                <td class="text-right text-success">Rp <?= number_format($arsipPotong, 0, ',', '.') ?></td>
                <td class="text-right" style="color: #0284c7;">Rp <?= number_format($arsipKred, 0, ',', '.') ?></td>
                <td class="text-right text-danger">Rp <?= number_format($arsipSis, 0, ',', '.') ?></td>
                <td class="text-center">-</td>
            </tr>
        </tbody>
    </table>
    <?php endif; ?>

    <div style="page-break-after: always;"></div>

    <!-- BAGIAN 4: DAFTAR PINJAMAN ANGGOTA & SISA TAGIHAN -->
    <div class="section-header">Bagian IV &bull; Daftar Pinjaman Anggota & Sisa Tagihan (Piutang Organisasi)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">No</th>
                <th style="width: 110px;">Kode Pinjaman</th>
                <th class="text-center" style="width: 65px;">Tgl Pinjam</th>
                <th>Nama Peminjam</th>
                <th class="text-center" style="width: 50px;">No Absen</th>
                <th class="text-right" style="width: 90px;">Jumlah Pinjaman</th>
                <th class="text-right" style="width: 85px;">Sudah Dibayar</th>
                <th class="text-right" style="width: 90px;">Sisa Tagihan</th>
                <th class="text-center" style="width: 55px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $pPinjamTotal = 0;
            $pBayarTotal = 0;
            $pSisaTotal = 0;

            if (!empty($pinjamanList)):
                foreach ($pinjamanList as $idx => $l):
                    $pinjam = (float)($l['jumlah_pinjaman'] ?? 0);
                    $bayar = (float)($l['jumlah_pembayaran'] ?? 0);
                    $sisa = (float)($l['sisa_tagihan'] ?? 0);
                    $pPinjamTotal += $pinjam;
                    $pBayarTotal += $bayar;
                    $pSisaTotal += $sisa;
            ?>
            <tr>
                <td class="text-center"><?= $idx + 1 ?></td>
                <td class="fw-bold" style="font-size: 8px;"><?= esc($l['kode_pinjaman']) ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($l['tanggal_transaksi'])) ?></td>
                <td class="fw-bold"><?= esc($l['nama_lengkap'] ?? 'Tanpa Nama') ?></td>
                <td class="text-center"><?= esc($l['nomor_absen'] ?? '-') ?></td>
                <td class="text-right fw-bold">Rp <?= number_format($pinjam, 0, ',', '.') ?></td>
                <td class="text-right text-success">Rp <?= number_format($bayar, 0, ',', '.') ?></td>
                <td class="text-right <?= $sisa > 0 ? 'text-danger' : 'text-success' ?>">
                    Rp <?= number_format($sisa, 0, ',', '.') ?>
                </td>
                <td class="text-center">
                    <?php if($l['status'] === 'lunas'): ?>
                        <span class="badge badge-success">Lunas</span>
                    <?php else: ?>
                        <span class="badge badge-warning">Aktif</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PINJAMAN ANGGOTA</td>
                <td class="text-right text-primary">Rp <?= number_format($pPinjamTotal, 0, ',', '.') ?></td>
                <td class="text-right text-success">Rp <?= number_format($pBayarTotal, 0, ',', '.') ?></td>
                <td class="text-right text-danger">Rp <?= number_format($pSisaTotal, 0, ',', '.') ?></td>
                <td class="text-center">-</td>
            </tr>
            <?php else: ?>
            <tr>
                <td colspan="9" class="text-center text-muted">Belum ada riwayat pinjaman anggota.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- BAGIAN 5: RIWAYAT PENERIMAAN PEMBAYARAN DENDA -->
    <div class="section-header">Bagian V &bull; Riwayat Pembayaran Denda Diterima (Kas Masuk Denda)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">No</th>
                <th style="width: 110px;">Kode Transaksi</th>
                <th class="text-center" style="width: 65px;">Tanggal</th>
                <th>Nama Anggota</th>
                <th class="text-center" style="width: 50px;">No Absen</th>
                <th>Deskripsi / Alasan Pembayaran</th>
                <th class="text-right" style="width: 100px;">Nominal Diterima</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $fPayTotal = 0;
            if (!empty($pembayaranDendaList)):
                foreach ($pembayaranDendaList as $idx => $fp):
                    $nom = (float)($fp['jumlah_pemasukan'] ?? 0);
                    $fPayTotal += $nom;
            ?>
            <tr>
                <td class="text-center"><?= $idx + 1 ?></td>
                <td class="fw-bold" style="font-size: 8px;"><?= esc($fp['kode_transaksi']) ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($fp['tanggal_transaksi'])) ?></td>
                <td class="fw-bold"><?= esc($fp['nama_lengkap'] ?? 'Umum') ?></td>
                <td class="text-center"><?= esc($fp['nomor_absen'] ?? '-') ?></td>
                <td><?= esc($fp['deskripsi']) ?></td>
                <td class="text-right text-success fw-bold">Rp <?= number_format($nom, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="6" class="text-right">TOTAL DENDA DITERIMA DI KAS</td>
                <td class="text-right text-success">Rp <?= number_format($fPayTotal, 0, ',', '.') ?></td>
            </tr>
            <?php else: ?>
            <tr>
                <td colspan="7" class="text-center text-muted">Belum ada transaksi pembayaran denda yang tercatat.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- PENGESAHAN DOKUMEN -->
    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Kelian ST. Yowana Karya Mangguh</strong>
                <div class="signature-space"></div>
                <strong>( I Putu Deva Juliawan )</strong><br>
                <span class="text-muted">Kelian / Ketua Truna</span>
            </td>
            <td>
                Mangguh, <?= date('d F Y') ?><br>
                <strong>Pengelola Keuangan / Bendahara</strong>
                <div class="signature-space"></div>
                <strong>( I Wayan Suarjana )</strong><br>
                <span class="text-muted">Bendahara Truna</span>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini diterbitkan secara otomatis oleh Sistem Informasi Keuangan & Absen Truna ST. Yowana Karya Mangguh &bull; Cetak: <?= date('d/m/Y H:i:s') ?> WITA
    </div>

</body>
</html>
