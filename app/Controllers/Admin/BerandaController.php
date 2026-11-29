<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Finance\TransaksiKeuanganModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Services\Report\LaporanService;

class BerandaController extends BaseController
{
    protected $keuanganModel;
    protected $kehadiranRotasiModel;
    protected $kehadiranKegiatanModel;
    protected $laporanService;

    public function __construct()
    {
        $this->keuanganModel = new TransaksiKeuanganModel();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
        $this->kehadiranKegiatanModel = new KehadiranKegiatanModel();
        $this->laporanService = new LaporanService();
    }

    public function tampil()
    {
        if (! session('isAdmin')) {
            return redirect()->to('/login');
        }
        return $this->renderView('dashboard/index', ['title' => 'Beranda']);
    }

    public function ambilStatistik()
    {
        if (! session('isAdmin')) {
            return $this->response->setJSON(['error' => 'unauthorized'])->setStatusCode(401);
        }

        return $this->response->setJSON($this->laporanService->ringkasanKeuangan());
    }

    public function ambilGrafikKeuangan()
    {
        if (! session('isAdmin')) {
            return $this->response->setJSON(['error' => 'unauthorized'])->setStatusCode(401);
        }

        return $this->response->setJSON($this->laporanService->grafikKeuangan(6));
    }

    public function ambilKehadiranBulanan()
    {
        if (! session('isAdmin')) {
            return $this->response->setJSON(['error' => 'unauthorized'])->setStatusCode(401);
        }

        $year = (int)($this->request->getGet('year') ?: date('Y'));
        $month = (int)($this->request->getGet('month') ?: date('m'));
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = date('Y-m-t', strtotime($start));

        // Combine Rotasi and Kegiatan attendance
        // Logic might need adjustment based on what "Attendance" means in legacy context.
        // Assuming consolidated view.
        
        $rotasi = $this->kehadiranRotasiModel
            ->where('created_at >=', $start . ' 00:00:00')
            ->where('created_at <=', $end . ' 23:59:59')
            ->findAll();
            
        $kegiatan = $this->kehadiranKegiatanModel
            ->where('created_at >=', $start . ' 00:00:00')
            ->where('created_at <=', $end . ' 23:59:59')
            ->findAll();

        $present = 0; $absent = 0; $fines = 0;

        foreach ($rotasi as $r) {
            if ($r['status_kehadiran'] === 'Tidak Hadir' || $r['status_kehadiran'] === 'Tidak Membawa') $absent++; else $present++;
            $fines += (int)$r['jumlah_denda'];
        }
        foreach ($kegiatan as $k) {
             if ($k['status_kehadiran'] === 'Tidak Hadir') $absent++; else $present++;
             $fines += (int)$k['jumlah_denda'];
        }

        return $this->response->setJSON([
            'present' => $present,
            'absent' => $absent,
            'totalFines' => $fines,
        ]);
    }

    public function ambilTransaksiTerbaru()
    {
        if (! session('isAdmin')) {
            return $this->response->setJSON(['error' => 'unauthorized'])->setStatusCode(401);
        }

        $rows = $this->keuanganModel
            ->orderBy('tanggal_transaksi', 'DESC')
            ->limit(5)
            ->findAll();

        // Map to legacy format if needed, but legacy code just did $rows.
        // Legacy fields: date, description, amount (maybe?)
        // Let's check legacy getRecentTransactions output structure if possible.
        // Legacy: $rows = $fm->orderBy('date', 'DESC')...
        // It seems legacy table had 'date'. My new table has 'tanggal_transaksi'.
        // I MUST map it.
        
        $mapped = array_map(function($item) {
            return [
                'id' => $item['id'],
                'date' => $item['tanggal_transaksi'],
                'description' => $item['deskripsi'],
                'income_amount' => $item['jumlah_pemasukan'],
                'expense_amount' => $item['jumlah_pengeluaran'],
                // Add other fields if frontend uses them
            ];
        }, $rows);

        return $this->response->setJSON(['items' => $mapped]);
    }

    public function panduan()
    {
        if (! session('isAdmin')) {
            return redirect()->to('/login');
        }
        return $this->renderView('panduan/index', ['title' => 'Panduan Pengguna']);
    }
}