<?php

declare(strict_types=1);

namespace App\Services\Report;

use App\Models\Finance\TransaksiKeuanganModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Models\Master\KegiatanModel;
use Config\Database;

class LaporanService
{
    protected TransaksiKeuanganModel $keuanganModel;
    protected KehadiranRotasiModel $kehadiranRotasiModel;
    protected KehadiranKegiatanModel $kehadiranKegiatanModel;
    protected KegiatanModel $kegiatanModel;

    public function __construct()
    {
        $this->keuanganModel = new TransaksiKeuanganModel();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
        $this->kehadiranKegiatanModel = new KehadiranKegiatanModel();
        $this->kegiatanModel = new KegiatanModel();
    }

    /**
     * Ringkasan keuangan: total pemasukan, pengeluaran, saldo, denda belum bayar
     */
    public function ringkasanKeuangan(): array
    {
        $db = Database::connect();

        $incRow = $db->table('transaksi_keuangan')->selectSum('jumlah_pemasukan', 'total')->get()->getRowArray();
        $inc = (float) ($incRow['total'] ?? 0);

        $expRow = $db->table('transaksi_keuangan')->selectSum('jumlah_pengeluaran', 'total')->get()->getRowArray();
        $exp = (float) ($expRow['total'] ?? 0);

        $dendaRotasiRow = $db->table('kehadiran_rotasi')
            ->selectSum('sisa', 'total')
            ->where('sisa >', 0)
            ->get()->getRowArray();
        $dendaRotasi = (int) ($dendaRotasiRow['total'] ?? 0);

        $dendaKegiatanRow = $db->table('kehadiran_kegiatan')
            ->selectSum('sisa', 'total')
            ->where('sisa >', 0)
            ->get()->getRowArray();
        $dendaKegiatan = (int) ($dendaKegiatanRow['total'] ?? 0);

        return [
            'totalIncome' => round($inc),
            'totalExpense' => round($exp),
            'balance' => round($inc - $exp),
            'outstandingFines' => $dendaRotasi + $dendaKegiatan,
        ];
    }

    /**
     * Data grafik keuangan 6 bulan terakhir
     */
    public function grafikKeuangan(int $bulan = 6): array
    {
        $labels = [];
        $income = [];
        $expense = [];
        $fines = [];
        $attendanceRate = [];

        $db = \Config\Database::connect();

        for ($i = $bulan - 1; $i >= 0; $i--) {
            $ts = strtotime("first day of -$i month");
            $ym = date('Y-m', $ts);
            $labels[] = date('M Y', $ts);

            $start = $ym . '-01';
            $end = date('Y-m-t', $ts);

            $inc = (float) ($this->keuanganModel->selectSum('jumlah_pemasukan')
                ->where('tanggal_transaksi >=', $start)
                ->where('tanggal_transaksi <=', $end)
                ->first()['jumlah_pemasukan'] ?? 0);

            $exp = (float) ($this->keuanganModel->selectSum('jumlah_pengeluaran')
                ->where('tanggal_transaksi >=', $start)
                ->where('tanggal_transaksi <=', $end)
                ->first()['jumlah_pengeluaran'] ?? 0);

            // Denda terkumpul (kegiatan + rotasi yang sudah dibayar)
            // Gunakan updated_at karena tanggal_bayar belum ada di schema
            $dendaKegiatan = (float) ($db->table('kehadiran_kegiatan')
                ->selectSum('jumlah_dibayar')
                ->where('updated_at >=', $start . ' 00:00:00')
                ->where('updated_at <=', $end . ' 23:59:59')
                ->where('status_pembayaran', 'lunas')
                ->get()
                ->getRow()
                ->jumlah_dibayar ?? 0);

            $dendaRotasi = (float) ($db->table('kehadiran_rotasi')
                ->selectSum('jumlah_dibayar')
                ->where('updated_at >=', $start . ' 00:00:00')
                ->where('updated_at <=', $end . ' 23:59:59')
                ->where('status_pembayaran', 'lunas')
                ->get()
                ->getRow()
                ->jumlah_dibayar ?? 0);

            $totalDenda = $dendaKegiatan + $dendaRotasi;

            // Rasio Kehadiran (kegiatan)
            $totalKegiatan = (int) ($db->table('kehadiran_kegiatan')
                ->where('created_at >=', $start . ' 00:00:00')
                ->where('created_at <=', $end . ' 23:59:59')
                ->countAllResults() ?? 0);

            $hadirKegiatan = (int) ($db->table('kehadiran_kegiatan')
                ->where('created_at >=', $start . ' 00:00:00')
                ->where('created_at <=', $end . ' 23:59:59')
                ->where('status_kehadiran', 'Hadir')
                ->countAllResults() ?? 0);

            $rate = $totalKegiatan > 0 ? round(($hadirKegiatan / $totalKegiatan) * 100, 1) : 0;

            $income[] = round($inc);
            $expense[] = round($exp);
            $fines[] = round($totalDenda);
            $attendanceRate[] = $rate;
        }

        return compact('labels', 'income', 'expense', 'fines', 'attendanceRate');
    }

    /**
     * Ringkasan denda keseluruhan per anggota
     */
    public function ringkasanDendaPerAnggota(): array
    {
        $db = \Config\Database::connect();

        $kegiatan = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(sisa) as total')
            ->where('sisa >', 0)
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $kegiatanMap = [];
        foreach ($kegiatan as $r) {
            $kegiatanMap[(int) $r['anggota_id']] = (int) ($r['total'] ?? 0);
        }

        $rotasi = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id, SUM(kehadiran_rotasi.sisa) as total')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('kehadiran_rotasi.sisa >', 0)
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();

        $rotasiMap = [];
        foreach ($rotasi as $r) {
            $rotasiMap[(int) $r['anggota_id']] = (int) ($r['total'] ?? 0);
        }

        return [
            'kegiatan' => $kegiatanMap,
            'rotasi' => $rotasiMap,
        ];
    }

    /**
     * Ambil rincian denda belum bayar per anggota dengan query efisien (2 query, bukan N+1)
     */
    public function rincianDendaBelumBayarPerAnggota(): array
    {
        $db = \Config\Database::connect();

        // Denda rotasi belum lunas (termasuk sebagian)
        $rotasiRows = $db->table('kehadiran_rotasi')
            ->select('kehadiran_rotasi.id, kehadiran_rotasi.sisa, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.jenis_rotasi_kode, rotasi.anggota_id')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('kehadiran_rotasi.sisa >', 0)
            ->get()->getResultArray();

        // Denda kegiatan belum lunas (termasuk sebagian)
        $kegiatanRows = $db->table('kehadiran_kegiatan')
            ->select('kehadiran_kegiatan.id, kehadiran_kegiatan.sisa, kegiatan.nama_kegiatan, kegiatan.tanggal_kegiatan, kehadiran_kegiatan.anggota_id')
            ->join('kegiatan', 'kegiatan.id = kehadiran_kegiatan.kegiatan_id')
            ->where('kehadiran_kegiatan.sisa >', 0)
            ->get()->getResultArray();

        $dendaMap = [];
        $totalDenda = 0;

        foreach ($rotasiRows as $r) {
            $mId = (int) $r['anggota_id'];
            $amt = (int) $r['sisa'];
            if (!isset($dendaMap[$mId])) {
                $dendaMap[$mId] = ['total_denda' => 0, 'rincian' => []];
            }
            $dendaMap[$mId]['total_denda'] += $amt;
            $dendaMap[$mId]['rincian'][] = [
                'id' => $r['id'],
                'source' => 'rotasi',
                'date' => $r['tanggal_rotasi'],
                'desc' => 'Denda ' . ucfirst($r['jenis_rotasi_kode']),
                'amount' => $amt,
            ];
            $totalDenda += $amt;
        }

        foreach ($kegiatanRows as $k) {
            $mId = (int) $k['anggota_id'];
            $amt = (int) $k['sisa'];
            if (!isset($dendaMap[$mId])) {
                $dendaMap[$mId] = ['total_denda' => 0, 'rincian' => []];
            }
            $dendaMap[$mId]['total_denda'] += $amt;
            $dendaMap[$mId]['rincian'][] = [
                'id' => $k['id'],
                'source' => 'kegiatan',
                'date' => $k['tanggal_kegiatan'],
                'desc' => 'Absen ' . $k['nama_kegiatan'],
                'amount' => $amt,
            ];
            $totalDenda += $amt;
        }

        // Sort rincian by date desc untuk tiap anggota
        foreach ($dendaMap as $mId => &$item) {
            usort($item['rincian'], static fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
        }
        unset($item);

        return [
            'dendaMap' => $dendaMap,
            'totalDenda' => $totalDenda,
        ];
    }

    /**
     * Hitung tingkat kehadiran bulan ini (persentase)
     */
    public function tingkatKehadiranBulanIni(int $totalAnggota): float
    {
        if ($totalAnggota <= 0) {
            return 0.0;
        }

        $startOfMonth = date('Y-m-01');
        $endOfMonth = date('Y-m-t');

        $activitiesCount = (int) $this->kegiatanModel
            ->where('tanggal_kegiatan >=', $startOfMonth)
            ->where('tanggal_kegiatan <=', $endOfMonth)
            ->countAllResults();

        if ($activitiesCount <= 0) {
            return 0.0;
        }

        $activityIds = $this->kegiatanModel
            ->select('id')
            ->where('tanggal_kegiatan >=', $startOfMonth)
            ->where('tanggal_kegiatan <=', $endOfMonth)
            ->findAll();

        $ids = array_column($activityIds, 'id');
        if (empty($ids)) {
            return 0.0;
        }

        $presentCount = (int) $this->kehadiranKegiatanModel
            ->whereIn('kegiatan_id', $ids)
            ->where('status_kehadiran', 'Hadir')
            ->countAllResults();

        $totalSlots = $activitiesCount * $totalAnggota;
        return ($totalSlots > 0) ? ($presentCount / $totalSlots) * 100 : 0.0;
    }
}