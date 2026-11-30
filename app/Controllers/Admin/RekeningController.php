<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Master\AnggotaModel;
use App\Services\Finance\RekeningService;
use App\Models\Finance\RekeningAnggotaModel;
use App\Models\Finance\MutasiRekeningModel;

/**
 * Controller Manajemen Rekening Anggota
 */
class RekeningController extends BaseController
{
    protected $anggotaModel;
    protected $rekeningService;
    protected $rekeningModel;
    protected $mutasiModel;

    public function __construct()
    {
        $this->anggotaModel    = new AnggotaModel();
        $this->rekeningService = new RekeningService();
        $this->rekeningModel   = new RekeningAnggotaModel();
        $this->mutasiModel     = new MutasiRekeningModel();
    }

    /**
     * Halaman daftar rekening
     */
    public function index()
    {
        // Ambil daftar anggota aktif yang akan ditampilkan
        $anggotaList = $this->anggotaModel
            ->select('id, kode_anggota, nama_lengkap, nomor_absen, jabatan')
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();
        
        $db = \Config\Database::connect();
        
        // 1. Ambil Denda Rotasi
        $rotasiAll = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id, SUM(kehadiran_rotasi.sisa) as total_sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('kehadiran_rotasi.sisa >', 0)
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();
            
        // 2. Ambil Denda Kegiatan
        $kegiatanAll = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(sisa) as total_sisa')
            ->where('sisa >', 0)
            ->groupBy('anggota_id')
            ->get()->getResultArray();
            
        // 3. Ambil Pinjaman
        $pinjamanAll = $db->table('pinjaman')
            ->select('anggota_id, SUM(sisa_tagihan) as sisa_tagihan')
            ->where('sisa_tagihan >', 0)
            ->groupBy('anggota_id')
            ->get()->getResultArray();
            
        // Mapping Kewajiban
        $kewajibanMap = [];
        foreach ($rotasiAll as $r) {
            $mid = (int) $r['anggota_id'];
            $kewajibanMap[$mid]['denda'] = ($kewajibanMap[$mid]['denda'] ?? 0) + (float)$r['total_sisa'];
        }
        foreach ($kegiatanAll as $k) {
            $mid = (int) $k['anggota_id'];
            $kewajibanMap[$mid]['denda'] = ($kewajibanMap[$mid]['denda'] ?? 0) + (float)$k['total_sisa'];
        }
        foreach ($pinjamanAll as $p) {
            $mid = (int) $p['anggota_id'];
            $kewajibanMap[$mid]['pinjaman'] = ($kewajibanMap[$mid]['pinjaman'] ?? 0) + (float)$p['sisa_tagihan'];
        }

        $enrichedList = [];
        foreach ($anggotaList as $a) {
            $mid = (int) $a['id'];
            
            // Total Pembayaran
            // (Disimpan di transaksi_keuangan dengan anggota_id ybs, dana_kas denda/pinjaman)
            // Untuk Sisa Tagihan, kita langsung ambil dari tabel terkait karena sudah ada kolom sisa
            
            $denda = $kewajibanMap[$mid]['denda'] ?? 0;
            $pinjaman = $kewajibanMap[$mid]['pinjaman'] ?? 0;
            
            $enrichedList[] = array_merge($a, [
                'total_denda'    => $denda,
                'total_pinjaman' => $pinjaman,
                'sisa_tagihan'   => $denda + $pinjaman
            ]);
        }

        return $this->renderView('rekening/daftar', [
            'title'         => 'Manajemen Tagihan Anggota',
            'anggotaList'   => $enrichedList,
        ]);
    }

    /**
     * Halaman daftar rekening untuk anggota arsip (nonaktif)
     */
    public function arsip()
    {
        $anggotaList = $this->anggotaModel
            ->select('id, kode_anggota, nama_lengkap, nomor_absen, jabatan')
            ->where('status_aktif', 0)
            ->orderBy('nama_lengkap', 'ASC')
            ->findAll();
        
        $db = \Config\Database::connect();
        
        // 1. Ambil Denda Rotasi
        $rotasiAll = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id, SUM(kehadiran_rotasi.sisa) as total_sisa')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('kehadiran_rotasi.sisa >', 0)
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();
            
        // 2. Ambil Denda Kegiatan
        $kegiatanAll = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(sisa) as total_sisa')
            ->where('sisa >', 0)
            ->groupBy('anggota_id')
            ->get()->getResultArray();
            
        // 3. Ambil Pinjaman
        $pinjamanAll = $db->table('pinjaman')
            ->select('anggota_id, SUM(sisa_tagihan) as sisa_tagihan')
            ->where('sisa_tagihan >', 0)
            ->groupBy('anggota_id')
            ->get()->getResultArray();
            
        $kewajibanMap = [];
        foreach ($rotasiAll as $r) {
            $mid = (int) $r['anggota_id'];
            $kewajibanMap[$mid]['denda'] = ($kewajibanMap[$mid]['denda'] ?? 0) + (float)$r['total_sisa'];
        }
        foreach ($kegiatanAll as $k) {
            $mid = (int) $k['anggota_id'];
            $kewajibanMap[$mid]['denda'] = ($kewajibanMap[$mid]['denda'] ?? 0) + (float)$k['total_sisa'];
        }
        foreach ($pinjamanAll as $p) {
            $mid = (int) $p['anggota_id'];
            $kewajibanMap[$mid]['pinjaman'] = ($kewajibanMap[$mid]['pinjaman'] ?? 0) + (float)$p['sisa_tagihan'];
        }

        $enrichedList = [];
        foreach ($anggotaList as $a) {
            $mid = (int) $a['id'];
            $denda = $kewajibanMap[$mid]['denda'] ?? 0;
            $pinjaman = $kewajibanMap[$mid]['pinjaman'] ?? 0;
            
            $enrichedList[] = array_merge($a, [
                'total_denda'    => $denda,
                'total_pinjaman' => $pinjaman,
                'sisa_tagihan'   => $denda + $pinjaman
            ]);
        }

        return $this->renderView('rekening/arsip', [
            'title'         => 'Tagihan Anggota (Arsip)',
            'anggotaList'   => $enrichedList,
        ]);
    }

    /**
     * Lihat detail tagihan + riwayat pembayaran
     */
    public function detail($anggotaId)
    {
        $anggota = $this->anggotaModel->find($anggotaId);
        if (!$anggota) {
            return redirect()->to('admin/rekening')->with('error', 'Anggota tidak ditemukan');
        }

        $rekenings = $this->rekeningModel->where('anggota_id', $anggotaId)->findAll();
        
        $mutasiData = [];
        foreach ($rekenings as $rek) {
            $rawMutasi = $this->mutasiModel
                ->where('rekening_id', $rek['id'])
                ->orderBy('id', 'DESC')
                ->findAll();
                
            $mapped = [];
            foreach ($rawMutasi as $m) {
                $jenis_trans = $m['jenis'];
                if ($m['jenis'] === 'setor' || $m['jenis'] === 'transfer_masuk') {
                    $jenis_trans = 'pemasukan';
                } elseif ($m['jenis'] === 'tarik' || $m['jenis'] === 'transfer_keluar') {
                    $jenis_trans = 'pengeluaran';
                }
                
                $mapped[] = [
                    'tanggal_transaksi' => $m['tanggal_transaksi'],
                    'jenis_transaksi' => $jenis_trans,
                    'keterangan' => $m['keterangan'],
                    'jumlah' => $m['jumlah'],
                    'saldo_sesudah' => $m['saldo_setelah'],
                ];
            }
            $mutasiData[$rek['id']] = $mapped;
        }

        return $this->renderView('rekening/detail', [
            'title' => 'Detail Rekening Anggota',
            'anggota' => $anggota,
            'rekenings' => $rekenings,
            'mutasiData' => $mutasiData,
        ]);
    }

    /**
     * Buka rekening baru untuk anggota
     */
    public function buka()
    {
        $anggotaId = $this->request->getPost('anggota_id');
        $jenis = $this->request->getPost('jenis_rekening') ?? 'tabungan';
        $keterangan = $this->request->getPost('keterangan');

        if (!$anggotaId) {
            return redirect()->back()->with('error', 'ID Anggota harus diisi');
        }

        $res = $this->rekeningService->bukaRekening((int)$anggotaId, $jenis, $keterangan);
        if ($res['success']) {
            return redirect()->to('admin/rekening/detail/' . $anggotaId)->with('message', $res['message']);
        }

        return redirect()->back()->with('error', $res['message']);
    }

    /**
     * Setor saldo ke rekening
     */
    public function setor()
    {
        $rekeningId = $this->request->getPost('rekening_id');
        $jumlah = $this->request->getPost('jumlah');
        $keterangan = $this->request->getPost('keterangan') ?? 'Setor tunai';

        if (!$rekeningId || !$jumlah) {
            return redirect()->back()->with('error', 'Data input tidak lengkap');
        }

        $rekening = $this->rekeningModel->find($rekeningId);
        if (!$rekening) {
            return redirect()->back()->with('error', 'Rekening tidak ditemukan');
        }

        $res = $this->rekeningService->setor((int)$rekeningId, (float)$jumlah, $keterangan);
        if ($res['success']) {
            return redirect()->to('admin/rekening/detail/' . $rekening['anggota_id'])->with('message', $res['message']);
        }

        return redirect()->back()->with('error', $res['message']);
    }

    /**
     * Tarik saldo dari rekening
     */
    public function tarik()
    {
        $rekeningId = $this->request->getPost('rekening_id');
        $jumlah = $this->request->getPost('jumlah');
        $keterangan = $this->request->getPost('keterangan') ?? 'Tarik tunai';

        if (!$rekeningId || !$jumlah) {
            return redirect()->back()->with('error', 'Data input tidak lengkap');
        }

        $rekening = $this->rekeningModel->find($rekeningId);
        if (!$rekening) {
            return redirect()->back()->with('error', 'Rekening tidak ditemukan');
        }

        $res = $this->rekeningService->tarik((int)$rekeningId, (float)$jumlah, $keterangan);
        if ($res['success']) {
            return redirect()->to('admin/rekening/detail/' . $rekening['anggota_id'])->with('message', $res['message']);
        }

        return redirect()->back()->with('error', $res['message']);
    }

    /**
     * Get rekening info via API
     */
    public function apiInfo($anggotaId)
    {
        $rekenings = $this->rekeningModel->where('anggota_id', $anggotaId)->findAll();
        return $this->response->setJSON([
            'success' => true,
            'data'    => $rekenings
        ]);
    }

    /**
     * Menampilkan mutasi rekening
     */
    public function mutasi()
    {
        $allMutasi = $this->mutasiModel->orderBy('id', 'DESC')->findAll();
        
        $grouped = [];
        foreach ($allMutasi as $m) {
            $anggotaId = (int)$m['anggota_id'];
            if (!isset($grouped[$anggotaId])) {
                $anggota = $this->anggotaModel->find($anggotaId);
                $grouped[$anggotaId] = [
                    'anggota' => $anggota,
                    'mutasi' => [],
                ];
            }
            $grouped[$anggotaId]['mutasi'][] = $m;
        }

        return $this->renderView('rekening/mutasi', [
            'title' => 'Mutasi Rekening',
            'mutasiList' => array_values($grouped),
        ]);
    }

    /**
     * Auto sync kewajiban anggota dari saldo rekening
     */
    public function autoSync($anggotaId)
    {
        $operatorId = (int) (session()->get('id') ?? session()->get('user_id') ?? 1);
        $res = $this->rekeningService->autoSyncKewajiban((int)$anggotaId, $operatorId);
        
        if ($res['success']) {
            return redirect()->back()->with('message', $res['message']);
        }
        return redirect()->back()->with('error', $res['message']);
    }
}
