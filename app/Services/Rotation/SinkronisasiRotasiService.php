<?php namespace App\Services\Rotation;

use App\Models\Rotation\RotasiModel;
use App\Models\Rotation\JadwalRotasiModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Services\Core\PembuatKode;
use Config\Database;

class SinkronisasiRotasiService
{
    protected RotasiModel $rotasiModel;
    protected JadwalRotasiModel $jadwalModel;
    protected KehadiranRotasiModel $kehadiranRotasiModel;

    public function __construct()
    {
        $this->rotasiModel = new RotasiModel();
        $this->jadwalModel = new JadwalRotasiModel();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
    }

    /**
     * Backfill kehadiran_rotasi untuk semua rotasi yang belum tersinkronisasi.
     * Mengembalikan statistik jumlah record yang di-backfill per jenis rotasi.
     */
    public function backfillKehadiranRotasi(): array
    {
        $db = Database::connect();
        $db->transStart();

        try {
            // Ambil semua rotasi yang belum punya kehadiran_rotasi
            $builder = $db->table('rotasi');
            $rotasiList = $builder
                ->select('rotasi.id as rotasi_id, rotasi.status, rotasi.denda_diperoleh, rotasi.jadwal_rotasi_id, jadwal_rotasi.jenis_rotasi_kode, jadwal_rotasi.denda_dasar, jadwal_rotasi.tanggal_rotasi')
                ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
                ->join('kehadiran_rotasi', 'kehadiran_rotasi.rotasi_id = rotasi.id', 'left')
                ->where('kehadiran_rotasi.id IS NULL')
                ->get()
                ->getResultArray();

            if (empty($rotasiList)) {
                $db->transComplete();
                return [
                    'success' => true,
                    'message' => 'Semua rotasi sudah tersinkronisasi. Tidak ada data yang perlu di-backfill.',
                    'total' => 0,
                    'detail' => [],
                ];
            }

            $stats = [];
            $totalInserted = 0;

            foreach ($rotasiList as $r) {
                $rotasiId = (int) $r['rotasi_id'];
                $status = (string) ($r['status'] ?? 'Menunggu');
                $jenis = (string) ($r['jenis_rotasi_kode'] ?? 'unknown');
                $dendaDasar = (int) ($r['denda_dasar'] ?? 0);
                $dendaDiperoleh = (int) ($r['denda_diperoleh'] ?? 0);

                // Tentukan denda final
                $dendaFinal = 0;
                if ($status === 'Tidak Hadir') {
                    $dendaFinal = $dendaDiperoleh > 0 ? $dendaDiperoleh : $dendaDasar;
                } elseif ($status === 'Menunggu') {
                    $dendaFinal = 0; // Belum ditentukan
                }

                // Tentukan status pembayaran
                $statusPembayaran = $dendaFinal > 0 ? 'belum_bayar' : 'lunas';

                $this->kehadiranRotasiModel->insert([
                    'kode_kehadiran' => PembuatKode::generate('KHR', 'kehadiran_rotasi', 'kode_kehadiran'),
                    'rotasi_id' => $rotasiId,
                    'status_kehadiran' => $status,
                    'streak_absen' => 0,
                    'pengali' => 1,
                    'jumlah_denda' => $dendaFinal,
                    'status_pembayaran' => $statusPembayaran,
                    'jumlah_dibayar' => 0,
                    'sisa' => $dendaFinal,
                ]);

                $totalInserted++;
                if (!isset($stats[$jenis])) {
                    $stats[$jenis] = 0;
                }
                $stats[$jenis]++;
            }

            $db->transComplete();

            // Format pesan detail
            $detailLines = [];
            foreach ($stats as $jenis => $count) {
                $detailLines[] = ucwords(str_replace('-', ' ', $jenis)) . ": {$count} record";
            }

            return [
                'success' => true,
                'message' => "Berhasil sinkronisasi {$totalInserted} record kehadiran rotasi.",
                'total' => $totalInserted,
                'detail' => $detailLines,
            ];

        } catch (\Throwable $e) {
            $db->transRollback();
            return [
                'success' => false,
                'message' => 'Gagal sinkronisasi: ' . $e->getMessage(),
                'total' => 0,
                'detail' => [],
            ];
        }
    }
}
