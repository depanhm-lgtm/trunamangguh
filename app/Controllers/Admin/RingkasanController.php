<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Master\AnggotaModel;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Master\KegiatanModel;
use App\Models\Finance\PinjamanModel;
use App\Models\Finance\TransaksiKeuanganModel;
use App\Models\Finance\NotaModel;
use App\Services\Finance\NotaService;
use App\Services\Finance\SaldoService;
use App\Services\Finance\RiwayatService;
use App\Services\Core\WhatsAppService;
use App\Services\Attendance\DendaService;
use App\Services\Report\LaporanService;

class RingkasanController extends BaseController
{
    protected $anggotaModel;
    protected $kehadiranKegiatanModel;
    protected $kehadiranRotasiModel;
    protected $pinjamanModel;
    protected $keuanganModel;
    protected $kegiatanModel;
    protected $notaModel;
    protected $notaService;
    protected $saldoService;
    protected $riwayatService;
    protected $dendaService;
    protected $whatsAppService;
    protected $laporanService;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
        $this->kehadiranKegiatanModel = new KehadiranKegiatanModel();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
        $this->pinjamanModel = new PinjamanModel();
        $this->keuanganModel = new TransaksiKeuanganModel();
        $this->kegiatanModel = new KegiatanModel();
        $this->notaModel = new NotaModel();
        $this->notaService = new NotaService();
        $this->saldoService = new SaldoService();
        $this->riwayatService = new RiwayatService();
        $this->dendaService = new DendaService();
        $this->whatsAppService = new WhatsAppService();
        $this->laporanService = new LaporanService();
    }

    public function tampil()
    {
        // 1. Data Anggota Aktif - Urutkan berdasarkan nomor_absen (numerik)
        $anggota = $this->anggotaModel
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        $totalAnggota = count($anggota);

        // 2. Denda belum bayar (2 query efisien via LaporanService)
        $rincianDenda = $this->laporanService->rincianDendaBelumBayarPerAnggota();
        $dendaMap = $rincianDenda['dendaMap'];
        $totalDendaBelumBayar = $rincianDenda['totalDenda'];

        // Gabungkan info anggota dengan denda
        $dendaAnggota = [];
        foreach ($anggota as $m) {
            $mId = (int) $m['id'];
            $dendaAnggota[$mId] = [
                'info' => $m,
                'total_denda' => $dendaMap[$mId]['total_denda'] ?? 0,
                'rincian' => $dendaMap[$mId]['rincian'] ?? [],
            ];
        }

        // 3. Data Keuangan via LaporanService (SUM di DB, bukan findAll)
        $ringkasanKeuangan = $this->laporanService->ringkasanKeuangan();
        $saldoSaatIni = $ringkasanKeuangan['balance'];

        // 4. Tingkat kehadiran bulan ini via LaporanService
        $tingkatKehadiran = $this->laporanService->tingkatKehadiranBulanIni($totalAnggota);

        $data = [
            'title' => 'Laporan & Denda',
            'totalAnggota' => $totalAnggota,
            'saldoSaatIni' => $saldoSaatIni,
            'dendaBelumBayar' => $totalDendaBelumBayar,
            'tingkatKehadiran' => round($tingkatKehadiran, 1),
            'dendaAnggota' => $dendaAnggota
        ];

        return $this->renderView('ringkasan/tampil', $data);
    }

    public function formBayarDenda($memberId)
    {
        $memberId = (int) $memberId;
        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $totalFine = $this->ambilTotalDendaAnggota($memberId);
        $rincianDenda = $this->dendaService->dapatkanDendaBelumBayar($memberId);

        $linkWa = '';
        $hp = (string) ($member['nomor_telepon'] ?? '');
        if ($hp !== '' && $totalFine > 0) {
            $msg = 'Pembayaran denda untuk ' . ($member['nama_lengkap'] ?? '') . ' sebesar Rp ' . number_format($totalFine, 0, ',', '.') . '.';
            $linkWa = $this->whatsAppService->buildWaMeLink($hp, $msg);
        }

        return $this->renderView('ringkasan/bayar_denda', [
            'title' => 'Pembayaran Denda',
            'anggota' => $member,
            'totalDenda' => $totalFine,
            'rincianDenda' => $rincianDenda,
            'linkWa' => $linkWa,
        ]);
    }

    public function prosesBayarDenda()
    {
        $memberId = (int) ($this->request->getPost('member_id') ?? 0);
        $amount = (int) ($this->request->getPost('amount') ?? 0);
        $description = (string) ($this->request->getPost('description') ?? '');

        $res = $this->lakukanPembayaranDenda($memberId, $amount, $description);
        if (!($res['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $res['message'] ?? 'Gagal memproses pembayaran');
        }

        return redirect()->to('admin/finance/receipts/' . (int) $res['nota_id'])->with('success', 'Pembayaran berhasil diproses');
    }

    public function apiBayarDenda()
    {
        $memberId = (int) ($this->request->getPost('member_id') ?? 0);
        $amount = (int) str_replace('.', '', (string) ($this->request->getPost('amount') ?? '0'));
        $description = (string) ($this->request->getPost('description') ?? '');

        return $this->jsonResponse($this->lakukanPembayaranDenda($memberId, $amount, $description));
    }

    public function detailDendaRotasi($memberId)
    {
        $memberId = (int) $memberId;
        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();
        $items = $db->table('kehadiran_rotasi')
            ->select('kehadiran_rotasi.*, jadwal_rotasi.tanggal_rotasi, jadwal_rotasi.jenis_rotasi_kode, rotasi.denda_diperoleh')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('kehadiran_rotasi.jumlah_denda >', 0)
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'DESC')
            ->get()->getResultArray();

        return $this->renderView('ringkasan/detail_rotasi', [
            'title' => 'Detail Denda Rotasi',
            'anggota' => $member,
            'items' => $items,
        ]);
    }

    public function detailDendaKehadiran($memberId)
    {
        $memberId = (int) $memberId;
        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();
        $items = $db->table('kehadiran_kegiatan')
            ->select('kehadiran_kegiatan.*, kegiatan.nama_kegiatan, kegiatan.tanggal_kegiatan, kegiatan.jenis_kegiatan')
            ->join('kegiatan', 'kegiatan.id = kehadiran_kegiatan.kegiatan_id')
            ->where('kehadiran_kegiatan.anggota_id', $memberId)
            ->where('kehadiran_kegiatan.jumlah_denda >', 0)
            ->orderBy('kegiatan.tanggal_kegiatan', 'DESC')
            ->get()->getResultArray();

        return $this->renderView('ringkasan/detail_kehadiran', [
            'title' => 'Detail Denda Kehadiran',
            'anggota' => $member,
            'items' => $items,
        ]);
    }

    public function detailDendaKeseluruhan($memberId)
    {
        $memberId = (int) $memberId;
        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();

        // Denda kehadiran kegiatan
        $kegiatanItems = $db->table('kehadiran_kegiatan')
            ->select('kehadiran_kegiatan.id, kehadiran_kegiatan.jumlah_denda as amount, kehadiran_kegiatan.jumlah_dibayar as paid, kehadiran_kegiatan.sisa as remaining, kehadiran_kegiatan.status_pembayaran, kegiatan.tanggal_kegiatan as date, kegiatan.nama_kegiatan, kegiatan.jenis_kegiatan')
            ->join('kegiatan', 'kegiatan.id = kehadiran_kegiatan.kegiatan_id')
            ->where('kehadiran_kegiatan.anggota_id', $memberId)
            ->where('kehadiran_kegiatan.jumlah_denda >', 0)
            ->orderBy('kegiatan.tanggal_kegiatan', 'DESC')
            ->get()->getResultArray();

        // Denda rotasi
        $rotasiItems = $db->table('kehadiran_rotasi')
            ->select('kehadiran_rotasi.id, kehadiran_rotasi.jumlah_denda as amount, kehadiran_rotasi.jumlah_dibayar as paid, kehadiran_rotasi.sisa as remaining, kehadiran_rotasi.status_pembayaran, jadwal_rotasi.tanggal_rotasi as date, jadwal_rotasi.jenis_rotasi_kode as jenis_rotasi, rotasi.denda_diperoleh')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('kehadiran_rotasi.jumlah_denda >', 0)
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'DESC')
            ->get()->getResultArray();

        // Gabungkan dan normalisasi format
        $rincian = [];
        foreach ($kegiatanItems as $k) {
            $rincian[] = [
                'id' => $k['id'],
                'date' => $k['date'],
                'type' => 'kehadiran',
                'type_label' => 'Kehadiran',
                'subtype' => $k['jenis_kegiatan'] ?? 'Kegiatan',
                'description' => $k['nama_kegiatan'] ?? 'Kegiatan',
                'amount' => (int) $k['amount'],
                'paid' => (int) ($k['paid'] ?? 0),
                'sisa' => (int) ($k['remaining'] ?? $k['amount']),
                'status_pembayaran' => $k['status_pembayaran'],
            ];
        }
        foreach ($rotasiItems as $r) {
            $rincian[] = [
                'id' => $r['id'],
                'date' => $r['date'],
                'type' => 'rotasi',
                'type_label' => 'Rotasi',
                'subtype' => $r['jenis_rotasi'] ?? 'Rotasi',
                'description' => 'Denda ' . ucwords(str_replace('-', ' ', $r['jenis_rotasi'] ?? 'rotasi')),
                'amount' => (int) $r['amount'],
                'paid' => (int) ($r['paid'] ?? 0),
                'sisa' => (int) ($r['remaining'] ?? $r['amount']),
                'status_pembayaran' => $r['status_pembayaran'],
            ];
        }

        // Urutkan by date DESC
        usort($rincian, static fn($a, $b) => strcmp($b['date'], $a['date']));

        return $this->renderView('ringkasan/detail_keseluruhan', [
            'title' => 'Detail Denda Keseluruhan',
            'anggota' => $member,
            'rincian' => $rincian,
        ]);
    }

    private function ambilTotalDendaAnggota(int $memberId): int
    {
        $rotasiUnpaid = $this->kehadiranRotasiModel
            ->select('SUM(kehadiran_rotasi.sisa) as total')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('kehadiran_rotasi.sisa >', 0)
            ->first();

        $kegiatanUnpaid = $this->kehadiranKegiatanModel
            ->select('SUM(kehadiran_kegiatan.sisa) as total')
            ->where('kehadiran_kegiatan.anggota_id', $memberId)
            ->where('kehadiran_kegiatan.sisa >', 0)
            ->first();

        return (int) ($rotasiUnpaid['total'] ?? 0) + (int) ($kegiatanUnpaid['total'] ?? 0);
    }

    private function lakukanPembayaranDenda(int $memberId, int $amount, string $description): array
    {
        $member = $this->anggotaModel->find($memberId);
        if (!$member) {
            return ['success' => false, 'message' => 'Member tidak ditemukan'];
        }

        $result = $this->dendaService->bayarDenda($memberId, $amount, $description, $this->getCurrentUserId());
        if (!($result['success'] ?? false)) {
            return $result;
        }

        $nota = $this->notaModel->find($result['nota_id']);
        $kodeNota = (string) ($nota['kode_nota'] ?? '');
        $publicUrl = $kodeNota ? site_url('nota/' . $kodeNota) : '';

        $waResult = null;
        $hp = (string) ($member['nomor_telepon'] ?? '');
        if ($hp !== '') {
            $msg = 'Pembayaran denda diterima.' . "\n"
                . 'Nama: ' . ($member['nama_lengkap'] ?? '-') . "\n"
                . 'Nominal: Rp ' . number_format($amount, 0, ',', '.') . "\n"
                . 'Kode Nota: ' . ($kodeNota ?: '-') . "\n"
                . ($publicUrl ? ('Nota: ' . $publicUrl) : '');
            $waResult = $this->whatsAppService->send($hp, $msg);
        }

        return [
            'success' => true,
            'message' => 'Pembayaran berhasil diproses',
            'nota_id' => $result['nota_id'],
            'kode_nota' => $kodeNota,
            'public_url' => $publicUrl,
            'wa' => $waResult,
        ];
    }
}