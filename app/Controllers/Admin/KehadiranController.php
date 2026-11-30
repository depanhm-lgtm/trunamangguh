<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Master\AnggotaModel;
use App\Models\Master\KegiatanModel;
use App\Models\Rotation\JadwalRotasiModel;
use App\Models\Rotation\RotasiModel;
use App\Models\Finance\KeuanganAnggotaModel;
use App\Services\Rotation\JabatanService;
use App\Services\Attendance\KalkulatorDenda;
use App\Services\Core\PembuatKode;
use App\Services\Finance\KeuanganAnggotaService;
use App\Services\Attendance\AbsensiService;
use App\Services\Attendance\DendaService;
use App\Services\Rotation\RotasiService;
use App\Models\Attendance\CatatanKehadiranKegiatanModel;

class KehadiranController extends BaseController
{
    protected $kehadiranKegiatanModel;
    protected $kehadiranRotasiModel;
    protected $anggotaModel;
    protected $kegiatanModel;
    protected $jadwalRotasiModel;
    protected $rotasiModel;
    protected $jabatanService;
    protected $kalkulatorDenda;
    protected $catatanKehadiranKegiatanModel;
    protected $keuanganAnggotaModel;
    protected $keuanganAnggotaService;
    protected $absensiService;
    protected $dendaService;
    protected $exportService;
    protected $rotasiService;

    public function __construct()
    {
        $this->kehadiranKegiatanModel = new KehadiranKegiatanModel();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
        $this->anggotaModel = new AnggotaModel();
        $this->kegiatanModel = new KegiatanModel();
        $this->jadwalRotasiModel = new JadwalRotasiModel();
        $this->rotasiModel = new RotasiModel();
        $this->jabatanService = new JabatanService();
        $this->kalkulatorDenda = new KalkulatorDenda();
        $this->catatanKehadiranKegiatanModel = new CatatanKehadiranKegiatanModel();
        $this->keuanganAnggotaModel = new KeuanganAnggotaModel();
        $this->keuanganAnggotaService = new KeuanganAnggotaService();
        $this->absensiService = new AbsensiService();
        $this->dendaService = new DendaService();
        $this->exportService = new \App\Services\Report\ExportService();
        $this->rotasiService = new RotasiService();
    }

    private function ambilDataKehadiran($tahun, $bulan)
    {
        $start = sprintf('%04d-%02d-01', (int) $tahun, (int) $bulan);
        $end = date('Y-m-t', strtotime($start));

        // 1. Ambil Anggota Aktif saja (urut numerik nomor_absen)
        $members = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        // 2. Ambil Kegiatan (gunakan range tanggal agar lebih reliable)
        $activities = $this->kegiatanModel
            ->where('tanggal_kegiatan >=', $start)
            ->where('tanggal_kegiatan <=', $end)
            ->where('status', 'aktif')
            ->orderBy('tanggal_kegiatan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        // 3. Ambil Kehadiran Kegiatan
        $attendance = [];
        if (!empty($activities)) {
            $activityIds = array_column($activities, 'id');
            $records = $this->kehadiranKegiatanModel
                ->whereIn('kegiatan_id', $activityIds)
                ->findAll();

            $notes = $this->catatanKehadiranKegiatanModel
                ->whereIn('kegiatan_id', $activityIds)
                ->findAll();
            $noteMap = [];
            foreach ($notes as $n) {
                $noteMap[(int) $n['anggota_id']][(int) $n['kegiatan_id']] = (string) ($n['catatan'] ?? '');
            }
            
            foreach ($records as $rec) {
                // Map record fields: member_id, activity_id, attendance_status, fine_amount
                $attendance[$rec['anggota_id']][$rec['kegiatan_id']] = [
                    'id' => $rec['id'],
                    'member_id' => $rec['anggota_id'],
                    'activity_id' => $rec['kegiatan_id'],
                    'attendance_status' => $rec['status_kehadiran'],
                    'fine_amount' => $rec['jumlah_denda'],
                    'catatan' => $noteMap[(int)$rec['anggota_id']][(int)$rec['kegiatan_id']] ?? ''
                ];
            }

            foreach ($members as $m) {
                $mid = (int) $m['id'];
                foreach ($activityIds as $aid) {
                    $aid = (int) $aid;
                    if (isset($noteMap[$mid][$aid]) && !isset($attendance[$mid][$aid])) {
                        $attendance[$mid][$aid] = [
                            'id' => null,
                            'member_id' => $mid,
                            'activity_id' => $aid,
                            'attendance_status' => '',
                            'fine_amount' => 0,
                            'catatan' => (string) $noteMap[$mid][$aid],
                        ];
                    }
                }
            }
        }

        // 4. Rotasi Logic (delegated to service)
        $rotasiData = $this->rotasiService->ambilDataKehadiranRotasi($start, $end);
        $rotationEvents = $rotasiData['rotationEvents'];
        $rotationColumns = $rotasiData['rotationColumns'];
        $rotationCells = $rotasiData['rotationCells'];
        $rotationFinePerMember = $rotasiData['rotationFinePerMember'];

        // 5. Aggregates (dengan free period 30 hari untuk member baru)
        $hadirCountPerMember = [];
        $fineTotalPerMember = [];
        $fineTotalPerActivity = [];
        $hadirCountPerActivity = [];

        foreach ($activities as $a) {
            $fineTotalPerActivity[$a['id']] = 0;
            $hadirCountPerActivity[$a['id']] = 0;
        }

        foreach ($members as $m) {
            $id = $m['id'];
            $hadirCountPerMember[$id] = 0;
            $fineTotalPerMember[$id] = 0;
            $joinedDate = $m['tanggal_gabung'] ?? null;
            $joined = $joinedDate ? new \DateTime($joinedDate) : null;

            // Activity Fines
            foreach ($activities as $a) {
                $actDate = new \DateTime($a['tanggal_kegiatan']);

                // Cek free period: bebas denda sampai akhir bulan berikutnya dari tanggal gabung
                $isExcluded = false;
                if ($joined) {
                    $freeUntil = (clone $joined)->modify('first day of next month')->modify('last day of this month')->setTime(23, 59, 59);
                    if ($actDate <= $freeUntil) {
                        $isExcluded = true;
                        $attendance[$id][$a['id']]['_excluded'] = true;
                    }
                }

                if ($isExcluded) {
                    continue; // Tidak dihitung dalam total
                }

                $rec = $attendance[$id][$a['id']] ?? null;
                if ($rec) {
                    if ($rec['attendance_status'] === 'Hadir') {
                        $hadirCountPerMember[$id]++;
                        $hadirCountPerActivity[$a['id']]++;
                    } else {
                        $fineTotalPerMember[$id] += $rec['fine_amount'];
                        $fineTotalPerActivity[$a['id']] += $rec['fine_amount'];
                    }
                } else {
                    $fineTotalPerMember[$id] += $a['denda_standar'];
                    $fineTotalPerActivity[$a['id']] += $a['denda_standar'];
                }
            }

            // Simpan denda khusus kegiatan
            $activityFinePerMember[$id] = $fineTotalPerMember[$id];

            // Rotation Fines (sudah dihitung dengan free period di KalkulatorDenda)
            $fineTotalPerMember[$id] += ($rotationFinePerMember[$id] ?? 0);
        }

        return [
            'year' => $tahun,
            'month' => $bulan,
            'members' => $members,
            'activities' => $activities,
            'attendance' => $attendance,
            'hadirCountPerMember' => $hadirCountPerMember,
            'fineTotalPerMember' => $fineTotalPerMember,
            'activityFinePerMember' => $activityFinePerMember,
            'fineTotalPerActivity' => $fineTotalPerActivity,
            'hadirCountPerActivity' => $hadirCountPerActivity,
            'rotationEvents' => $rotationEvents, 
            'rotationFinePerMember' => $rotationFinePerMember,
            'rotationColumns' => $rotationColumns,
            'rotationCells' => $rotationCells,
            'totalAttendanceCount' => array_sum($hadirCountPerMember),
            'totalMembers' => count($members),
            'totalActivities' => count($activities)
        ];
    }

    public function daftar()
    {
        $year = $this->request->getGet('year') ?? date('Y');
        $month = $this->request->getGet('month') ?? date('m');
        $data = $this->ambilDataKehadiran($year, $month);
        $data['title'] = 'Input Kehadiran';
        $data['daftarKelian'] = $this->jabatanService->getDaftarKelian();
        return $this->renderView('kehadiran/daftar', $data);
    }

    public function perbaruiStatus()
    {
        $memberId = (int) $this->request->getPost('member_id');
        $activityId = (int) $this->request->getPost('activity_id');
        $status = (string) $this->request->getPost('attendance_status');

        $result = $this->absensiService->perbaruiStatusKegiatan($memberId, $activityId, $status, $this->getCurrentUserId());

        return $this->jsonResponse($result);
    }

    public function formCatatanKegiatan()
    {
        $memberId = (int) ($this->request->getGet('member_id') ?? 0);
        $activityId = (int) ($this->request->getGet('activity_id') ?? 0);
        $year = (int) ($this->request->getGet('year') ?? date('Y'));
        $month = (int) ($this->request->getGet('month') ?? date('m'));

        $member = $this->anggotaModel->find($memberId);
        $activity = $this->kegiatanModel->find($activityId);
        if (!$member || !$activity) {
            return redirect()->to('admin/attendance?year=' . $year . '&month=' . $month)->with('error', 'Data tidak ditemukan');
        }

        $note = $this->catatanKehadiranKegiatanModel
            ->where('anggota_id', $memberId)
            ->where('kegiatan_id', $activityId)
            ->first();

        return $this->renderView('kehadiran/form_catatan', [
            'title' => 'Catatan Kehadiran Kegiatan',
            'member' => $member,
            'activity' => $activity,
            'year' => $year,
            'month' => $month,
            'catatan' => (string) ($note['catatan'] ?? ''),
        ]);
    }

    public function simpanCatatanKegiatan()
    {
        $memberId = (int) ($this->request->getPost('member_id') ?? 0);
        $activityId = (int) ($this->request->getPost('activity_id') ?? 0);
        $year = (int) ($this->request->getPost('year') ?? date('Y'));
        $month = (int) ($this->request->getPost('month') ?? date('m'));
        $catatan = trim((string) ($this->request->getPost('catatan') ?? ''));

        $member = $this->anggotaModel->find($memberId);
        $activity = $this->kegiatanModel->find($activityId);
        if (!$member || !$activity) {
            return redirect()->to('admin/attendance?year=' . $year . '&month=' . $month)->with('error', 'Data tidak ditemukan');
        }

        $existing = $this->catatanKehadiranKegiatanModel
            ->where('anggota_id', $memberId)
            ->where('kegiatan_id', $activityId)
            ->first();

        if ($existing) {
            $this->catatanKehadiranKegiatanModel->update((int) $existing['id'], [
                'catatan' => $catatan,
                'dibuat_oleh' => session()->get('id'),
            ]);
        } else {
            $this->catatanKehadiranKegiatanModel->insert([
                'anggota_id' => $memberId,
                'kegiatan_id' => $activityId,
                'catatan' => $catatan,
                'dibuat_oleh' => session()->get('id'),
            ]);
        }

        return redirect()->to('admin/attendance?year=' . $year . '&month=' . $month)->with('success', 'Catatan tersimpan');
    }

    public function daftarCatatan()
    {
        $year = (int) ($this->request->getGet('year') ?? date('Y'));
        $members = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        
        $monthsData = [];
        $annualFinePerMember = [];
        foreach ($members as $m) {
            $annualFinePerMember[(int)$m['id']] = 0;
        }
        
        for ($m = 1; $m <= 12; $m++) {
            $data = $this->ambilDataKehadiran($year, $m);
            // Accumulate annual fine per member
            foreach ($members as $mem) {
                $mid = (int)$mem['id'];
                $annualFinePerMember[$mid] += (int) ($data['fineTotalPerMember'][$mid] ?? 0);
            }
            $monthsData[] = [
                'month' => $m,
                'activities' => $data['activities'],
                'attendance' => $data['attendance'],
                'fineTotalPerActivity' => $data['fineTotalPerActivity'],
                'hadirCountPerActivity' => $data['hadirCountPerActivity'],
                'rotationColumns' => $data['rotationColumns'],
                'rotationCells' => $data['rotationCells'],
            ];
        }
        
        return $this->renderView('kehadiran/catatan', [
            'title' => 'Catatan Kehadiran',
            'year' => $year,
            'members' => $members,
            'months' => $monthsData,
            'annualFinePerMember' => $annualFinePerMember,
        ]);
    }

    public function dendaKeseluruhan()
    {
        $members = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        $result = $this->dendaService->ringkasanDendaKeseluruhan($members);

        return $this->renderView('kehadiran/denda', [
            'title' => 'Denda Keseluruhan',
            'rows' => $result['rows'],
            'grandTotal' => $result['grandTotal'],
        ]);
    }

    public function dendaKehadiran()
    {
        $members = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        $result = $this->dendaService->ringkasanDendaKehadiran($members);

        return $this->renderView('kehadiran/denda_kehadiran', [
            'title' => 'Denda Kehadiran',
            'rows' => $result['rows'],
            'grandTotal' => $result['grandTotal'],
        ]);
    }

    public function dendaRotasi()
    {
        $members = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        $result = $this->dendaService->ringkasanDendaRotasi($members);

        return $this->renderView('kehadiran/denda_rotasi', [
            'title' => 'Denda Rotasi',
            'rows' => $result['rows'],
            'grandTotal' => $result['grandTotal'],
        ]);
    }

    public function eksporExcel()
    {
        $year = (int) ($this->request->getGet('year') ?? date('Y'));
        $members = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        $months = [];
        $annualFinePerMember = [];
        foreach ($members as $m) {
            $annualFinePerMember[(int) $m['id']] = 0;
        }
        for ($m = 1; $m <= 12; $m++) {
            $data = $this->ambilDataKehadiran($year, $m);
            foreach ($members as $mem) {
                $mid = (int) $mem['id'];
                $annualFinePerMember[$mid] += (int) ($data['fineTotalPerMember'][$mid] ?? 0);
            }
            $months[] = [
                'month' => $m,
                'activities' => $data['activities'],
                'attendance' => $data['attendance'],
                'fineTotalPerActivity' => $data['fineTotalPerActivity'],
                'hadirCountPerActivity' => $data['hadirCountPerActivity'],
                'fineTotalPerMember' => $data['fineTotalPerMember'],
            ];
        }

        try {
            $excelService = new \App\Services\Report\ExcelExportService();
            $path = $excelService->eksporKehadiranTahunan($year, $members, $months, $annualFinePerMember);
            return $this->response->download($path, null)->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function eksporPdf()
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        try {
            $year = (int) ($this->request->getGet('year') ?? date('Y'));

            // Get only active members ordered by nomor_absen
            $members = $this->anggotaModel
                ->where('status_aktif', 1)
                ->where('status_pending', 0)
                ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
                ->findAll();

            $months = [];
            $annualFinePerMember = [];
            $annualActivityFinePerMember = [];
            $annualRotationFinePerMember = [];
            $annualActivityHadirCount = [];
            $annualRotationTugasCount = [];
            $annualRotationHadirCount = [];

            foreach ($members as $m) {
                $mid = (int) $m['id'];
                $annualFinePerMember[$mid] = 0;
                $annualActivityFinePerMember[$mid] = 0;
                $annualRotationFinePerMember[$mid] = 0;
                $annualActivityHadirCount[$mid] = 0;
                $annualRotationTugasCount[$mid] = 0;
                $annualRotationHadirCount[$mid] = 0;
            }

            for ($m = 1; $m <= 12; $m++) {
                $data = $this->ambilDataKehadiran($year, $m);
                $rotCols = $data['rotationColumns'] ?? [];
                $rotCells = $data['rotationCells'] ?? [];

                foreach ($members as $mem) {
                    $mid = (int) $mem['id'];
                    $actFine = (int) ($data['activityFinePerMember'][$mid] ?? 0);
                    $rotFine = (int) ($data['rotationFinePerMember'][$mid] ?? 0);
                    $totFine = $actFine + $rotFine;

                    $annualActivityFinePerMember[$mid] += $actFine;
                    $annualRotationFinePerMember[$mid] += $rotFine;
                    $annualFinePerMember[$mid] += $totFine;

                    $annualActivityHadirCount[$mid] += (int) ($data['hadirCountPerMember'][$mid] ?? 0);

                    // Hitung penugasan & kehadiran rotasi pada bulan ini
                    foreach ($rotCols as $col) {
                        $key = $col['key'] ?? (($col['jenis_rotasi'] ?? '') . '|' . ($col['rotation_date'] ?? ''));
                        if (isset($rotCells[$mid][$key])) {
                            $annualRotationTugasCount[$mid]++;
                            if (($rotCells[$mid][$key]['attendance_status'] ?? '') === 'Hadir') {
                                $annualRotationHadirCount[$mid]++;
                            }
                        }
                    }
                }

                $months[] = [
                    'month' => $m,
                    'activities' => $data['activities'],
                    'attendance' => $data['attendance'],
                    'fineTotalPerActivity' => $data['fineTotalPerActivity'],
                    'hadirCountPerActivity' => $data['hadirCountPerActivity'],
                    'rotationColumns' => $data['rotationColumns'],
                    'rotationCells' => $data['rotationCells'],
                    'rotationFinePerMember' => $data['rotationFinePerMember'] ?? [],
                    'activityFinePerMember' => $data['activityFinePerMember'] ?? [],
                    'fineTotalPerMember' => $data['fineTotalPerMember'],
                ];
            }

            // Sisa tagihan denda aktual per anggota
            $ringkasanSisa = $this->dendaService->ringkasanDendaKeseluruhan($members);
            $sisaDendaMap = [];
            foreach (($ringkasanSisa['rows'] ?? []) as $r) {
                $sisaDendaMap[(int) $r['member']['id']] = (int) $r['total'];
            }

            $db = \Config\Database::connect();
            $yearStart = $year . '-01-01';
            $yearEnd = $year . '-12-31';
            $transactions = $db->table('transaksi_keuangan')
                ->select('kode_transaksi, tanggal_transaksi, deskripsi, jumlah_pemasukan, jumlah_pengeluaran, jenis_transaksi, dana_kas, status_bayar')
                ->where('tanggal_transaksi >=', $yearStart)
                ->where('tanggal_transaksi <=', $yearEnd)
                ->orderBy('tanggal_transaksi', 'ASC')
                ->orderBy('created_at', 'ASC')
                ->get()
                ->getResultArray();

            $financeMonthly = [];
            for ($i = 1; $i <= 12; $i++) {
                $financeMonthly[$i] = ['income' => 0, 'expense' => 0, 'count' => 0];
            }
            $financeGlobal = ['income' => 0, 'expense' => 0, 'count' => 0];
            foreach ($transactions as $trx) {
                $mIdx = (int) date('n', strtotime((string) ($trx['tanggal_transaksi'] ?? $yearStart)));
                $inc = (int) ($trx['jumlah_pemasukan'] ?? 0);
                $exp = (int) ($trx['jumlah_pengeluaran'] ?? 0);
                $financeMonthly[$mIdx]['income'] += $inc;
                $financeMonthly[$mIdx]['expense'] += $exp;
                $financeMonthly[$mIdx]['count'] += 1;
                $financeGlobal['income'] += $inc;
                $financeGlobal['expense'] += $exp;
                $financeGlobal['count'] += 1;
            }

            // Cover metadata
            $kelian = $this->anggotaModel
                ->where('jabatan', 'Kelian')
                ->where('status_aktif', 1)
                ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
                ->findAll();
            $cover = [
                'masa_jabatan' => '2/24 Purnama',
                'tanggal_mulai' => 'Purnama, 3 Maret 2026'
            ];

            // Clean any previous output buffer
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            $extraData = [
                'annualActivityFinePerMember' => $annualActivityFinePerMember,
                'annualRotationFinePerMember' => $annualRotationFinePerMember,
                'annualActivityHadirCount' => $annualActivityHadirCount,
                'annualRotationTugasCount' => $annualRotationTugasCount,
                'annualRotationHadirCount' => $annualRotationHadirCount,
                'sisaDendaMap' => $sisaDendaMap,
            ];

            // Generate PDF using central PdfExportService
            $pdfService = new \App\Services\Report\PdfExportService();
            $path = $pdfService->exportCatatanKehadiran(
                $year, 
                $members, 
                $months, 
                $annualFinePerMember, 
                $financeMonthly, 
                $financeGlobal, 
                $transactions, 
                $kelian, 
                $cover, 
                $extraData
            );

            $filename = 'catatan_kehadiran_' . $year . '_' . date('Ymd_His') . '.pdf';
            $content = file_get_contents($path);

            // Clean up temp file on server after reading
            if (file_exists($path)) {
                @unlink($path);
            }

            // Return as a standard secure download by setting headers directly
            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->setHeader('Content-Length', (string) strlen($content))
                ->setBody($content);

        } catch (\Throwable $e) {
            log_message('error', 'PDF Export Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal generate PDF: ' . $e->getMessage());
        }
    }

    public function kunciKegiatan()
    {
        $activityId = (int) $this->request->getPost('activity_id');
        
        $kegiatan = $this->kegiatanModel->find($activityId);
        if (!$kegiatan) {
            return $this->jsonResponse(['success' => false, 'message' => 'Kegiatan tidak ditemukan'], 404);
        }
        
        $userRole = session()->get('role') ?? '';
        if ($userRole !== 'superadmin') {
            return $this->jsonResponse(['success' => false, 'message' => 'Hanya superadmin yang dapat mengunci kegiatan'], 403);
        }
        
        $this->kegiatanModel->update($activityId, ['dikunci' => 1]);
        return $this->jsonResponse(['success' => true, 'message' => 'Kegiatan berhasil dikunci']);
    }

    public function bukaKunciKegiatan()
    {
        $activityId = (int) $this->request->getPost('activity_id');
        
        $kegiatan = $this->kegiatanModel->find($activityId);
        if (!$kegiatan) {
            return $this->jsonResponse(['success' => false, 'message' => 'Kegiatan tidak ditemukan'], 404);
        }
        
        $userRole = session()->get('role') ?? '';
        if ($userRole !== 'superadmin') {
            return $this->jsonResponse(['success' => false, 'message' => 'Hanya superadmin yang dapat membuka kunci'], 403);
        }
        
        $this->kegiatanModel->update($activityId, ['dikunci' => 0]);
        return $this->jsonResponse(['success' => true, 'message' => 'Kunci kegiatan berhasil dibuka']);
    }

    public function simpanKegiatan()
    {
        $activityId = (int) $this->request->getPost('activity_id');
        $membersJson = (string) $this->request->getPost('members');

        if ($activityId <= 0 || $membersJson === '') {
            return $this->jsonResponse(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        $kegiatan = $this->kegiatanModel->find($activityId);
        if (!$kegiatan) {
            return $this->jsonResponse(['success' => false, 'message' => 'Kegiatan tidak ditemukan'], 404);
        }
        
        if ((int) ($kegiatan['dikunci'] ?? 0) === 1) {
            return $this->jsonResponse([
                'success' => false, 
                'message' => 'Kegiatan sudah dikunci. Hubungi superadmin untuk membuka kunci.'
            ], 403);
        }

        $members = json_decode($membersJson, true);
        if (!is_array($members)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Format data tidak valid'], 400);
        }

        $result = $this->absensiService->simpanKegiatanBatch($activityId, $members, $this->getCurrentUserId());

        if (!($result['success'] ?? false)) {
            $code = $result['code'] ?? 400;
            return $this->jsonResponse(['success' => false, 'message' => $result['message']], $code);
        }

        return $this->jsonResponse($result);
    }
}