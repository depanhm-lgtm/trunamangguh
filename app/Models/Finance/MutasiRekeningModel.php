<?php

namespace App\Models\Finance;

use CodeIgniter\Model;

/**
 * Model Mutasi Rekening - History Transaksi per Rekening
 * 
 * FIXED: Match dengan schema database yang sebenarnya
 */
class MutasiRekeningModel extends Model
{
    protected $table            = 'mutasi_rekening';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    
    // FIXED: Field yang ada di database
    // Database: id, rekening_id, anggota_id, jenis (enum), jumlah, saldo_setelah, keterangan, tanggal_transaksi, created_at
    protected $allowedFields = [
        'rekening_id',
        'anggota_id',
        'jenis',
        'jumlah',
        'saldo_setelah',
        'keterangan',
        'tanggal_transaksi',
    ];
    
    // Validation rules - FIXED untuk match enum database
    protected $validationRules = [
        'rekening_id'      => 'required|integer',
        'anggota_id'       => 'required|integer',
        'tanggal_transaksi'=> 'required|valid_date[Y-m-d]',
        'jenis'            => 'required|in_list[setor,tarik,transfer_masuk,transfer_keluar]',
        'jumlah'           => 'required|decimal',
    ];

    /**
     * Set saldo setelah transaksi - untuk internal use
     */
    public function setSaldoOtomatis(int $id, float $saldoSesudah): bool
    {
        return $this->update($id, [
            'saldo_setelah' => $saldoSesudah
        ]);
    }

    /**
     * Ambil mutasi per rekening dengan pagination
     */
    public function getMutasiRekening(int $rekeningId, int $limit = 50, int $offset = 0): array
    {
        return $this->where('rekening_id', $rekeningId)
            ->orderBy('tanggal_transaksi', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Hitung total mutasi per jenis
     * FIXED: gunakan field 'jenis' bukan 'jenis_transaksi'
     */
    public function ringkasanMutasi(int $rekeningId, ?string $dari = null, ?string $sampai = null): array
    {
        $builder = $this->db->table('mutasi_rekening')
            ->select('jenis, SUM(jumlah) as total, COUNT(*) as jumlah')
            ->where('rekening_id', $rekeningId);

        if ($dari) {
            $builder->where('tanggal_transaksi >=', $dari);
        }
        if ($sampai) {
            $builder->where('tanggal_transaksi <=', $sampai);
        }

        return $builder->groupBy('jenis')
            ->get()
            ->getResultArray();
    }

    /**
     * Ambil saldo terakhir dari mutasi
     * FIXED: gunakan 'saldo_setelah' bukan 'saldo_sesudah'
     */
    public function getSaldoTerakhir(int $rekeningId): float
    {
        $last = $this->where('rekening_id', $rekeningId)
            ->orderBy('id', 'DESC')
            ->first();

        return $last ? (float) ($last['saldo_setelah'] ?? 0) : 0;
    }
}
