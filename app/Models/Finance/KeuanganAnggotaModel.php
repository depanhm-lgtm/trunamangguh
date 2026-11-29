<?php namespace App\Models\Finance;

use CodeIgniter\Model;

class KeuanganAnggotaModel extends Model
{
    protected $table = 'keuangan_anggota';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'anggota_id',
        'jenis_transaksi',
        'nominal',
        'status_pembayaran',
        'jumlah_dibayar',
        'sisa',
        'keterangan',
        'referensi_id',
        'referensi_tipe',
        'tanggal_transaksi',
        'dibuat_oleh',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'anggota_id' => 'required|numeric',
        'jenis_transaksi' => 'required|in_list[denda_kehadiran,denda_rotasi,denda_ambu,pinjaman,pemasukan,pengeluaran,cicilan]',
        'nominal' => 'required|numeric',
        'status_pembayaran' => 'required|in_list[belum_bayar,sebagian,lunas]'
    ];

    /**
     * Get total saldo per anggota
     */
    public function getSaldoAnggota($anggota_id)
    {
        $anggota = (new \App\Models\Master\AnggotaModel())->find($anggota_id);
        return (float) ($anggota['saldo_total'] ?? 0);
    }

    /**
     * Get total denda belum bayar per anggota
     */
    public function getTotalDendaBelumBayar($anggota_id)
    {
        $result = $this->selectSum('sisa', 'total')
            ->where('anggota_id', $anggota_id)
            ->whereIn('jenis_transaksi', ['denda_kehadiran', 'denda_rotasi', 'denda_ambu'])
            ->where('sisa >', 0)
            ->first();
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Get riwayat transaksi per anggota
     */
    public function getRiwayatTransaksi($anggota_id, $limit = 20)
    {
        return $this->where('anggota_id', $anggota_id)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Catat transaksi keuangan anggota
     */
    public function catatTransaksi($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // Hitung sisa jika belum diisi
        if (!isset($data['sisa']) && isset($data['nominal'])) {
            $data['sisa'] = $data['nominal'];
        }

        return $this->insert($data);
    }

}
