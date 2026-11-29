<?php

declare(strict_types=1);

namespace App\Controllers\Member;

use App\Controllers\BaseController;
use App\Models\Master\AnggotaModel;
use App\Models\Rotation\JadwalRotasiModel;
use App\Models\Rotation\RotasiModel;
use App\Models\Rotation\PenunjukRotasiModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Models\Finance\NotaModel;

/**
 * PortalController - Member Information Portal
 *
 * Provides members with transparent access to their duties (rotasi)
 * and fine information without exposing private financial data
 * such as loans (pinjaman) or savings balance (saldo_kredit).
 */
class PortalController extends BaseController
{
    protected $anggotaModel;
    protected $jadwalRotasiModel;
    protected $rotasiModel;
    protected $penunjukRotasiModel;
    protected $kehadiranRotasiModel;
    protected $kehadiranKegiatanModel;
    protected $notaModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
        $this->jadwalRotasiModel = new JadwalRotasiModel();
        $this->rotasiModel = new RotasiModel();
        $this->penunjukRotasiModel = new PenunjukRotasiModel();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
        $this->kehadiranKegiatanModel = new KehadiranKegiatanModel();
        $this->notaModel = new NotaModel();
    }

    /**
     * Display login page for members
     */
    public function login()
    {
        // If already logged in, redirect to dashboard
        if (session()->get('member_logged_in')) {
            return redirect()->to('/portal/dashboard');
        }

        $data = [
            'title' => 'Login Portal Anggota',
        ];

        return view('member/login', $data);
    }

    /**
     * Process member login using nomor absen and nomor telepon
     */
    public function prosesLogin()
    {
        $nomorAbsen = trim($this->request->getPost('nomor_absen'));
        $nomorTelepon = trim($this->request->getPost('nomor_telepon'));

        // Validate input
        if (empty($nomorAbsen) || empty($nomorTelepon)) {
            return redirect()->back()->withInput()->with('error', 'Nomor Absen dan Nomor Telepon wajib diisi.');
        }

        // Find member by nomor_absen
        $member = $this->anggotaModel
            ->where('nomor_absen', $nomorAbsen)
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->first();

        if (!$member) {
            return redirect()->back()->withInput()->with('error', 'Nomor Absen tidak ditemukan atau anggota tidak aktif.');
        }

        // Verify phone number (normalize format)
        $storedPhone = preg_replace('/[^0-9]/', '', $member['nomor_telepon'] ?? '');
        $inputPhone = preg_replace('/[^0-9]/', '', $nomorTelepon);

        // Allow last 10 digits comparison for flexibility
        if (strlen($storedPhone) >= 10 && strlen($inputPhone) >= 10) {
            $storedLast10 = substr($storedPhone, -10);
            $inputLast10 = substr($inputPhone, -10);
            if ($storedLast10 !== $inputLast10) {
                return redirect()->back()->withInput()->with('error', 'Nomor telepon tidak cocok dengan data kami.');
            }
        } elseif ($storedPhone !== $inputPhone) {
            return redirect()->back()->withInput()->with('error', 'Nomor telepon tidak cocok dengan data kami.');
        }

        // Login successful - set session
        $sessionData = [
            'member_id' => (int) $member['id'],
            'member_nama' => $member['nama_lengkap'],
            'member_nomor_absen' => $member['nomor_absen'],
            'member_jabatan' => $member['jabatan'] ?? '',
            'member_logged_in' => true,
            'member_login_time' => time(),
        ];
        session()->set($sessionData);

        // Regenerate session ID for security
        session()->regenerate(true);

        return redirect()->to('/portal/dashboard')->with('success', 'Selamat datang, ' . esc($member['nama_lengkap']) . '!');
    }

    /**
     * Logout member and destroy session
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/portal/login')->with('success', 'Anda telah keluar dari portal.');
    }

    /**
     * Member dashboard - main overview page
     */
    public function index()
    {
        $memberId = (int) session()->get('member_id');

        // Get member info
        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            session()->destroy();
            return redirect()->to('/portal/login')->with('error', 'Data anggota tidak ditemukan.');
        }

        // Get total unpaid fines (kegiatan + rotasi)
        $dendaTotal = $this->getTotalDenda($memberId);

        // Get upcoming rotation duties
        $tugasTerdekat = $this->getTugasTerdekat($memberId);

        // Get next Nunas/Pesuan schedule
        $jadwalNunas = $this->getJadwalRotasiTerdekat($memberId, 'nunas');
        $jadwalMekemit = $this->getJadwalRotasiTerdekat($memberId, 'mekemit');
        $jadwalMalang = $this->getJadwalRotasiTerdekat($memberId, 'malang');
        $jadwalPesuan = $this->getJadwalRotasiTerdekat($memberId, 'pesuan-ambu');

        $data = [
            'title' => 'Dashboard Portal Anggota',
            'member' => $member,
            'dendaTotal' => $dendaTotal,
            'tugasTerdekat' => $tugasTerdekat,
            'jadwalNunas' => $jadwalNunas,
            'jadwalMekemit' => $jadwalMekemit,
            'jadwalMalang' => $jadwalMalang,
            'jadwalPesuan' => $jadwalPesuan,
        ];

        return view('member/dashboard', $data);
    }

    /**
     * Display member's fine details
     */
    public function denda()
    {
        $memberId = (int) session()->get('member_id');

        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            return redirect()->to('/portal/login');
        }

        // Get fine summary
        $dendaTotal = $this->getTotalDenda($memberId);

        // Get detailed fines from kegiatan
        $dendaKegiatan = $this->getDendaKehadiran($memberId);

        // Get detailed fines from rotation
        $dendaRotasi = $this->getDendaRotasi($memberId);

        // Get payment history
        $riwayatPembayaran = $this->getRiwayatPembayaran($memberId);

        $data = [
            'title' => 'Detail Tagihan Denda',
            'member' => $member,
            'dendaTotal' => $dendaTotal,
            'dendaKegiatan' => $dendaKegiatan,
            'dendaRotasi' => $dendaRotasi,
            'riwayatPembayaran' => $riwayatPembayaran,
        ];

        return view('member/denda_detail', $data);
    }

    /**
     * Display specific fine detail by ID
     */
    public function dendaDetail(int $fineId)
    {
        $memberId = (int) session()->get('member_id');

        // Check if fine belongs to member - first check kegiatan
        $fine = $this->kehadiranKegiatanModel
            ->select('kehadiran_kegiatan.*, kegiatan.nama_kegiatan, kegiatan.tanggal_kegiatan, kegiatan.jenis_kegiatan')
            ->join('kegiatan', 'kegiatan.id = kehadiran_kegiatan.kegiatan_id')
            ->where('kehadiran_kegiatan.id', $fineId)
            ->where('kehadiran_kegiatan.anggota_id', $memberId)
            ->first();

        $source = 'kegiatan';

        // If not found in kegiatan, check rotation
        if (!$fine) {
            $fine = $this->kehadiranRotasiModel
                ->select('kehadiran_rotasi.*, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.jenis_rotasi_kode, jadwal_rotasi.sesi_ke')
                ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
                ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
                ->where('kehadiran_rotasi.id', $fineId)
                ->where('rotasi.anggota_id', $memberId)
                ->first();
            $source = 'rotasi';
        }

        if (!$fine) {
            return redirect()->back()->with('error', 'Data denda tidak ditemukan.');
        }

        // Get related payment receipts
        $pembayaran = $this->getPembayaranDenda($fineId, $source);

        $data = [
            'title' => 'Detail Denda',
            'fine' => $fine,
            'source' => $source,
            'pembayaran' => $pembayaran,
        ];

        return view('member/denda_item_detail', $data);
    }

    /**
     * Display member's rotation schedule
     */
    public function jadwal()
    {
        $memberId = (int) session()->get('member_id');
        $memberNomorAbsen = (int) session()->get('member_nomor_absen');

        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            return redirect()->to('/portal/login');
        }

        // Get all rotation types
        $jenisRotasi = ['mekemit', 'nunas', 'malang', 'pesuan-ambu'];

        $jadwalPerJenis = [];
        foreach ($jenisRotasi as $jenis) {
            $jadwalPerJenis[$jenis] = $this->getJadwalRotasiTerdekat($memberId, $jenis);
        }

        // Get queue position
        $antrean = $this->getAntreanRotasi($memberId, $memberNomorAbsen);

        $data = [
            'title' => 'Jadwal Giliran Tugas',
            'member' => $member,
            'jadwalPerJenis' => $jadwalPerJenis,
            'antrean' => $antrean,
        ];

        return view('member/jadwal_detail', $data);
    }

    /**
     * Display specific schedule details
     */
    public function jadwalDetail()
    {
        $memberId = (int) session()->get('member_id');
        $jenis = $this->request->getGet('jenis') ?? 'mekemit';

        $jadwalList = $this->getDaftarJadwalRotasi($memberId, $jenis);

        $data = [
            'title' => 'Detail Jadwal Rotasi',
            'jenisRotasi' => $jenis,
            'jadwalList' => $jadwalList,
        ];

        return view('member/jadwal_list', $data);
    }

    // ============================================================
    // PRIVATE HELPER METHODS - NO SENSITIVE DATA EXPOSURE
    // ============================================================

    /**
     * Get total unpaid fines for member
     * NOTE: Does NOT include pinjaman or saldo_kredit
     */
    private function getTotalDenda(int $memberId): array
    {
        $db = \Config\Database::connect();

        // Denda dari kehadiran kegiatan
        $kegiatan = $db->table('kehadiran_kegiatan')
            ->select('COALESCE(SUM(sisa), 0) as total')
            ->where('anggota_id', $memberId)
            ->where('sisa >', 0)
            ->get()->getRowArray();

        // Denda dari kehadiran rotasi
        $rotasi = $db->table('kehadiran_rotasi')
            ->select('COALESCE(SUM(kehadiran_rotasi.sisa), 0) as total')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('kehadiran_rotasi.sisa >', 0)
            ->get()->getRowArray();

        $total = ((int) ($kegiatan['total'] ?? 0)) + ((int) ($rotasi['total'] ?? 0));

        // Get counts
        $countDenda = $db->table('kehadiran_kegiatan')
            ->where('anggota_id', $memberId)
            ->where('sisa >', 0)
            ->countAllResults();

        $countRotasi = $db->table('kehadiran_rotasi')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('kehadiran_rotasi.sisa >', 0)
            ->countAllResults();

        return [
            'total' => $total,
            'count' => $countDenda + $countRotasi,
            'denda_kegiatan' => (int) ($kegiatan['total'] ?? 0),
            'denda_rotasi' => (int) ($rotasi['total'] ?? 0),
        ];
    }

    /**
     * Get member's upcoming rotation duties
     */
    private function getTugasTerdekat(int $memberId): array
    {
        $today = date('Y-m-d');

        // Get next assigned rotations for this member
        $tugas = $this->rotasiModel
            ->select('rotasi.*, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.jenis_rotasi_kode, jadwal_rotasi.sesi_ke, jadwal_rotasi.denda_dasar')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('jadwal_rotasi.tanggal_rotasi >=', $today)
            ->whereIn('rotasi.status', ['Menunggu'])
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'ASC')
            ->orderBy('jadwal_rotasi.sesi_ke', 'ASC')
            ->findAll(5);

        $result = [];
        foreach ($tugas as $t) {
            $daysUntil = (strtotime($t['tanggal_rotasi']) - strtotime($today)) / (60 * 60 * 24);
            $result[] = [
                'id' => $t['id'],
                'jenis' => $t['jenis_rotasi_kode'],
                'tanggal' => $t['tanggal_rotasi'],
                'sesi' => $t['sesi_ke'],
                'hari_lagi' => (int) $daysUntil,
                'denda' => (int) $t['denda_dasar'],
            ];
        }

        return $result;
    }

    /**
     * Get next rotation schedule for specific type
     */
    private function getJadwalRotasiTerdekat(int $memberId, string $jenis): ?array
    {
        $today = date('Y-m-d');

        $jadwal = $this->rotasiModel
            ->select('rotasi.*, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.jenis_rotasi_kode, jadwal_rotasi.sesi_ke, jadwal_rotasi.denda_dasar')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('jadwal_rotasi.jenis_rotasi_kode', $jenis)
            ->where('jadwal_rotasi.tanggal_rotasi >=', $today)
            ->whereIn('rotasi.status', ['Menunggu'])
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'ASC')
            ->first();

        if (!$jadwal) {
            return null;
        }

        $daysUntil = (strtotime($jadwal['tanggal_rotasi']) - strtotime($today)) / (60 * 60 * 24);

        return [
            'id' => $jadwal['id'],
            'jenis' => $jenis,
            'tanggal' => $jadwal['tanggal_rotasi'],
            'sesi' => $jadwal['sesi_ke'],
            'hari_lagi' => (int) $daysUntil,
            'denda' => (int) $jadwal['denda_dasar'],
            'status' => $jadwal['status'],
        ];
    }

    /**
     * Get detailed fines from attendance (kegiatan)
     * NOTE: NO pinjaman, NO saldo_kredit data
     */
    private function getDendaKehadiran(int $memberId): array
    {
        $db = \Config\Database::connect();

        $results = $db->table('kehadiran_kegiatan')
            ->select('kehadiran_kegiatan.*, kegiatan.nama_kegiatan, kegiatan.tanggal_kegiatan, kegiatan.jenis_kegiatan')
            ->join('kegiatan', 'kegiatan.id = kehadiran_kegiatan.kegiatan_id')
            ->where('kehadiran_kegiatan.anggota_id', $memberId)
            ->where('kehadiran_kegiatan.sisa >', 0)
            ->orderBy('kegiatan.tanggal_kegiatan', 'DESC')
            ->get()->getResultArray();

        return array_map(function ($r) {
            return [
                'id' => $r['id'],
                'nama_kegiatan' => $r['nama_kegiatan'],
                'tanggal' => $r['tanggal_kegiatan'],
                'jenis' => $r['jenis_kegiatan'] ?? 'Kegiatan',
                'denda_awal' => (int) $r['jumlah_denda'],
                'sudah_bayar' => (int) $r['jumlah_dibayar'],
                'sisa' => (int) $r['sisa'],
                'status' => $r['status_pembayaran'],
            ];
        }, $results);
    }

    /**
     * Get detailed fines from rotation
     * NOTE: NO pinjaman, NO saldo_kredit data
     */
    private function getDendaRotasi(int $memberId): array
    {
        $db = \Config\Database::connect();

        $results = $db->table('kehadiran_rotasi')
            ->select('kehadiran_rotasi.*, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.jenis_rotasi_kode, jadwal_rotasi.sesi_ke')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('kehadiran_rotasi.sisa >', 0)
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'DESC')
            ->get()->getResultArray();

        return array_map(function ($r) {
            $jenisLabel = [
                'mekemit' => 'Mekemit (Piket Penjaga)',
                'nunas' => 'Nunas (Tugas Pergi)',
                'malang' => 'Malang (Uang Saku)',
                'pesuan-ambu' => 'Pesuan Ambu (Bawa Barang)',
                'dudonan-banten' => 'Dudonan Banten',
                'dudonan-mendak' => 'Dudonan Mendak',
            ];

            return [
                'id' => $r['id'],
                'nama_kegiatan' => $jenisLabel[$r['jenis_rotasi_kode']] ?? ucfirst($r['jenis_rotasi_kode']),
                'tanggal' => $r['tanggal_rotasi'],
                'jenis' => 'Rotasi',
                'denda_awal' => (int) $r['jumlah_denda'],
                'sudah_bayar' => (int) $r['jumlah_dibayar'],
                'sisa' => (int) $r['sisa'],
                'status' => $r['status_pembayaran'],
            ];
        }, $results);
    }

    /**
     * Get payment history for fines
     * NOTE: NO pinjaman/loans shown
     */
    private function getRiwayatPembayaran(int $memberId): array
    {
        $db = \Config\Database::connect();

        // Get fine payments from transaksi_keuangan (dana_kas = 'denda')
        $results = $db->table('transaksi_keuangan')
            ->select('transaksi_keuangan.*, nota.kode_nota, nota.id as nota_id')
            ->join('nota', 'nota.id = transaksi_keuangan.nota_id', 'left')
            ->where('transaksi_keuangan.anggota_id', $memberId)
            ->where('transaksi_keuangan.jenis_transaksi', 'pemasukan')
            ->where('transaksi_keuangan.dana_kas', 'denda')
            ->orderBy('transaksi_keuangan.tanggal_transaksi', 'DESC')
            ->limit(20)
            ->get()->getResultArray();

        return array_map(function ($r) {
            return [
                'id' => $r['id'],
                'tanggal' => $r['tanggal_transaksi'],
                'nominal' => (int) $r['jumlah_pemasukan'],
                'keterangan' => $r['deskripsi'],
                'kode_nota' => $r['kode_nota'] ?? null,
                'nota_id' => $r['nota_id'] ?? null,
            ];
        }, $results);
    }

    /**
     * Get payments for specific fine
     */
    private function getPembayaranDenda(int $fineId, string $source): array
    {
        $db = \Config\Database::connect();

        // This would need to be linked via transaksi_keuangan
        // For now, return empty - can be enhanced later
        return [];
    }

    /**
     * Get rotation queue position
     */
    private function getAntreanRotasi(int $memberId, int $memberNomorAbsen): array
    {
        $db = \Config\Database::connect();

        $jenisRotasi = ['mekemit', 'nunas', 'malang', 'pesuan-ambu'];
        $result = [];

        foreach ($jenisRotasi as $jenis) {
            // Get pointer for this rotation type
            $pointer = $this->penunjukRotasiModel
                ->where('jenis_rotasi_kode', $jenis)
                ->first();

            $pointerAbsen = (int) ($pointer['nomor_absen_terakhir'] ?? 0);

            // Calculate position
            $allMembers = $db->table('anggota')
                ->select('id, nomor_absen')
                ->where('status_aktif', 1)
                ->where('status_pending', 0)
                ->where('jabatan !=', 'Kelian')
                ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
                ->get()->getResultArray();

            $position = 0;
            $totalMembers = count($allMembers);

            // Count members between pointer and this member
            $inFront = 0;
            foreach ($allMembers as $m) {
                $absen = (int) $m['nomor_absen'];
                if ($absen > $pointerAbsen && $absen <= $memberNomorAbsen) {
                    $inFront++;
                } elseif ($pointerAbsen >= $memberNomorAbsen && $absen > $pointerAbsen) {
                    $inFront++;
                } elseif ($pointerAbsen >= $memberNomorAbsen && $absen <= $memberNomorAbsen && $absen > $pointerAbsen) {
                    // Wrapped around
                } elseif ($absen > $pointerAbsen || $absen <= $memberNomorAbsen) {
                    if ($absen > $pointerAbsen) $inFront++;
                    if ($absen <= $memberNomorAbsen) $inFront++;
                }
            }

            // Simple position calculation
            foreach ($allMembers as $i => $m) {
                $absen = (int) $m['nomor_absen'];
                if ($absen > $pointerAbsen) {
                    $position++;
                }
                if ($absen == $memberNomorAbsen) {
                    break;
                }
            }

            $result[$jenis] = [
                'posisi' => $position + 1,
                'total' => $totalMembers,
                'pointer_absen' => $pointerAbsen,
            ];
        }

        return $result;
    }

    /**
     * Get list of rotation schedules for member
     */
    private function getDaftarJadwalRotasi(int $memberId, string $jenis): array
    {
        $today = date('Y-m-d');

        $results = $this->rotasiModel
            ->select('rotasi.*, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.sesi_ke, jadwal_rotasi.denda_dasar')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('jadwal_rotasi.jenis_rotasi_kode', $jenis)
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'DESC')
            ->findAll(20);

        return array_map(function ($r) use ($today) {
            $isPast = $r['tanggal_rotasi'] < $today;
            return [
                'id' => $r['id'],
                'tanggal' => $r['tanggal_rotasi'],
                'sesi' => $r['sesi_ke'],
                'denda_dasar' => (int) $r['denda_dasar'],
                'status' => $r['status'],
                'denda_diperoleh' => (int) $r['denda_diperoleh'],
                'is_past' => $isPast,
            ];
        }, $results);
    }

    /**
     * Quick search for member status on landing page (no login session set)
     */
    public function quickSearch()
    {
        $nomorAbsen = trim($this->request->getGet('nomor_absen') ?? '');
        $nomorTelepon = trim($this->request->getGet('nomor_telepon') ?? '');


        if (empty($nomorAbsen) || empty($nomorTelepon)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nomor Absen dan Nomor Telepon wajib diisi.'
            ]);
        }

        $member = $this->anggotaModel
            ->where('nomor_absen', $nomorAbsen)
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->first();

        if (!$member) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nomor Absen tidak ditemukan atau anggota tidak aktif.'
            ]);
        }

        // Verify phone number (normalize format)
        $storedPhone = preg_replace('/[^0-9]/', '', $member['nomor_telepon'] ?? '');
        $inputPhone = preg_replace('/[^0-9]/', '', $nomorTelepon);

        $phoneMatch = false;
        if (strlen($storedPhone) >= 10 && strlen($inputPhone) >= 10) {
            $storedLast10 = substr($storedPhone, -10);
            $inputLast10 = substr($inputPhone, -10);
            if ($storedLast10 === $inputLast10) {
                $phoneMatch = true;
            }
        } elseif ($storedPhone === $inputPhone) {
            $phoneMatch = true;
        }

        if (!$phoneMatch) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nomor telepon tidak cocok dengan data kami.'
            ]);
        }

        $memberId = (int) $member['id'];
        $dendaTotal = $this->getTotalDenda($memberId);

        $jadwalNunas = $this->getJadwalRotasiTerdekat($memberId, 'nunas');
        $jadwalMekemit = $this->getJadwalRotasiTerdekat($memberId, 'mekemit');
        $jadwalMalang = $this->getJadwalRotasiTerdekat($memberId, 'malang');
        $jadwalPesuan = $this->getJadwalRotasiTerdekat($memberId, 'pesuan-ambu');
        $antrean = $this->getAntreanRotasi($memberId, (int)$member['nomor_absen']);

        // Format date values to readable format
        $formatJadwal = function($j) {
            if (!$j) return null;
            return [
                'tanggal' => date('d M Y', strtotime($j['tanggal'])),
                'hari_lagi' => $j['hari_lagi'],
                'denda' => $j['denda']
            ];
        };

        return $this->response->setJSON([
            'success' => true,
            'member' => [
                'nama_lengkap' => $member['nama_lengkap'],
                'nomor_absen' => $member['nomor_absen'],
                'jabatan' => $member['jabatan']
            ],
            'dendaTotal' => [
                'total' => number_format($dendaTotal['total'], 0, ',', '.'),
                'denda_kegiatan' => number_format($dendaTotal['denda_kegiatan'], 0, ',', '.'),
                'denda_rotasi' => number_format($dendaTotal['denda_rotasi'], 0, ',', '.')
            ],
            'jadwalNunas' => $formatJadwal($jadwalNunas),
            'jadwalMekemit' => $formatJadwal($jadwalMekemit),
            'jadwalMalang' => $formatJadwal($jadwalMalang),
            'jadwalPesuan' => $formatJadwal($jadwalPesuan),
            'antrean' => $antrean
        ]);
    }
}