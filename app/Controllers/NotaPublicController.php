<?php namespace App\Controllers;

use App\Models\Finance\NotaModel;
use App\Models\Finance\TransaksiKeuanganModel;
use Config\Services;

class NotaPublicController extends BaseController
{
    /**
     * Rate limit: max 20 requests per minute for nota lookup
     */
    protected int $maxRequests = 20;
    protected int $windowSeconds = 60;
    
    public function show($kode)
    {
        // SECURITY: Rate limiting untuk mencegah brute force enumeration
        if (!$this->checkRateLimit()) {
            return service('response')
                ->setStatusCode(429)
                ->setJSON(['error' => 'Terlalu banyak permintaan. Silakan coba lagi nanti.'])
                ->setHeader('Retry-After', '60');
        }
        
        // SECURITY: Validate kode format - hanya alphanumeric dan dash
        $kode = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string) $kode);
        if (strlen($kode) < 5 || strlen($kode) > 50) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        $notaModel = new NotaModel();
        $keuanganModel = new TransaksiKeuanganModel();

        $nota = $notaModel->where('kode_nota', (string) $kode)->first();
        if (!$nota) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $trx = null;
        if (!empty($nota['transaksi_keuangan_id'])) {
            $trx = $keuanganModel
                ->select('transaksi_keuangan.*, anggota.kode_anggota as anggota_kode, anggota.nama_lengkap as anggota_nama, anggota.jabatan as anggota_jabatan, anggota.nomor_telepon as anggota_hp')
                ->join('anggota', 'anggota.id = transaksi_keuangan.anggota_id', 'left')
                ->where('transaksi_keuangan.id', (int) $nota['transaksi_keuangan_id'])
                ->first();
        }
        if (!$trx) {
            $trx = $keuanganModel
                ->select('transaksi_keuangan.*, anggota.kode_anggota as anggota_kode, anggota.nama_lengkap as anggota_nama, anggota.jabatan as anggota_jabatan, anggota.nomor_telepon as anggota_hp')
                ->join('anggota', 'anggota.id = transaksi_keuangan.anggota_id', 'left')
                ->where('transaksi_keuangan.nota_id', (int) $nota['id'])
                ->first();
        }

        return $this->renderView('keuangan/nota_publik', [
            'nota' => $nota,
            'trx' => $trx,
        ]);
    }
    
    /**
     * Rate limiting check for public nota access
     */
    protected function checkRateLimit(): bool
    {
        $ip = service('request')->getIPAddress();
        $key = 'nota_rate_' . hash('sha256', $ip);
        
        try {
            $cache = Services::cache();
            $count = $cache->get($key);
            
            if ($count === null) {
                $cache->save($key, 1, $this->windowSeconds);
                return true;
            }
            
            if ($count >= $this->maxRequests) {
                return false;
            }
            
            $cache->save($key, $count + 1, $this->windowSeconds);
            return true;
        } catch (\Throwable $e) {
            // If cache fails, allow the request
            log_message('error', '[NotaPublic] Rate limit check failed: ' . $e->getMessage());
            return true;
        }
    }
}
