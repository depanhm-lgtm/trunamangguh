<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Master\AnggotaModel;
use App\Models\Master\KegiatanModel;
use App\Models\Finance\TransaksiKeuanganModel;
use App\Services\Report\LaporanService;

class LandingController extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('admin/dashboard');
        }

        $db = \Config\Database::connect();
        $anggotaModel = new AnggotaModel();
        $laporanService = new LaporanService();

        // 1. Ambil Statistik Umum
        $stats = [
            'total_anggota' => (int) ($db->table('anggota')->where('status_aktif', 1)->countAllResults() ?? 0),
            'total_kegiatan' => (int) ($db->table('kegiatan')->countAllResults() ?? 0),
            'total_transaksi' => (int) ($db->table('transaksi_keuangan')->countAllResults() ?? 0),
        ];
        $stats['persen_kehadiran'] = round($laporanService->tingkatKehadiranBulanIni($stats['total_anggota']), 1);

        // 2. Ambil Semua Anggota Aktif
        $anggota = $anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        // 3. Ambil Peta Ringkasan Denda (Kegiatan & Rotasi)
        $ringkasanDenda = $laporanService->ringkasanDendaPerAnggota();
        $kegiatanDendaMap = $ringkasanDenda['kegiatan'] ?? [];
        $rotasiDendaMap = $ringkasanDenda['rotasi'] ?? [];

        // 4. Ambil Jadwal Tugas Adat Terdekat secara bulk (Efisien)
        $today = date('Y-m-d');
        $upcomingRotations = $db->table('rotasi')
            ->select('rotasi.anggota_id, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.jenis_rotasi_kode')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('jadwal_rotasi.tanggal_rotasi >=', $today)
            ->where('rotasi.status', 'Menunggu')
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'ASC')
            ->get()->getResultArray();

        $dutiesMap = [];
        foreach ($upcomingRotations as $ur) {
            $mId = (int) $ur['anggota_id'];
            if (!isset($dutiesMap[$mId])) {
                $dutiesMap[$mId] = [];
            }
            if (!isset($dutiesMap[$mId][$ur['jenis_rotasi_kode']])) {
                $dutiesMap[$mId][$ur['jenis_rotasi_kode']] = date('d M Y', strtotime($ur['tanggal_rotasi']));
            }
        }

        // 5. Gabungkan ke data list anggota (aktif & arsip)
        $mapMemberRow = static function (array $m) use ($kegiatanDendaMap, $rotasiDendaMap, $dutiesMap): array {
            $mId = (int) $m['id'];
            $kegDenda = $kegiatanDendaMap[$mId] ?? 0;
            $rotDenda = $rotasiDendaMap[$mId] ?? 0;

            return [
                'nomor_absen' => $m['nomor_absen'] ?: '-',
                'nama_lengkap' => $m['nama_lengkap'],
                'jabatan' => $m['jabatan'],
                'denda_kegiatan' => $kegDenda,
                'denda_rotasi' => $rotDenda,
                'total_denda' => $kegDenda + $rotDenda,
                'tugas' => [
                    'mekemit' => $dutiesMap[$mId]['mekemit'] ?? '-',
                    'nunas' => $dutiesMap[$mId]['nunas'] ?? '-',
                    'malang' => $dutiesMap[$mId]['malang'] ?? '-',
                    'pesuan' => $dutiesMap[$mId]['pesuan-ambu'] ?? '-',
                ],
            ];
        };

        $membersList = array_map($mapMemberRow, $anggota);

        // 6. Ambil Anggota yang Diarsipkan (status_aktif = 0, termasuk soft-deleted)
        $archivedAnggota = $db->table('anggota')
            ->where('status_aktif', 0)
            ->where('status_pending', 0)
            ->orderBy('CASE WHEN nomor_absen IS NULL THEN 999999 ELSE CAST(nomor_absen AS UNSIGNED) END', 'ASC', false)
            ->orderBy('nama_lengkap', 'ASC')
            ->get()
            ->getResultArray();
        $archivedMembersList = array_map($mapMemberRow, $archivedAnggota);

        return view('landing_content', [
            'stats' => $stats,
            'membersList' => $membersList,
            'archivedMembersList' => $archivedMembersList,
        ]);
    }
}
