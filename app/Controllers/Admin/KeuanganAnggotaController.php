<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Master\AnggotaModel;
use App\Models\Finance\KeuanganAnggotaModel;
use App\Services\Finance\KeuanganAnggotaService;
use App\Services\Report\LaporanService;
use App\Services\Report\PdfExportService;
use App\Services\Report\ExcelExportService;
use App\Services\Attendance\DendaService;
use App\Services\Finance\KeuanganService;

class KeuanganAnggotaController extends BaseController
{
    protected $anggotaModel;
    protected $keuanganAnggotaModel;
    protected $keuanganAnggotaService;
    protected $laporanService;
    protected $dendaService;
    protected $keuanganService;
    protected $anggotaService;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
        $this->keuanganAnggotaModel = new KeuanganAnggotaModel();
        $this->keuanganAnggotaService = new KeuanganAnggotaService();
        $this->laporanService = new LaporanService();
        $this->dendaService = new DendaService();
        $this->keuanganService = new KeuanganService();
        $this->anggotaService = new \App\Services\Member\AnggotaService();
    }

    public function index()
    {
        $db = \Config\Database::connect();

        // --- Ambil data denda dan pinjaman sekali untuk semua anggota ---
        $kegiatanSisa = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(sisa) as sisa')
            ->where('sisa >', 0)
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $rotasiSisa = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id, SUM(kehadiran_rotasi.sisa) as sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('kehadiran_rotasi.sisa >', 0)
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();

        $pinjamanSisa = $db->table('pinjaman')
            ->select('anggota_id, SUM(sisa_tagihan) as sisa')
            ->where('status', 'aktif')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $dendaMap = [];
        $pinjamanMap = [];
        foreach ($kegiatanSisa as $k) {
            $mid = (int) $k['anggota_id'];
            $dendaMap[$mid]['kegiatan'] = (int) $k['sisa'];
            $dendaMap[$mid]['total'] = ($dendaMap[$mid]['total'] ?? 0) + (int) $k['sisa'];
        }
        foreach ($rotasiSisa as $r) {
            $mid = (int) $r['anggota_id'];
            $dendaMap[$mid]['rotasi'] = (int) $r['sisa'];
            $dendaMap[$mid]['total'] = ($dendaMap[$mid]['total'] ?? 0) + (int) $r['sisa'];
        }
        foreach ($pinjamanSisa as $p) {
            $mid = (int) $p['anggota_id'];
            $pinjamanMap[$mid] = (int) $p['sisa'];
        }

        // Helper untuk enrich anggota dengan data keuangan
        $enrich = function ($anggota) use ($dendaMap, $pinjamanMap) {
            $list = [];
            foreach ($anggota as $a) {
                $mid = (int) $a['id'];
                $list[] = array_merge($a, [
                    'total_denda' => $dendaMap[$mid]['total'] ?? 0,
                    'denda_kegiatan' => $dendaMap[$mid]['kegiatan'] ?? 0,
                    'denda_rotasi' => $dendaMap[$mid]['rotasi'] ?? 0,
                    'sisa_pinjaman' => $pinjamanMap[$mid] ?? 0,
                    'saldo_total' => (float) ($a['saldo_total'] ?? 0),
                    'saldo_kredit' => (float) ($a['saldo_kredit'] ?? 0),
                    'total_denda_sudah_bayar' => (float) ($a['total_denda_sudah_bayar'] ?? 0),
                ]);
            }
            return $list;
        };

        // 1. Anggota Aktif - Urutkan berdasarkan nomor_absen (numerik)
        $anggotaAktif = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        // 2. Anggota Arsip (nonaktif) - Urutkan berdasarkan nomor_absen (numerik)
        $anggotaArsip = $this->anggotaModel
            ->where('status_aktif', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        $data['anggotaAktif'] = $enrich($anggotaAktif);
        $data['anggotaArsip'] = $enrich($anggotaArsip);
        $data['title'] = 'Dashboard Keuangan Anggota';
        return $this->renderView('keuangan-anggota/dashboard', $data);
    }

    public function formBayarDenda($memberId)
    {
        $memberId = (int) $memberId;
        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rincianDenda = $this->dendaService->dapatkanDendaBelumBayar($memberId);
        $totalFine = array_sum(array_column($rincianDenda, 'sisa'));

        return $this->renderView('keuangan-anggota/bayar_denda', [
            'title' => 'Pembayaran Denda',
            'anggota' => $member,
            'totalDenda' => $totalFine,
            'rincianDenda' => $rincianDenda,
        ]);
    }

    public function bayarDenda()
    {
        $memberId = (int) ($this->request->getPost('anggota_id') ?? 0);
        $amount = (int) str_replace('.', '', (string) ($this->request->getPost('jumlah') ?? '0'));
        $description = (string) ($this->request->getPost('keterangan') ?? '');

        // Gunakan DendaService::bayarDenda untuk pembayaran FIFO denda kehadiran/rotasi global
        $operatorId = (int) (session()->get('id') ?? session()->get('user_id') ?? 0);
        $res = $this->dendaService->bayarDenda($memberId, $amount, $description, $operatorId);
        
        if ($this->request->isAJAX()) {
            return $this->response->setJSON($res);
        }

        if (!($res['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $res['message'] ?? 'Gagal memproses pembayaran');
        }

        return redirect()->to('admin/keuangan-anggota')->with('success', 'Pembayaran denda berhasil diproses');
    }

    public function formBayarPinjaman($memberId)
    {
        $memberId = (int) $memberId;
        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();
        $pinjaman = $db->table('pinjaman')
            ->where('anggota_id', $memberId)
            ->where('status', 'aktif')
            ->get()->getResultArray();

        return $this->renderView('keuangan-anggota/bayar_pinjaman', [
            'title' => 'Pembayaran Pinjaman',
            'anggota' => $member,
            'pinjaman' => $pinjaman,
        ]);
    }

    public function bayarPinjaman()
    {
        $memberId = (int) ($this->request->getPost('anggota_id') ?? 0);
        $pinjamanId = (int) ($this->request->getPost('pinjaman_id') ?? 0);
        $amount = (int) str_replace('.', '', (string) ($this->request->getPost('nominal') ?? '0'));
        $description = (string) ($this->request->getPost('keterangan') ?? '');

        // Bayar tagihan pinjaman menggunakan keuangan service
        $res = $this->keuanganService->bayarPinjaman($pinjamanId, $amount, $description);
        if (!($res['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $res['message'] ?? 'Gagal memproses pembayaran pinjaman');
        }

        return redirect()->to('admin/keuangan-anggota')->with('success', 'Pembayaran pinjaman berhasil diproses');
    }

    public function riwayat()
    {
        $memberId = $this->request->getGet('anggota_id');
        $data['riwayat'] = [];
        $data['riwayat_rotasi'] = [];
        $data['riwayat_kegiatan'] = [];
        $data['riwayat_pembayaran'] = [];

        if ($memberId) {
            $db = \Config\Database::connect();

            // 1. Semua transaksi keuangan anggota
            $data['riwayat'] = $db->table('transaksi_keuangan')
                ->where('anggota_id', $memberId)
                ->orderBy('tanggal_transaksi', 'DESC')
                ->orderBy('id', 'DESC')
                ->get()->getResultArray();

            // 2. Denda rotasi (semua yang punya denda)
            $data['riwayat_rotasi'] = $db->table('kehadiran_rotasi')
                ->select('kehadiran_rotasi.*, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.jenis_rotasi_kode')
                ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
                ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
                ->where('rotasi.anggota_id', $memberId)
                ->where('kehadiran_rotasi.jumlah_denda >', 0)
                ->orderBy('jadwal_rotasi.tanggal_rotasi', 'DESC')
                ->get()->getResultArray();

            // 3. Denda kehadiran kegiatan (semua yang punya denda)
            $data['riwayat_kegiatan'] = $db->table('kehadiran_kegiatan')
                ->select('kehadiran_kegiatan.*, kegiatan.tanggal_kegiatan, kegiatan.nama_kegiatan, kegiatan.jenis_kegiatan')
                ->join('kegiatan', 'kegiatan.id = kehadiran_kegiatan.kegiatan_id')
                ->where('kehadiran_kegiatan.anggota_id', $memberId)
                ->where('kehadiran_kegiatan.jumlah_denda >', 0)
                ->orderBy('kegiatan.tanggal_kegiatan', 'DESC')
                ->get()->getResultArray();

            // 4. Riwayat pembayaran denda (transaksi pemasukan dana kas denda)
            $data['riwayat_pembayaran'] = $db->table('transaksi_keuangan')
                ->where('anggota_id', $memberId)
                ->where('jenis_transaksi', 'pemasukan')
                ->where('dana_kas', 'denda')
                ->orderBy('tanggal_transaksi', 'DESC')
                ->orderBy('id', 'DESC')
                ->get()->getResultArray();
        }

        $data['anggotaList'] = $this->anggotaModel
            ->where('status_aktif', 1)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        $data['title'] = 'Riwayat Keuangan Anggota';
        return $this->renderView('keuangan-anggota/riwayat', $data);
    }

    public function ringkasanDenda()
    {
        // Ambil anggota aktif saja
        $anggotaAktif = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        $db = \Config\Database::connect();

        // Ambil data denda dari kehadiran_rotasi dan kehadiran_kegiatan (hanya yang belum lunas/sisa > 0)
        $rotasiAll = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id as anggota_id, SUM(kehadiran_rotasi.jumlah_denda) as total_denda, SUM(kehadiran_rotasi.sisa) as total_sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();

        $kegiatanAll = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(jumlah_denda) as total_denda, SUM(sisa) as total_sisa')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        // Ambil data sudah bayar dari transaksi_keuangan (per anggota)
        $pembayaranDenda = $db->table('transaksi_keuangan')
            ->select('anggota_id, SUM(CAST(jumlah_pemasukan AS UNSIGNED)) as total_bayar')
            ->where('jenis_transaksi', 'pemasukan')
            ->where('dana_kas', 'denda')
            ->where('anggota_id IS NOT NULL')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        // Build maps - hanya anggota yang benar-benar punya pembayaran
        $pembayaranMap = [];
        foreach ($pembayaranDenda as $p) {
            $pembayaranMap[(int)$p['anggota_id']] = (int)($p['total_bayar'] ?? 0);
        }

        $totals = [];
        foreach ($rotasiAll as $r) {
            $mid = (int) $r['anggota_id'];
            $totals[$mid]['rotasi_denda'] = ($totals[$mid]['rotasi_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['rotasi_sisa'] = ($totals[$mid]['rotasi_sisa'] ?? 0) + (int) $r['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $r['total_sisa'];
        }
        foreach ($kegiatanAll as $k) {
            $mid = (int) $k['anggota_id'];
            $totals[$mid]['kegiatan_denda'] = ($totals[$mid]['kegiatan_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['kegiatan_sisa'] = ($totals[$mid]['kegiatan_sisa'] ?? 0) + (int) $k['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $k['total_sisa'];
        }

        $data['anggotaList'] = $this->enrichDendaAnggota($anggotaAktif, $totals, $pembayaranMap);

        // Ambil data anggota arsip (untuk tabel terpisah)
        $anggotaArsip = $this->anggotaModel
            ->where('status_aktif', 0)
            ->orderBy('nama_lengkap', 'ASC')
            ->findAll();

        $data['anggotaArsipList'] = $this->enrichDendaAnggota($anggotaArsip, $totals, $pembayaranMap);
        $data['title'] = 'Ringkasan Denda Anggota';
        return $this->renderView('keuangan-anggota/ringkasan-denda', $data);
    }

    /**
     * Enrich data anggota dengan rincian denda terperinci dan seimbang (balance)
     */
    private function enrichDendaAnggota(array $anggotaList, array $totals, array $pembayaranMap): array
    {
        $result = [];
        foreach ($anggotaList as $a) {
            $mid = (int) $a['id'];
            $totalDenda = (int) ($totals[$mid]['total_denda'] ?? 0);
            $kegiatanDenda = (int) ($totals[$mid]['kegiatan_denda'] ?? 0);
            $rotasiDenda = (int) ($totals[$mid]['rotasi_denda'] ?? 0);

            $kegiatanDibayar = (int) (($totals[$mid]['kegiatan_denda'] ?? 0) - ($totals[$mid]['kegiatan_sisa'] ?? 0));
            $rotasiDibayar = (int) (($totals[$mid]['rotasi_denda'] ?? 0) - ($totals[$mid]['rotasi_sisa'] ?? 0));
            $pemotonganDenda = max(0, $kegiatanDibayar + $rotasiDibayar);

            // Uang tunai disetor dari transaksi_keuangan
            $uangDisetor = (int) ($pembayaranMap[$mid] ?? 0);
            if ($uangDisetor === 0 && $pemotonganDenda > 0) {
                $uangDisetor = $pemotonganDenda;
            }

            // Saldo kredit dari kelebihan bayar
            $saldoKredit = (float) ($a['saldo_kredit'] ?? 0);
            if ($uangDisetor > $pemotonganDenda) {
                $saldoKredit = max($saldoKredit, (float) ($uangDisetor - $pemotonganDenda));
            }

            $totalSisa = max(0, $totalDenda - $pemotonganDenda);

            $result[] = array_merge($a, [
                'total_denda' => $totalDenda,
                'denda_kegiatan_total' => $kegiatanDenda,
                'denda_rotasi_total' => $rotasiDenda,
                'denda_kegiatan_dibayar' => $kegiatanDibayar,
                'denda_rotasi_dibayar' => $rotasiDibayar,
                'pemotongan_denda' => $pemotonganDenda,
                'jumlah_bayar_disetor' => $uangDisetor,
                'saldo_kredit' => $saldoKredit,
                'total_denda_sudah_bayar' => $pemotonganDenda,
                'total_denda_belum_bayar' => $totalSisa,
            ]);
        }
        return $result;
    }

    /**
     * Sync data denda dari transaksi_keuangan ke tabel kehadiran
     * Memperbaiki ketidaksesuaian antara pembayaran di transaksi dan tabel kehadiran
     */
    public function syncDenda()
    {
        $db = \Config\Database::connect();

        // Dapatkan semua anggota yang memiliki denda (di kegiatan atau rotasi)
        $anggotaIds = [];
        $kegiatanMembers = $db->table('kehadiran_kegiatan')->select('anggota_id')->groupBy('anggota_id')->get()->getResultArray();
        $rotasiMembers = $db->table('kehadiran_rotasi')->select('rotasi.anggota_id')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')->groupBy('rotasi.anggota_id')->get()->getResultArray();

        foreach ($kegiatanMembers as $k) $anggotaIds[] = $k['anggota_id'];
        foreach ($rotasiMembers as $r) $anggotaIds[] = $r['anggota_id'];
        $anggotaIds = array_unique(array_filter($anggotaIds));

        if (empty($anggotaIds)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => "Tidak ada data yang perlu di-sync.",
                'results' => []
            ]);
        }

        // Ambil semua pembayaran denda per anggota
        $pembayaran = $db->table('transaksi_keuangan')
            ->select('anggota_id, SUM(CAST(jumlah_pemasukan AS UNSIGNED)) as total_bayar')
            ->where('jenis_transaksi', 'pemasukan')
            ->where('dana_kas', 'denda')
            ->whereIn('anggota_id', $anggotaIds)
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $pembayaranMap = [];
        foreach ($pembayaran as $p) {
            $pembayaranMap[$p['anggota_id']] = (int)$p['total_bayar'];
        }

        $syncCount = 0;
        $results = [];

        foreach ($anggotaIds as $anggotaId) {
            $anggotaId = (int)$anggotaId;
            $totalBayarTrx = $pembayaranMap[$anggotaId] ?? 0;

            // Ambil semua record kehadiran_rotasi untuk anggota ini
            $rotasi = $db->table('kehadiran_rotasi')
                ->select('kehadiran_rotasi.id, kehadiran_rotasi.jumlah_denda, kehadiran_rotasi.jumlah_dibayar, kehadiran_rotasi.sisa')
                ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
                ->where('rotasi.anggota_id', $anggotaId)
                ->orderBy('kehadiran_rotasi.id', 'ASC')
                ->get()->getResultArray();

            // Ambil semua record kehadiran_kegiatan untuk anggota ini
            $kegiatan = $db->table('kehadiran_kegiatan')
                ->select('id, jumlah_denda, jumlah_dibayar, sisa')
                ->where('anggota_id', $anggotaId)
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();

            // Hitung total denda
            $totalDendaRotasi = array_sum(array_column($rotasi, 'jumlah_denda'));
            $totalDendaKegiatan = array_sum(array_column($kegiatan, 'jumlah_denda'));
            $totalDenda = $totalDendaRotasi + $totalDendaKegiatan;

            // Hitung total sudah dibayar saat ini
            $totalDibayarSaatIni = array_sum(array_column($rotasi, 'jumlah_dibayar'))
                + array_sum(array_column($kegiatan, 'jumlah_dibayar'));

            // Sisa seharusnya
            $sisaSeharusnya = $totalDenda - $totalBayarTrx;

            // Jika ada perbedaan, sync
            if ($totalDibayarSaatIni != $totalBayarTrx) {
                $sisaBayar = $totalBayarTrx;
                $updatedCount = 0;

                // Update rotasi
                foreach ($rotasi as $item) {
                    $denda = (int)$item['jumlah_denda'];
                    if ($sisaBayar >= $denda) {
                        $newDibayar = $denda;
                        $newSisa = 0;
                        $newStatus = 'lunas';
                        $sisaBayar -= $denda;
                    } else {
                        $newDibayar = $sisaBayar;
                        $newSisa = $denda - $sisaBayar;
                        $newStatus = ($newSisa > 0) ? 'sebagian' : 'lunas';
                        $sisaBayar = 0;
                    }

                    if ((int)$item['jumlah_dibayar'] != $newDibayar || (int)$item['sisa'] != $newSisa) {
                        $db->table('kehadiran_rotasi')->update([
                            'jumlah_dibayar' => $newDibayar,
                            'sisa' => $newSisa,
                            'status_pembayaran' => $newStatus
                        ], ['id' => $item['id']]);
                        $updatedCount++;
                    }
                }

                // Update kegiatan
                foreach ($kegiatan as $item) {
                    $denda = (int)$item['jumlah_denda'];
                    if ($sisaBayar >= $denda) {
                        $newDibayar = $denda;
                        $newSisa = 0;
                        $newStatus = 'lunas';
                        $sisaBayar -= $denda;
                    } else {
                        $newDibayar = $sisaBayar;
                        $newSisa = $denda - $sisaBayar;
                        $newStatus = ($newSisa > 0) ? 'sebagian' : 'lunas';
                        $sisaBayar = 0;
                    }

                    if ((int)$item['jumlah_dibayar'] != $newDibayar || (int)$item['sisa'] != $newSisa) {
                        $db->table('kehadiran_kegiatan')->update([
                            'jumlah_dibayar' => $newDibayar,
                            'sisa' => $newSisa,
                            'status_pembayaran' => $newStatus
                        ], ['id' => $item['id']]);
                        $updatedCount++;
                    }
                }

                if ($updatedCount > 0) {
                    $results[] = [
                        'anggota_id' => $anggotaId,
                        'total_denda' => $totalDenda,
                        'total_bayar' => $totalBayarTrx,
                        'sisa_baru' => $sisaSeharusnya,
                        'updated' => $updatedCount
                    ];
                    $syncCount++;
                }
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => "Sinkronisasi selesai. $syncCount anggota di-sync.",
            'results' => $results
        ]);
    }

    /**
     * Refresh nomor absen untuk anggota aktif (auto-renumber 1..N)
     */
    public function refreshNomorAbsen()
    {
        $result = $this->anggotaService->refreshNomorAbsen();
        return $this->response->setJSON($result);
    }

    public function exportRingkasanDendaPdf()
    {
        $anggotaAktif = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        $anggotaArsip = $this->anggotaModel
            ->where('status_aktif', 0)
            ->orderBy('nama_lengkap', 'ASC')
            ->findAll();

        $db = \Config\Database::connect();

        // Ambil data denda dari kehadiran_rotasi dan kehadiran_kegiatan (semua anggota)
        $rotasiAll = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id as anggota_id, SUM(kehadiran_rotasi.jumlah_denda) as total_denda, SUM(kehadiran_rotasi.sisa) as total_sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();
        $kegiatanAll = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(jumlah_denda) as total_denda, SUM(sisa) as total_sisa')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        // Ambil data sudah bayar dari transaksi_keuangan (per anggota)
        $pembayaranDenda = $db->table('transaksi_keuangan')
            ->select('anggota_id, SUM(CAST(jumlah_pemasukan AS UNSIGNED)) as total_bayar')
            ->where('jenis_transaksi', 'pemasukan')
            ->where('dana_kas', 'denda')
            ->where('anggota_id IS NOT NULL')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $pembayaranMap = [];
        foreach ($pembayaranDenda as $p) {
            $pembayaranMap[(int)$p['anggota_id']] = (int)($p['total_bayar'] ?? 0);
        }

        $totals = [];
        foreach ($rotasiAll as $r) {
            $mid = (int) $r['anggota_id'];
            $totals[$mid]['rotasi_denda'] = ($totals[$mid]['rotasi_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['rotasi_sisa'] = ($totals[$mid]['rotasi_sisa'] ?? 0) + (int) $r['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $r['total_sisa'];
        }
        foreach ($kegiatanAll as $k) {
            $mid = (int) $k['anggota_id'];
            $totals[$mid]['kegiatan_denda'] = ($totals[$mid]['kegiatan_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['kegiatan_sisa'] = ($totals[$mid]['kegiatan_sisa'] ?? 0) + (int) $k['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $k['total_sisa'];
        }

        // Build list anggota aktif & arsip dengan enrichDendaAnggota
        $anggotaList = $this->enrichDendaAnggota($anggotaAktif, $totals, $pembayaranMap);
        $anggotaArsipList = $this->enrichDendaAnggota($anggotaArsip, $totals, $pembayaranMap);

        // 1. Ambil Pinjaman Lengkap
        $pinjamanList = $db->table('pinjaman p')
            ->select('p.*, a.nama_lengkap, a.nomor_absen, a.kode_anggota')
            ->join('anggota a', 'a.id = p.anggota_id', 'left')
            ->orderBy('p.tanggal_transaksi', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->get()->getResultArray();

        // 2. Ambil Semua Transaksi Keuangan (Buku Kas / Uang Masuk & Keluar)
        $transaksiList = $db->table('transaksi_keuangan t')
            ->select('t.*, a.nama_lengkap as nama_anggota, a.nomor_absen')
            ->join('anggota a', 'a.id = t.anggota_id', 'left')
            ->orderBy('t.tanggal_transaksi', 'ASC')
            ->orderBy('t.id', 'ASC')
            ->get()->getResultArray();

        // 3. Ambil Riwayat Pembayaran Denda
        $pembayaranDendaList = $db->table('transaksi_keuangan t')
            ->select('t.*, a.nama_lengkap, a.nomor_absen')
            ->join('anggota a', 'a.id = t.anggota_id', 'left')
            ->where('t.dana_kas', 'denda')
            ->where('t.jenis_transaksi', 'pemasukan')
            ->orderBy('t.tanggal_transaksi', 'DESC')
            ->orderBy('t.id', 'DESC')
            ->get()->getResultArray();

        // 4. Hitung Summary Lengkap (Dijamin Balance)
        $totalPemasukan = (float)($db->table('transaksi_keuangan')->selectSum('jumlah_pemasukan')->get()->getRowArray()['jumlah_pemasukan'] ?? 0);
        $totalPengeluaran = (float)($db->table('transaksi_keuangan')->selectSum('jumlah_pengeluaran')->get()->getRowArray()['jumlah_pengeluaran'] ?? 0);
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $totalPinjaman = (float)($db->table('pinjaman')->selectSum('jumlah_pinjaman')->get()->getRowArray()['jumlah_pinjaman'] ?? 0);
        $totalPinjamanBayar = (float)($db->table('pinjaman')->selectSum('jumlah_pembayaran')->get()->getRowArray()['jumlah_pembayaran'] ?? 0);
        $totalPinjamanSisa = (float)($db->table('pinjaman')->selectSum('sisa_tagihan')->get()->getRowArray()['sisa_tagihan'] ?? 0);

        $totalDendaAkumulasi = array_sum(array_column($anggotaList, 'total_denda'));
        $totalDendaDisetor = array_sum(array_column($anggotaList, 'jumlah_bayar_disetor'));
        $totalDendaDipotong = array_sum(array_column($anggotaList, 'pemotongan_denda'));
        $totalSaldoKredit = array_sum(array_column($anggotaList, 'saldo_kredit'));
        $totalDendaSisa = array_sum(array_column($anggotaList, 'total_denda_belum_bayar'));

        $summary = [
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo_kas' => $saldoKas,
            'total_pinjaman' => $totalPinjaman,
            'total_pinjaman_bayar' => $totalPinjamanBayar,
            'total_pinjaman_sisa' => $totalPinjamanSisa,
            'total_denda_akumulasi' => $totalDendaAkumulasi,
            'total_denda_disetor' => $totalDendaDisetor,
            'total_denda_dibayar' => $totalDendaDipotong,
            'total_saldo_kredit' => $totalSaldoKredit,
            'total_denda_sisa' => $totalDendaSisa,
            'total_anggota_aktif' => count($anggotaList),
        ];

        // 5. Kelian / Pengurus untuk Pengesahan
        $kelianList = $this->anggotaModel->getKelian();

        $pdfService = new PdfExportService();
        $filePath = $pdfService->exportRingkasanDenda($anggotaList, $anggotaArsipList, [
            'pinjamanList' => $pinjamanList,
            'transaksiList' => $transaksiList,
            'pembayaranDendaList' => $pembayaranDendaList,
            'summary' => $summary,
            'kelianList' => $kelianList,
        ]);

        $filename = 'Laporan_Keuangan_Organisasi_' . date('Ymd_His') . '.pdf';
        if (ob_get_length()) {
            ob_end_clean();
        }
        $fileContent = file_get_contents($filePath);
        return $this->response->download($filename, $fileContent)->setFileName($filename)->setContentType('application/pdf');
    }

    public function exportRingkasanDendaExcel()
    {
        $anggotaAktif = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        $anggotaArsip = $this->anggotaModel
            ->where('status_aktif', 0)
            ->orderBy('nama_lengkap', 'ASC')
            ->findAll();

        $db = \Config\Database::connect();

        // Ambil data denda dari kehadiran_rotasi dan kehadiran_kegiatan (semua anggota)
        $rotasiAll = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id as anggota_id, SUM(kehadiran_rotasi.jumlah_denda) as total_denda, SUM(kehadiran_rotasi.sisa) as total_sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();
        $kegiatanAll = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(jumlah_denda) as total_denda, SUM(sisa) as total_sisa')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        // Ambil data sudah bayar dari transaksi_keuangan (per anggota)
        $pembayaranDenda = $db->table('transaksi_keuangan')
            ->select('anggota_id, SUM(CAST(jumlah_pemasukan AS UNSIGNED)) as total_bayar')
            ->where('jenis_transaksi', 'pemasukan')
            ->where('dana_kas', 'denda')
            ->where('anggota_id IS NOT NULL')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $pembayaranMap = [];
        foreach ($pembayaranDenda as $p) {
            $pembayaranMap[(int)$p['anggota_id']] = (int)($p['total_bayar'] ?? 0);
        }

        $totals = [];
        foreach ($rotasiAll as $r) {
            $mid = (int) $r['anggota_id'];
            $totals[$mid]['rotasi_denda'] = ($totals[$mid]['rotasi_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['rotasi_sisa'] = ($totals[$mid]['rotasi_sisa'] ?? 0) + (int) $r['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $r['total_sisa'];
        }
        foreach ($kegiatanAll as $k) {
            $mid = (int) $k['anggota_id'];
            $totals[$mid]['kegiatan_denda'] = ($totals[$mid]['kegiatan_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['kegiatan_sisa'] = ($totals[$mid]['kegiatan_sisa'] ?? 0) + (int) $k['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $k['total_sisa'];
        }

        // Build list anggota aktif & arsip dengan enrichDendaAnggota
        $anggotaList = $this->enrichDendaAnggota($anggotaAktif, $totals, $pembayaranMap);
        $anggotaArsipList = $this->enrichDendaAnggota($anggotaArsip, $totals, $pembayaranMap);

        // Export using Excel service
        $excelService = new \App\Services\Report\ExcelExportService();
        $filePath = $excelService->exportRingkasanDenda($anggotaList, $anggotaArsipList);

        $filename = 'Ringkasan_Denda_' . date('Ymd') . '.xlsx';
        if (ob_get_length()) {
            ob_end_clean();
        }
        $fileContent = file_get_contents($filePath);
        return $this->response->download($filename, $fileContent)->setFileName($filename)->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    /**
     * Refresh nomor absen untuk anggota aktif (auto-renumber 1..N)
     */
    public function ringkasanDendaArsip()
    {
        // Anggota arsip = status_aktif = 0
        $anggota = $this->anggotaModel
            ->where('status_aktif', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        $db = \Config\Database::connect();

        // Ambil data denda dari kehadiran_rotasi dan kehadiran_kegiatan
        $rotasiAll = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id as anggota_id, SUM(kehadiran_rotasi.jumlah_denda) as total_denda, SUM(kehadiran_rotasi.sisa) as total_sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();

        $kegiatanAll = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(jumlah_denda) as total_denda, SUM(sisa) as total_sisa')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        // Ambil data sudah bayar dari transaksi_keuangan (lebih akurat)
        $pembayaranDenda = $db->table('transaksi_keuangan')
            ->select('anggota_id, SUM(jumlah_pemasukan) as total_bayar')
            ->where('jenis_transaksi', 'pemasukan')
            ->where('dana_kas', 'denda')
            ->where('anggota_id IS NOT NULL')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        // Build maps
        $pembayaranMap = [];
        foreach ($pembayaranDenda as $p) {
            $pembayaranMap[(int)$p['anggota_id']] = (int)$p['total_bayar'];
        }

        $totals = [];
        foreach ($rotasiAll as $r) {
            $mid = (int) $r['anggota_id'];
            $totals[$mid]['rotasi_denda'] = ($totals[$mid]['rotasi_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['rotasi_sisa'] = ($totals[$mid]['rotasi_sisa'] ?? 0) + (int) $r['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $r['total_sisa'];
        }
        foreach ($kegiatanAll as $k) {
            $mid = (int) $k['anggota_id'];
            $totals[$mid]['kegiatan_denda'] = ($totals[$mid]['kegiatan_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['kegiatan_sisa'] = ($totals[$mid]['kegiatan_sisa'] ?? 0) + (int) $k['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $k['total_sisa'];
        }

        $data['anggotaList'] = $this->enrichDendaAnggota($anggota, $totals, $pembayaranMap);
        $data['title'] = 'Ringkasan Denda Anggota Arsip';
        return $this->renderView('keuangan-anggota/ringkasan-denda-arsip', $data);
    }

    /**
     * Export PDF untuk Arsip
     */
    public function exportRingkasanDendaPdfArsip()
    {
        $anggota = $this->anggotaModel
            ->where('status_aktif', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        $db = \Config\Database::connect();

        $rotasiAll = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id as anggota_id, SUM(kehadiran_rotasi.jumlah_denda) as total_denda, SUM(kehadiran_rotasi.sisa) as total_sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();
        $kegiatanAll = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(jumlah_denda) as total_denda, SUM(sisa) as total_sisa')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $pembayaranDenda = $db->table('transaksi_keuangan')
            ->select('anggota_id, SUM(jumlah_pemasukan) as total_bayar')
            ->where('jenis_transaksi', 'pemasukan')
            ->where('dana_kas', 'denda')
            ->where('anggota_id IS NOT NULL')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $pembayaranMap = [];
        foreach ($pembayaranDenda as $p) {
            $pembayaranMap[(int)$p['anggota_id']] = (int)$p['total_bayar'];
        }

        $totals = [];
        foreach ($rotasiAll as $r) {
            $mid = (int) $r['anggota_id'];
            $totals[$mid]['rotasi_denda'] = ($totals[$mid]['rotasi_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['rotasi_sisa'] = ($totals[$mid]['rotasi_sisa'] ?? 0) + (int) $r['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $r['total_sisa'];
        }
        foreach ($kegiatanAll as $k) {
            $mid = (int) $k['anggota_id'];
            $totals[$mid]['kegiatan_denda'] = ($totals[$mid]['kegiatan_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['kegiatan_sisa'] = ($totals[$mid]['kegiatan_sisa'] ?? 0) + (int) $k['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $k['total_sisa'];
        }

        $anggotaList = $this->enrichDendaAnggota($anggota, $totals, $pembayaranMap);

        $pdfService = new PdfExportService();
        $filePath = $pdfService->exportRingkasanDenda($anggotaList, []);

        $filename = 'Ringkasan_Denda_Arsip_' . date('Ymd') . '.pdf';
        if (ob_get_length()) {
            ob_end_clean();
        }
        $fileContent = file_get_contents($filePath);
        return $this->response->download($filename, $fileContent)->setFileName($filename)->setContentType('application/pdf');
    }

    /**
     * Export Excel untuk Arsip
     */
    public function exportRingkasanDendaExcelArsip()
    {
        $anggota = $this->anggotaModel
            ->where('status_aktif', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        $db = \Config\Database::connect();

        $rotasiAll = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id as anggota_id, SUM(kehadiran_rotasi.jumlah_denda) as total_denda, SUM(kehadiran_rotasi.sisa) as total_sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();
        $kegiatanAll = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(jumlah_denda) as total_denda, SUM(sisa) as total_sisa')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $pembayaranDenda = $db->table('transaksi_keuangan')
            ->select('anggota_id, SUM(jumlah_pemasukan) as total_bayar')
            ->where('jenis_transaksi', 'pemasukan')
            ->where('dana_kas', 'denda')
            ->where('anggota_id IS NOT NULL')
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $pembayaranMap = [];
        foreach ($pembayaranDenda as $p) {
            $pembayaranMap[(int)$p['anggota_id']] = (int)$p['total_bayar'];
        }

        $totals = [];
        foreach ($rotasiAll as $r) {
            $mid = (int) $r['anggota_id'];
            $totals[$mid]['rotasi_denda'] = ($totals[$mid]['rotasi_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['rotasi_sisa'] = ($totals[$mid]['rotasi_sisa'] ?? 0) + (int) $r['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $r['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $r['total_sisa'];
        }
        foreach ($kegiatanAll as $k) {
            $mid = (int) $k['anggota_id'];
            $totals[$mid]['kegiatan_denda'] = ($totals[$mid]['kegiatan_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['kegiatan_sisa'] = ($totals[$mid]['kegiatan_sisa'] ?? 0) + (int) $k['total_sisa'];
            $totals[$mid]['total_denda'] = ($totals[$mid]['total_denda'] ?? 0) + (int) $k['total_denda'];
            $totals[$mid]['total_sisa'] = ($totals[$mid]['total_sisa'] ?? 0) + (int) $k['total_sisa'];
        }

        $anggotaList = $this->enrichDendaAnggota($anggota, $totals, $pembayaranMap);

        $excelService = new ExcelExportService();
        $filePath = $excelService->exportRingkasanDenda($anggotaList, []);

        return $this->response->download($filePath, null)
            ->setFileName('Ringkasan_Denda_Arsip_' . date('Ymd') . '.xlsx');
    }
}
