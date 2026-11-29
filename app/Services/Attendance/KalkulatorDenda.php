<?php namespace App\Services\Attendance;

use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Rotation\RotasiModel;
use App\Models\Attendance\DendaAmbuTrackingModel;
use App\Models\Master\AnggotaModel;

class KalkulatorDenda
{
    protected $kehadiranModel;
    protected $rotasiModel;
    protected $dendaAmbuModel;
    protected $anggotaModel;

    public function __construct()
    {
        $this->kehadiranModel = new KehadiranRotasiModel();
        $this->rotasiModel = new RotasiModel();
        $this->dendaAmbuModel = new DendaAmbuTrackingModel();
        $this->anggotaModel = new AnggotaModel();
    }

    /**
     * Cek apakah anggota masih dalam masa free denda (bebas denda hingga akhir bulan berikutnya dari tanggal gabung)
     */
    protected function isFreeDendaPeriod($anggota_id, $eventDate = null)
    {
        $anggota = $this->anggotaModel->find($anggota_id);
        if (!$anggota || empty($anggota['status_aktif'])) {
            return false;
        }

        $dateJoined = $anggota['tanggal_gabung'] ?? null;
        if (!$dateJoined) {
            return false;
        }

        $joinedDate = new \DateTime($dateJoined);
        $targetDate = $eventDate ? new \DateTime($eventDate) : new \DateTime();
        
        $freeUntil = (clone $joinedDate)->modify('first day of next month')->modify('last day of this month')->setTime(23, 59, 59);

        return $targetDate <= $freeUntil;
    }

    /**
     * Hitung denda berdasarkan jenis rotasi
     * - mekemit/nunas: denda uang
     * - malang: pembagian barang (no denda)
     * - pesuan-ambu: denda ambu dengan geometric progression
     */
    public function hitung($anggota_id, $jenis_rotasi_kode, $status_kehadiran, 
                          $denda_dasar, $maksimal_kelipatan = 10, $rotasi_id = null)
    {
        // Cek free denda period untuk member baru
        if ($this->isFreeDendaPeriod($anggota_id)) {
            return [
                'jumlah_denda' => 0,
                'jenis_denda' => 'uang',
                'streak_absen' => 0,
                'pengali' => 1,
                'denda_ambu' => 0,
                'keterangan' => 'Free denda period (1 bulan pertama)',
                'is_free_period' => true
            ];
        }

        // Malang penjor - pembagian barang, tidak ada denda
        if ($jenis_rotasi_kode === 'malang') {
            return [
                'jumlah_denda' => 0,
                'jenis_denda' => 'barang',
                'streak_absen' => 0,
                'pengali' => 1,
                'denda_ambu' => 0
            ];
        }

        // Pesauan ambu - denda ambu dengan geometric progression
        if ($jenis_rotasi_kode === 'pesuan-ambu') {
            return $this->hitungDendaAmbu($anggota_id, $status_kehadiran, $rotasi_id);
        }

        // Mekemit dan nunas - denda uang (existing logic)
        return $this->hitungDendaUang($anggota_id, $jenis_rotasi_kode, $status_kehadiran, 
                                     $denda_dasar, $maksimal_kelipatan);
    }

    /**
     * Hitung denda uang untuk mekemit dan nunas
     */
    private function hitungDendaUang($anggota_id, $jenis_rotasi_kode, $status_kehadiran, 
                                    $denda_dasar, $maksimal_kelipatan = 10)
    {
        // Tidak ada denda untuk Hadir/Membawa
        if ($status_kehadiran === 'Hadir' || $status_kehadiran === 'Membawa') {
            return [
                'jumlah_denda' => 0,
                'jenis_denda' => 'uang',
                'streak_absen' => 0,
                'pengali' => 1,
                'denda_ambu' => 0
            ];
        }

        // Cari riwayat terakhir
        $riwayat = $this->kehadiranModel
            ->select('kehadiran_rotasi.*, rotasi.anggota_id, jadwal_rotasi.jenis_rotasi_kode')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('rotasi.anggota_id', $anggota_id)
            ->where('jadwal_rotasi.jenis_rotasi_kode', $jenis_rotasi_kode)
            ->orderBy('kehadiran_rotasi.created_at', 'DESC')
            ->first();

        $streak_baru = 1;

        // Cek pelanggaran berturut-turut
        if ($riwayat && $riwayat['status_kehadiran'] !== 'Hadir' && 
            $riwayat['status_kehadiran'] !== 'Membawa') {
            $streak_baru = $riwayat['streak_absen'] + 1;
        }

        // Hitung pengali
        $pengali = ceil($streak_baru / 2);
        $pengali = min($pengali, $maksimal_kelipatan);

        // Hitung total denda
        $jumlah_denda = $denda_dasar * $pengali;

        return [
            'jumlah_denda' => $jumlah_denda,
            'jenis_denda' => 'uang',
            'streak_absen' => $streak_baru,
            'pengali' => $pengali,
            'denda_ambu' => 0
        ];
    }

    /**
     * Hitung denda ambu dengan geometric progression
     * - Jika membawa: denda = 0
     * - Jika tidak membawa pertama: denda = 2
     * - Jika tidak membawa kedua: denda = 4
     * - Jika tidak membawa ketiga: denda = 8
     * - Dan seterusnya (2^n)
     */
    private function hitungDendaAmbu($anggota_id, $status_kehadiran, $rotasi_id)
    {
        // Jika membawa, tidak ada denda
        if ($status_kehadiran === 'membawa') {
            return [
                'jumlah_denda' => 0,
                'jenis_denda' => 'ambu',
                'streak_absen' => 0,
                'pengali' => 1,
                'denda_ambu' => 0
            ];
        }

        // Cek riwayat denda ambu untuk anggota ini
        $riwayatTerakhir = $this->dendaAmbuModel
            ->where('anggota_id', $anggota_id)
            ->where('status_pembawaan', 'tidak_membawa')
            ->orderBy('urutan_ketidakhadiran', 'DESC')
            ->first();

        $urutan_baru = 1;
        if ($riwayatTerakhir) {
            $urutan_baru = $riwayatTerakhir['urutan_ketidakhadiran'] + 1;
        }

        // Hitung denda dengan geometric progression: 2^urutan
        $denda_ambu = pow(2, $urutan_baru);

        return [
            'jumlah_denda' => 0, // Tidak ada denda uang
            'jenis_denda' => 'ambu',
            'streak_absen' => $urutan_baru,
            'pengali' => $denda_ambu,
            'denda_ambu' => $denda_ambu,
            'urutan_ketidakhadiran' => $urutan_baru
        ];
    }

    /**
     * Hitung jumlah orang yang dibutuhkan untuk pesauan ambu
     * Mempertimbangkan orang yang sudah punya denda ambu
     */
    public function hitungKebutuhanOrangAmbu($jumlah_ambu_target)
    {
        $db = \Config\Database::connect();
        
        // Cari orang yang sudah punya denda ambu aktif
        $dendaAktif = $db->table('denda_ambu_tracking')
            ->select('anggota_id, denda_ambu')
            ->where('status_pembawaan', 'tidak_membawa')
            ->get()
            ->getResultArray();

        $total_ambu_dari_denda = 0;
        $anggota_dengan_denda = [];
        
        foreach ($dendaAktif as $d) {
            $total_ambu_dari_denda += $d['denda_ambu'];
            $anggota_dengan_denda[] = $d['anggota_id'];
        }

        // Hitung berapa orang baru yang dibutuhkan
        $sisa_kebutuhan = $jumlah_ambu_target - $total_ambu_dari_denda;
        
        return [
            'jumlah_ambu_target' => $jumlah_ambu_target,
            'total_ambu_dari_denda' => $total_ambu_dari_denda,
            'sisa_kebutuhan' => max(0, $sisa_kebutuhan),
            'jumlah_orang_dengan_denda' => count($anggota_dengan_denda),
            'anggota_dengan_denda' => $anggota_dengan_denda
        ];
    }

    /**
     * Simpan tracking denda ambu
     */
    public function simpanTrackingDendaAmbu($anggota_id, $rotasi_id, $status_pembawaan, $denda_ambu, $urutan_ketidakhadiran)
    {
        $this->dendaAmbuModel->insert([
            'anggota_id' => $anggota_id,
            'rotasi_id' => $rotasi_id,
            'jumlah_ambu_dibutuhkan' => 1,
            'status_pembawaan' => $status_pembawaan,
            'denda_ambu' => $denda_ambu,
            'urutan_ketidakhadiran' => $urutan_ketidakhadiran,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}